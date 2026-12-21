<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Question definition class for the sig figs question type.
 *
 * @package    qtype_sigfigs
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/question/type/questionbase.php');

use qtype_sigfigs\local\problem;

/**
 * A sig figs question. The response field is "answer".
 *
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_sigfigs_question extends question_graded_automatically {
    /** @var float[] The kinds of answer, for the response analysis, with their marks (half marks may be turned off). */
    const CLASSES = ['right' => 1.0, 'toomany' => 0.5, 'toofew' => 0.5, 'nopoint' => 0.5, 'notation' => 0.5, 'truncated' => 0.0,
        'rounding' => 0.0, 'value' => 0.0];

    /** @var string The problems, one version per line, see problem. */
    public $problems;
    /** @var string Unit shown after the answer box. */
    public $unit = '';
    /** @var int Must the answer be in scientific notation? */
    public $scientific = 0;
    /** @var int Half marks for the right value with the wrong significant figures? */
    public $partialcredit = 1;
    /** @var int Show how-to help and explain the rule in the feedback? */
    public $showhints = 1;
    /** @var string Feedback for any correct response. */
    public $correctfeedback;
    /** @var int */
    public $correctfeedbackformat;
    /** @var string Feedback for any partially correct response. */
    public $partiallycorrectfeedback;
    /** @var int */
    public $partiallycorrectfeedbackformat;
    /** @var string Feedback for any incorrect response. */
    public $incorrectfeedback;
    /** @var int */
    public $incorrectfeedbackformat;
    /** @var int Not used. */
    public $shownumcorrect = 0;

    /** @var int Which version (line of the key) this attempt uses, from 0. */
    protected $versionindex = 0;

    /**
     * The versions: one per non-empty line. Lines starting with # are comments.
     *
     * @param string $text the stored text
     * @return array of ['key' => string, 'note' => string]
     */
    public static function split_versions(string $text): array {
        $out = [];
        foreach (preg_split('/\R/u', $text) as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            [$key, $note] = array_map('trim', explode('|', $line, 2) + [1 => '']);
            $out[] = ['key' => $key, 'note' => $note];
        }
        return $out;
    }

    /**
     * The version this attempt uses.
     *
     * @return array ['key' => string, 'note' => string]
     */
    public function get_version(): array {
        $v = self::split_versions((string)$this->problems);
        return $v[min($this->versionindex, count($v) - 1)];
    }

    /**
     * The problem of this attempt's version.
     *
     * @return problem
     */
    public function get_problem(): problem {
        return new problem($this->get_version()['key'], (bool)$this->scientific);
    }

    #[\Override]
    public function get_num_variants() {
        return max(1, count(self::split_versions((string)$this->problems)));
    }

    #[\Override]
    public function start_attempt(question_attempt_step $step, $variant) {
        $step->set_qt_var('_version', (int)$variant);
        $this->set_version((int)$variant);
    }

    #[\Override]
    public function apply_attempt_state(question_attempt_step $step) {
        $this->set_version((int)($step->get_qt_var('_version') ?? 1));
    }

    /**
     * Chooses the version.
     *
     * @param int $variant from 1
     */
    protected function set_version(int $variant): void {
        $this->versionindex = max(0, min($variant, $this->get_num_variants()) - 1);
    }

    #[\Override]
    public function validate_can_regrade_with_other_version(question_definition $otherversion): ?string {
        $error = parent::validate_can_regrade_with_other_version($otherversion);
        if ($error) {
            return $error;
        }
        if ($otherversion->get_num_variants() != $this->get_num_variants()) {
            return get_string('regradeissuenumversions', 'qtype_sigfigs');
        }
        return null;
    }

    /**
     * Fills in {1} to {9} (the numbers of the problem), {keep} (rounding: how many significant figures),
     * {answer}, {unit} and {note}.
     *
     * @param string $text
     * @return string
     */
    public function fill_in(string $text): string {
        $p = $this->get_problem();
        $map = ['{answer}' => $p->format(), '{keep}' => $p->keep, '{unit}' => $this->unit,
            '{note}' => s($this->get_version()['note'])];
        foreach (array_keys($p->numbers) as $i) {
            $map['{' . ($i + 1) . '}'] = $p->shown($i);
        }
        return strtr($text, $map);
    }

    #[\Override]
    public function format_text($text, $format, $qa, $component, $filearea, $itemid, $clean = false) {
        return parent::format_text($this->fill_in((string)$text), $format, $qa, $component, $filearea, $itemid, $clean);
    }

    #[\Override]
    public function get_question_summary() {
        return $this->html_to_text($this->fill_in($this->questiontext), $this->questiontextformat);
    }

    #[\Override]
    public function get_expected_data() {
        return ['answer' => PARAM_RAW_TRIMMED];
    }

    #[\Override]
    public function get_correct_response() {
        return ['answer' => $this->get_problem()->format()];
    }

    #[\Override]
    public function is_complete_response(array $response) {
        // Something that is not a number is sent back, and is not marked: the adaptive behaviour asks only this.
        return problem::read((string)($response['answer'] ?? '')) !== null;
    }

    #[\Override]
    public function is_gradable_response(array $response) {
        return $this->is_complete_response($response);
    }

    #[\Override]
    public function get_validation_error(array $response) {
        if ($this->is_complete_response($response)) {
            return '';
        }
        $typed = trim((string)($response['answer'] ?? ''));
        return get_string($typed === '' ? 'pleaseanswer' : 'notanumber', 'qtype_sigfigs');
    }

    #[\Override]
    public function is_same_response(array $prevresponse, array $newresponse) {
        return question_utils::arrays_same_at_key_missing_is_blank($prevresponse, $newresponse, 'answer');
    }

    #[\Override]
    public function summarise_response(array $response) {
        $typed = trim((string)($response['answer'] ?? ''));
        return $typed === '' ? null : $typed;
    }

    /**
     * Grades a response.
     *
     * @param array $response
     * @return array see problem::grade()
     */
    public function grade_details(array $response): array {
        $grade = $this->get_problem()->grade((string)($response['answer'] ?? ''));
        if (!$this->partialcredit && $grade['fraction'] < 1) {
            $grade['fraction'] = 0.0;
        }
        return $grade;
    }

    #[\Override]
    public function grade_response(array $response) {
        $fraction = $this->grade_details($response)['fraction'];
        return [$fraction, question_state::graded_state_for_fraction($fraction)];
    }

    #[\Override]
    public function classify_response(array $response) {
        if (!$this->is_gradable_response($response)) {
            return [$this->id => question_classified_response::no_response()];
        }
        $grade = $this->grade_details($response);
        return [$this->id => new question_classified_response(
            $grade['code'],
            $this->summarise_response($response),
            $grade['fraction']
        )];
    }

    #[\Override]
    public function check_file_access($qa, $options, $component, $filearea, $args, $forcedownload) {
        $combined = ['correctfeedback', 'partiallycorrectfeedback', 'incorrectfeedback'];
        if ($component === 'question' && in_array($filearea, $combined, true)) {
            return $this->check_combined_feedback_file_access($qa, $options, $filearea, $args);
        }
        if ($component === 'question' && $filearea === 'hint') {
            return $this->check_hint_file_access($qa, $options, $args);
        }
        return parent::check_file_access($qa, $options, $component, $filearea, $args, $forcedownload);
    }
}
