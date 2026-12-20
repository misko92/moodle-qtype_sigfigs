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
 * Editing form for the sig figs question type.
 *
 * @package    qtype_sigfigs
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use qtype_sigfigs\local\problem;
use qtype_sigfigs\local\problem_exception;

/**
 * Editing form: the problems, the unit and the marking settings.
 *
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_sigfigs_edit_form extends question_edit_form {
    #[\Override]
    protected function definition_inner($mform) {
        $mform->addElement('header', 'keyhdr', get_string('keyheader', 'qtype_sigfigs'));
        $mform->setExpanded('keyhdr');
        $mform->addElement(
            'textarea',
            'problems',
            get_string('problems', 'qtype_sigfigs'),
            ['rows' => 8, 'cols' => 50, 'class' => 'qtype_sigfigs_key', 'spellcheck' => 'false']
        );
        $mform->setType('problems', PARAM_RAW_TRIMMED);
        $mform->addRule('problems', null, 'required', null, 'client');
        $mform->addHelpButton('problems', 'problems', 'qtype_sigfigs');
        $mform->addElement('text', 'unit', get_string('unit', 'qtype_sigfigs'), ['size' => 20]);
        $mform->setType('unit', PARAM_RAW_TRIMMED);
        $mform->addHelpButton('unit', 'unit', 'qtype_sigfigs');
        foreach (qtype_sigfigs::FLAGS as $name => $default) {
            $mform->addElement('selectyesno', $name, get_string($name, 'qtype_sigfigs'));
            $mform->setDefault($name, $this->get_default_value($name, $default));
            $mform->addHelpButton($name, $name, 'qtype_sigfigs');
        }
        $this->add_combined_feedback_fields(false);
        $this->add_interactive_settings();
    }

    #[\Override]
    protected function data_preprocessing($question) {
        $question = parent::data_preprocessing($question);
        if (isset($question->options)) {
            foreach (qtype_sigfigs::SETTINGS as $f) {
                $question->$f = $question->options->$f;
            }
        }
        $question = $this->data_preprocessing_combined_feedback($question, false);
        return $this->data_preprocessing_hints($question);
    }

    #[\Override]
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);
        $versions = qtype_sigfigs_question::split_versions($data['problems'] ?? '');
        $bad = $versions ? [] : [get_string('required')];
        foreach ($versions as $i => $v) {
            try {
                new problem($v['key'], !empty($data['scientific']));
            } catch (problem_exception $e) {
                $bad[] = get_string('key_line', 'qtype_sigfigs', ['line' => $i + 1,
                    'problem' => get_string('key_' . $e->errorcode, 'qtype_sigfigs', s($e->detail))]);
            }
        }
        if ($bad) {
            $errors['problems'] = implode('<br>', $bad);
        }
        return $errors;
    }

    #[\Override]
    public function qtype() {
        return 'sigfigs';
    }
}
