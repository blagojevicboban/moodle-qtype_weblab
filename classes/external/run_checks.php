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
use core_external\external_function_parameters;
use core_external\external_multiple_structure;
use core_external\external_single_structure;
use core_external\external_value;
use qtype_weblab\local\feedback;
use qtype_weblab\local\site;
use qtype_weblab\local\verifier;

/**
 * Run the checks of a question that is being edited against a solution of the teacher.
 *
 * The first call (no measurements) returns what the browser has to measure; the editing form measures it and calls
 * again with the measurements.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class run_checks extends external_api {
    /**
     * Parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'contextid' => new external_value(PARAM_INT, 'Context of the question category'),
            'assertions' => new external_value(PARAM_RAW, 'The checks, JSON list'),
            'gradebrowser' => new external_value(PARAM_BOOL, 'Whether browser checks count towards the mark'),
            'html' => new external_value(PARAM_RAW, 'HTML of the solution'),
            'css' => new external_value(PARAM_RAW, 'CSS of the solution'),
            'js' => new external_value(PARAM_RAW, 'JavaScript of the solution'),
            'observations' => new external_value(PARAM_RAW, 'Browser measurements by check index, JSON', VALUE_DEFAULT, ''),
            'sitefiles' => new external_value(
                PARAM_RAW,
                'Solution of a site of several files, JSON object of paths; html, css and js are then not used',
                VALUE_DEFAULT,
                ''
            ),
        ]);
    }

    /**
     * Run the checks.
     *
     * @param int $contextid
     * @param string $assertions
     * @param bool $gradebrowser
     * @param string $html
     * @param string $css
     * @param string $js
     * @param string $observations
     * @param string $sitefiles
     * @return array
     */
    public static function execute(
        int $contextid,
        string $assertions,
        bool $gradebrowser,
        string $html,
        string $css,
        string $js,
        string $observations = '',
        string $sitefiles = ''
    ): array {
        $params = self::validate_parameters(self::execute_parameters(), compact(
            'contextid',
            'assertions',
            'gradebrowser',
            'html',
            'css',
            'js',
            'observations',
            'sitefiles'
        ));
        $context = \context::instance_by_id($params['contextid']);
        self::validate_context($context);
        if (!has_any_capability(['moodle/question:add', 'moodle/question:editall', 'moodle/question:editmine'], $context)) {
            throw new \required_capability_exception($context, 'moodle/question:add', 'nopermissions', '');
        }

        global $CFG;
        require_once($CFG->dirroot . '/question/type/weblab/question.php');
        $list = json_decode($params['assertions'], true);
        if (!is_array($list)) {
            throw new \invalid_parameter_exception(get_string('error_assertions', 'qtype_weblab'));
        }
        $list = array_values($list);
        foreach ($list as $i => $assertion) {
            $problem = verifier::definition_error($assertion);
            if ($problem !== null) {
                return ['error' => get_string('error_check', 'qtype_weblab', [
                    'number' => $i + 1,
                    'problem' => get_string($problem, 'qtype_weblab'),
                ]), 'probes' => '{}', 'measured' => false, 'passed' => 0, 'total' => 0,
                    'browsernote' => false, 'checks' => []];
            }
        }
        $files = [];
        foreach (\qtype_weblab_question::FILES as $name) {
            if (strlen($params[$name]) > \qtype_weblab_question::MAX_FILE_BYTES) {
                throw new \invalid_parameter_exception(get_string('error_file', 'qtype_weblab', $name));
            }
            $files[$name] = $params[$name];
        }
        if ($params['sitefiles'] !== '') {
            $files = site::decode($params['sitefiles']);
            if ($files === null) {
                throw new \invalid_parameter_exception(get_string('error_solution_site', 'qtype_weblab'));
            }
        }
        $probes = verifier::probes($list);
        $measured = $params['observations'] !== '';
        $observations = $measured ? \qtype_weblab_question::get_observations(['observations' => $params['observations']]) : [];
        $evaluation = (new verifier($files))->run($list, $observations, $params['gradebrowser']);
        $context = feedback::context($list, $evaluation, $params['gradebrowser']) ?? [
            'checks' => [], 'passed' => 0, 'total' => 0, 'browsernote' => false,
        ];
        $result = [
            'error' => '',
            'probes' => json_encode((object) $probes),
            'measured' => $measured || !$probes,
            'passed' => $context['passed'],
            'total' => $context['total'],
            'browsernote' => $context['browsernote'],
            'checks' => $context['checks'],
        ];
        if ($evaluation['fraction'] !== null) {
            $result['fraction'] = $evaluation['fraction'];
        }
        return $result;
    }

    /**
     * Result.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'error' => new external_value(PARAM_TEXT, 'Problem with a check, empty when the checks are valid'),
            'probes' => new external_value(PARAM_RAW, 'What the browser has to measure, JSON object by check index'),
            'measured' => new external_value(PARAM_BOOL, 'Whether the result includes the browser measurements'),
            'fraction' => new external_value(PARAM_FLOAT, 'Mark from 0 to 1, null when nothing counts', VALUE_OPTIONAL),
            'passed' => new external_value(PARAM_INT, 'Number of passed checks'),
            'total' => new external_value(PARAM_INT, 'Number of checks'),
            'browsernote' => new external_value(PARAM_BOOL, 'Whether to say that browser checks do not count'),
            'checks' => new external_multiple_structure(new external_single_structure([
                'description' => new external_value(PARAM_RAW, 'What the check looks for'),
                'status' => new external_value(PARAM_ALPHA, 'passed, failed or notmeasured'),
                'passed' => new external_value(PARAM_BOOL, 'Passed'),
                'failed' => new external_value(PARAM_BOOL, 'Not passed'),
                'notmeasured' => new external_value(PARAM_BOOL, 'Not measured'),
                'statuslabel' => new external_value(PARAM_TEXT, 'Status for screen readers'),
                'browser' => new external_value(PARAM_BOOL, 'Measured in the browser'),
                'counted' => new external_value(PARAM_BOOL, 'Counts towards the mark'),
                // Raw text: a value may name HTML tags. The template escapes it.
                'found' => new external_value(PARAM_RAW, 'Value found, for failed checks'),
            ])),
        ]);
    }
}
