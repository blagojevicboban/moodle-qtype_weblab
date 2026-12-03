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
 * A small CSS reader for the server-side checks: the style rules of a style sheet with their selectors, declarations
 * and the at-rules (such as @media) that contain them. It does not compute styles; it only answers "is this rule
 * written".
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class css {
    /**
     * The style rules of a style sheet.
     *
     * @param string $css
     * @return array[] each ['selectors' => string[], 'declarations' => [property => value], 'atrules' => string[]]
     *     (selectors with normalised white space, properties in lower case, atrules like "@media (min-width: 768px)")
     */
    public static function rules(string $css): array {
        $css = preg_replace('~/\*.*?(\*/|$)~s', '', $css);
        $rules = [];
        $pos = 0;
        self::block($css, $pos, [], $rules);
        return $rules;
    }

    /**
     * Read rules until the end of the text or a closing brace.
     *
     * @param string $css
     * @param int $pos position, moved past what was read
     * @param string[] $atrules enclosing at-rule preludes
     * @param array $rules collected rules
     */
    private static function block(string $css, int &$pos, array $atrules, array &$rules): void {
        $length = strlen($css);
        while ($pos < $length) {
            $prelude = '';
            while ($pos < $length && !in_array($css[$pos], ['{', '}', ';'], true)) {
                $char = $css[$pos];
                if ($char === '"' || $char === "'") {
                    $end = strpos($css, $char, $pos + 1);
                    $end = $end === false ? $length - 1 : $end;
                    $prelude .= substr($css, $pos, $end - $pos + 1);
                    $pos = $end + 1;
                    continue;
                }
                $prelude .= $char;
                $pos++;
            }
            if ($pos >= $length) {
                return;
            }
            $char = $css[$pos++];
            $prelude = self::squash($prelude);
            if ($char === '}') {
                return;
            }
            if ($char === ';') {
                if ($prelude !== '' && $prelude[0] === '@') {
                    $rules[] = ['selectors' => [], 'declarations' => [], 'atrules' => array_merge($atrules, [$prelude])];
                }
                continue;
            }
            if ($prelude !== '' && $prelude[0] === '@') {
                $name = strtolower(preg_replace('/^(@[\w-]+).*$/s', '$1', $prelude));
                if (in_array($name, ['@media', '@supports', '@container', '@layer', '@document'], true)) {
                    self::block($css, $pos, array_merge($atrules, [$prelude]), $rules);
                } else {
                    // Keyframes, font-face, page: keep the at-rule, skip the contents.
                    $rules[] = ['selectors' => [], 'declarations' => self::declarations(self::body($css, $pos)),
                        'atrules' => array_merge($atrules, [$prelude])];
                }
                continue;
            }
            $selectors = array_values(array_filter(
                array_map([self::class, 'squash'], explode(',', $prelude)),
                fn($s) => $s !== ''
            ));
            $rules[] = ['selectors' => $selectors, 'declarations' => self::declarations(self::body($css, $pos)),
                'atrules' => $atrules];
        }
    }

    /**
     * The text up to the matching closing brace.
     *
     * @param string $css
     * @param int $pos position after "{", moved past "}"
     * @return string
     */
    private static function body(string $css, int &$pos): string {
        $depth = 1;
        $start = $pos;
        $length = strlen($css);
        while ($pos < $length) {
            $char = $css[$pos++];
            if ($char === '{') {
                $depth++;
            } else if ($char === '}' && --$depth === 0) {
                return substr($css, $start, $pos - $start - 1);
            }
        }
        return substr($css, $start);
    }

    /**
     * Declarations of a rule body.
     *
     * @param string $body
     * @return array property (lower case) => value (squashed, without !important)
     */
    private static function declarations(string $body): array {
        $result = [];
        foreach (preg_split('/;(?![^(]*\))/', $body) as $part) {
            $colon = strpos($part, ':');
            if ($colon === false) {
                continue;
            }
            $property = strtolower(trim(substr($part, 0, $colon)));
            $value = self::squash(preg_replace('/!\s*important\s*$/i', '', substr($part, $colon + 1)));
            if ($property !== '' && strpos($property, '{') === false) {
                $result[$property] = $value;
            }
        }
        return $result;
    }

    /**
     * Collapse white space and trim.
     *
     * @param string $text
     * @return string
     */
    public static function squash(string $text): string {
        return trim(preg_replace('/\s+/', ' ', $text));
    }

    /**
     * Normalise a selector for comparison: single spaces, no spaces around combinators.
     *
     * @param string $selector
     * @return string
     */
    public static function normalise_selector(string $selector): string {
        return strtolower(preg_replace('/\s*([>+~,])\s*/', '$1', self::squash($selector)));
    }
}
