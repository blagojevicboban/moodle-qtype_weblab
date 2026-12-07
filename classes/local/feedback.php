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
 * Template context of the check results: used by the review and by the solution test in the editing form.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class feedback {
    /**
     * Context of the qtype_weblab/feedback template.
     *
     * @param array $assertions the checks
     * @param array $evaluation result of verifier::run()
     * @param bool $gradebrowser whether browser checks count towards the mark
     * @return array|null null when there is nothing to show
     */
    public static function context(array $assertions, array $evaluation, bool $gradebrowser): ?array {
        $checks = [];
        foreach ($evaluation['results'] as $result) {
            $checks[] = self::check($assertions[$result['index']], $result);
        }
        if (!$checks) {
            return null;
        }
        $hasbrowser = (bool) array_filter($evaluation['results'], fn($r) => $r['source'] === 'browser');
        return [
            'checks' => $checks,
            'passed' => count(array_filter($evaluation['results'], fn($r) => $r['passed'] === true)),
            'total' => count($checks),
            'browsernote' => $hasbrowser && !$gradebrowser,
        ];
    }

    /**
     * Context of one check result.
     *
     * @param array $assertion the check
     * @param array $result its result from verifier::run()
     * @return array
     */
    public static function check(array $assertion, array $result): array {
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
            'counted' => (bool) $result['counted'],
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
        $text = self::describe_check($a);
        // A check of a page of a site other than index.html, or of one style sheet, says which file it means.
        $file = $a['file'] ?? site::HOME;
        if ($file === site::HOME || $a['type'] === 'link_resolves') {
            return $text;
        }
        return get_string('check_infile', 'qtype_weblab', ['file' => $file, 'check' => $text]);
    }

    /**
     * A value of a field as text.
     *
     * @param mixed $value
     * @return string
     */
    private static function scalar_text($value): string {
        return is_bool($value) ? ($value ? 'true' : 'false') : (string) $value;
    }

    /**
     * The conditions of an api_state check as one line.
     *
     * @param array $a the check
     * @return string
     */
    private static function describe_state(array $a): string {
        $parts = [];
        if (isset($a['count'])) {
            $parts[] = get_string('state_count', 'qtype_weblab', $a['count']);
        }
        if (isset($a['min'])) {
            $parts[] = get_string('state_min', 'qtype_weblab', $a['min']);
        }
        if (isset($a['max'])) {
            $parts[] = get_string('state_max', 'qtype_weblab', $a['max']);
        }
        foreach (['has', 'lacks'] as $key) {
            if (isset($a[$key])) {
                $parts[] = get_string('state_' . $key, 'qtype_weblab', json_encode($a[$key]));
            }
        }
        return implode('; ', $parts);
    }

    /**
     * The sentence of a check without the name of its file.
     *
     * @param array $a the check
     * @return string
     */
    private static function describe_check(array $a): string {
        $viewport = get_string('viewport_' . ($a['viewport'] ?? 'desktop'), 'filter_weblab');
        $data = [
            'selector' => $a['selector'] ?? '',
            'expected' => is_scalar($a['expected'] ?? null) ? (string) $a['expected'] : json_encode($a['expected'] ?? null),
            'attribute' => $a['attribute'] ?? '',
            'property' => $a['property'] ?? '',
            'viewport' => $viewport,
        ];
        switch ($a['type']) {
            case 'link_resolves':
                return get_string('check_link_resolves', 'qtype_weblab', [
                    'selector' => !empty($a['selector']) ? $a['selector'] : 'a[href]',
                    'file' => $a['file'] ?? site::HOME,
                ]);
            case 'same_element_on_pages':
                $pages = isset($a['pages']) ? implode(', ', $a['pages']) : get_string('allpages', 'qtype_weblab');
                $key = ($a['compare'] ?? 'markup') === 'text' ? 'check_same_text' : 'check_same_element';
                return get_string($key, 'qtype_weblab', ['selector' => $a['selector'], 'pages' => $pages]);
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
            case 'canvas_calls':
                if (isset($a['count'])) {
                    $count = (string) $a['count'];
                } else {
                    $count = get_string('range_min', 'qtype_weblab', $a['min'] ?? 1);
                }
                return get_string('check_canvas_calls', 'qtype_weblab', ['method' => $a['method'], 'count' => $count]);
            case 'canvas_pixel':
                return get_string('check_canvas_pixel', 'qtype_weblab', ['selector' => $a['selector'], 'x' => $a['x'],
                    'y' => $a['y'], 'expected' => $a['expected']]);
            case 'js_function':
                $args = implode(', ', array_map('json_encode', array_values((array) ($a['args'] ?? []))));
                return get_string('check_js_function', 'qtype_weblab', ['name' => $a['name'], 'args' => $args,
                    'expected' => json_encode($a['expected'])]);
            case 'js_interaction':
                $check = $a['check'];
                $count = isset($check['count']) ? (string) $check['count'] :
                    get_string('range_min', 'qtype_weblab', $check['min'] ?? 1);
                return get_string('check_js_interaction', 'qtype_weblab', ['selector' => $check['selector'], 'count' => $count]);
            case 'api_state':
                return get_string('check_api_state', 'qtype_weblab', ['resource' => $a['resource'],
                    'rules' => self::describe_state($a)]);
            case 'api_requests':
                if (isset($a['count'])) {
                    $count = (string) $a['count'];
                } else {
                    $count = get_string('range_min', 'qtype_weblab', $a['min'] ?? 1);
                }
                return get_string('check_api_requests', 'qtype_weblab', ['method' => $a['method'] ?? '*',
                    'path' => $a['path'], 'status' => isset($a['status']) ? ' ' . $a['status'] : '', 'count' => $count]);
            case 'cookie_set':
                $string = !empty($a['absent']) ? 'check_cookie_absent' : 'check_cookie_set';
                $value = isset($a['value']) ? ' = ' . $a['value'] : '';
                return get_string($string, 'qtype_weblab', ['name' => $a['name'], 'value' => $value]);
            case 'storage_item':
                $string = !empty($a['absent']) ? 'check_storage_absent' : 'check_storage_item';
                $value = isset($a['value']) ? ' = ' . $a['value'] : '';
                return get_string($string, 'qtype_weblab', ['area' => $a['area'] ?? 'local', 'key' => $a['key'],
                    'value' => $value]);
            case 'form_request':
                $pairs = [];
                foreach (($a['fields'] ?? []) as $name => $value) {
                    $pairs[] = $name . '=' . self::scalar_text($value);
                }
                $fields = implode(', ', $pairs);
                return get_string('check_form_request', 'qtype_weblab', ['method' => $a['method'] ?? '*',
                    'action' => $a['action'] ?? '*', 'fields' => $fields === '' ? '-' : $fields]);
            default:
                return get_string('check_' . $a['type'], 'qtype_weblab', $data);
        }
    }
}
