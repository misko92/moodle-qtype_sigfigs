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
 * Test helper for the sig figs question type.
 *
 * @package    qtype_sigfigs
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_sigfigs_test_helper extends question_test_helper {
    /** @var array name => problems */
    const EXAMPLES = [
        'density' => '9.25 / 3.7 | a stone',
        'versions' => "15.3 + 4.72
round 0.004738 to 2",
    ];

    #[\Override]
    public function get_test_questions() {
        return array_keys(self::EXAMPLES);
    }

    /**
     * Makes a question object.
     *
     * @param string $which a name from EXAMPLES
     * @return qtype_sigfigs_question
     */
    public function make(string $which): qtype_sigfigs_question {
        question_bank::load_question_definition_classes('sigfigs');
        $q = new qtype_sigfigs_question();
        test_question_maker::initialise_a_question($q);
        $q->name = "sig figs $which";
        $q->questiontext = 'Divide {1} g by {2} mL. ({note})';
        $q->generalfeedback = 'Answer: {answer}';
        $q->problems = self::EXAMPLES[$which];
        $q->unit = 'g/mL';
        test_question_maker::set_standard_combined_feedback_fields($q);
        $q->qtype = question_bank::get_qtype('sigfigs');
        return $q;
    }

    /**
     * Makes the form data for a question.
     *
     * @param string $which a name from EXAMPLES
     * @return stdClass
     */
    protected function form(string $which): stdClass {
        $form = new stdClass();
        $form->name = "sig figs $which";
        $form->questiontext = ['text' => 'Divide {1} g by {2} mL. ({note})', 'format' => FORMAT_HTML];
        $form->generalfeedback = ['text' => 'Answer: {answer}', 'format' => FORMAT_HTML];
        $form->defaultmark = 1;
        $form->penalty = 0.3333333;
        $form->status = \core_question\local\bank\question_version_status::QUESTION_STATUS_READY;
        $form->problems = self::EXAMPLES[$which];
        $form->unit = 'g/mL';
        $form->scientific = 0;
        $form->partialcredit = 1;
        $form->showhints = 1;
        test_question_maker::set_standard_combined_feedback_form_data($form);
        $form->hint = [['text' => 'Count the significant figures.', 'format' => FORMAT_HTML]];
        return $form;
    }

    /**
     * The density question.
     *
     * @return qtype_sigfigs_question
     */
    public function make_sigfigs_question_density() {
        return $this->make('density');
    }

    /**
     * The form data of the density question.
     *
     * @return stdClass
     */
    public function get_sigfigs_question_form_data_density() {
        return $this->form('density');
    }

    /**
     * The versions question.
     *
     * @return qtype_sigfigs_question
     */
    public function make_sigfigs_question_versions() {
        return $this->make('versions');
    }

    /**
     * The form data of the versions question.
     *
     * @return stdClass
     */
    public function get_sigfigs_question_form_data_versions() {
        return $this->form('versions');
    }
}
