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
 * Tests of the server-side checks: CSS selectors, the CSS reader and the verifier.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_weblab\local\verifier
 * @covers     \qtype_weblab\local\selector
 * @covers     \qtype_weblab\local\css
 */
final class verifier_test extends \advanced_testcase {
    /** @var string HTML of the tests. */
    private const HTML = '<header><h1>Shop</h1><nav><a href="#">Home</a> <a href="#"><img src="x.png" alt="Cart"></a></nav></header>
<main>
  <section class="grid wide" id="cards">
    <article class="card"><h2>One</h2><p>First card</p></article>
    <article class="card new"><h2>Two</h2><p>Second</p></article>
    <article class="card"><h4>Three</h4><img src="a.png"></article>
  </section>
  <form><label for="mail">E-mail</label><input id="mail" type="email" required>
    <input type="text" name="q"><label>Age <input type="number"></label><button></button><input type="submit"></form>
  <p data-x="hello-world">Čćšđž</p>
</main>';

    /** @var string CSS of the tests. */
    private const CSS = '/* comment .x { color: red } */
.grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px }
:root { --accent: #00796b; }
nav  >  a:hover, .card { color: var(--accent) !important; }
@media (min-width: 768px) {
  .grid { grid-template-columns: 200px 1fr; }
}
@keyframes spin { from { transform: rotate(0) } to { transform: rotate(360deg) } }
.url { background: url("a;b.png"); }';

    /**
     * Run one check on the test files.
     *
     * @param array $assertion
     * @return bool
     */
    private function passes(array $assertion): bool {
        return (new verifier(['html' => self::HTML, 'css' => self::CSS, 'js' => '']))->check($assertion)[0];
    }

    /**
     * Selectors match like in a browser.
     */
    public function test_selectors(): void {
        $count = fn(string $s) => (int) (new verifier(['html' => self::HTML]))->check(['type' => 'dom_count', 'selector' => $s,
            'min' => 0])[1];
        $this->assertSame(3, $count('article'));
        $this->assertSame(3, $count('ARTICLE.card'));
        $this->assertSame(1, $count('.card.new'));
        $this->assertSame(1, $count('#cards'));
        $this->assertSame(3, $count('section > article'));
        $this->assertSame(0, $count('main > article'));
        $this->assertSame(3, $count('main article'));
        $this->assertSame(1, $count('article.new + article'));
        $this->assertSame(2, $count('article:first-child ~ article'));
        $this->assertSame(1, $count('article:last-child h4'));
        $this->assertSame(1, $count('article:nth-child(2)'));
        $this->assertSame(2, $count('article:not(.new)'));
        $this->assertSame(1, $count('[data-x^="hello"]'));
        $this->assertSame(1, $count('[data-x$=world]'));
        $this->assertSame(1, $count('[data-x*="o-w"]'));
        $this->assertSame(1, $count('[data-x|=hello]'));
        $this->assertSame(1, $count('section[class~="wide"]'));
        $this->assertSame(2, $count('h1, h4'));
        $this->assertSame(1, $count('button:empty'));
        $this->assertTrue(selector::is_supported('ul li > a[href]'));
        $this->assertFalse(selector::is_supported('a::before'));
        $this->assertFalse(selector::is_supported('li:nth-child(2n+1)'));
        $this->assertFalse(selector::is_supported(''));
        $this->assertFalse(selector::is_supported('div {'));
        $this->assertSame('concat("a", \'"\', "b\'c")', selector::literal('a"b\'c'));
    }

    /**
     * DOM checks.
     */
    public function test_dom_checks(): void {
        $this->assertTrue($this->passes(['type' => 'dom_exists', 'selector' => 'header nav']));
        $this->assertFalse($this->passes(['type' => 'dom_exists', 'selector' => 'footer']));
        $this->assertTrue($this->passes(['type' => 'dom_count', 'selector' => 'article', 'expected' => 3]));
        $this->assertFalse($this->passes(['type' => 'dom_count', 'selector' => 'article', 'min' => 4]));
        $this->assertTrue($this->passes(['type' => 'dom_count', 'selector' => 'h1', 'max' => 1]));
        $this->assertTrue($this->passes(['type' => 'dom_text', 'selector' => 'h1', 'expected' => 'Shop']));
        $this->assertTrue($this->passes(['type' => 'dom_text', 'selector' => 'h2', 'expected' => 'two', 'ignorecase' => true]));
        $this->assertFalse($this->passes(['type' => 'dom_text', 'selector' => 'h2', 'expected' => 'Two', 'all' => true]));
        $this->assertTrue($this->passes(['type' => 'dom_text', 'selector' => '.card p', 'expected' => 'card',
            'match' => 'contains']));
        $this->assertTrue($this->passes(['type' => 'dom_text', 'selector' => '[data-x]', 'expected' => '^Čć.*ž$',
            'match' => 'regex']));
        $this->assertTrue($this->passes(['type' => 'dom_attr', 'selector' => 'nav img', 'attribute' => 'alt']));
        $this->assertFalse($this->passes(['type' => 'dom_attr', 'selector' => 'img', 'attribute' => 'alt']));
        $this->assertTrue($this->passes(['type' => 'dom_attr', 'selector' => 'input', 'attribute' => 'type',
            'expected' => 'email']));
        $this->assertFalse($this->passes(['type' => 'dom_attr', 'selector' => 'input', 'attribute' => 'type',
            'expected' => 'email', 'all' => true]));
        $this->assertFalse($this->passes(['type' => 'dom_attr', 'selector' => 'video', 'attribute' => 'src']));
    }

    /**
     * A failed check of an attribute or a text says what was found, not how many elements there are.
     */
    public function test_found_values(): void {
        $verifier = new verifier(['html' => '<a href="http://x.test">One</a><a>Two</a><p title="">Three</p>']);
        $found = fn(array $a) => $verifier->check($a)[1];
        $href = ['type' => 'dom_attr', 'selector' => 'a', 'attribute' => 'href'];
        $this->assertSame('"http://x.test"', $found($href + ['expected' => 'https://moodle.org']));
        $this->assertSame('no attribute href', $found($href));
        $this->assertSame('no attribute href', $found($href + ['expected' => 'http://x.test', 'all' => true]));
        $this->assertSame('no attribute href', $found(['selector' => 'p', 'expected' => 'x'] + $href));
        $this->assertSame('""', $found(['type' => 'dom_attr', 'selector' => 'p', 'attribute' => 'title', 'expected' => 'x']));
        $this->assertSame('"One", "Two"', $found(['type' => 'dom_text', 'selector' => 'a', 'expected' => 'Three']));
        $this->assertSame('"Two"', $found(['type' => 'dom_text', 'selector' => 'a', 'expected' => 'One', 'all' => true]));
        $this->assertSame('0', $found(['type' => 'dom_text', 'selector' => 'h1', 'expected' => 'One']));
    }

    /**
     * Accessibility rules.
     */
    public function test_a11y(): void {
        $offenders = fn(string $rule, string $html) => (new verifier(['html' => $html]))->check(['type' => 'a11y_check',
            'rule' => $rule])[1];
        $this->assertSame('1', $offenders('img_alt', self::HTML));
        $this->assertSame('1', $offenders('input_label', self::HTML));
        $this->assertSame('1', $offenders('heading_order', self::HTML));
        $this->assertSame('1', $offenders('button_name', self::HTML));
        $this->assertSame('0', $offenders('link_name', self::HTML));
        $this->assertSame('1', $offenders('link_name', '<a href="#"></a><a href="#" aria-label="Close"></a>'));
        $this->assertSame('1', $offenders('table_headers', '<table><tr><th>A</th></tr></table><table><tr><td>1</td></tr></table>'));
        $this->assertSame('0', $offenders('heading_order', '<h1>a</h1><h2>b</h2><h3>c</h3><h2>d</h2>'));
    }

    /**
     * The CSS reader and css_rule_exists.
     */
    public function test_css_rules(): void {
        $rules = css::rules(self::CSS);
        $this->assertSame(['.grid'], $rules[0]['selectors']);
        $this->assertSame('repeat(3, 1fr)', $rules[0]['declarations']['grid-template-columns']);
        $this->assertSame(['nav > a:hover', '.card'], $rules[2]['selectors']);
        $this->assertSame('var(--accent)', $rules[2]['declarations']['color']);
        $this->assertSame(['@media (min-width: 768px)'], $rules[3]['atrules']);
        $this->assertSame('url("a;b.png")', $rules[5]['declarations']['background']);
        $this->assertTrue($this->passes(['type' => 'css_rule_exists', 'selector' => '.grid', 'property' => 'display',
            'value' => 'grid']));
        $this->assertTrue($this->passes(['type' => 'css_rule_exists', 'selector' => 'nav>a:hover']));
        $this->assertTrue($this->passes(['type' => 'css_rule_exists', 'value' => 'var(--']));
        $this->assertTrue($this->passes(['type' => 'css_rule_exists', 'atrule' => '@media']));
        $this->assertTrue($this->passes(['type' => 'css_rule_exists', 'atrule' => 'min-width: 768px', 'selector' => '.grid',
            'property' => 'grid-template-columns']));
        $this->assertFalse($this->passes(['type' => 'css_rule_exists', 'atrule' => '@media', 'property' => 'gap']));
        $this->assertTrue($this->passes(['type' => 'css_rule_exists', 'atrule' => '@keyframes']));
        $this->assertFalse($this->passes(['type' => 'css_rule_exists', 'selector' => '.x']));
        $this->assertFalse($this->passes(['type' => 'css_rule_exists', 'property' => 'color', 'value' => 'red']));
    }

    /**
     * Browser checks: probes without expected values, comparison on the server.
     */
    public function test_browser_checks(): void {
        $assertions = [
            ['type' => 'dom_exists', 'selector' => '.grid'],
            ['type' => 'css_computed', 'selector' => '.grid', 'property' => 'gap', 'expected' => '16px', 'viewport' => 'mobile'],
            ['type' => 'css_computed_count', 'selector' => '.grid', 'property' => 'grid-template-columns', 'expectedTracks' => 3],
            ['type' => 'js_function', 'name' => 'add', 'args' => [2, 3], 'expected' => 5],
            ['type' => 'js_interaction', 'actions' => [['type' => 'click', 'selector' => '#add']],
                'check' => ['selector' => 'li', 'count' => 1]],
        ];
        $probes = verifier::probes($assertions);
        $this->assertSame([1, 2, 3, 4], array_keys($probes));
        $this->assertSame(
            ['type' => 'css_computed', 'viewport' => 'mobile', 'selector' => '.grid', 'property' => 'gap'],
            $probes[1]
        );
        $this->assertStringNotContainsString('16px', json_encode($probes));
        $this->assertStringNotContainsString('"count"', json_encode($probes));
        $this->assertSame([2, 3], $probes[3]['args']);

        $this->assertSame([true, '16.0px'], verifier::compare($assertions[1], ['value' => '16.0px']));
        $this->assertFalse(verifier::compare($assertions[1], ['value' => '8px'])[0]);
        $this->assertSame([null, ''], verifier::compare($assertions[1], null));
        $this->assertTrue(verifier::compare($assertions[2], ['value' => 3])[0]);
        $this->assertTrue(verifier::compare($assertions[3], ['value' => 5.0])[0]);
        $this->assertFalse(verifier::compare($assertions[3], ['value' => '5'])[0]);
        $this->assertFalse(verifier::compare($assertions[3], ['value' => null, 'error' => 'add is not defined'])[0]);
        $this->assertTrue(verifier::compare($assertions[4], ['value' => 1])[0]);
        $this->assertTrue(verifier::compare(
            ['type' => 'js_function', 'expected' => ['a' => [1, 'x']]],
            ['value' => ['a' => [1, 'x']]]
        )[0]);

        $verifier = new verifier(['html' => '<div class="grid"></div>', 'css' => '', 'js' => '']);
        $observations = [1 => ['value' => '16px'], 2 => ['value' => 2], 3 => ['value' => 5]];
        $informative = $verifier->run($assertions, $observations, false);
        $this->assertEquals(1.0, $informative['fraction']);
        $this->assertSame([true, true, false, true, null], array_column($informative['results'], 'passed'));
        $this->assertSame(['server', 'browser', 'browser', 'browser', 'browser'], array_column($informative['results'], 'source'));
        $graded = $verifier->run($assertions, $observations, true);
        $this->assertEquals(3 / 5, $graded['fraction']);
        $this->assertNull($verifier->run([$assertions[1]], [], false)['fraction']);
    }

    /**
     * The HTML check gives the same problems as the one of filter_weblab on the shared cases.
     */
    public function test_htmlcheck_cases(): void {
        $cases = json_decode(file_get_contents(__DIR__ . '/../fixtures/html-check.json'), true);
        $this->assertGreaterThan(25, count($cases));
        foreach ($cases as $case) {
            $this->assertEquals($case['problems'], \qtype_weblab\local\htmlcheck::check($case['html']), $case['html']);
        }
    }

    /**
     * html_valid: allowed rules are not counted; the first problem is shown.
     */
    public function test_html_valid(): void {
        $html = "<html>\n<body><b><i>x</b></i></body></html>";
        $verifier = new verifier(['html' => $html]);
        [$passed, $detail] = $verifier->check(['type' => 'html_valid']);
        $this->assertFalse($passed);
        $this->assertStringContainsString('meta charset', $verifier->check(['type' => 'html_valid',
            'allow' => ['doctype']])[1]);
        $this->assertStringContainsString('<i>', $verifier->check(['type' => 'html_valid',
            'allow' => ['doctype', 'charset', 'lang']])[1]);
        $this->assertTrue($verifier->check(['type' => 'html_valid',
            'allow' => ['doctype', 'charset', 'lang', 'misnested']])[0]);
        $this->assertTrue((new verifier(['html' => '<p>one<p>two']))->check(['type' => 'html_valid'])[0]);
        $this->assertNull(verifier::definition_error(['type' => 'html_valid']));
        $this->assertSame('error_check_allow', verifier::definition_error(['type' => 'html_valid', 'allow' => ['x']]));
        $this->assertSame('error_check_allow', verifier::definition_error(['type' => 'html_valid', 'allow' => 'lang']));
    }

    /**
     * Canvas checks: definitions, probes without the expected values and the comparison of measurements.
     */
    public function test_canvas_checks(): void {
        $calls = ['type' => 'canvas_calls', 'method' => 'arc', 'min' => 3];
        $pixel = ['type' => 'canvas_pixel', 'selector' => 'canvas', 'x' => 10, 'y' => 20, 'expected' => '#4682B4'];
        $this->assertNull(verifier::definition_error($calls));
        $this->assertNull(verifier::definition_error($pixel));
        $this->assertSame('error_check_method', verifier::definition_error(['type' => 'canvas_calls', 'method' => 'a()']));
        $this->assertSame('error_check_point', verifier::definition_error(['x' => -1] + $pixel));
        $this->assertSame('error_check_colour', verifier::definition_error(['expected' => 'steelblue'] + $pixel));
        $probes = verifier::probes([$calls, $pixel]);
        $this->assertSame(['type' => 'canvas_calls', 'viewport' => 'desktop', 'method' => 'arc'], $probes[0]);
        $this->assertSame(['type' => 'canvas_pixel', 'viewport' => 'desktop', 'selector' => 'canvas', 'x' => 10,
            'y' => 20], $probes[1]);

        $this->assertTrue(verifier::compare($calls, ['value' => 3])[0]);
        $this->assertFalse(verifier::compare($calls, ['value' => 2])[0]);
        $this->assertTrue(verifier::compare(['type' => 'canvas_calls', 'method' => 'arc'], ['value' => 1])[0]);
        $this->assertFalse(verifier::compare(['type' => 'canvas_calls', 'method' => 'arc'], ['value' => 0])[0]);
        $this->assertTrue(verifier::compare(['type' => 'canvas_calls', 'method' => 'arc', 'count' => 0], ['value' => 0])[0]);
        $this->assertSame([true, '#4682b4'], verifier::compare($pixel, ['value' => [70, 130, 180, 255]]));
        $this->assertSame([true, '#508cbe'], verifier::compare($pixel, ['value' => [80, 140, 190, 255]]));
        $this->assertFalse(verifier::compare($pixel, ['value' => [70, 130, 220, 255]])[0]);
        $this->assertFalse(verifier::compare(['tolerance' => 0] + $pixel, ['value' => [71, 130, 180, 255]])[0]);
        $this->assertSame([false, 'transparent'], verifier::compare($pixel, ['value' => [0, 0, 0, 0]]));
        $this->assertTrue(verifier::compare(['expected' => 'transparent'] + $pixel, ['value' => [0, 0, 0, 0]])[0]);
        $this->assertFalse(verifier::compare($pixel, ['value' => 'red'])[0]);
        $this->assertSame([0, 0, 0, 255], verifier::parse_colour('rgb(0, 0, 0)'));
        $this->assertSame([255, 0, 170, 255], verifier::parse_colour('#F0a'));
        $this->assertNull(verifier::parse_colour('rgb(300, 0, 0)'));
    }

    /**
     * Weights and invalid checks.
     */
    public function test_weights_and_definitions(): void {
        $verifier = new verifier(['html' => '<p>x</p>', 'css' => '']);
        $result = $verifier->run([
            ['type' => 'dom_exists', 'selector' => 'p', 'weight' => 3],
            ['type' => 'dom_exists', 'selector' => 'h1', 'weight' => 1],
            ['type' => 'nonsense'],
        ]);
        $this->assertEquals(0.75, $result['fraction']);
        $this->assertCount(2, $result['results']);
        $this->assertNull(verifier::definition_error(['type' => 'dom_exists', 'selector' => 'p']));
        $this->assertSame('error_check_type', verifier::definition_error(['type' => 'eval']));
        $this->assertSame('error_check_selector', verifier::definition_error(['type' => 'dom_exists', 'selector' => 'p::after']));
        $this->assertSame('error_check_expected', verifier::definition_error(['type' => 'dom_count', 'selector' => 'p']));
        $this->assertSame('error_check_rule', verifier::definition_error(['type' => 'a11y_check', 'rule' => 'colour']));
        $this->assertSame('error_check_weight', verifier::definition_error(['type' => 'dom_exists', 'selector' => 'p',
            'weight' => -1]));
        $this->assertSame('error_check_function', verifier::definition_error(['type' => 'js_function', 'name' => 'a()',
            'expected' => 1]));
        $this->assertSame('error_check_actions', verifier::definition_error(['type' => 'js_interaction',
            'actions' => [['type' => 'hover', 'selector' => 'a']], 'check' => ['selector' => 'li']]));
        $this->assertSame('error_check_viewport', verifier::definition_error(['type' => 'css_computed', 'selector' => 'p',
            'property' => 'color', 'expected' => 'red', 'viewport' => 'tv']));
    }

    /**
     * The checks of the fake REST API: probes carry no expected value, the server compares state and requests.
     */
    public function test_api_checks(): void {
        $assertions = [
            ['type' => 'api_state', 'resource' => 'todos', 'count' => 2, 'has' => ['title' => 'Buy', 'done' => false],
                'lacks' => ['id' => 3], 'actions' => [['type' => 'click', 'selector' => '#add']]],
            ['type' => 'api_requests', 'method' => 'DELETE', 'path' => '/api/todos/:id', 'status' => 204],
            ['type' => 'api_requests', 'path' => '/api/todos', 'count' => 1],
        ];
        $probes = verifier::probes($assertions);
        $this->assertSame([0, 1, 2], array_keys($probes));
        $this->assertSame('todos', $probes[0]['resource']);
        $this->assertSame([], $probes[1]['actions']);
        $this->assertStringNotContainsString('Buy', json_encode($probes));
        $this->assertStringNotContainsString('204', json_encode($probes));

        $items = [['id' => 1, 'title' => 'Buy', 'done' => false], ['id' => 2, 'title' => 'Sell', 'done' => true]];
        $this->assertTrue(verifier::compare($assertions[0], ['value' => $items])[0]);
        $this->assertFalse(verifier::compare($assertions[0], ['value' => array_slice($items, 0, 1)])[0]);
        $this->assertFalse(verifier::compare($assertions[0], ['value' => array_merge($items, [['id' => 3]])])[0]);
        $this->assertSame([false, ''], verifier::compare($assertions[0], ['value' => 'x']));
        $this->assertSame([null, ''], verifier::compare($assertions[0], null));
        $this->assertSame([false, 'no resource todos'], verifier::compare($assertions[0], ['value' => null,
            'error' => 'no resource todos']));
        $minimum = ['type' => 'api_state', 'resource' => 'todos', 'min' => 3];
        $this->assertFalse(verifier::compare($minimum, ['value' => $items])[0]);

        $log = [
            ['method' => 'GET', 'path' => '/api/todos', 'status' => 200],
            ['method' => 'DELETE', 'path' => '/api/todos/2', 'status' => 204],
            ['method' => 'DELETE', 'path' => '/api/todos/9', 'status' => 404],
            ['method' => 'GET', 'path' => '/api/todos/2/x', 'status' => 404],
        ];
        $this->assertSame([true, '1'], verifier::compare($assertions[1], ['value' => $log]));
        $this->assertSame([true, '1'], verifier::compare($assertions[2], ['value' => $log]));
        $this->assertFalse(verifier::compare($assertions[1], ['value' => array_slice($log, 0, 1)])[0]);
        $any = ['type' => 'api_requests', 'path' => '/api/todos/:id', 'min' => 2];
        $this->assertTrue(verifier::compare($any, ['value' => $log])[0]);

        $this->assertNull(verifier::definition_error($assertions[0]));
        $this->assertNull(verifier::definition_error($assertions[1]));
        $this->assertSame('error_check_path', verifier::definition_error(['type' => 'api_requests', 'path' => 'todos']));
        $this->assertSame('error_check_httpmethod', verifier::definition_error(['type' => 'api_requests',
            'path' => '/api/a', 'method' => 'FETCH']));
        $this->assertSame('error_check_status', verifier::definition_error(['type' => 'api_requests', 'path' => '/api/a',
            'status' => 7]));
        $this->assertSame('error_check_resource', verifier::definition_error(['type' => 'api_state', 'resource' => 'a b',
            'count' => 1]));
        $this->assertSame('error_check_expected', verifier::definition_error(['type' => 'api_state', 'resource' => 'todos']));
        $this->assertSame('error_check_item', verifier::definition_error(['type' => 'api_state', 'resource' => 'todos',
            'has' => ['a', 'b']]));
        $this->assertSame('error_check_actions', verifier::definition_error(['type' => 'api_requests', 'path' => '/api/a',
            'actions' => [['type' => 'hover', 'selector' => 'a']]]));
    }

    /**
     * The checks of cookies, storage and forms: the browser reports what the page did, the server compares.
     */
    public function test_page_data_checks(): void {
        $cookie = ['type' => 'cookie_set', 'name' => 'theme', 'value' => 'dark',
            'actions' => [['type' => 'click', 'selector' => '#b']]];
        $probes = verifier::probes([$cookie]);
        $this->assertSame('cookie_set', $probes[0]['type']);
        $this->assertStringNotContainsString('dark', json_encode($probes));
        $this->assertTrue(verifier::compare($cookie, ['value' => [['name' => 'theme', 'value' => 'dark']]])[0]);
        $this->assertFalse(verifier::compare($cookie, ['value' => [['name' => 'theme', 'value' => 'light']]])[0]);
        $this->assertFalse(verifier::compare($cookie, ['value' => []])[0]);
        $gone = ['type' => 'cookie_set', 'name' => 'theme', 'absent' => true];
        $this->assertTrue(verifier::compare($gone, ['value' => []])[0]);
        $this->assertFalse(verifier::compare($gone, ['value' => [['name' => 'theme', 'value' => 'x']]])[0]);

        $item = ['type' => 'storage_item', 'area' => 'session', 'key' => 'name', 'value' => 'Ana'];
        $data = ['local' => ['name' => 'Ana'], 'session' => ['name' => 'Ana', 'n' => '3']];
        $this->assertTrue(verifier::compare($item, ['value' => $data])[0]);
        $this->assertFalse(verifier::compare($item, ['value' => ['local' => ['name' => 'Ana'], 'session' => []]])[0]);
        $this->assertTrue(verifier::compare(['type' => 'storage_item', 'key' => 'name'], ['value' => $data])[0]);
        $this->assertTrue(verifier::compare(['type' => 'storage_item', 'key' => 'x', 'absent' => true], ['value' => $data])[0]);
        $this->assertFalse(verifier::compare($item, ['value' => 'x'])[0]);

        $form = ['type' => 'form_request', 'method' => 'POST', 'fields' => ['email' => 'a@b.rs', 'agree' => true],
            'actions' => [['type' => 'click', 'selector' => '#go']]];
        $sent = [['method' => 'post', 'action' => '/x', 'fields' => [['email', 'a@b.rs'], ['agree', 'true'], ['n', '1']]]];
        $this->assertTrue(verifier::compare($form, ['value' => $sent])[0]);
        $this->assertFalse(verifier::compare($form, ['value' => [['method' => 'get', 'fields' => $sent[0]['fields']]]])[0]);
        $this->assertFalse(verifier::compare($form, ['value' => [['method' => 'post', 'fields' => [['email', 'x']]]]])[0]);
        $this->assertFalse(verifier::compare($form, ['value' => []])[0]);
        $this->assertSame([null, ''], verifier::compare($form, null));

        $this->assertNull(verifier::definition_error($cookie));
        $this->assertNull(verifier::definition_error($form));
        $this->assertNull(verifier::definition_error($item));
        $this->assertSame('error_check_cookie', verifier::definition_error(['type' => 'cookie_set', 'name' => 'a b']));
        $this->assertSame('error_check_area', verifier::definition_error(['type' => 'storage_item', 'key' => 'a', 'area' => 'x']));
        $this->assertSame('error_check_key', verifier::definition_error(['type' => 'storage_item', 'area' => 'local']));
        $this->assertSame('error_check_actions', verifier::definition_error(['type' => 'form_request']));
        $this->assertSame('error_check_formmethod', verifier::definition_error(['type' => 'form_request', 'method' => 'PUT',
            'actions' => [['type' => 'click', 'selector' => 'b']]]));
        $this->assertSame('error_check_fields', verifier::definition_error(['type' => 'form_request', 'fields' => ['a', 'b'],
            'actions' => [['type' => 'click', 'selector' => 'b']]]));
    }

    /**
     * A whole document and UTF-8 text are read correctly.
     */
    public function test_full_document(): void {
        $html = '<!DOCTYPE html><html lang="sr"><head><title>T</title></head><body><h1>Ђурђевак</h1></body></html>';
        $this->assertTrue((new verifier(['html' => $html]))->check(['type' => 'dom_text', 'selector' => 'h1',
            'expected' => 'Ђурђевак'])[0]);
        $this->assertTrue((new verifier(['html' => $html]))->check(['type' => 'dom_attr', 'selector' => 'html',
            'attribute' => 'lang', 'expected' => 'sr'])[0]);
    }
}
