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
 * A check of the HTML as written: the mistakes a browser repairs silently. It is not a full validator.
 *
 * Elements whose end tag HTML allows to leave out (p, li, td and others) are never reported for that. This is the
 * server twin of filter_weblab/engine/htmlcheck; tests/fixtures/html-check.json keeps them equal.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class htmlcheck {
    /** @var string[] Every rule of the check. */
    public const RULES = ['unclosed', 'misnested', 'stray_end', 'void_end', 'self_closing', 'p_block', 'comment',
        'duplicate_id', 'duplicate_attr', 'doctype', 'charset', 'lang'];

    /** @var int At most this many problems are reported. */
    public const MAX = 50;

    /** @var string Elements without an end tag. */
    private const VOIDS = 'area base br col embed hr img input link meta source track wbr';

    /** @var string Elements whose end tag may be left out. */
    private const OPTIONAL = 'p li dt dd tr td th thead tbody tfoot option optgroup colgroup caption rt rp html head body';

    /** @var string Elements whose content is text. */
    private const RAW = 'script style textarea title';

    /** @var string Elements that end a paragraph. */
    private const BLOCK = 'address article aside blockquote details dialog div dl fieldset figcaption figure footer form ' .
        'h1 h2 h3 h4 h5 h6 header hr main nav ol p pre section table ul';

    /** @var string[] A start tag of the key closes these open elements first. */
    private const CLOSES = [
        'li' => 'li',
        'dt' => 'dt dd',
        'dd' => 'dt dd',
        'tr' => 'tr td th caption colgroup',
        'td' => 'td th',
        'th' => 'td th',
        'thead' => 'tr td th caption colgroup',
        'tbody' => 'tr td th thead tbody caption colgroup',
        'tfoot' => 'tr td th thead tbody caption colgroup',
        'option' => 'option',
        'optgroup' => 'option optgroup',
        'body' => 'head',
    ];

    /** @var array Open elements: ['name', 'line']. */
    private array $stack = [];

    /** @var array Problems found. */
    private array $problems = [];

    /** @var array Ids seen. */
    private array $ids = [];

    /** @var int[] Elements already closed for the author, whose own end tag is then not reported again. */
    private array $early = [];

    /** @var array Paragraphs a block element ended: ['line', 'tag'] of those elements. */
    private array $ended = [];

    /**
     * Check the HTML.
     *
     * @param string $html
     * @return array problems in the order of the lines, each ['rule', 'line', 'tag', 'other']
     */
    public static function check(string $html): array {
        $list = self::tokens($html);
        $checker = new self();
        foreach ($list as $token) {
            if ($token['type'] === 'start') {
                $checker->start($token);
            } else if ($token['type'] === 'end') {
                $checker->end($token);
            } else if ($token['type'] === 'comment') {
                $checker->report('comment', $token['line']);
            } else if ($token['type'] === 'rawopen') {
                $checker->report('unclosed', $token['line'], $token['name']);
                $checker->stack = array_values(array_filter(
                    $checker->stack,
                    fn($e) => !($e['name'] === $token['name'] && $e['line'] === $token['line'])
                ));
            }
        }
        foreach ($checker->stack as $element) {
            if (!self::in($element['name'], self::OPTIONAL)) {
                $checker->report('unclosed', $element['line'], $element['name']);
            }
        }
        $checker->page($list);
        // The sort of PHP is stable: problems of one line stay in the order in which they were found.
        $problems = $checker->problems;
        usort($problems, fn($a, $b) => $a['line'] <=> $b['line']);
        return array_slice($problems, 0, self::MAX);
    }

    /**
     * Whether a name is in a space-separated list.
     *
     * @param string $name
     * @param string $list
     * @return bool
     */
    private static function in(string $name, string $list): bool {
        return in_array($name, explode(' ', $list), true);
    }

    /**
     * Split the HTML into start tags, end tags and open comments, with their line numbers.
     *
     * @param string $html
     * @return array tokens: ['type', 'name', 'line', and for tags 'attributes' and 'selfclosing']
     */
    private static function tokens(string $html): array {
        $out = [];
        $line = 1;
        $counted = 0;
        $lineat = function (int $pos) use ($html, &$line, &$counted): int {
            if ($pos > $counted) {
                $line += substr_count($html, "\n", $counted, $pos - $counted);
                $counted = $pos;
            }
            return $line;
        };
        $at = strpos($html, '<');
        while ($at !== false) {
            if (substr($html, $at, 4) === '<!--') {
                $end = strpos($html, '-->', $at + 4);
                if ($end === false) {
                    $out[] = ['type' => 'comment', 'name' => '', 'line' => $lineat($at)];
                    break;
                }
                $at = strpos($html, '<', $end + 3);
                continue;
            }
            if (!preg_match('~\G<(/?)([A-Za-z][^\s/>]*)~u', $html, $tag, 0, $at)) {
                if (strcasecmp(substr($html, $at, 9), '<!doctype') === 0) {
                    $out[] = ['type' => 'doctype', 'name' => '', 'line' => $lineat($at)];
                }
                $at = strpos($html, '<', $at + 1);
                continue;
            }
            [$token, $pos] = self::tag($html, $at + strlen($tag[0]));
            $token = ['type' => $tag[1] !== '' ? 'end' : 'start', 'name' => \core_text::strtolower($tag[2]),
                'line' => $lineat($at)] + $token;
            if ($pos === null) {
                // The tag runs to the end of the file.
                $out[] = ['type' => 'rawopen', 'name' => $token['name'], 'line' => $token['line']];
                break;
            }
            $out[] = $token;
            if ($token['type'] === 'start' && self::in($token['name'], self::RAW) && !$token['selfclosing']) {
                if (!preg_match('~</' . $token['name'] . '[\s/>]~iu', $html, $found, PREG_OFFSET_CAPTURE, $pos)) {
                    $out[] = ['type' => 'rawopen', 'name' => $token['name'], 'line' => $token['line']];
                    break;
                }
                $pos = $found[0][1];
            }
            $at = strpos($html, '<', $pos);
        }
        return $out;
    }

    /**
     * Read the attributes of a tag and its end.
     *
     * @param string $html
     * @param int $pos position after the name of the tag
     * @return array [['attributes', 'selfclosing'], position after the tag or null when the tag does not end]
     */
    private static function tag(string $html, int $pos): array {
        $attributes = [];
        $end = '~\G[\s/]*>~u';
        $attribute = '~\G[\s/]*([^\s"\'>/=]+)(?:\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s>]+)))?~u';
        while (!preg_match($end, $html, $closed, 0, $pos)) {
            if (!preg_match($attribute, $html, $m, PREG_UNMATCHED_AS_NULL, $pos)) {
                return [['attributes' => $attributes, 'selfclosing' => false], null];
            }
            $attributes[] = ['name' => \core_text::strtolower($m[1]), 'value' => $m[2] ?? $m[3] ?? $m[4] ?? ''];
            $pos += strlen($m[0]);
        }
        $token = ['attributes' => $attributes, 'selfclosing' => strpos($closed[0], '/') !== false];
        return [$token, $pos + strlen($closed[0])];
    }

    /**
     * Add a problem.
     *
     * @param string $rule
     * @param int $line
     * @param string $tag
     * @param string $other
     */
    private function report(string $rule, int $line, string $tag = '', string $other = ''): void {
        $this->problems[] = ['rule' => $rule, 'line' => $line, 'tag' => $tag, 'other' => $other];
    }

    /**
     * Check the attributes of a start tag.
     *
     * @param array $token
     */
    private function attributes(array $token): void {
        $seen = [];
        foreach ($token['attributes'] as $attribute) {
            $name = $attribute['name'];
            if (isset($seen['$' . $name])) {
                $this->report('duplicate_attr', $token['line'], $token['name'], $name);
                continue;
            }
            $seen['$' . $name] = true;
            if ($name === 'id' && $attribute['value'] !== '') {
                if (isset($this->ids['$' . $attribute['value']])) {
                    $this->report('duplicate_id', $token['line'], $token['name'], $attribute['value']);
                }
                $this->ids['$' . $attribute['value']] = true;
            }
        }
    }

    /**
     * The name of the innermost open element.
     *
     * @return string empty when none is open
     */
    private function top(): string {
        return $this->stack ? $this->stack[count($this->stack) - 1]['name'] : '';
    }

    /**
     * Handle a start tag.
     *
     * @param array $token
     */
    private function start(array $token): void {
        $this->attributes($token);
        $name = $token['name'];
        $foreign = (bool) array_filter($this->stack, fn($e) => $e['name'] === 'svg' || $e['name'] === 'math');
        if (!$foreign) {
            if (isset(self::CLOSES[$name])) {
                while ($this->stack && self::in($this->top(), self::CLOSES[$name])) {
                    array_pop($this->stack);
                }
            }
            if (self::in($name, self::BLOCK) && $this->top() === 'p') {
                array_pop($this->stack);
                if ($name !== 'p') {
                    $this->ended[] = ['line' => $token['line'], 'tag' => $name];
                }
            }
        }
        if (self::in($name, self::VOIDS)) {
            return;
        }
        if ($token['selfclosing']) {
            if (!$foreign && $name !== 'svg' && $name !== 'math') {
                // Reported once: the end tag the author may have written too is then not reported.
                $this->report('self_closing', $token['line'], $name);
                $this->early[$name] = ($this->early[$name] ?? 0) + 1;
            }
            return;
        }
        $this->stack[] = ['name' => $name, 'line' => $token['line']];
    }

    /**
     * Handle an end tag.
     *
     * @param array $token
     */
    private function end(array $token): void {
        $name = $token['name'];
        if (self::in($name, self::VOIDS)) {
            $this->report('void_end', $token['line'], $name);
            return;
        }
        $index = count($this->stack) - 1;
        while ($index >= 0 && $this->stack[$index]['name'] !== $name) {
            $index--;
        }
        if ($index < 0) {
            if ($name === 'p' && $this->ended) {
                $block = array_shift($this->ended);
                $this->report('p_block', $block['line'], $block['tag']);
            } else if (!empty($this->early[$name])) {
                $this->early[$name]--;
            } else {
                $this->report('stray_end', $token['line'], $name);
            }
            return;
        }
        foreach (array_slice(array_splice($this->stack, $index), 1) as $element) {
            if (!self::in($element['name'], self::OPTIONAL)) {
                $this->report('misnested', $element['line'], $element['name'], $name);
                $this->early[$element['name']] = ($this->early[$element['name']] ?? 0) + 1;
            }
        }
    }

    /**
     * The checks of a whole page; a fragment of a page (what most exercises hold) needs none of them.
     *
     * @param array $list the tokens
     */
    private function page(array $list): void {
        $starts = array_values(array_filter($list, fn($t) => $t['type'] === 'start'));
        $roots = array_values(array_filter($starts, fn($t) => $t['name'] === 'html'));
        $root = $roots[0] ?? null;
        $doctype = (bool) array_filter($list, fn($t) => $t['type'] === 'doctype');
        if (!$root && !$doctype) {
            return;
        }
        if (!$doctype) {
            $this->report('doctype', 1);
        }
        $charset = false;
        foreach ($starts as $token) {
            foreach ($token['name'] === 'meta' ? $token['attributes'] : [] as $a) {
                $charset = $charset || $a['name'] === 'charset' ||
                    ($a['name'] === 'content' && stripos($a['value'], 'charset=') !== false);
            }
        }
        if (!$charset) {
            $this->report('charset', 1);
        }
        if (!$root || !array_filter($root['attributes'], fn($a) => $a['name'] === 'lang' && $a['value'] !== '')) {
            $this->report('lang', $root['line'] ?? 1);
        }
    }
}
