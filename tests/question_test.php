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

namespace qtype_sigfigs;

use question_attempt_step;
use question_bank;
use question_state;
use test_question_maker;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/question/engine/tests/helpers.php');
require_once($CFG->dirroot . '/question/format/xml/format.php');

/**
 * Tests for the sig figs question: grading, versions, rendering, saving, XML export and import.
 *
 * @package    qtype_sigfigs
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\qtype_sigfigs_question::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\qtype_sigfigs::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\qtype_sigfigs_renderer::class)]
final class question_test extends \advanced_testcase {
    public function test_grading(): void {
        $q = test_question_maker::make_question('sigfigs', 'density');
        $q->start_attempt(new question_attempt_step(), 1);
        $this->assertEquals(['answer' => '2.5'], $q->get_correct_response());
        $this->assertEquals([1.0, question_state::$gradedright], $q->grade_response(['answer' => '2.5']));
        $this->assertEquals([0.5, question_state::$gradedpartial], $q->grade_response(['answer' => '2.50']));
        $this->assertEquals('toomany', $q->classify_response(['answer' => '2.50'])[$q->id]->responseclassid);
        $this->assertEquals([0.0, question_state::$gradedwrong], $q->grade_response(['answer' => '2.8']));
        $q->partialcredit = 0;
        $this->assertEquals([0.0, question_state::$gradedwrong], $q->grade_response(['answer' => '2.50']));
        $this->assertFalse($q->is_complete_response(['answer' => ' ']));
        $this->assertFalse($q->is_complete_response(['answer' => 'two']));
        $this->assertFalse($q->is_gradable_response(['answer' => 'two']));
        $this->assertStringContainsString('Type a number', $q->get_validation_error(['answer' => 'two']));
        $this->assertStringContainsString('Please type', $q->get_validation_error(['answer' => '']));
        $this->assertSame('two', $q->summarise_response(['answer' => 'two']));
        $this->assertNull($q->summarise_response(['answer' => ' ']));
        $this->assertEquals('2.50', $q->summarise_response(['answer' => ' 2.50 ']));
    }

    public function test_every_class_has_its_strings(): void {
        foreach (array_keys(\qtype_sigfigs_question::CLASSES) as $code) {
            $this->assertTrue(get_string_manager()->string_exists("class_$code", 'qtype_sigfigs'), $code);
            $message = in_array($code, ['right', 'toomany', 'toofew']) ? ["msg_{$code}_sf", "msg_{$code}_place"] : ["msg_$code"];
            foreach ($message as $m) {
                $this->assertTrue(get_string_manager()->string_exists($m, 'qtype_sigfigs'), $m);
            }
        }
    }

    /**
     * Renders a question before, during and after an attempt.
     *
     * @param string $which the example
     * @param string $answer the answer typed
     * @param int $variant
     * @return string[] the three pages
     */
    protected function render(string $which, string $answer, int $variant = 1): array {
        $this->resetAfterTest();
        $this->setAdminUser();
        $quba = \question_engine::make_questions_usage_by_activity('core_question_preview', \context_system::instance());
        $quba->set_preferred_behaviour('adaptivenopenalty');
        $slot = $quba->add_question(test_question_maker::make_question('sigfigs', $which));
        $quba->start_question($slot, $variant);
        $out = [$quba->render_question($slot, new \question_display_options())];
        $quba->process_action($slot, ['answer' => $answer, '-submit' => 1]);
        $out[] = $quba->render_question($slot, new \question_display_options());
        $quba->finish_all_questions();
        $options = new \question_display_options();
        $options->readonly = true;
        $out[] = $quba->render_question($slot, $options);
        return $out;
    }

    public function test_rendering(): void {
        [$start, $checked, $finished] = $this->render('density', '2.50');
        $this->assertStringContainsString('Divide 9.25 g by 3.7 mL. (a stone)', $start);
        $this->assertStringContainsString('How sig figs work', $start);
        $this->assertStringContainsString('g/mL', $start);
        $this->assertStringContainsString(
            '2.50 has 3 significant figures, and the answer should have 2 significant figures',
            $checked
        );
        $this->assertStringContainsString('Here that is 3.7, with 2 significant figures, so the answer is 2.5.', $checked);
        $this->assertStringContainsString('readonly', $finished);
        [, $checked] = $this->render('versions', '20', 1);
        $this->assertStringContainsString('20 stops at the tens place, and the answer should go to the tenths place', $checked);
    }

    public function test_something_that_is_not_a_number_is_sent_back(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $quba = \question_engine::make_questions_usage_by_activity('core_question_preview', \context_system::instance());
        $quba->set_preferred_behaviour('adaptive');
        $slot = $quba->add_question(test_question_maker::make_question('sigfigs'));
        $quba->start_question($slot, 1);
        foreach (['two', '12..3', '2.5.0'] as $typed) {
            $quba->process_action($slot, ['answer' => $typed, '-submit' => 1]);
            $this->assertSame(\question_state::$invalid, $quba->get_question_state($slot), $typed);
            $this->assertStringContainsString('Type a number', $quba->render_question($slot, new \question_display_options()));
        }
        // No try was used, so there is no penalty.
        $quba->process_action($slot, $quba->get_correct_response($slot) + ['-submit' => 1]);
        $this->assertEqualsWithDelta(1.0, $quba->get_question_fraction($slot), 1e-6);
    }

    public function test_versions(): void {
        $q = test_question_maker::make_question('sigfigs', 'versions');
        $this->assertEquals(2, $q->get_num_variants());
        $step = new question_attempt_step();
        $q->start_attempt($step, 2);
        $this->assertEquals(['answer' => '0.0047'], $q->get_correct_response());
        $again = test_question_maker::make_question('sigfigs', 'versions');
        $again->apply_attempt_state($step);
        $this->assertEquals(1.0, $again->grade_response(['answer' => '4.7E-3'])[0]);
        $other = test_question_maker::make_question('sigfigs', 'density');
        $this->assertNotNull($q->validate_can_regrade_with_other_version($other));
    }

    public function test_save_and_xml_round_trip(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $generator = $this->getDataGenerator()->get_plugin_generator('core_question');
        $category = $generator->create_question_category([]);
        $saved = $generator->create_question('sigfigs', 'density', ['category' => $category->id, 'partialcredit' => 0,
            'scientific' => 1]);
        $q = question_bank::load_question($saved->id);
        $this->assertEquals(['g/mL', 1, 0, 1], [$q->unit, $q->scientific, $q->partialcredit, $q->showhints]);
        $this->assertEquals(1.0, $q->grade_response($q->get_correct_response())[0]);

        $format = new \qformat_xml();
        $xml = $format->writequestion(question_bank::load_question_data($saved->id));
        $parsed = (new \core\xml_parser())->parse($xml);
        $imported = $format->try_importing_using_qtypes($parsed['question'], null, null, 'sigfigs');
        $this->assertEquals('sigfigs', $imported->qtype);
        foreach (\qtype_sigfigs::SETTINGS as $field) {
            $this->assertEquals($q->$field, $imported->$field, $field);
        }
        $this->assertCount(1, $imported->hint);
    }
}
