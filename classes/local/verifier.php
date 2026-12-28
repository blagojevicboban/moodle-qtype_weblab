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
 * dom_exists, dom_count, dom_text, dom_attr, a11y_check, css_rule_exists, html_valid, link_resolves and
 * same_element_on_pages.
 *
 * The files are either {html, css, js} or a site (see site). In a site a check names its page in "file" (default
 * index.html); css_rule_exists reads every style sheet unless "file" names one.
 *
 * Browser checks need a real page (computed styles, events, functions, canvas): css_computed, css_computed_count,
 * js_interaction, js_function, canvas_calls and canvas_pixel. The browser only measures (it gets the selector,
 * never the expected value) and the server compares the measurement with the expected value. A student controls
 * the browser and can fake a measurement, so these results are "browser-reported" and count towards the mark only
 * when the question says so.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class verifier {
    /** @var string[] Checks the server verifies itself. */
    public const SERVER_TYPES = ['dom_exists', 'dom_count', 'dom_text', 'dom_attr', 'a11y_check', 'css_rule_exists',
        'html_valid', 'link_resolves', 'same_element_on_pages'];

    /** @var string[] Checks measured in the browser. */
    public const BROWSER_TYPES = ['css_computed', 'css_computed_count', 'js_interaction', 'js_function', 'canvas_calls',
        'canvas_pixel', 'api_state', 'api_requests', 'cookie_set', 'storage_item', 'form_request'];

    /** @var string[] Where storage_item looks. */
    public const STORAGE_AREAS = ['local', 'session'];

    /** @var string[] The HTTP methods of api_requests. */
    public const API_METHODS = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];

    /** @var int Default difference allowed per colour channel in canvas_pixel. */
    public const PIXEL_TOLERANCE = 16;

    /** @var string[] Rules of a11y_check. */
    public const A11Y_RULES = ['img_alt', 'input_label', 'heading_order', 'button_name', 'link_name', 'table_headers'];

    /** @var string[] What same_element_on_pages compares. */
    public const COMPARE = ['markup', 'text'];

    /** @var string[] Attributes same_element_on_pages does not compare: a page may mark its own link with them. */
    private const OWN_PAGE_ATTRIBUTES = ['class', 'aria-current'];

    /** @var string[] Viewports in which a browser check can measure. */
    public const VIEWPORTS = ['desktop', 'tablet', 'mobile'];

    /** @var DOMXPath|null Parsed HTML of the response. */
    private ?DOMXPath $xpath = null;

    /** @var array|null Parsed CSS rules of the response. */
    private ?array $rules = null;

    /** @var array The files of the response. */
    private array $files;

    /** @var self[] Verifiers of single pages of a site, by path. */
    private array $pages = [];

    /**
     * Create a verifier for one response.
     *
     * @param array $files ['html' => ..., 'css' => ..., 'js' => ...] or the map of paths of a site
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
        $noselector = ['a11y_check', 'css_rule_exists', 'html_valid', 'link_resolves', 'js_function', 'js_interaction',
            'canvas_calls', 'api_state', 'api_requests', 'cookie_set', 'storage_item', 'form_request'];
        $needsselector = !in_array($type, $noselector, true);
        if ($needsselector && !self::valid_selector($assertion['selector'] ?? null)) {
            return 'error_check_selector';
        }
        if (isset($assertion['file'])) {
            $kind = $type === 'css_rule_exists' ? 'css' : 'html';
            if (!site::valid_path($assertion['file']) || site::kind($assertion['file']) !== $kind) {
                return 'error_check_file';
            }
        }
        switch ($type) {
            case 'link_resolves':
                if (!empty($assertion['selector']) && !self::valid_selector($assertion['selector'])) {
                    return 'error_check_selector';
                }
                break;
            case 'same_element_on_pages':
                if (isset($assertion['pages']) && !self::valid_pages($assertion['pages'])) {
                    return 'error_check_pages';
                }
                if (isset($assertion['compare']) && !in_array($assertion['compare'], self::COMPARE, true)) {
                    return 'error_check_compare';
                }
                break;
            case 'html_valid':
                $allow = $assertion['allow'] ?? [];
                if (!is_array($allow) || array_filter($allow, fn($rule) => !in_array($rule, htmlcheck::RULES, true))) {
                    return 'error_check_allow';
                }
                break;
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
                if (!self::valid_actions($assertion['actions'])) {
                    return 'error_check_actions';
                }
                break;
            case 'api_state':
            case 'api_requests':
                $problem = self::api_error($assertion);
                if ($problem !== null) {
                    return $problem;
                }
                break;
            case 'cookie_set':
            case 'storage_item':
            case 'form_request':
                $problem = self::page_data_error($assertion);
                if ($problem !== null) {
                    return $problem;
                }
                break;
        }
        if (in_array($type, ['canvas_calls', 'canvas_pixel'], true)) {
            $problem = self::canvas_error($assertion);
            if ($problem !== null) {
                return $problem;
            }
        }
        if (isset($assertion['viewport']) && !in_array($assertion['viewport'], self::VIEWPORTS, true)) {
            return 'error_check_viewport';
        }
        return null;
    }

    /**
     * Whether a value lists at least two different pages.
     *
     * @param mixed $pages
     * @return bool
     */
    private static function valid_pages($pages): bool {
        if (!is_array($pages)) {
            return false;
        }
        foreach ($pages as $page) {
            if (!site::valid_path($page) || site::kind($page) !== 'html') {
                return false;
            }
        }
        return count(array_unique($pages)) > 1;
    }

    /**
     * Problems of a canvas check.
     *
     * @param array $a
     * @return string|null
     */
    private static function canvas_error(array $a): ?string {
        if ($a['type'] === 'canvas_calls') {
            $method = $a['method'] ?? null;
            if (!is_string($method) || !preg_match('/^[A-Za-z]+$/', $method)) {
                return 'error_check_method';
            }
            foreach (['count', 'min'] as $key) {
                if (isset($a[$key]) && (!is_numeric($a[$key]) || $a[$key] < 0)) {
                    return 'error_check_expected';
                }
            }
            return null;
        }
        foreach (['x', 'y'] as $key) {
            if (!isset($a[$key]) || !is_numeric($a[$key]) || $a[$key] < 0) {
                return 'error_check_point';
            }
        }
        if (self::parse_colour($a['expected'] ?? null) === null) {
            return 'error_check_colour';
        }
        if (isset($a['tolerance']) && (!is_numeric($a['tolerance']) || $a['tolerance'] < 0)) {
            return 'error_check_expected';
        }
        return null;
    }

    /**
     * A colour written as #rgb, #rrggbb, rgb(r, g, b) or transparent.
     *
     * @param mixed $colour
     * @return int[]|null [r, g, b, a], null when it is not such a colour
     */
    public static function parse_colour($colour): ?array {
        if (!is_string($colour)) {
            return null;
        }
        $colour = strtolower(trim($colour));
        if ($colour === 'transparent') {
            return [0, 0, 0, 0];
        }
        if (preg_match('/^#([0-9a-f])([0-9a-f])([0-9a-f])$/', $colour, $m)) {
            return [hexdec($m[1] . $m[1]), hexdec($m[2] . $m[2]), hexdec($m[3] . $m[3]), 255];
        }
        if (preg_match('/^#([0-9a-f]{2})([0-9a-f]{2})([0-9a-f]{2})$/', $colour, $m)) {
            return [hexdec($m[1]), hexdec($m[2]), hexdec($m[3]), 255];
        }
        if (preg_match('/^rgb\(\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})\s*\)$/', $colour, $m)) {
            $rgb = [(int) $m[1], (int) $m[2], (int) $m[3]];
            return max($rgb) > 255 ? null : [$rgb[0], $rgb[1], $rgb[2], 255];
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
            if (isset($a['file'])) {
                $probe['file'] = $a['file'];
            }
            switch ($a['type']) {
                case 'css_computed':
                case 'css_computed_count':
                    $probe['selector'] = $a['selector'];
                    $probe['property'] = (string) ($a['property'] ?? '');
                    break;
                case 'canvas_calls':
                    $probe['method'] = $a['method'];
                    break;
                case 'canvas_pixel':
                    $probe['selector'] = $a['selector'];
                    $probe['x'] = (int) $a['x'];
                    $probe['y'] = (int) $a['y'];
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
                case 'api_state':
                    $probe['resource'] = $a['resource'];
                    $probe['actions'] = self::probe_actions($a['actions'] ?? []);
                    break;
                case 'api_requests':
                case 'cookie_set':
                case 'storage_item':
                case 'form_request':
                    $probe['actions'] = self::probe_actions($a['actions'] ?? []);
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
        if ($a['type'] === 'link_resolves') {
            return $this->check_links($a);
        }
        if ($a['type'] === 'same_element_on_pages') {
            return $this->check_same_element($a);
        }
        if ($a['type'] !== 'css_rule_exists' && site::is_site($this->files)) {
            $path = $a['file'] ?? site::HOME;
            $page = $this->page($path);
            if ($page === null) {
                return [false, self::no_file($path)];
            }
            unset($a['file']);
            return $page->check($a);
        }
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
                $passed = self::match_values($values, (string) $a['expected'], $a);
                return [$passed, $passed || !$values ? (string) count($values) : self::shown_values($values, $a)];
            case 'dom_attr':
                return $this->check_attribute($a);
            case 'a11y_check':
                $bad = $this->a11y_offenders($a['rule']);
                return [$bad === 0, (string) $bad];
            case 'css_rule_exists':
                $file = $a['file'] ?? null;
                if ($file !== null && site::is_site($this->files) && !isset($this->files[$file])) {
                    return [false, self::no_file($file)];
                }
                return [$this->css_rule_exists($a), ''];
            case 'html_valid':
                return $this->check_html($a['allow'] ?? []);
        }
        return [false, ''];
    }

    /**
     * A verifier of one page of a site.
     *
     * @param string $path
     * @return self|null null when the site has no such page
     */
    private function page(string $path): ?self {
        if (!isset($this->files[$path])) {
            return null;
        }
        $this->pages[$path] ??= new self(['html' => $this->files[$path]]);
        return $this->pages[$path];
    }

    /**
     * The detail of a check whose file the response does not have.
     *
     * @param string $path
     * @return string
     */
    private static function no_file(string $path): string {
        return get_string('nofile', 'qtype_weblab', $path);
    }

    /**
     * A verifier of the files as a site: the three files of an exercise are index.html, style.css and script.js.
     *
     * @return self
     */
    private function as_site(): self {
        return site::is_site($this->files) ? $this : new self(site::from_classic($this->files));
    }

    /**
     * link_resolves: every link of a page that stays in the site names a file of it, and a #name names an element of
     * that page. Links to the network are not looked at; at least one link has to stay in the site.
     *
     * @param array $a file (the page), selector (default a[href])
     * @return array [bool, string: the first address that leads nowhere, or the number of links in the site]
     */
    private function check_links(array $a): array {
        $site = $this->as_site();
        $from = $a['file'] ?? site::HOME;
        $page = $site->page($from);
        if ($page === null) {
            return [false, self::no_file($from)];
        }
        $internal = 0;
        foreach ($page->select(!empty($a['selector']) ? $a['selector'] : 'a[href]') as $element) {
            $attribute = !$element->hasAttribute('href') && $element->hasAttribute('src') ? 'src' : 'href';
            if (!$element->hasAttribute($attribute)) {
                return [false, '<' . strtolower($element->nodeName) . '>'];
            }
            $address = $element->getAttribute($attribute);
            $target = site::resolve($from, $address);
            if ($target['external']) {
                continue;
            }
            $found = $target['path'] === null ? null : $site->page($target['path']);
            if ($found === null || ($target['hash'] !== '' && !$found->has_anchor($target['path'], $target['hash']))) {
                return [false, \core_text::substr($address, 0, 200)];
            }
            $internal++;
        }
        return [$internal > 0, (string) $internal];
    }

    /**
     * Whether #name leads somewhere on this page.
     *
     * @param string $path of this page
     * @param string $hash without the #
     * @return bool
     */
    private function has_anchor(string $path, string $hash): bool {
        if (site::kind($path) !== 'html' || $hash === 'top') {
            return true;
        }
        $names = [$hash, rawurldecode($hash)];
        foreach (array_merge($this->select('[id]'), $this->select('a[name]')) as $element) {
            if (in_array($element->getAttribute('id'), $names, true) || in_array($element->getAttribute('name'), $names, true)) {
                return true;
            }
        }
        return false;
    }

    /**
     * same_element_on_pages: every page has the element, and it is the same on all of them. Links are compared by where
     * they lead, so a page in a folder may write them differently.
     *
     * @param array $a selector, pages (default: every HTML file), compare (markup or text)
     * @return array [bool, string: the first page that differs or lacks the element, or the number of pages]
     */
    private function check_same_element(array $a): array {
        $site = $this->as_site();
        $pages = $a['pages'] ?? array_values(array_filter(
            array_map('strval', array_keys($site->files)),
            fn($p) => site::kind($p) === 'html'
        ));
        $textonly = ($a['compare'] ?? 'markup') === 'text';
        $first = null;
        foreach ($pages as $path) {
            $page = $site->page($path);
            if ($page === null) {
                return [false, self::no_file($path)];
            }
            $found = array_map(fn($e) => self::canonical($e, $path, $textonly), $page->select($a['selector']));
            $first ??= $found;
            if (!$found || $found !== $first) {
                return [false, $path];
            }
        }
        return [count($pages) > 1, (string) count($pages)];
    }

    /**
     * An element as text that does not depend on white space, the order of attributes or the folder of its page.
     *
     * @param DOMElement $element
     * @param string $path of the page
     * @param bool $textonly compare the text only
     * @return string
     */
    private static function canonical(DOMElement $element, string $path, bool $textonly): string {
        $parts = [];
        foreach ($element->childNodes as $child) {
            if ($child instanceof DOMElement) {
                $parts[] = self::canonical($child, $path, $textonly);
            } else if ($child instanceof \DOMText) {
                $text = css::squash($child->textContent);
                $parts[] = $textonly ? $text : s($text);
            }
        }
        $parts = array_filter($parts, fn($p) => $p !== '');
        if ($textonly) {
            return implode(' ', $parts);
        }
        $attributes = [];
        foreach ($element->attributes as $attribute) {
            $name = strtolower($attribute->nodeName);
            if (in_array($name, self::OWN_PAGE_ATTRIBUTES, true)) {
                continue;
            }
            $value = (string) $attribute->nodeValue;
            if ($name === 'href' || $name === 'src') {
                $target = site::resolve($path, $value);
                $value = $target['external'] ? $value : '/' . $target['path'] . '#' . $target['hash'];
            }
            $attributes[$name] = $name . '="' . s($value) . '"';
        }
        ksort($attributes);
        $tag = strtolower($element->nodeName);
        return '<' . implode(' ', array_merge([$tag], array_values($attributes))) . '>' . implode('', $parts) . "</$tag>";
    }

    /**
     * html_valid: the HTML has no problem of a rule that is not allowed.
     *
     * @param string[] $allow rules that are not counted
     * @return array [bool, string: the first problem]
     */
    private function check_html(array $allow): array {
        $problems = array_values(array_filter(
            htmlcheck::check((string) ($this->files['html'] ?? '')),
            fn($p) => !in_array($p['rule'], $allow, true)
        ));
        if (!$problems) {
            return [true, ''];
        }
        $first = get_string('html_' . $problems[0]['rule'], 'filter_weblab', (object) $problems[0]);
        return [false, \core_text::substr($first, 0, 200)];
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
            return [$missing === 0, $missing ? get_string('attributemissing', 'qtype_weblab', $name) : '0'];
        }
        $values = array_map(fn($e) => $e->hasAttribute($name) ? $e->getAttribute($name) : null, $elements);
        $values = array_values(array_filter($values, fn($v) => $v !== null));
        if (!$values || (!empty($a['all']) && count($values) < count($elements))) {
            return [false, get_string('attributemissing', 'qtype_weblab', $name)];
        }
        $passed = self::match_values($values, (string) $a['expected'], $a);
        return [$passed, $passed ? (string) count($elements) : self::shown_values($values, $a)];
    }

    /**
     * The values that do not match, for the feedback: at most three different ones, each in quotation marks.
     *
     * @param string[] $values
     * @param array $a the check
     * @return string
     */
    private static function shown_values(array $values, array $a): string {
        $wrong = array_filter($values, fn($v) => !self::match_one((string) $v, (string) $a['expected'], $a));
        $wrong = array_values(array_unique(array_map(fn($v) => css::squash((string) $v), $wrong)));
        $shown = array_map(fn($v) => '"' . shorten_text($v, 60, true) . '"', array_slice($wrong, 0, 3));
        return implode(', ', $shown) . (count($wrong) > 3 ? ', ...' : '');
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
            $this->rules = array_map(fn($text) => css::rules($text), $this->style_sheets());
        }
        if (isset($a['file']) && site::is_site($this->files)) {
            $rules = $this->rules[$a['file']] ?? [];
        } else {
            $rules = array_merge([], ...array_values($this->rules));
        }
        $selector = isset($a['selector']) && $a['selector'] !== '' ? css::normalise_selector($a['selector']) : null;
        $property = isset($a['property']) && $a['property'] !== '' ? strtolower(trim($a['property'])) : null;
        $value = isset($a['value']) && $a['value'] !== '' ? strtolower(css::squash($a['value'])) : null;
        $atrule = isset($a['atrule']) && $a['atrule'] !== '' ? strtolower(css::squash($a['atrule'])) : null;
        foreach ($rules as $rule) {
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
     * The style sheets of the response.
     *
     * @return string[] text by path
     */
    private function style_sheets(): array {
        if (!site::is_site($this->files)) {
            return ['style.css' => (string) ($this->files['css'] ?? '')];
        }
        return array_filter($this->files, fn($p) => site::kind((string) $p) === 'css', ARRAY_FILTER_USE_KEY);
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
        if ($a['type'] === 'canvas_pixel') {
            return self::compare_pixel($a, $value);
        }
        switch ($a['type']) {
            case 'canvas_calls':
                $n = is_numeric($value) ? (int) $value : -1;
                $min = $a['min'] ?? (isset($a['count']) ? 0 : 1);
                $passed = $n >= 0 && (!isset($a['count']) || $n === (int) $a['count']) && $n >= (int) $min;
                break;
            case 'css_computed':
                $passed = is_scalar($value) && self::same_css_value((string) $value, (string) $a['expected']);
                break;
            case 'css_computed_count':
                $passed = is_numeric($value) && (int) $value === (int) $a['expectedTracks'];
                break;
            case 'js_function':
                $passed = self::same_json($value, $a['expected']);
                break;
            case 'api_state':
                $passed = self::compare_state($a, $value);
                $shown = is_array($value) ? count($value) . ' ' . $a['resource'] : '';
                return [$passed, $shown];
            case 'cookie_set':
                return [self::compare_cookie($a, $value), ''];
            case 'storage_item':
                return [self::compare_storage($a, $value), ''];
            case 'form_request':
                $n = self::count_forms($a, $value);
                return [$n > 0, (string) $n];
            case 'api_requests':
                $n = self::count_requests($a, $value);
                $min = $a['min'] ?? (isset($a['count']) ? 0 : 1);
                $passed = $n >= (int) $min && (!isset($a['count']) || $n === (int) $a['count']);
                return [$passed, (string) $n];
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
     * Whether a list of actions is valid: each is a click or an input on a selector.
     *
     * @param mixed $actions
     * @return bool
     */
    private static function valid_actions($actions): bool {
        if (!is_array($actions)) {
            return false;
        }
        foreach ($actions as $action) {
            if (
                !is_array($action) || !in_array($action['type'] ?? null, ['click', 'input'], true) ||
                    !self::valid_selector($action['selector'] ?? null)
            ) {
                return false;
            }
        }
        return true;
    }

    /**
     * The actions of a check as the browser gets them.
     *
     * @param array $actions
     * @return array
     */
    private static function probe_actions(array $actions): array {
        return array_map(fn($x) => [
            'type' => $x['type'],
            'selector' => $x['selector'],
            'value' => (string) ($x['value'] ?? ''),
        ], array_values($actions));
    }

    /**
     * The problem of an api_state or api_requests check, or null.
     *
     * @param array $a the check
     * @return string|null
     */
    private static function api_error(array $a): ?string {
        if (isset($a['actions']) && !self::valid_actions($a['actions'])) {
            return 'error_check_actions';
        }
        foreach (['count', 'min', 'max'] as $key) {
            if (isset($a[$key]) && (!is_numeric($a[$key]) || $a[$key] < 0)) {
                return 'error_check_expected';
            }
        }
        if ($a['type'] === 'api_requests') {
            if (!is_string($a['path'] ?? null) || !preg_match('~^/api/[A-Za-z0-9_/:.-]*$~', $a['path'])) {
                return 'error_check_path';
            }
            if (isset($a['method']) && !in_array($a['method'], self::API_METHODS, true)) {
                return 'error_check_httpmethod';
            }
            if (isset($a['status']) && (!is_numeric($a['status']) || $a['status'] < 100 || $a['status'] > 599)) {
                return 'error_check_status';
            }
            return null;
        }
        if (!is_string($a['resource'] ?? null) || !preg_match('/^[A-Za-z][A-Za-z0-9_-]{0,39}$/', $a['resource'])) {
            return 'error_check_resource';
        }
        if (!isset($a['count']) && !isset($a['min']) && !isset($a['max']) && !isset($a['has']) && !isset($a['lacks'])) {
            return 'error_check_expected';
        }
        foreach (['has', 'lacks'] as $key) {
            $bad = isset($a[$key]) && (!is_array($a[$key]) || !$a[$key] || array_is_list($a[$key]) ||
                array_filter($a[$key], fn($v) => !is_scalar($v) && $v !== null));
            if ($bad) {
                return 'error_check_item';
            }
        }
        return null;
    }

    /**
     * The problem of a cookie_set, storage_item or form_request check, or null.
     *
     * @param array $a the check
     * @return string|null
     */
    private static function page_data_error(array $a): ?string {
        if (isset($a['actions']) && !self::valid_actions($a['actions'])) {
            return 'error_check_actions';
        }
        if (isset($a['value']) && !is_string($a['value'])) {
            return 'error_check_expected';
        }
        switch ($a['type']) {
            case 'cookie_set':
                if (!is_string($a['name'] ?? null) || !preg_match('/^[^=;\s,]{1,100}$/', $a['name'])) {
                    return 'error_check_cookie';
                }
                break;
            case 'storage_item':
                if (!in_array($a['area'] ?? 'local', self::STORAGE_AREAS, true)) {
                    return 'error_check_area';
                }
                if (!is_string($a['key'] ?? null) || $a['key'] === '' || \core_text::strlen($a['key']) > 100) {
                    return 'error_check_key';
                }
                break;
            default:
                if (empty($a['actions'])) {
                    return 'error_check_actions';
                }
                if (isset($a['method']) && !in_array($a['method'], ['GET', 'POST'], true)) {
                    return 'error_check_formmethod';
                }
                if (isset($a['action']) && !is_string($a['action'])) {
                    return 'error_check_expected';
                }
                $bad = isset($a['fields']) && (!is_array($a['fields']) || !$a['fields'] || array_is_list($a['fields']) ||
                    array_filter($a['fields'], fn($v) => !is_scalar($v)));
                if ($bad) {
                    return 'error_check_fields';
                }
        }
        return null;
    }

    /**
     * Whether the cookies the page set satisfy a cookie_set check.
     *
     * @param array $a the check
     * @param mixed $cookies what the browser reported: a list of name and value
     * @return bool
     */
    private static function compare_cookie(array $a, $cookies): bool {
        if (!is_array($cookies)) {
            return false;
        }
        $found = array_filter($cookies, fn($c) => is_array($c) && ($c['name'] ?? null) === $a['name'] &&
            (!isset($a['value']) || self::field_text($c['value'] ?? '') === $a['value']));
        return !empty($a['absent']) ? !$found : (bool) $found;
    }

    /**
     * Whether the storage of the page satisfies a storage_item check.
     *
     * @param array $a the check
     * @param mixed $data what the browser reported: local and session, each a map of key to value
     * @return bool
     */
    private static function compare_storage(array $a, $data): bool {
        $area = $data[$a['area'] ?? 'local'] ?? null;
        if (!is_array($data) || !is_array($area)) {
            return false;
        }
        $has = array_key_exists($a['key'], $area) && (!isset($a['value']) || self::field_text($area[$a['key']]) === $a['value']);
        return !empty($a['absent']) ? !$has : $has;
    }

    /**
     * How many forms the page tried to send match a form_request check.
     *
     * @param array $a the check
     * @param mixed $requests what the browser reported: a list of method, action and fields (pairs of name and value)
     * @return int
     */
    private static function count_forms(array $a, $requests): int {
        if (!is_array($requests)) {
            return 0;
        }
        $n = 0;
        foreach ($requests as $request) {
            if (!is_array($request)) {
                continue;
            }
            $method = strtoupper((string) ($request['method'] ?? 'get'));
            if (isset($a['method']) && $method !== $a['method']) {
                continue;
            }
            if (isset($a['action']) && (string) ($request['action'] ?? '') !== $a['action']) {
                continue;
            }
            $sent = [];
            foreach ((array) ($request['fields'] ?? []) as $pair) {
                if (is_array($pair) && count($pair) === 2) {
                    $sent[(string) $pair[0]][] = (string) $pair[1];
                }
            }
            $ok = true;
            foreach ((array) ($a['fields'] ?? []) as $name => $value) {
                if (!in_array(self::field_text($value), $sent[(string) $name] ?? [], true)) {
                    $ok = false;
                    break;
                }
            }
            $n += $ok ? 1 : 0;
        }
        return $n;
    }

    /**
     * A scalar as text for comparing the field of an item with the expected value (true and "true" are the same).
     *
     * @param mixed $value
     * @return string
     */
    private static function field_text($value): string {
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }
        return is_scalar($value) ? (string) $value : (string) json_encode($value);
    }

    /**
     * Whether an item of a resource has every field of $fields.
     *
     * @param mixed $item
     * @param array $fields field => value
     * @return bool
     */
    private static function item_matches($item, array $fields): bool {
        if (!is_array($item)) {
            return false;
        }
        foreach ($fields as $field => $value) {
            if (!array_key_exists($field, $item) || self::field_text($item[$field]) !== self::field_text($value)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Compare the items of a resource after the actions with an api_state check.
     *
     * @param array $a the check
     * @param mixed $items what the browser reported
     * @return bool
     */
    private static function compare_state(array $a, $items): bool {
        if (!is_array($items) || !array_is_list($items)) {
            return false;
        }
        $n = count($items);
        $passed = (!isset($a['count']) || $n === (int) $a['count']) && (!isset($a['min']) || $n >= (int) $a['min']) &&
            (!isset($a['max']) || $n <= (int) $a['max']);
        if ($passed && isset($a['has'])) {
            $passed = (bool) array_filter($items, fn($item) => self::item_matches($item, $a['has']));
        }
        if ($passed && isset($a['lacks'])) {
            $passed = !array_filter($items, fn($item) => self::item_matches($item, $a['lacks']));
        }
        return $passed;
    }

    /**
     * How many of the requests the page made match an api_requests check (method, path with :name for one segment, status).
     *
     * @param array $a the check
     * @param mixed $log what the browser reported: a list of [method, path, status]
     * @return int
     */
    private static function count_requests(array $a, $log): int {
        if (!is_array($log)) {
            return 0;
        }
        $pattern = '';
        foreach (preg_split('~(:[A-Za-z_]+)~', $a['path'], -1, PREG_SPLIT_DELIM_CAPTURE) as $i => $part) {
            $pattern .= $i % 2 ? '[^/?#]+' : preg_quote($part, '~');
        }
        $pattern = '~^' . $pattern . '(?:[?#].*)?$~';
        $n = 0;
        foreach ($log as $entry) {
            if (
                is_array($entry) && is_string($entry['path'] ?? null) && preg_match($pattern, $entry['path']) &&
                    (!isset($a['method']) || ($entry['method'] ?? '') === $a['method']) &&
                    (!isset($a['status']) || (int) ($entry['status'] ?? 0) === (int) $a['status'])
            ) {
                $n++;
            }
        }
        return $n;
    }

    /**
     * Compare a measured pixel [r, g, b, a] with the colour of a canvas_pixel check.
     *
     * @param array $a the check
     * @param mixed $value what the browser reported
     * @return array [bool passed, string detail: the colour found]
     */
    private static function compare_pixel(array $a, $value): array {
        if (!is_array($value) || count($value) !== 4 || count(array_filter($value, 'is_numeric')) !== 4) {
            return [false, ''];
        }
        $value = array_map('intval', array_values($value));
        $expected = self::parse_colour($a['expected']);
        $tolerance = (int) ($a['tolerance'] ?? self::PIXEL_TOLERANCE);
        // A transparent pixel has no colour: only the alpha channel counts.
        $channels = $expected[3] === 0 ? [3] : [0, 1, 2, 3];
        $passed = true;
        foreach ($channels as $i) {
            $passed = $passed && abs($value[$i] - $expected[$i]) <= $tolerance;
        }
        $shown = $value[3] === 0 ? 'transparent' : sprintf('#%02x%02x%02x', $value[0], $value[1], $value[2]);
        return [$passed, $shown];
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
