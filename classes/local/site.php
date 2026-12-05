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
 * A site of several files: a map of paths ("index.html", "html/contact.html", "css/style.css") to their text.
 *
 * This is the server twin of filter_weblab/engine/site: the same paths, limits and rules for links. A path is only
 * ever looked up among the keys of the map, never used as a path of a file system.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class site {
    /** @var int At most this many files. */
    public const MAX_FILES = 30;

    /** @var int Largest size of one file in bytes. */
    public const MAX_FILE_BYTES = 262144;

    /** @var int Largest size of all files together in bytes. */
    public const MAX_BYTES = 1048576;

    /** @var int Longest path. */
    public const MAX_PATH = 100;

    /** @var string The page a site starts with. */
    public const HOME = 'index.html';

    /** @var string[] Ways the style sheet and script of an exercise are added to the pages. */
    public const LINK_MODES = ['auto', 'manual'];

    /** @var string A path of a file of a site. */
    private const PATH = '~^(?:[A-Za-z0-9_][A-Za-z0-9_.-]*/)*[A-Za-z0-9_][A-Za-z0-9_.-]*\.(?:html|css|js)$~D';

    /**
     * Whether files are a site (a map of paths) rather than the three files html, css and js.
     *
     * @param mixed $files
     * @return bool
     */
    public static function is_site($files): bool {
        if (!is_array($files)) {
            return false;
        }
        foreach (array_keys($files) as $key) {
            if (strpos((string) $key, '.') !== false) {
                return true;
            }
        }
        return false;
    }

    /**
     * Whether a path may name a file of a site.
     *
     * @param mixed $path
     * @return bool
     */
    public static function valid_path($path): bool {
        return is_string($path) && strlen($path) <= self::MAX_PATH && preg_match(self::PATH, $path) === 1;
    }

    /**
     * The kind of a file by its name.
     *
     * @param string $path
     * @return string html, css or js
     */
    public static function kind(string $path): string {
        return substr($path, strrpos($path, '.') + 1);
    }

    /**
     * The paths in the order they are listed: index.html first, then the files of the root, then by folder.
     *
     * @param string[] $paths
     * @return string[]
     */
    public static function sort_paths(array $paths): array {
        $rank = fn($p) => $p === self::HOME ? 0 : 1 + (int) (strpos($p, '/') !== false);
        usort($paths, fn($a, $b) => ($rank($a) <=> $rank($b)) ?: strcmp($a, $b));
        return $paths;
    }

    /**
     * The files of a site reduced to valid paths with text, at most MAX_FILES of them, always with index.html.
     *
     * @param array $files
     * @return array path => text, in the order of sort_paths()
     */
    public static function files(array $files): array {
        $paths = array_filter(
            array_map('strval', array_keys($files)),
            fn($p) => $p !== self::HOME && self::valid_path($p) && is_string($files[$p])
        );
        $result = [self::HOME => is_string($files[self::HOME] ?? null) ? $files[self::HOME] : ''];
        foreach (array_slice(self::sort_paths(array_values($paths)), 0, self::MAX_FILES - 1) as $path) {
            $result[$path] = $files[$path];
        }
        return $result;
    }

    /**
     * The three files of an exercise as a site.
     *
     * @param array $files ['html' => ..., 'css' => ..., 'js' => ...]
     * @return array
     */
    public static function from_classic(array $files): array {
        return [
            self::HOME => (string) ($files['html'] ?? ''),
            'style.css' => (string) ($files['css'] ?? ''),
            'script.js' => (string) ($files['js'] ?? ''),
        ];
    }

    /**
     * Whether files are a site within every limit, with nothing that files() would drop.
     *
     * @param mixed $files
     * @return bool
     */
    public static function is_valid($files): bool {
        if (!is_array($files) || !isset($files[self::HOME]) || count($files) > self::MAX_FILES) {
            return false;
        }
        $total = 0;
        foreach ($files as $path => $text) {
            if (!self::valid_path((string) $path) || !is_string($text) || strlen($text) > self::MAX_FILE_BYTES) {
                return false;
            }
            $total += strlen($text);
        }
        return $total <= self::MAX_BYTES;
    }

    /**
     * Read the files of a site from JSON.
     *
     * @param mixed $json
     * @return array|null the files, null when the JSON is not a valid site
     */
    public static function decode($json): ?array {
        // JSON may write one byte of text as six ("\u0000"), so the text is longer than the files in it.
        if (!is_string($json) || strlen($json) > 6 * self::MAX_BYTES + 8192) {
            return null;
        }
        $files = json_decode($json, true);
        return self::is_valid($files) ? self::files($files) : null;
    }

    /**
     * Where a link of a page leads.
     *
     * @param string $from path of the page that holds the link
     * @param string $href as written
     * @return array ['external' => bool, 'path' => string|null (null when it cannot name a file), 'hash' => string]
     */
    public static function resolve(string $from, string $href): array {
        $text = preg_replace('~^[\s\x{A0}\x{FEFF}]+|[\s\x{A0}\x{FEFF}]+$~u', '', $href) ?? trim($href);
        if (preg_match('~^(?:[A-Za-z][A-Za-z0-9+.-]*:|//)~', $text)) {
            return ['external' => true, 'path' => null, 'hash' => ''];
        }
        $hash = '';
        $mark = strpos($text, '#');
        if ($mark !== false) {
            $hash = substr($text, $mark + 1);
            $text = substr($text, 0, $mark);
        }
        $text = explode('?', $text)[0];
        if ($text === '') {
            return ['external' => false, 'path' => $from, 'hash' => $hash];
        }
        // As decodeURIComponent: text with a lone "%" or bytes that are not UTF-8 is taken as written.
        if (!preg_match('~%(?![0-9A-Fa-f]{2})~', $text) && preg_match('//u', rawurldecode($text))) {
            $text = rawurldecode($text);
        }
        $parts = $text[0] === '/' ? [] : array_slice(explode('/', $from), 0, -1);
        $segments = explode('/', $text);
        foreach ($segments as $segment) {
            if ($segment === '..') {
                if (!$parts) {
                    return ['external' => false, 'path' => null, 'hash' => $hash];
                }
                array_pop($parts);
            } else if ($segment !== '' && $segment !== '.') {
                $parts[] = $segment;
            }
        }
        if (in_array(end($segments), ['', '.', '..'], true)) {
            $parts[] = self::HOME;
        }
        return ['external' => false, 'path' => implode('/', $parts), 'hash' => $hash];
    }
}
