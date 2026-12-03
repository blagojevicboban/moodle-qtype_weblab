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

/**
 * WebLab question renderer class.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Renders the WebLab editors and the sandboxed preview in a quiz attempt and in the review, and the results of the
 * checks as feedback.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_weblab_renderer extends qtype_renderer {
    /**
     * The question text, hidden inputs that hold the files and the measurements, and the WebLab widget.
     *
     * @param question_attempt $qa
     * @param question_display_options $options
     * @return string
     */
    public function formulation_and_controls(question_attempt $qa, question_display_options $options): string {
        $question = $qa->get_question();
        $start = $question->get_start_files();
        $containerid = 'qtype-weblab-' . $qa->get_outer_question_div_unique_id();
        $output = html_writer::tag('div', $question->format_questiontext($qa), ['class' => 'qtext']);
        $inputs = [];
        foreach (array_merge(qtype_weblab_question::FILES, ['observations']) as $name) {
            $current = $qa->get_last_qt_var($name);
            $inputs[$name] = $containerid . '-' . $name;
            $output .= html_writer::empty_tag('input', [
                'type' => 'hidden',
                'name' => $qa->get_qt_field_name($name),
                'id' => $inputs[$name],
                'value' => $current ?? ($start[$name] ?? ''),
            ]);
        }
        $output .= html_writer::tag('div', '', ['id' => $containerid, 'class' => 'qtype-weblab-mount']);
        $this->page->requires->js_call_amd('qtype_weblab/attempt', 'init', [[
            'containerId' => $containerid,
            'inputIds' => $inputs,
            'config' => $question->get_client_config(),
            'probes' => (object) $question->get_probes(),
            'readOnly' => !empty($options->readonly),
            'allowedLibs' => \filter_weblab\text_filter::allowed_libs(),
        ]]);
        if ($qa->get_state() == question_state::$invalid) {
            $output .= html_writer::div(
                $question->get_validation_error($qa->get_last_qt_data()),
                'validationerror'
            );
        }
        return $output;
    }

    /**
     * The result of every check of the last graded response.
     *
     * @param question_attempt $qa
     * @return string
     */
    public function specific_feedback(question_attempt $qa): string {
        $question = $qa->get_question();
        if (!$question->get_assertions()) {
            return '';
        }
        $step = $qa->get_last_step_with_qt_var('html');
        if (!$step->has_qt_var('html') && !$step->has_qt_var('css')) {
            return '';
        }
        $response = $step->get_qt_data();
        $evaluation = $question->evaluate($response);
        $assertions = $question->get_assertions();
        $checks = [];
        foreach ($evaluation['results'] as $result) {
            $checks[] = $this->check_context($assertions[$result['index']], $result);
        }
        if (!$checks) {
            return '';
        }
        $hasbrowser = (bool) array_filter($evaluation['results'], fn($r) => $r['source'] === 'browser');
        return $this->render_from_template('qtype_weblab/feedback', [
            'checks' => $checks,
            'passed' => count(array_filter($evaluation['results'], fn($r) => $r['passed'] === true)),
            'total' => count($checks),
            'browsernote' => $hasbrowser && !$question->grades_browser_checks(),
        ]);
    }

    /**
     * Template context of one check result.
     *
     * @param array $assertion the check
     * @param array $result its result from verifier::run()
     * @return array
     */
    private function check_context(array $assertion, array $result): array {
        if ($result['passed'] === true) {
            $status = 'passed';
        } else if ($result['passed'] === false) {
            $status = 'failed';
        } else {
            $status = 'notmeasured';
        }
        $message = trim((string) ($assertion['message'] ?? ''));
        return [
            'description' => $message !== '' ? format_string($message) : self::describe($assertion),
            'status' => $status,
            'passed' => $status === 'passed',
            'failed' => $status === 'failed',
            'notmeasured' => $status === 'notmeasured',
            'statuslabel' => get_string('result_' . $status, 'qtype_weblab'),
            'browser' => $result['source'] === 'browser',
            'counted' => $result['counted'],
            'found' => $status === 'failed' && $result['detail'] !== '' && $message === '' ?
                get_string('found', 'qtype_weblab', $result['detail']) : '',
        ];
    }

    /**
     * A sentence that describes a check, for checks without a teacher message.
     *
     * @param array $a the check
     * @return string
     */
    public static function describe(array $a): string {
        $viewport = get_string('viewport_' . ($a['viewport'] ?? 'desktop'), 'filter_weblab');
        $data = [
            'selector' => $a['selector'] ?? '',
            'expected' => is_scalar($a['expected'] ?? null) ? (string) $a['expected'] : json_encode($a['expected'] ?? null),
            'attribute' => $a['attribute'] ?? '',
            'property' => $a['property'] ?? '',
            'viewport' => $viewport,
        ];
        switch ($a['type']) {
            case 'dom_count':
                if (isset($a['expected'])) {
                    $data['range'] = (string) $a['expected'];
                } else if (isset($a['min'], $a['max'])) {
                    $data['range'] = get_string('range_between', 'qtype_weblab', ['min' => $a['min'], 'max' => $a['max']]);
                } else if (isset($a['min'])) {
                    $data['range'] = get_string('range_min', 'qtype_weblab', $a['min']);
                } else {
                    $data['range'] = get_string('range_max', 'qtype_weblab', $a['max']);
                }
                return get_string('check_dom_count', 'qtype_weblab', $data);
            case 'dom_text':
                $match = in_array($a['match'] ?? '', ['contains', 'regex'], true) ? '_' . $a['match'] : '';
                return get_string('check_dom_text' . $match, 'qtype_weblab', $data);
            case 'dom_attr':
                return get_string(isset($a['expected']) ? 'check_dom_attr_value' : 'check_dom_attr', 'qtype_weblab', $data);
            case 'a11y_check':
                return get_string('check_a11y_check', 'qtype_weblab', get_string('a11y_' . $a['rule'], 'qtype_weblab'));
            case 'css_rule_exists':
                $rule = ($a['selector'] ?? '') !== '' ? $a['selector'] : '...';
                $body = ($a['property'] ?? '') !== '' ? $a['property'] . ': ' . (($a['value'] ?? '') !== '' ? $a['value'] : '...')
                    : (($a['value'] ?? '') !== '' ? '...: ' . $a['value'] : '...');
                $snippet = "$rule { $body }";
                if (($a['atrule'] ?? '') !== '') {
                    $snippet = $a['atrule'] . ' { ' . $snippet . ' }';
                }
                return get_string('check_css_rule_exists', 'qtype_weblab', $snippet);
            case 'css_computed_count':
                $data['expected'] = (string) $a['expectedTracks'];
                return get_string('check_css_computed_count', 'qtype_weblab', $data);
            case 'js_function':
                $args = implode(', ', array_map('json_encode', array_values((array) ($a['args'] ?? []))));
                return get_string('check_js_function', 'qtype_weblab', ['name' => $a['name'], 'args' => $args,
                    'expected' => json_encode($a['expected'])]);
            case 'js_interaction':
                $check = $a['check'];
                $count = isset($check['count']) ? (string) $check['count'] :
                    get_string('range_min', 'qtype_weblab', $check['min'] ?? 1);
                return get_string('check_js_interaction', 'qtype_weblab', ['selector' => $check['selector'], 'count' => $count]);
            default:
                return get_string('check_' . $a['type'], 'qtype_weblab', $data);
        }
    }
}
