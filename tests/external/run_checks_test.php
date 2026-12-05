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

namespace qtype_weblab\external;

use core_external\external_api;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/webservice/tests/helpers.php');
require_once($CFG->dirroot . '/question/engine/tests/helpers.php');
require_once($CFG->dirroot . '/question/type/weblab/tests/helper.php');

/**
 * Tests of the solution test of the editing form.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_weblab\external\run_checks
 */
final class run_checks_test extends \externallib_advanced_testcase {
    /**
     * Call the function as the form does and clean the result.
     *
     * @param array $assertions
     * @param array $files
     * @param string $observations
     * @param bool $gradebrowser
     * @return array
     */
    private function call(array $assertions, array $files, string $observations = '', bool $gradebrowser = false): array {
        $result = run_checks::execute(
            \context_system::instance()->id,
            json_encode($assertions),
            $gradebrowser,
            $files['html'] ?? '',
            $files['css'] ?? '',
            $files['js'] ?? '',
            $observations
        );
        return external_api::clean_returnvalue(run_checks::execute_returns(), $result);
    }

    /**
     * Server checks are graded at once; browser checks first return what to measure.
     */
    public function test_run(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $assertions = json_decode(\qtype_weblab_test_helper::checked_config(true), true)['assertions'];
        $files = ['html' => '<section class="grid"><article></article></section>', 'css' => '.grid { display: grid; }'];

        $first = $this->call($assertions, $files, '', true);
        $this->assertSame('', $first['error']);
        $this->assertFalse($first['measured']);
        $probes = json_decode($first['probes'], true);
        $this->assertSame(['2'], array_map('strval', array_keys($probes)));
        $this->assertSame('column-gap', $probes[2]['property']);
        $this->assertArrayNotHasKey('expected', $probes[2]);

        $second = $this->call($assertions, $files, json_encode([2 => ['value' => '16px']]), true);
        $this->assertTrue($second['measured']);
        $this->assertSame(3, $second['total']);
        $this->assertSame(2, $second['passed']);
        $this->assertSame(['failed', 'passed', 'passed'], array_column($second['checks'], 'status'));
        $this->assertSame('Found: 1', $second['checks'][0]['found']);
        $this->assertEqualsWithDelta(0.75, $second['fraction'], 1e-9);
        $this->assertFalse($second['browsernote']);
    }

    /**
     * Without browser checks the first call is the result; an invalid check is reported, not run.
     */
    public function test_server_only_and_errors(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $result = $this->call([['type' => 'dom_exists', 'selector' => 'h1']], ['html' => '<h1>Hi</h1>']);
        $this->assertTrue($result['measured']);
        $this->assertSame(1, $result['passed']);
        $this->assertEqualsWithDelta(1.0, $result['fraction'], 1e-9);

        $result = $this->call([['type' => 'dom_exists', 'selector' => 'h1'], ['type' => 'dom_count', 'selector' => 'li']], []);
        $this->assertStringContainsString('2', $result['error']);
        $this->assertSame([], $result['checks']);
    }

    /**
     * Students cannot use it.
     */
    public function test_capability(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->setUser($student);
        $this->expectException(\required_capability_exception::class);
        run_checks::execute(\context_course::instance($course->id)->id, '[]', false, '', '', '', '');
    }

    /**
     * The solution of a site comes as the map of its paths.
     */
    public function test_site(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $assertions = json_encode([['type' => 'link_resolves']]);
        $context = \context_system::instance()->id;
        $files = json_encode(['index.html' => '<a href="a.html">a</a>', 'a.html' => '']);
        $result = run_checks::execute($context, $assertions, false, '', '', '', '', $files);
        $result = external_api::clean_returnvalue(run_checks::execute_returns(), $result);
        $this->assertSame(1, $result['passed']);

        $this->expectException(\invalid_parameter_exception::class);
        run_checks::execute($context, $assertions, false, '', '', '', '', '{"../a.html":""}');
    }
}
