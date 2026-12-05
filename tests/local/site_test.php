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
 * Unit tests for sites of several files and their checks.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_weblab\local\site
 * @covers     \qtype_weblab\local\verifier
 */
final class site_test extends \advanced_testcase {
    /**
     * A small site of three pages.
     *
     * @return array
     */
    private static function example(): array {
        return [
            'index.html' => '<nav><a class="active" href="index.html">Home</a> <a href="html/about.html">About</a></nav>' .
                '<h1>Home</h1><a href="https://example.com">out</a> <a href="contact.html#form">Write</a>',
            'contact.html' => "<nav>\n  <a href=\"index.html\">Home</a>\n  <a href=\"html/about.html\">About</a>\n</nav>" .
                '<h1>Contact</h1><form id="form"></form>',
            'css/style.css' => 'nav { display: flex }',
            'html/about.html' => '<nav><a href="../index.html">Home</a> <a aria-current="page" href="about.html">About</a></nav>' .
                '<h2>About</h2>',
            'print.css' => 'h1 { color: black }',
        ];
    }

    /**
     * Run one check on a site.
     *
     * @param array $assertion
     * @param array $changes files to replace
     * @return array [bool, string]
     */
    private function check(array $assertion, array $changes = []): array {
        $this->assertNull(verifier::definition_error($assertion));
        return (new verifier(array_merge(self::example(), $changes)))->check($assertion);
    }

    /**
     * Paths, limits and the order of the files.
     */
    public function test_paths(): void {
        foreach (['index.html', 'css/style.css', 'html/sub/a-b_2.html', 'js/jquery.min.js'] as $path) {
            $this->assertTrue(site::valid_path($path), $path);
        }
        $bad = ['', 'a', '../a.html', '/a.html', 'a/../b.html', '.hidden.html', 'a b.html', 'x.png', 'a//b.js', "a.html\n",
            str_repeat('a', 101) . '.html', 5];
        foreach ($bad as $path) {
            $this->assertFalse(site::valid_path($path), (string) $path);
        }
        $this->assertTrue(site::is_site(['index.html' => '']));
        $this->assertFalse(site::is_site(['html' => '', 'css' => '', 'js' => '']));
        $this->assertFalse(site::is_site(null));
        $files = site::files(['js/a.js' => 'x', 'b.css' => 'y', '../c.html' => 'z', 'd.html' => 5]);
        $this->assertSame(['index.html', 'b.css', 'js/a.js'], array_keys($files));
    }

    /**
     * The files of a response are taken only when all of them are within the limits.
     */
    public function test_decode(): void {
        $this->assertSame(['index.html' => 'a'], site::decode('{"index.html":"a"}'));
        $this->assertNull(site::decode('not json'));
        $this->assertNull(site::decode('{"about.html":"a"}'));
        $this->assertNull(site::decode('{"index.html":"a","../x.html":"b"}'));
        $this->assertNull(site::decode('{"index.html":1}'));
        $this->assertNull(site::decode(json_encode(['index.html' => str_repeat('a', site::MAX_FILE_BYTES + 1)])));
        $many = ['index.html' => ''];
        for ($i = 0; $i < site::MAX_FILES; $i++) {
            $many["p$i.html"] = '';
        }
        $this->assertNull(site::decode(json_encode($many)));
        $big = ['index.html' => ''];
        for ($i = 0; $i < 5; $i++) {
            $big["p$i.html"] = str_repeat('a', site::MAX_FILE_BYTES);
        }
        $this->assertNull(site::decode(json_encode($big)));
    }

    /**
     * Links are resolved as in filter_weblab/engine/site: the same cases as its unit tests.
     */
    public function test_resolve(): void {
        $cases = [
            ['index.html', 'html/a.html', 'html/a.html'],
            ['html/a.html', 'b.html', 'html/b.html'],
            ['html/a.html', './b.html?x=1', 'html/b.html'],
            ['html/a.html', '../index.html', 'index.html'],
            ['html/a.html', '/css/style.css', 'css/style.css'],
            ['html/a.html', '..', 'index.html'],
            ['index.html', 'html/', 'html/index.html'],
            ['index.html', 'html%2Fa.html', 'html/a.html'],
            ['index.html', '100%.html', '100%.html'],
            ['index.html', '../a.html', null],
        ];
        foreach ($cases as [$from, $href, $expected]) {
            $this->assertSame($expected, site::resolve($from, $href)['path'], "$from $href");
        }
        $this->assertSame(['external' => false, 'path' => 'html/a.html', 'hash' => 'top'], site::resolve('html/a.html', '#top'));
        foreach (['http://example.com', 'HTTPS://x', '//x/y', 'mailto:a@b.c', 'data:text/html,x'] as $href) {
            $this->assertTrue(site::resolve('index.html', $href)['external'], $href);
        }
    }

