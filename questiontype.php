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
 * Question type class for the sig figs question type.
 *
 * @package    qtype_sigfigs
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/questionlib.php');
require_once($CFG->dirroot . '/question/engine/lib.php');
require_once($CFG->dirroot . '/question/type/sigfigs/question.php');

/**
 * The sig figs question type: students type a calculated or rounded number, marked for its value and its significant figures.
 *
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_sigfigs extends question_type {
    /** @var string[] The settings stored in the options table. */
    const SETTINGS = ['problems', 'unit', 'scientific', 'partialcredit', 'showhints'];
    /** @var int[] The yes/no settings and their defaults. */
    const FLAGS = ['scientific' => 0, 'partialcredit' => 1, 'showhints' => 1];

    #[\Override]
    public function extra_question_fields() {
        return array_merge(['qtype_sigfigs_options'], self::SETTINGS, [
            'correctfeedback', 'correctfeedbackformat', 'partiallycorrectfeedback', 'partiallycorrectfeedbackformat',
            'incorrectfeedback', 'incorrectfeedbackformat', 'shownumcorrect',
        ]);
    }

    #[\Override]
    public function move_files($questionid, $oldcontextid, $newcontextid) {
        parent::move_files($questionid, $oldcontextid, $newcontextid);
        $this->move_files_in_combined_feedback($questionid, $oldcontextid, $newcontextid);
        $this->move_files_in_hints($questionid, $oldcontextid, $newcontextid);
    }

    #[\Override]
    protected function delete_files($questionid, $contextid) {
        parent::delete_files($questionid, $contextid);
        $this->delete_files_in_combined_feedback($questionid, $contextid);
        $this->delete_files_in_hints($questionid, $contextid);
    }

    #[\Override]
    public function save_defaults_for_new_questions(stdClass $fromform): void {
        parent::save_defaults_for_new_questions($fromform);
        foreach (array_keys(self::FLAGS) as $f) {
            if (isset($fromform->$f)) {
                $this->set_default_value($f, $fromform->$f);
            }
        }
    }

    #[\Override]
    public function save_question_options($question) {
        global $DB;
        $context = $question->context;
        $options = $DB->get_record('qtype_sigfigs_options', ['questionid' => $question->id]);
        if (!$options) {
            $options = (object)['questionid' => $question->id, 'problems' => '', 'correctfeedback' => '',
                'partiallycorrectfeedback' => '', 'incorrectfeedback' => ''];
            $options->id = $DB->insert_record('qtype_sigfigs_options', $options);
        }
        $options->problems = trim($question->problems);
        $options->unit = trim($question->unit ?? '');
        foreach (self::FLAGS as $f => $default) {
            $options->$f = ($question->$f ?? $default) ? 1 : 0;
        }
        $options = $this->save_combined_feedback_helper($options, $question, $context);
        $DB->update_record('qtype_sigfigs_options', $options);
        $this->save_hints($question);
    }

    #[\Override]
    protected function initialise_question_instance(question_definition $question, $questiondata) {
        parent::initialise_question_instance($question, $questiondata);
        foreach (self::SETTINGS as $f) {
            $question->$f = $questiondata->options->$f;
        }
        $this->initialise_combined_feedback($question, $questiondata);
    }

    #[\Override]
    public function get_random_guess_score($questiondata) {
        return 0;
    }

    #[\Override]
    public function get_possible_responses($questiondata) {
        $classes = [];
        foreach (qtype_sigfigs_question::CLASSES as $code => $fraction) {
            $classes[$code] = new question_possible_response(get_string("class_$code", 'qtype_sigfigs'), $fraction);
        }
        return [$questiondata->id => $classes + ['' => question_possible_response::no_response()]];
    }

    #[\Override]
    public function import_from_xml($data, $question, qformat_xml $format, $extra = null) {
        if (!isset($data['@']['type']) || $data['@']['type'] !== 'sigfigs') {
            return false;
        }
        $qo = $format->import_headers($data);
        $qo->qtype = 'sigfigs';
        $qo->problems = $format->getpath($data, ['#', 'problems', 0, '#'], '', true);
        $qo->unit = $format->getpath($data, ['#', 'unit', 0, '#'], '', true);
        foreach (self::FLAGS as $f => $default) {
            $qo->$f = (int)$format->getpath($data, ['#', $f, 0, '#'], $default);
        }
        $format->import_combined_feedback($qo, $data, false);
        $format->import_hints($qo, $data, false, false, $format->get_format($qo->questiontextformat));
        return $qo;
    }

    #[\Override]
    public function export_to_xml($question, qformat_xml $format, $extra = null) {
        $o = $question->options;
        $out = '    <problems>' . $format->xml_escape($o->problems) . "</problems>\n";
        $out .= '    <unit>' . $format->xml_escape($o->unit) . "</unit>\n";
        foreach (array_keys(self::FLAGS) as $f) {
            $out .= "    <$f>" . (0 + $o->$f) . "</$f>\n";
        }
        $out .= $format->write_combined_feedback($o, $question->id, $question->contextid);
        return $out;
    }
}
