<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace qtype_weblab;

use question_engine;
use test_question_maker;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/question/engine/tests/helpers.php');

/**
 * Unit tests for the WebLab question definition.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_weblab_question
 */
final class question_test extends \advanced_testcase {
    /**
     * The starting files come from the configuration.
     */
    public function test_start_files(): void {
        $q = test_question_maker::make_question('weblab', 'grid');
        $files = $q->get_start_files();
        $this->assertStringContainsString('class="grid"', $files['html']);
        $this->assertSame('', $files['js']);
    }

    /**
     * Complete, same and summary of responses.
     */
    public function test_responses(): void {
        $q = test_question_maker::make_question('weblab', 'grid');
        $this->assertFalse($q->is_complete_response(['html' => '', 'css' => ' ', 'js' => '']));
        $this->assertTrue($q->is_complete_response(['html' => '', 'css' => '.grid {}', 'js' => '']));
        $this->assertFalse($q->is_complete_response(['html' => str_repeat('x', 262145), 'css' => '', 'js' => '']));
        $this->assertTrue($q->is_same_response(['html' => 'a', 'css' => 'b'], ['html' => 'a', 'css' => 'b', 'js' => '']));
        $this->assertFalse($q->is_same_response(['html' => 'a'], ['html' => 'b']));
        $summary = $q->summarise_response(['html' => 'abc', 'css' => 'de', 'js' => '']);
        $this->assertStringContainsString('3', $summary);
        $this->assertNotEmpty($q->get_validation_error(['html' => '', 'css' => '', 'js' => '']));
    }

    /**
     * Phase 0 questions are graded by the teacher.
     */
    public function test_manual_behaviour(): void {
        $q = test_question_maker::make_question('weblab', 'grid');
        $quba = question_engine::make_questions_usage_by_activity('qtype_weblab', \context_system::instance());
        $quba->set_preferred_behaviour('deferredfeedback');
        $slot = $quba->add_question($q);
        $quba->start_question($slot);
        $this->assertSame('manualgraded', $quba->get_question_attempt($slot)->get_behaviour_name());
    }
}