    /**
     * A check of a site looks at its file, index.html when it names none.
     */
    public function test_file_of_a_check(): void {
        $this->assertTrue($this->check(['type' => 'dom_text', 'selector' => 'h1', 'expected' => 'Home'])[0]);
        $this->assertTrue($this->check(['type' => 'dom_text', 'selector' => 'h1', 'expected' => 'Contact',
            'file' => 'contact.html'])[0]);
        $this->assertTrue($this->check(['type' => 'dom_exists', 'selector' => 'h2', 'file' => 'html/about.html'])[0]);
        $this->assertSame([false, 'no file missing.html'], $this->check(['type' => 'dom_exists', 'selector' => 'h1',
            'file' => 'missing.html']));
        $this->assertTrue($this->check(['type' => 'html_valid', 'file' => 'contact.html', 'allow' => ['doctype', 'lang',
            'charset']])[0]);
        // A CSS rule is looked for in every style sheet unless the check names one.
        $rule = ['type' => 'css_rule_exists', 'selector' => 'h1', 'property' => 'color'];
        $this->assertTrue($this->check($rule)[0]);
        $this->assertTrue($this->check($rule + ['file' => 'print.css'])[0]);
        $this->assertFalse($this->check($rule + ['file' => 'css/style.css'])[0]);
        $this->assertSame([false, 'no file x.css'], $this->check($rule + ['file' => 'x.css']));
    }

    /**
     * link_resolves: every link that stays in the site leads to a file and an anchor of it.
     */
    public function test_link_resolves(): void {
        $this->assertSame([true, '3'], $this->check(['type' => 'link_resolves']));
        $this->assertSame([true, '2'], $this->check(['type' => 'link_resolves', 'file' => 'html/about.html']));
        $this->assertSame([false, 'gone.html'], $this->check(
            ['type' => 'link_resolves'],
            ['index.html' => '<a href="contact.html">a</a><a href="gone.html">b</a>']
        ));
        $this->assertSame([false, 'contact.html#nothing'], $this->check(
            ['type' => 'link_resolves'],
            ['index.html' => '<a href="contact.html#nothing">a</a>']
        ));
        // No link of the site at all, or an element that links nowhere.
        $this->assertSame([false, '0'], $this->check(
            ['type' => 'link_resolves'],
            ['index.html' => '<a href="https://example.com">a</a>']
        ));
        $this->assertFalse($this->check(
            ['type' => 'link_resolves', 'selector' => 'nav a'],
            ['index.html' => '<nav><a>x</a></nav>']
        )[0]);
        $this->assertTrue($this->check(
            ['type' => 'link_resolves', 'selector' => 'link, script'],
            ['index.html' => '<link rel="stylesheet" href="css/style.css"><script src="print.css"></script>']
        )[0]);
    }

    /**
     * same_element_on_pages: links are compared by where they lead, class and aria-current are not compared.
     */
    public function test_same_element(): void {
        $nav = ['type' => 'same_element_on_pages', 'selector' => 'nav'];
        $this->assertSame([true, '3'], $this->check($nav));
        $this->assertSame([false, 'html/about.html'], $this->check(
            $nav,
            ['html/about.html' => '<nav><a href="index.html">Home</a> <a href="about.html">About</a></nav>']
        ));
        $this->assertSame([false, 'contact.html'], $this->check($nav, ['contact.html' => '<p>no menu</p>']));
        $this->assertSame([true, '2'], $this->check($nav + ['pages' => ['index.html', 'contact.html']], [
            'html/about.html' => '',
        ]));
        $text = $nav + ['compare' => 'text', 'pages' => ['index.html', 'contact.html']];
        $this->assertTrue($this->check($text, ['contact.html' => '<nav><ul><li>Home</li><li>About</li></ul></nav>'])[0]);
        $this->assertFalse($this->check($text, ['contact.html' => '<nav>Home</nav>'])[0]);
        $this->assertFalse($this->check($nav, ['index.html' => '<h1>x</h1>'])[0]);
    }

    /**
     * Definitions of the checks of a site.
     */
    public function test_definitions(): void {
        $error = fn(array $a) => verifier::definition_error($a);
        $this->assertSame('error_check_file', $error(['type' => 'dom_exists', 'selector' => 'p', 'file' => '../x.html']));
        $this->assertSame('error_check_file', $error(['type' => 'dom_exists', 'selector' => 'p', 'file' => 'a.css']));
        $this->assertSame('error_check_file', $error(['type' => 'css_rule_exists', 'selector' => 'p', 'file' => 'a.html']));
        $this->assertSame('error_check_selector', $error(['type' => 'same_element_on_pages']));
        $this->assertSame('error_check_pages', $error(['type' => 'same_element_on_pages', 'selector' => 'nav',
            'pages' => ['index.html']]));
        $this->assertSame('error_check_compare', $error(['type' => 'same_element_on_pages', 'selector' => 'nav',
            'compare' => 'pixels']));
        $this->assertSame('error_check_selector', $error(['type' => 'link_resolves', 'selector' => 'a::before']));
    }

    /**
     * A browser check says which page to measure.
     */
    public function test_probes(): void {
        $probes = verifier::probes([
            ['type' => 'css_computed', 'selector' => 'nav', 'property' => 'display', 'expected' => 'flex',
                'file' => 'contact.html'],
            ['type' => 'js_function', 'name' => 'f', 'expected' => 1],
        ]);
        $this->assertSame('contact.html', $probes[0]['file']);
        $this->assertArrayNotHasKey('file', $probes[1]);
    }
}
