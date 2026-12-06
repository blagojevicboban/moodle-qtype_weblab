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

namespace qtype_weblab\local;

/**
 * Unit tests for the rubric of a question.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_weblab\local\rubric
 */
final class rubric_test extends \advanced_testcase {
    /**
     * A missing or empty rubric is valid; broken ones name the problem.
     */
    public function test_error(): void {
        $this->assertNull(rubric::error(null));
        $this->assertNull(rubric::error([]));
        $this->assertNull(rubric::error([['text' => 'Grid', 'points' => 2], ['text' => 'Phone', 'points' => 0.5]]));
        $this->assertSame('error_rubric', rubric::error('x'));
        $this->assertSame('error_rubric', rubric::error(['a' => ['text' => 'Grid', 'points' => 1]]));
        $this->assertSame('error_rubric', rubric::error(array_fill(0, 13, ['text' => 'A', 'points' => 1])));
        $this->assertSame('error_rubric_text', rubric::error([['text' => ' ', 'points' => 1]]));
        $this->assertSame('error_rubric_text', rubric::error([['points' => 1]]));
        $this->assertSame('error_rubric_text', rubric::error([['text' => str_repeat('x', 201), 'points' => 1]]));
        $this->assertSame('error_rubric_points', rubric::error([['text' => 'A', 'points' => 0]]));
        $this->assertSame('error_rubric_points', rubric::error([['text' => 'A', 'points' => '2']]));
        $this->assertSame('error_rubric_points', rubric::error([['text' => 'A', 'points' => 101]]));
    }

    /**
     * Criteria come from a valid configuration only.
     */
    public function test_criteria(): void {
        $this->assertSame([], rubric::criteria([]));
        $this->assertSame([], rubric::criteria(['rubric' => [['text' => '', 'points' => 1]]]));
        $this->assertSame(
            [['text' => 'Grid', 'points' => 2.0]],
            rubric::criteria(['rubric' => [['text' => ' Grid ', 'points' => 2]]])
        );
    }

    /**
     * The mark follows the ticked points.
     */
    public function test_mark(): void {
        $criteria = rubric::criteria(['rubric' => [
            ['text' => 'A', 'points' => 2], ['text' => 'B', 'points' => 1], ['text' => 'C', 'points' => 1],
        ]]);
        $this->assertEquals(6.0, rubric::mark($criteria, [0, 2], 8.0));
        $this->assertEquals(0.0, rubric::mark($criteria, [], 8.0));
        $this->assertEquals(8.0, rubric::mark($criteria, [0, 1, 2, 2, 9], 8.0));
        $this->assertEquals(0.0, rubric::mark([], [0], 8.0));
    }
}
