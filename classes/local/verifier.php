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

use DOMDocument;
use DOMElement;
use DOMXPath;

/**
 * Checks of a WebLab response.
 *
 * Server-verified checks look at the files as written (the HTML before any script runs, and the CSS text):
 * dom_exists, dom_count, dom_text, dom_attr, a11y_check and css_rule_exists.
 *
 * Browser checks need a real page (computed styles, events, functions): css_computed, css_computed_count,
 * js_interaction and js_function. The browser only measures (it gets the selector, never the expected value) and the
 * server compares the measurement with the expected value. A student controls the browser and can fake a
 * measurement, so these results are "browser-reported" and count towards the mark only when the question says so.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class verifier {
    /** @var string[] Checks the server verifies itself. */
    public const SERVER_TYPES = ['dom_exists', 'dom_count', 'dom_text', 'dom_attr', 'a11y_check', 'css_rule_exists'];

    /** @var string[] Checks measured in the browser. */
    public const BROWSER_TYPES = ['css_computed', 'css_computed_count', 'js_interaction', 'js_function'];

    /** @var string[] Rules of a11y_check. */
    public const A11Y_RULES = ['img_alt', 'input_label', 'heading_order', 'button_name', 'link_name', 'table_headers'];

    /** @var string[] Viewports in which a browser check can measure. */
    public const VIEWPORTS = ['desktop', 'tablet', 'mobile'];

    /** @var DOMXPath|null Parsed HTML of the response. */
    private ?DOMXPath $xpath = null;

    /** @var array|null Parsed CSS rules of the response. */
    private ?array $rules = null;

    /** @var array The files of the response. */
    private array $files;

    /**
     * Create a verifier for one response.
     *
     * @param array $files ['html' => ..., 'css' => ..., 'js' => ...]
     */
    public function __construct(array $files) {
        $this->files = $files;
    }

    /**
     * Problems of a check definition, for the editing form (empty when it is valid).
     *
     * @param mixed $assertion
     * @return string|null an error code (error_check_*) or null
     */
    public static function definition_error($assertion): ?string {
        if (!is_array($assertion) || !is_string($assertion['type'] ?? null)) {
            return 'error_check_type';
        }
        $type = $assertion['type'];
        if (!in_array($type, self::SERVER_TYPES, true) && !in_array($type, self::BROWSER_TYPES, true)) {
            return 'error_check_type';
        }
        if (isset($assertion['weight']) && (!is_numeric($assertion['weight']) || $assertion['weight'] < 0)) {
            return 'error_check_weight';
        }
        $needsselector = !in_array($type, ['a11y_check', 'css_rule_exists', 'js_function', 'js_interaction'], true);
        if ($needsselector && !self::valid_selector($assertion['selector'] ?? null)) {
            return 'error_check_selector';
        }
        switch ($type) {
            case 'dom_count':
                if (!isset($assertion['expected']) && !isset($assertion['min']) && !isset($assertion['max'])) {
                    return 'error_check_expected';
                }
                break;
            case 'dom_text':
            case 'css_computed':
                if (!isset($assertion['expected']) || !is_scalar($assertion['expected'])) {
                    return 'error_check_expected';
                }
                break;
            case 'dom_attr':
                if (!is_string($assertion['attribute'] ?? null) || $assertion['attribute'] === '') {
                    return 'error_check_attribute';
                }
                break;
            case 'a11y_check':
                if (!in_array($assertion['rule'] ?? null, self::A11Y_RULES, true)) {
                    return 'error_check_rule';
                }
                break;
            case 'css_rule_exists':
                if (
                    empty($assertion['selector']) && empty($assertion['property']) && empty($assertion['value']) &&
                        empty($assertion['atrule'])
                ) {
                    return 'error_check_expected';
                }
                break;
            case 'css_computed_count':
                if (!isset($assertion['expectedTracks']) || !is_numeric($assertion['expectedTracks'])) {
                    return 'error_check_expected';
                }
                break;
            case 'js_function':
                if (!is_string($assertion['name'] ?? null) || !preg_match('/^[A-Za-z_$][\w$]*$/', $assertion['name'])) {
                    return 'error_check_function';
                }
                if (!array_key_exists('expected', $assertion)) {
                    return 'error_check_expected';
                }
                break;
            case 'js_interaction':
                if (
                    !is_array($assertion['actions'] ?? null) || !is_array($assertion['check'] ?? null) ||
                        !self::valid_selector($assertion['check']['selector'] ?? null)
                ) {
                    return 'error_check_actions';
                }
                foreach ($assertion['actions'] as $action) {
                    if (
                        !in_array($action['type'] ?? null, ['click', 'input'], true) ||
                            !self::valid_selector($action['selector'] ?? null)
                    ) {
                        return 'error_check_actions';
                    }
                }
                break;
        }
        if (isset($assertion['viewport']) && !in_array($assertion['viewport'], self::VIEWPORTS, true)) {
            return 'error_check_viewport';
        }
        return null;
    }

    /**
     * Whether a value is a supported CSS selector.
     *
     * @param mixed $selector
     * @return bool
     */
    private static function valid_selector($selector): bool {
        return is_string($selector) && selector::is_supported($selector);
    }

    /**
     * What the browser has to measure for the browser checks, without the expected values.
     *
     * @param array $assertions all checks of the question
     * @return array probes keyed by the index of the check
     */
    public static function probes(array $assertions): array {
        $probes = [];
        foreach (array_values($assertions) as $index => $a) {
            if (!is_array($a) || !in_array($a['type'] ?? '', self::BROWSER_TYPES, true) || self::definition_error($a)) {
                continue;
            }
            $probe = ['type' => $a['type'], 'viewport' => $a['viewport'] ?? 'desktop'];
            switch ($a['type']) {
                case 'css_computed':
                case 'css_computed_count':
                    $probe['selector'] = $a['selector'];
                    $probe['property'] = (string) ($a['property'] ?? '');
                    break;
                case 'js_function':
                    $probe['name'] = $a['name'];
                    $probe['args'] = array_values((array) ($a['args'] ?? []));
                    break;
                case 'js_interaction':
                    $probe['actions'] = array_map(fn($x) => [
                        'type' => $x['type'],
                        'selector' => $x['selector'],
                        'value' => (string) ($x['value'] ?? ''),
                    ], array_values($a['actions']));
                    $probe['selector'] = $a['check']['selector'];
                    break;
            }
            $probes[$index] = $probe;
        }
        return $probes;
    }

    /**
     * Run every check.
     *
     * @param array $assertions checks of the question
     * @param array $observations browser measurements by check index (see probes())
     * @param bool $gradebrowser whether browser-reported checks count towards the mark
     * @return array ['fraction' => float|null (null: nothing to grade), 'results' => array of
     *     ['index', 'type', 'source' (server|browser), 'passed' (bool|null: not measured), 'weight', 'counted', 'detail']]
     */
    public function run(array $assertions, array $observations = [], bool $gradebrowser = false): array {
        $results = [];
        $total = 0.0;
        $earned = 0.0;
        foreach (array_values($assertions) as $index => $a) {
            if (self::definition_error($a)) {
                continue;
            }
            $weight = (float) ($a['weight'] ?? 1);
            $server = in_array($a['type'], self::SERVER_TYPES, true);
            if ($server) {
                [$passed, $detail] = $this->check($a);
            } else {
                [$passed, $detail] = self::compare($a, $observations[$index] ?? null);
            }
            $counted = $server || $gradebrowser;
            if ($counted) {
                $total += $weight;
                $earned += $passed ? $weight : 0;
            }
            $results[] = ['index' => $index, 'type' => $a['type'], 'source' => $server ? 'server' : 'browser',
                'passed' => $passed, 'weight' => $weight, 'counted' => $counted, 'detail' => $detail];
        }
        return ['fraction' => $total > 0 ? $earned / $total : null, 'results' => $results];
    }

    /**
     * Run one server-verified check.
     *
     * @param array $a the check
     * @return array [bool passed, string detail]
     */
    public function check(array $a): array {
        switch ($a['type']) {
            case 'dom_exists':
                $n = count($this->select($a['selector']));
                return [$n > 0, (string) $n];
            case 'dom_count':
                $n = count($this->select($a['selector']));
                $ok = (!isset($a['expected']) || $n == $a['expected']) && (!isset($a['min']) || $n >= $a['min']) &&
                    (!isset($a['max']) || $n <= $a['max']);
                return [$ok, (string) $n];
            case 'dom_text':
                $values = array_map(fn($e) => css::squash($e->textContent), $this->select($a['selector']));
                return [self::match_values($values, (string) $a['expected'], $a), (string) count($values)];
            case 'dom_attr':
                return $this->check_attribute($a);
            case 'a11y_check':
                $bad = $this->a11y_offenders($a['rule']);
                return [$bad === 0, (string) $bad];
            case 'css_rule_exists':
                return [$this->css_rule_exists($a), ''];
        }
        return [false, ''];
    }

    /**
     * dom_attr: the attribute is present and not empty on every match, or (with expected) its value matches.
     *
     * @param array $a
     * @return array [bool, string]
     */
    private function check_attribute(array $a): array {
        $elements = $this->select($a['selector']);
        $name = strtolower($a['attribute']);
        if (!$elements) {
            return [false, '0'];
        }
        if (!isset($a['expected'])) {
            $missing = count(array_filter($elements, fn($e) => trim($e->getAttribute($name)) === ''));
            return [$missing === 0, (string) $missing];
        }
        $values = array_map(fn($e) => $e->hasAttribute($name) ? $e->getAttribute($name) : null, $elements);
        $values = array_values(array_filter($values, fn($v) => $v !== null));
        if (!empty($a['all']) && count($values) < count($elements)) {
            return [false, (string) count($elements)];
        }
        return [self::match_values($values, (string) $a['expected'], $a), (string) count($elements)];
    }

    /**
     * Whether some value (or, with "all", every value) matches the expected text.
     *
     * @param string[] $values
     * @param string $expected
     * @param array $a the check: match (equals, contains, regex), ignorecase, all
     * @return bool
     */
    private static function match_values(array $values, string $expected, array $a): bool {
        if (!$values) {
            return false;
        }
        $results = array_map(fn($v) => self::match_one((string) $v, $expected, $a), $values);
        return !empty($a['all']) ? !in_array(false, $results, true) : in_array(true, $results, true);
    }

    /**
     * Whether one value matches.
     *
     * @param string $value
     * @param string $expected
     * @param array $a
     * @return bool
     */
    private static function match_one(string $value, string $expected, array $a): bool {
        $ignorecase = !empty($a['ignorecase']);
        $match = $a['match'] ?? 'equals';
        if ($match === 'regex') {
            $pattern = '~' . str_replace('~', '\~', $expected) . '~u' . ($ignorecase ? 'i' : '');
            return @preg_match($pattern, $value) === 1;
        }
        $value = css::squash($value);
        $expected = css::squash($expected);
        if ($ignorecase) {
            $value = \core_text::strtolower($value);
            $expected = \core_text::strtolower($expected);
        }
        return $match === 'contains' ? strpos($value, $expected) !== false : $value === $expected;
    }

    /**
     * Number of elements that break an accessibility rule.
     *
     * @param string $rule one of A11Y_RULES
     * @return int
     */
    private function a11y_offenders(string $rule): int {
        $bad = 0;
        switch ($rule) {
            case 'img_alt':
                foreach ($this->select('img') as $img) {
                    $bad += $img->hasAttribute('alt') ? 0 : 1;
                }
                break;
            case 'input_label':
                $labelled = [];
                foreach ($this->select('label[for]') as $label) {
                    $labelled[$label->getAttribute('for')] = true;
                }
                foreach ($this->select('input, select, textarea') as $field) {
                    $type = strtolower($field->getAttribute('type'));
                    if (in_array($type, ['hidden', 'submit', 'button', 'reset', 'image'], true)) {
                        continue;
                    }
                    $ok = isset($labelled[$field->getAttribute('id')]) && $field->getAttribute('id') !== '';
                    $ok = $ok || trim($field->getAttribute('aria-label')) !== '' || $field->getAttribute('aria-labelledby') !== '';
                    $ok = $ok || $this->xpath->query(
                        'ancestor::*[translate(local-name(), "LABE", "labe") = "label"]',
                        $field
                    )->length > 0;
                    $bad += $ok ? 0 : 1;
                }
                break;
            case 'heading_order':
                $last = 0;
                foreach ($this->select('h1, h2, h3, h4, h5, h6') as $heading) {
                    $level = (int) substr(strtolower($heading->nodeName), 1);
                    if ($last && $level > $last + 1) {
                        $bad++;
                    }
                    $last = $level;
                }
                break;
            case 'button_name':
                foreach ($this->select('button') as $button) {
                    $bad += self::has_name($button) ? 0 : 1;
                }
                break;
            case 'link_name':
                foreach ($this->select('a[href]') as $link) {
                    $bad += self::has_name($link) ? 0 : 1;
                }
                break;
            case 'table_headers':
                foreach ($this->select('table') as $table) {
                    $bad += $this->xpath->query('.//*[translate(local-name(), "TH", "th") = "th"]', $table)->length ? 0 : 1;
                }
                break;
        }
        return $bad;
    }

    /**
     * Whether a button or link has an accessible name: text, aria-label, aria-labelledby, title or an image alt text.
     *
     * @param DOMElement $element
     * @return bool
     */
    private static function has_name(DOMElement $element): bool {
        if (
            trim($element->textContent) !== '' || trim($element->getAttribute('aria-label')) !== '' ||
                $element->getAttribute('aria-labelledby') !== '' || trim($element->getAttribute('title')) !== ''
        ) {
            return true;
        }
        foreach ($element->getElementsByTagName('img') as $img) {
            if (trim($img->getAttribute('alt')) !== '') {
                return true;
            }
        }
        return false;
    }

    /**
     * css_rule_exists: some rule of the student CSS has the selector, property, value and at-rule asked for.
     *
     * @param array $a selector, property, value (contained in the value), atrule (contained in an enclosing at-rule)
     * @return bool
     */
    private function css_rule_exists(array $a): bool {
        if ($this->rules === null) {
            $this->rules = css::rules((string) ($this->files['css'] ?? ''));
        }
        $selector = isset($a['selector']) && $a['selector'] !== '' ? css::normalise_selector($a['selector']) : null;
        $property = isset($a['property']) && $a['property'] !== '' ? strtolower(trim($a['property'])) : null;
        $value = isset($a['value']) && $a['value'] !== '' ? strtolower(css::squash($a['value'])) : null;
        $atrule = isset($a['atrule']) && $a['atrule'] !== '' ? strtolower(css::squash($a['atrule'])) : null;
        foreach ($this->rules as $rule) {
            if (
                $atrule !== null && !array_filter(
                    $rule['atrules'],
                    fn($r) => strpos(strtolower(css::squash($r)), $atrule) !== false
                )
            ) {
                continue;
            }
            if (
                $selector !== null && !in_array(
                    $selector,
                    array_map([css::class, 'normalise_selector'], $rule['selectors']),
                    true
                )
            ) {
                continue;
            }
            $declarations = $rule['declarations'];
            if ($property !== null) {
                if (!array_key_exists($property, $declarations)) {
                    continue;
                }
                $declarations = [$property => $declarations[$property]];
            }
            if ($value !== null && !array_filter($declarations, fn($v) => strpos(strtolower($v), $value) !== false)) {
                continue;
            }
            return true;
        }
        return false;
    }

    /**
     * Compare a browser measurement with the expected value of a browser check.
     *
     * @param array $a the check
     * @param mixed $observation what the browser reported for it, or null
     * @return array [bool|null passed (null: not measured), string detail: the reported value]
     */
    public static function compare(array $a, $observation): array {
        if (!is_array($observation) || !array_key_exists('value', $observation)) {
            return [null, ''];
        }
        if (!empty($observation['error'])) {
            return [false, \core_text::substr((string) $observation['error'], 0, 200)];
        }
        $value = $observation['value'];
        switch ($a['type']) {
            case 'css_computed':
                $passed = is_scalar($value) && self::same_css_value((string) $value, (string) $a['expected']);
                break;
            case 'css_computed_count':
                $passed = is_numeric($value) && (int) $value === (int) $a['expectedTracks'];
                break;
            case 'js_function':
                $passed = self::same_json($value, $a['expected']);
                break;
            case 'js_interaction':
                $check = $a['check'];
                $n = is_numeric($value) ? (int) $value : -1;
                $passed = $n >= 0 && (!isset($check['count']) || $n === (int) $check['count']) &&
                    (!isset($check['min']) || $n >= (int) $check['min']);
                break;
            default:
                $passed = false;
        }
        $shown = is_scalar($value) ? (string) $value : json_encode($value);
        return [$passed, \core_text::substr((string) $shown, 0, 200)];
    }

    /**
     * Whether two computed CSS values are the same (white space and case do not matter; "16px" equals "16.0px").
     *
     * @param string $actual
     * @param string $expected
     * @return bool
     */
    private static function same_css_value(string $actual, string $expected): bool {
        $norm = fn($v) => preg_replace_callback(
            '/-?\d*\.?\d+(?=px|em|rem|%|s|deg|\b)/',
            fn($m) => (string) round((float) $m[0], 3),
            strtolower(css::squash($v))
        );
        return $norm($actual) === $norm($expected);
    }

    /**
     * Whether two JSON values are equal (numbers by value, arrays and objects element by element).
     *
     * @param mixed $actual
     * @param mixed $expected
     * @return bool
     */
    private static function same_json($actual, $expected): bool {
        if (is_numeric($actual) && is_numeric($expected) && !is_string($actual) && !is_string($expected)) {
            return abs((float) $actual - (float) $expected) < 1e-9;
        }
        if (is_array($actual) && is_array($expected)) {
            if (count($actual) !== count($expected) || array_keys($actual) != array_keys($expected)) {
                return false;
            }
            foreach ($expected as $key => $value) {
                if (!self::same_json($actual[$key], $value)) {
                    return false;
                }
            }
            return true;
        }
        return $actual === $expected;
    }

    /**
     * Elements of the student HTML that match a selector.
     *
     * @param string $selector
     * @return DOMElement[]
     */
    private function select(string $selector): array {
        if ($this->xpath === null) {
            $this->xpath = new DOMXPath(self::parse_html((string) ($this->files['html'] ?? '')));
        }
        try {
            $nodes = $this->xpath->query(selector::to_xpath($selector));
        } catch (\InvalidArgumentException $e) {
            return [];
        }
        $result = [];
        foreach ($nodes ?: [] as $node) {
            if ($node instanceof DOMElement) {
                $result[] = $node;
            }
        }
        return $result;
    }

    /**
     * Parse student HTML (a body fragment or a whole document) the way the preview shows it.
     *
     * @param string $html
     * @return DOMDocument
     */
    public static function parse_html(string $html): DOMDocument {
        $doc = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $full = preg_match('/<(!doctype|html)\b/i', $html);
        $source = $full ? $html : '<!DOCTYPE html><html><head></head><body>' . $html . '</body></html>';
        // The XML declaration makes libxml read the text as UTF-8.
        $doc->loadHTML('<?xml encoding="UTF-8">' . $source, LIBXML_NONET | LIBXML_COMPACT);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        return $doc;
    }
}
