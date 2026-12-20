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
 * Renderer for the sig figs question type.
 *
 * @package    qtype_sigfigs
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use qtype_sigfigs\local\problem;

/**
 * Shows the answer box with its unit, the how-to help, and the feedback.
 *
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_sigfigs_renderer extends qtype_with_combined_feedback_renderer {
    #[\Override]
    public function formulation_and_controls(question_attempt $qa, question_display_options $options) {
        /** @var qtype_sigfigs_question $question */
        $question = $qa->get_question();
        $problem = $question->get_problem();
        $answer = (string)$qa->get_last_qt_var('answer', '');
        $out = html_writer::div($question->format_questiontext($qa), 'qtext');
        if ($question->showhints && !$options->readonly) {
            $out .= $this->howto($question, $problem, $qa);
        }
        $name = $qa->get_qt_field_name('answer');
        $attributes = ['type' => 'text', 'name' => $name, 'id' => $name, 'value' => $answer, 'size' => 14,
            'class' => 'form-control d-inline-block w-auto qtype_sigfigs_answer', 'autocomplete' => 'off',
            'autocapitalize' => 'off', 'autocorrect' => 'off', 'spellcheck' => 'false'];
        $feedbackimg = '';
        if ($options->readonly) {
            $attributes['readonly'] = 'readonly';
        }
        if ($options->correctness && $question->is_gradable_response(['answer' => $answer])) {
            $fraction = $question->grade_details(['answer' => $answer])['fraction'];
            $attributes['class'] .= ' ' . $this->feedback_class($fraction);
            $feedbackimg = $this->feedback_image($fraction);
        }
        $unit = trim((string)$question->unit) === '' ? ''
            : html_writer::span(
                $question->format_text($question->unit, FORMAT_HTML, $qa, 'question', 'questiontext', $question->id),
                'qtype_sigfigs_unit'
            );
        $out .= html_writer::div(
            html_writer::label($this->str('answer'), $name, false, ['class' => 'me-2'])
            . html_writer::empty_tag('input', $attributes) . ' ' . $unit . ' ' . $feedbackimg,
            'ablock qtype_sigfigs_box d-flex align-items-center flex-wrap gap-1'
        );
        if ($qa->get_state() == question_state::$invalid) {
            $out .= html_writer::div($question->get_validation_error(['answer' => $answer]), 'validationerror');
        }
        return $out;
    }

    /**
     * The fold-out help for practice questions.
     *
     * @param qtype_sigfigs_question $question
     * @param problem $problem
     * @param question_attempt $qa
     * @return string
     */
    protected function howto(qtype_sigfigs_question $question, problem $problem, question_attempt $qa): string {
        $items = array_map(fn($i) => $this->str("howto_{$problem->kind}_$i"), [1, 2, 3]);
        $items[] = $this->str('howto_zeros');
        $items[] = $this->str($question->scientific ? 'howto_typing_sci' : 'howto_typing');
        $list = $question->format_text(html_writer::alist($items), FORMAT_HTML, $qa, 'question', 'questiontext', $question->id);
        $summary = html_writer::tag('summary', $this->str('howto'));
        return html_writer::tag('details', $summary . $list, ['class' => 'qtype_sigfigs_howto']);
    }

    /**
     * A language string of this plugin.
     *
     * @param string $name
     * @param mixed $a
     * @return string
     */
    protected function str(string $name, $a = null): string {
        return get_string($name, 'qtype_sigfigs', $a);
    }

    /**
     * "1 significant figure" or "3 significant figures".
     *
     * @param int $n
     * @return string
     */
    protected function count(int $n): string {
        return $n === 1 ? $this->str('count_one') : $this->str('count_many', $n);
    }

    /**
     * "tenths place" or "10^-6 place".
     *
     * @param int $place
     * @return string
     */
    protected function place(int $place): string {
        return $this->str('place_' . problem::place_name($place), $place);
    }

    #[\Override]
    public function specific_feedback(question_attempt $qa) {
        /** @var qtype_sigfigs_question $question */
        $question = $qa->get_question();
        $response = $qa->get_last_qt_data();
        $out = '';
        if ($question->is_gradable_response($response)) {
            $p = $question->get_problem();
            $grade = $question->grade_details($response);
            $typed = $grade['typed'];
            $add = $p->kind === problem::ADD;
            $a = (object)['typed' => s(trim($response['answer'])), 'n' => $this->count($typed['sigfigs']),
                'k' => $this->count($p->sigfigs), 'place' => $this->place($p->place),
                'theirplace' => $this->place($typed['place']), 'answer' => $p->format(),
                'weakest' => $p->shown($p->weakest), 'number' => $p->shown(0)];
            $code = $grade['code'];
            if (in_array($code, ['right', 'toomany', 'toofew'], true)) {
                $code .= $add ? '_place' : '_sf';
            }
            $html = html_writer::div($this->str("msg_$code", $a), 'qtype_sigfigs_message');
            if ($question->showhints) {
                $html .= html_writer::div($this->str("rule_{$p->kind}", $a), 'qtype_sigfigs_rule');
            }
            $out = $question->format_text($html, FORMAT_HTML, $qa, 'question', 'generalfeedback', $question->id);
        }
        return $out . $this->combined_feedback($qa);
    }

    #[\Override]
    public function correct_response(question_attempt $qa) {
        /** @var qtype_sigfigs_question $question */
        $question = $qa->get_question();
        $text = $this->str('correctansweris', trim($question->get_problem()->format() . ' ' . $question->unit));
        return $question->format_text($text, FORMAT_HTML, $qa, 'question', 'generalfeedback', $question->id);
    }
}
