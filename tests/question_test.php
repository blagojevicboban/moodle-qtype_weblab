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
     * A question without checks is graded by the teacher.
     */
    public function test_manual_behaviour(): void {
        $q = test_question_maker::make_question('weblab', 'grid');
        $quba = question_engine::make_questions_usage_by_activity('qtype_weblab', \context_system::instance());
        $quba->set_preferred_behaviour('deferredfeedback');
        $slot = $quba->add_question($q);
        $quba->start_question($slot);
        $this->assertSame('manualgraded', $quba->get_question_attempt($slot)->get_behaviour_name());
    }

    /**
     * Start an attempt at the checked question.
     *
     * @param bool $gradebrowser
     * @param string $behaviour
     * @return array [question_usage_by_activity, slot]
     */
    private function start_checked(bool $gradebrowser = false, string $behaviour = 'deferredfeedback'): array {
        $q = test_question_maker::make_question('weblab', 'checked');
        $q->config = \qtype_weblab_test_helper::checked_config($gradebrowser);
        $quba = question_engine::make_questions_usage_by_activity('qtype_weblab', \context_system::instance());
        $quba->set_preferred_behaviour($behaviour);
        $slot = $quba->add_question($q, 1.0);
        $quba->start_question($slot);
        return [$quba, $slot];
    }

    /**
     * The browser never gets the checks: no expected values, only what to measure.
     */
    public function test_client_config_hides_checks(): void {
        $q = test_question_maker::make_question('weblab', 'checked');
        $client = json_encode($q->get_client_config());
        $this->assertStringNotContainsString('assertions', $client);
        $this->assertStringNotContainsString('gradebrowser', $client);
        $probes = $q->get_probes();
        $this->assertSame([2], array_keys($probes));
        $this->assertStringNotContainsString('16px', json_encode($probes));
        $this->assertTrue($q->has_graded_checks());
    }

    /**
     * Server checks grade the response automatically; the browser check is informative by default.
     */
    public function test_automatic_grading(): void {
        [$quba, $slot] = $this->start_checked();
        $this->assertSame('deferredfeedback', $quba->get_question_attempt($slot)->get_behaviour_name());
        $html = '<section class="grid"><article></article><article></article><article></article></section>';
        $quba->process_action($slot, ['html' => $html, 'css' => '.grid { display: grid; }', 'js' => '',
            'observations' => json_encode([2 => ['value' => '8px']])]);
        $quba->finish_all_questions();
        $this->assertEqualsWithDelta(1.0, $quba->get_question_fraction($slot), 1e-9);

        [$quba, $slot] = $this->start_checked();
        $quba->process_action($slot, ['html' => $html, 'css' => '.grid { display: flex; }', 'js' => '']);
        $quba->finish_all_questions();
        $this->assertEqualsWithDelta(1 / 3, $quba->get_question_fraction($slot), 1e-9);
    }

    /**
     * With gradebrowser the browser measurement counts, compared with the expected value on the server.
     */
    public function test_browser_grading(): void {
        $html = '<section class="grid"><article></article><article></article><article></article></section>';
        foreach (['16px' => 1.0, '8px' => 0.75] as $gap => $fraction) {
            [$quba, $slot] = $this->start_checked(true);
            $quba->process_action($slot, ['html' => $html, 'css' => '.grid { display: grid; }', 'js' => '',
                'observations' => json_encode([2 => ['value' => $gap]])]);
            $quba->finish_all_questions();
            $this->assertEqualsWithDelta($fraction, $quba->get_question_fraction($slot), 1e-9, $gap);
        }
        $q = test_question_maker::make_question('weblab', 'checked');
        $this->assertSame([], $q::get_observations(['observations' => 'not json']));
        $this->assertSame([], $q::get_observations(['observations' => str_repeat('x', 70000)]));
    }

    /**
     * The review lists every check with its result; the teacher message replaces the generated description.
     */
    public function test_feedback(): void {
        $this->resetAfterTest();
        [$quba, $slot] = $this->start_checked(false, 'interactive');
        $quba->process_action($slot, ['html' => '<section class="grid"><article></article></section>',
            'css' => '.grid { display: block; }', 'js' => '', '-submit' => 1]);
        $options = new \question_display_options();
        $html = $quba->render_question($slot, $options);
        $this->assertStringContainsString('Checks passed: 0 of 3', $html);
        $this->assertStringContainsString('Number of .grid &gt; article elements: 3.', $html);
        $this->assertStringContainsString('Found: 1', $html);
        $this->assertStringContainsString('Use display: grid on .grid.', $html);
        $this->assertStringContainsString('data-status="notmeasured"', $html);
        $this->assertStringContainsString('do not count towards the mark', $html);
    }

    /**
     * Generated descriptions of every check type.
     */
    public function test_descriptions(): void {
        $d = fn(array $a) => \qtype_weblab_renderer::describe($a);
        $this->assertSame('The page contains nav a.', $d(['type' => 'dom_exists', 'selector' => 'nav a']));
        $this->assertSame('Number of li elements: at least 2.', $d(['type' => 'dom_count', 'selector' => 'li', 'min' => 2]));
        $this->assertSame('Number of li elements: 1 to 3.', $d(['type' => 'dom_count', 'selector' => 'li', 'min' => 1,
            'max' => 3]));
        $this->assertSame('The text of h1 contains "Shop".', $d(['type' => 'dom_text', 'selector' => 'h1', 'expected' => 'Shop',
            'match' => 'contains']));
        $this->assertSame('Every img element has the attribute alt.', $d(['type' => 'dom_attr', 'selector' => 'img',
            'attribute' => 'alt']));
        $this->assertSame('Accessibility: every image has alt text.', $d(['type' => 'a11y_check', 'rule' => 'img_alt']));
        $this->assertSame('The CSS has the rule @media (min-width: 768px) { .grid { display: grid } }.', $d([
            'type' => 'css_rule_exists', 'atrule' => '@media (min-width: 768px)', 'selector' => '.grid',
            'property' => 'display', 'value' => 'grid']));
        $this->assertSame('The CSS has the rule ... { ...: var(-- }.', $d(['type' => 'css_rule_exists', 'value' => 'var(--']));
        $this->assertSame('At the Mobile (375 px) width, gap of .grid is 16px.', $d(['type' => 'css_computed',
            'selector' => '.grid', 'property' => 'gap', 'expected' => '16px', 'viewport' => 'mobile']));
        $this->assertSame('formatPrice(1200, "RSD") returns "1.200 RSD".', $d(['type' => 'js_function',
            'name' => 'formatPrice', 'args' => [1200, 'RSD'], 'expected' => '1.200 RSD']));
        $this->assertSame('After the actions the page has 1 li elements.', $d(['type' => 'js_interaction',
            'actions' => [], 'check' => ['selector' => 'li', 'count' => 1]]));
    }

    /**
     * A site is one variable of the response, the map of its paths as JSON.
     */
    public function test_site_responses(): void {
        $q = test_question_maker::make_question('weblab', 'site');
        $this->assertSame(['index.html', 'about.html', 'style.css'], array_keys($q->get_start_files()));
        $this->assertSame(['sitefiles', 'observations'], array_keys($q->get_expected_data()));
        $one = ['sitefiles' => json_encode(['index.html' => 'abc', 'b.css' => 'de'])];
        $this->assertTrue($q->is_complete_response($one));
        $this->assertFalse($q->is_complete_response([]));
        $this->assertFalse($q->is_complete_response(['sitefiles' => '{"index.html":" "}']));
        $this->assertFalse($q->is_complete_response(['sitefiles' => '{"index.html":"a","../b.html":"b"}']));
        $this->assertTrue($q->is_same_response($one, $one + ['observations' => '{}']));
        $this->assertFalse($q->is_same_response($one, ['sitefiles' => '{"index.html":"abc"}']));
        $this->assertSame('Site of 2 files, 5 characters.', $q->summarise_response($one));
    }

    /**
     * A site is graded by the checks of its pages, and the review lists them.
     */
    public function test_site_grading(): void {
        $this->resetAfterTest();
        $q = test_question_maker::make_question('weblab', 'site');
        $quba = question_engine::make_questions_usage_by_activity('qtype_weblab', \context_system::instance());
        $quba->set_preferred_behaviour('interactive');
        $slot = $quba->add_question($q, 1.0);
        $quba->start_question($slot);
        $rendered = $quba->render_question($slot, new \question_display_options());
        $this->assertStringContainsString('_sitefiles', $rendered);
        $this->assertStringNotContainsString('_html"', $rendered);
        $quba->process_action($slot, ['sitefiles' => json_encode([
            'index.html' => '<a href="about.html">About</a>',
            'about.html' => '<h1>About</h1>',
        ]), '-submit' => 1]);
        $rendered = $quba->render_question($slot, new \question_display_options());
        $this->assertStringContainsString('Checks passed: 1 of 2', $rendered);
        $this->assertStringContainsString('about.html: The page contains nav.', $rendered);
        $quba->finish_all_questions();
        $this->assertEqualsWithDelta(0.5, $quba->get_question_fraction($slot), 1e-9);
    }

    /**
     * The editing form accepts a valid site and names what is wrong with another.
     */
    public function test_form_site(): void {
        global $CFG;
        require_once($CFG->dirroot . '/question/type/edit_question_form.php');
        require_once($CFG->dirroot . '/question/type/weblab/edit_weblab_form.php');
        $method = new \ReflectionMethod(\qtype_weblab_edit_form::class, 'site_error');
        $method->setAccessible(true);
        $config = json_decode(\qtype_weblab_test_helper::site_config(), true);
        $this->assertNull($method->invoke(null, $config));
        $this->assertNotNull($method->invoke(null, ['files' => ['about.html' => '']] + $config));
        $this->assertNotNull($method->invoke(null, ['linkmode' => 'always'] + $config));
        $this->assertNotNull($method->invoke(null, ['solution' => ['x.png' => '']] + $config));
    }

    /**
     * The configuration with its checks survives a course backup and restore.
     */
    public function test_backup_restore(): void {
        global $CFG, $DB, $USER;
        require_once($CFG->dirroot . '/backup/util/includes/backup_includes.php');
        require_once($CFG->dirroot . '/backup/util/includes/restore_includes.php');
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $generator = $this->getDataGenerator()->get_plugin_generator('core_question');
        $category = $generator->create_question_category(['contextid' => \context_course::instance($course->id)->id]);
        $question = $generator->create_question('weblab', 'checked', ['category' => $category->id]);
        $config = $DB->get_field('qtype_weblab_options', 'config', ['questionid' => $question->id]);
        $this->assertStringContainsString('css_rule_exists', $config);

        $bc = new \backup_controller(
            \backup::TYPE_1COURSE,
            $course->id,
            \backup::FORMAT_MOODLE,
            \backup::INTERACTIVE_NO,
            \backup::MODE_IMPORT,
            $USER->id
        );
        $backupid = $bc->get_backupid();
        $bc->execute_plan();
        $bc->destroy();
        $newcourseid = \restore_dbops::create_new_course('Restored', 'R1', $course->category);
        $rc = new \restore_controller(
            $backupid,
            $newcourseid,
            \backup::INTERACTIVE_NO,
            \backup::MODE_IMPORT,
            $USER->id,
            \backup::TARGET_NEW_COURSE
        );
        $rc->execute_precheck();
        $rc->execute_plan();
        $rc->destroy();

        $restored = $DB->get_records_sql("SELECT o.config
                                            FROM {qtype_weblab_options} o
                                            JOIN {question} q ON q.id = o.questionid
                                           WHERE q.name = ? AND q.id <> ?", ['WebLab checked grid', $question->id]);
        $this->assertCount(1, $restored);
        $this->assertSame($config, reset($restored)->config);
    }

    /**
     * The rubric is shown to the student and as tick boxes to the teacher who grades by hand.
     */
    public function test_rubric_rendering(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $q = test_question_maker::make_question('weblab', 'grid');
        $config = json_decode($q->config, true);
        $config['rubric'] = [['text' => 'Uses a grid', 'points' => 2], ['text' => 'Works on a phone', 'points' => 1]];
        $q->config = json_encode($config);
        $this->assertCount(2, $q->get_rubric());
        $quba = question_engine::make_questions_usage_by_activity('qtype_weblab', \context_system::instance());
        $quba->set_preferred_behaviour('deferredfeedback');
        $slot = $quba->add_question($q, 6);
        $quba->start_question($slot);
        $options = new \question_display_options();
        $html = $quba->render_question($slot, $options);
        $this->assertStringContainsString('Uses a grid', $html);
        $this->assertStringNotContainsString('data-criterion', $html);
        $quba->finish_all_questions();
        $options->manualcomment = \question_display_options::EDITABLE;
        $html = $quba->render_question($slot, $options);
        $this->assertSame(2, substr_count($html, 'data-criterion'));
        $this->assertStringContainsString('data-points="2"', $html);
    }
}
