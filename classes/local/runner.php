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
 * Optional server-side headless browser client (CodeLab Runner POST /weblab/probe).
 *
 * When the site administrator sets a runner or allows the connection key of CodeLab, the browser checks it supports are
 * measured again on that server in an offline, CSP-locked headless Chromium, and that value counts instead of the one
 * the student's browser sent. The files of the answer leave Moodle for it (see the privacy provider). Everything the
 * runner does not support keeps the value of the browser: other types of checks, sites of several files, and exercises
 * with libraries, media or a fake API.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class runner {
    /** @var string[] Checks the runner measures as the browser does. */
    public const TYPES = ['css_computed', 'css_computed_count', 'js_function', 'js_interaction'];

    /** @var int Seconds before the same answer is sent again after the runner failed. */
    public const RETRY_AFTER = 300;

    /**
     * Whether there is a runner to ask: its own URL and secret, or the connection key of CodeLab when the administrator
     * allows its use.
     *
     * @return bool
     */
    public static function is_configured(): bool {
        return self::connection() !== null;
    }

    /**
     * The runner that is asked. The URL and secret of this plugin come first, then the connection key of tiny_codelab.
     *
     * @return array|null keys url, secret and site, or null when there is no runner
     */
    public static function connection(): ?array {
        $url = rtrim(trim((string) get_config('qtype_weblab', 'runnerurl')), '/');
        $secret = trim((string) get_config('qtype_weblab', 'runnersecret'));
        if ($url !== '' && $secret !== '') {
            return ['url' => $url, 'secret' => $secret, 'site' => self::site_id()];
        }
        if (!get_config('qtype_weblab', 'usecodelabkey')) {
            return null;
        }
        return self::decode_key((string) get_config('tiny_codelab', 'cloudkey'));
    }

    /**
     * Read a connection key of CodeLab: base64 of a JSON object with url (wss://...), secret and site. A hosted runner
     * finds the customer by the site of the key, which is not the identifier made from the address of this Moodle.
     *
     * @param string $key
     * @return array|null keys url (https://...), secret and site, or null when the key cannot be used
     */
    public static function decode_key(string $key): ?array {
        $data = json_decode((string) base64_decode(trim($key), true), true);
        if (!is_array($data)) {
            return null;
        }
        $part = fn(string $name): string => is_string($data[$name] ?? null) ? trim($data[$name]) : '';
        // Only an encrypted address: the answers of the students go over the internet.
        if (!preg_match('~^(?:wss|https)://(.+)$~i', rtrim($part('url'), '/'), $m) || $part('secret') === '') {
            return null;
        }
        return ['url' => 'https://' . $m[1], 'secret' => $part('secret'), 'site' => $part('site') ?: self::site_id()];
    }

    /**
     * The identifier of this site for the runner, the same as tiny_codelab uses (a runner may have a secret for each site).
     *
     * @return string first 12 characters of the SHA-1 of the site address
     */
    public static function site_id(): string {
        global $CFG;
        return substr(sha1($CFG->wwwroot), 0, 12);
    }

    /**
     * Sign a request body using the CodeLab Runner HMAC-SHA256 protocol.
     *
     * @param string $body JSON request body
     * @param string $secret shared HMAC secret
     * @param string $site Moodle site identifier
     * @param int $timestamp Unix timestamp in seconds
     * @param string $nonce random 16-64 character nonce
     * @return string[] HTTP headers
     */
    public static function sign(string $body, string $secret, string $site, int $timestamp, string $nonce): array {
        $signed = $timestamp . "\n" . $nonce . "\n" . $body;
        $raw = hash_hmac('sha256', $signed, $secret, true);
        $sig = rtrim(strtr(base64_encode($raw), '+/', '-_'), '=');
        return [
            'Content-Type: application/json',
            'X-CodeLab-Site: ' . $site,
            'X-CodeLab-Time: ' . $timestamp,
            'X-CodeLab-Nonce: ' . $nonce,
            'X-CodeLab-Signature: ' . $sig,
        ];
    }

    /**
     * Whether the runner shows the exercise as the browser does: three files, without libraries, media or a fake API.
     *
     * @param array $config the configuration of the question
     * @return bool
     */
    public static function supports_exercise(array $config): bool {
        return !site::is_site($config['files'] ?? null) && empty($config['libs']) && empty($config['media']) &&
            empty($config['api']);
    }

    /**
     * The probes the runner can measure.
     *
     * @param array $probes probes by check index
     * @return array the same keys, only the supported types
     */
    public static function supported_probes(array $probes): array {
        return array_filter($probes, fn($probe) => in_array($probe['type'] ?? '', self::TYPES, true));
    }

    /**
     * The observations that count: the runner's for what it measured, the browser's for everything else.
     *
     * @param array $observations what the browser of the student sent, by check index
     * @param array $files student files (html, css, js)
     * @param array $probes all probes of the question by check index
     * @param array $config the configuration of the question
     * @return array observations by check index
     */
    public static function verify(array $observations, array $files, array $probes, array $config): array {
        if (!self::is_configured() || !self::supports_exercise($config)) {
            return $observations;
        }
        $sent = self::supported_probes($probes);
        $measured = $sent ? self::measure($files, $sent) : null;
        return $measured === null ? $observations : self::merge($observations, $sent, $measured);
    }

    /**
     * Put the measurements of the runner over those of the browser.
     *
     * @param array $observations of the browser, by check index
     * @param array $sent the probes the runner got
     * @param array $measured the answer of the runner, by check index
     * @return array
     */
    public static function merge(array $observations, array $sent, array $measured): array {
        foreach (array_keys($sent) as $index) {
            $value = $measured[$index] ?? null;
            if (!is_array($value) || !array_key_exists('value', $value)) {
                // The page ran but did not report: the value of the browser must not take its place.
                $value = ['value' => null, 'error' => 'not measured'];
            }
            if (($value['error'] ?? '') !== 'unsupported') {
                $observations[$index] = $value;
            }
        }
        return $observations;
    }

    /**
     * Measure probes on the runner, or read the earlier measurement of the same files from the cache.
     *
     * A review shows the checks on every page view, so without the cache each view would start a browser on the runner.
     *
     * @param array $files student files
     * @param array $probes probes by check index
     * @return array|null observations by check index, or null when unavailable/failed
     */
    public static function measure(array $files, array $probes): ?array {
        $connection = self::connection();
        if (empty($probes) || $connection === null) {
            return null;
        }
        $body = json_encode(['files' => (object) $files, 'probes' => (object) $probes]);
        if (!is_string($body)) {
            return null;
        }
        $cache = \cache::make('qtype_weblab', 'observations');
        $key = sha1($connection['url'] . "\n" . $body);
        $known = $cache->get($key);
        if (is_array($known) && ($known['measured'] !== null || $known['time'] > time() - self::RETRY_AFTER)) {
            return $known['measured'];
        }
        $measured = self::request($body, $connection);
        $cache->set($key, ['time' => time(), 'measured' => $measured]);
        return $measured;
    }

    /**
     * Send one signed request to the runner.
     *
     * @param string $body JSON request body
     * @param array $connection keys url, secret and site
     * @return array|null observations by check index, or null when the runner is not available or refused the request
     */
    private static function request(string $body, array $connection): ?array {
        global $CFG;
        require_once($CFG->libdir . '/filelib.php');
        $timeout = max(3, min(60, (int) (get_config('qtype_weblab', 'runnertimeout') ?: 15)));
        $nonce = bin2hex(random_bytes(16));
        $headers = self::sign($body, $connection['secret'], $connection['site'], time(), $nonce);

        $curl = new \curl();
        $curl->setHeader($headers);
        $response = $curl->post($connection['url'] . '/weblab/probe', $body, [
            'CURLOPT_TIMEOUT' => $timeout,
            'CURLOPT_CONNECTTIMEOUT' => min(5, $timeout),
        ]);
        if ($curl->get_errno()) {
            return null;
        }
        $info = $curl->get_info();
        if (($info['http_code'] ?? 0) !== 200) {
            return null;
        }
        $decoded = json_decode((string) $response, true);
        if (!is_array($decoded) || empty($decoded['ok']) || !is_array($decoded['observations'] ?? null)) {
            return null;
        }
        return $decoded['observations'];
    }
}
