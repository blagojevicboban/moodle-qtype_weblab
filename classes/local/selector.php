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
 * Translates CSS selectors into XPath 1.0 for the server-side checks.
 *
 * Supported: type and universal selectors, #id, .class, attribute selectors ([a], [a=v], [a~=v], [a^=v], [a$=v],
 * [a*=v], [a|=v]), the combinators descendant, >, + and ~, selector lists, and the pseudo-classes :first-child,
 * :last-child, :only-child, :nth-child(n), :empty and :not(simple selector). Element names match without case, as in
 * HTML. Anything else throws an \InvalidArgumentException.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class selector {
    /** @var string The selector being translated. */
    private string $text;

    /** @var int Current position in $text. */
    private int $pos = 0;

    /**
     * Translate a selector (list) into an XPath expression relative to the document.
     *
     * @param string $selector CSS selector
     * @return string XPath
     * @throws \InvalidArgumentException for an empty or unsupported selector
     */
    public static function to_xpath(string $selector): string {
        $parser = new self();
        $parser->text = trim($selector);
        if ($parser->text === '') {
            throw new \InvalidArgumentException('empty selector');
        }
        $parts = [];
        do {
            $parser->skip_space();
            $parts[] = $parser->complex();
            $parser->skip_space();
        } while ($parser->eat(','));
        if ($parser->pos < strlen($parser->text)) {
            throw new \InvalidArgumentException('unsupported selector near: ' . substr($parser->text, $parser->pos));
        }
        return implode(' | ', $parts);
    }

    /**
     * Whether a selector is supported.
     *
     * @param string $selector
     * @return bool
     */
    public static function is_supported(string $selector): bool {
        try {
            self::to_xpath($selector);
            return true;
        } catch (\InvalidArgumentException $e) {
            return false;
        }
    }

    /**
     * A complex selector: compound selectors joined by combinators.
     *
     * @return string
     */
    private function complex(): string {
        $xpath = '//' . $this->compound();
        while (true) {
            $hadspace = $this->skip_space();
            $char = $this->peek();
            if ($char === '>' || $char === '+' || $char === '~') {
                $this->pos++;
                $this->skip_space();
                $next = $this->compound();
                if ($char === '>') {
                    $xpath .= '/' . $next;
                } else if ($char === '+') {
                    $xpath .= '/following-sibling::*[1]/self::' . $next;
                } else {
                    $xpath .= '/following-sibling::' . $next;
                }
            } else if ($hadspace && $char !== '' && $char !== ',') {
                $xpath .= '//' . $this->compound();
            } else {
                return $xpath;
            }
        }
    }

    /**
     * A compound selector: an optional type selector followed by id, class, attribute and pseudo-class selectors.
     *
     * @return string an XPath step, such as *[...][...]
     */
    private function compound(): string {
        $tests = [];
        $name = $this->identifier();
        $element = '*';
        if ($name !== '') {
            $tests[] = 'translate(local-name(), "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz") = ' .
                self::literal(strtolower($name));
        } else if ($this->eat('*')) {
            $element = '*';
        }
        while (true) {
            $test = $this->simple();
            if ($test === null) {
                break;
            }
            $tests[] = $test;
        }
        if ($name === '' && !$tests && $element === '*' && !$this->last_was_star()) {
            throw new \InvalidArgumentException('unsupported selector near: ' . substr($this->text, $this->pos));
        }
        return $element . implode('', array_map(fn($t) => '[' . $t . ']', $tests));
    }

    /**
     * Whether the character before the current position is a universal selector.
     *
     * @return bool
     */
    private function last_was_star(): bool {
        return $this->pos > 0 && $this->text[$this->pos - 1] === '*';
    }

    /**
     * One id, class, attribute or pseudo-class selector as an XPath predicate, or null when none follows.
     *
     * @return string|null
     */
    private function simple(): ?string {
        $char = $this->peek();
        if ($char === '#') {
            $this->pos++;
            return '@id = ' . self::literal($this->required_identifier());
        }
        if ($char === '.') {
            $this->pos++;
            return 'contains(concat(" ", normalize-space(@class), " "), ' .
                self::literal(' ' . $this->required_identifier() . ' ') . ')';
        }
        if ($char === '[') {
            $this->pos++;
            return $this->attribute();
        }
        if ($char === ':') {
            $this->pos++;
            return $this->pseudo();
        }
        return null;
    }

    /**
     * An attribute selector after "[".
     *
     * @return string
     */
    private function attribute(): string {
        $this->skip_space();
        $name = strtolower($this->required_identifier());
        $this->skip_space();
        if ($this->eat(']')) {
            return '@' . $name;
        }
        $op = '';
        foreach (['~=', '^=', '$=', '*=', '|=', '='] as $candidate) {
            if (substr($this->text, $this->pos, strlen($candidate)) === $candidate) {
                $op = $candidate;
                $this->pos += strlen($candidate);
                break;
            }
        }
        if ($op === '') {
            throw new \InvalidArgumentException('bad attribute selector');
        }
        $this->skip_space();
        $value = $this->value();
        $this->skip_space();
        $this->eat('i');
        $this->skip_space();
        if (!$this->eat(']')) {
            throw new \InvalidArgumentException('bad attribute selector');
        }
        $attr = '@' . $name;
        $lit = self::literal($value);
        switch ($op) {
            case '=':
                return "$attr = $lit";
            case '~=':
                return 'contains(concat(" ", normalize-space(' . $attr . '), " "), ' . self::literal(" $value ") . ')';
            case '^=':
                return "starts-with($attr, $lit)";
            case '$=':
                return "substring($attr, string-length($attr) - " . (strlen($value) - 1) . ") = $lit";
            case '*=':
                return "contains($attr, $lit)";
            default:
                return "($attr = $lit or starts-with($attr, " . self::literal($value . '-') . '))';
        }
    }

    /**
     * A pseudo-class after ":".
     *
     * @return string
     */
    private function pseudo(): string {
        $name = strtolower($this->required_identifier());
        switch ($name) {
            case 'first-child':
                return 'not(preceding-sibling::*)';
            case 'last-child':
                return 'not(following-sibling::*)';
            case 'only-child':
                return 'not(preceding-sibling::*) and not(following-sibling::*)';
            case 'empty':
                return 'not(*) and not(text())';
            case 'nth-child':
                $arg = trim($this->argument());
                if (!preg_match('/^\d+$/', $arg)) {
                    throw new \InvalidArgumentException('only :nth-child(number) is supported');
                }
                return 'count(preceding-sibling::*) = ' . ((int) $arg - 1);
            case 'not':
                $inner = trim($this->argument());
                $sub = new self();
                $sub->text = $inner;
                $step = $sub->compound();
                if ($sub->pos < strlen($inner)) {
                    throw new \InvalidArgumentException(':not() takes one compound selector');
                }
                return 'not(self::' . $step . ')';
            default:
                throw new \InvalidArgumentException('unsupported pseudo-class :' . $name);
        }
    }

    /**
     * The text between "(" and the matching ")".
     *
     * @return string
     */
    private function argument(): string {
        if (!$this->eat('(')) {
            throw new \InvalidArgumentException('missing (');
        }
        $depth = 1;
        $start = $this->pos;
        while ($this->pos < strlen($this->text)) {
            $char = $this->text[$this->pos++];
            if ($char === '(') {
                $depth++;
            } else if ($char === ')' && --$depth === 0) {
                return substr($this->text, $start, $this->pos - $start - 1);
            }
        }
        throw new \InvalidArgumentException('missing )');
    }

    /**
     * A quoted string or an identifier.
     *
     * @return string
     */
    private function value(): string {
        $quote = $this->peek();
        if ($quote === '"' || $quote === "'") {
            $end = strpos($this->text, $quote, $this->pos + 1);
            if ($end === false) {
                throw new \InvalidArgumentException('unclosed string');
            }
            $value = substr($this->text, $this->pos + 1, $end - $this->pos - 1);
            $this->pos = $end + 1;
            return $value;
        }
        return $this->required_identifier();
    }

    /**
     * An identifier (letters, digits, hyphen, underscore, non-ASCII), possibly empty.
     *
     * @return string
     */
    private function identifier(): string {
        if (preg_match('/\G-?[A-Za-z_\x80-\xff][A-Za-z0-9_\-\x80-\xff]*/', $this->text, $m, 0, $this->pos)) {
            $this->pos += strlen($m[0]);
            return $m[0];
        }
        return '';
    }

    /**
     * An identifier that must be there.
     *
     * @return string
     */
    private function required_identifier(): string {
        $name = $this->identifier();
        if ($name === '') {
            throw new \InvalidArgumentException('name expected near: ' . substr($this->text, $this->pos));
        }
        return $name;
    }

    /**
     * Skip white space.
     *
     * @return bool whether there was any
     */
    private function skip_space(): bool {
        $start = $this->pos;
        while ($this->pos < strlen($this->text) && ctype_space($this->text[$this->pos])) {
            $this->pos++;
        }
        return $this->pos > $start;
    }

    /**
     * The current character, or '' at the end.
     *
     * @return string
     */
    private function peek(): string {
        return $this->pos < strlen($this->text) ? $this->text[$this->pos] : '';
    }

    /**
     * Consume a character when it is next.
     *
     * @param string $char
     * @return bool
     */
    private function eat(string $char): bool {
        if ($this->peek() === $char) {
            $this->pos++;
            return true;
        }
        return false;
    }

    /**
     * An XPath string literal for any text.
     *
     * @param string $value
     * @return string
     */
    public static function literal(string $value): string {
        if (strpos($value, '"') === false) {
            return '"' . $value . '"';
        }
        if (strpos($value, "'") === false) {
            return "'" . $value . "'";
        }
        return 'concat("' . str_replace('"', '", \'"\', "', $value) . '")';
    }
}
