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
 * When configured by the site administrator, dynamic browser checks are re-executed on the server in an offline,
 * CSP-locked headless Chromium instance instead of relying on client-submitted observations.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class runner {
    /**
     * Whether a headless runner URL and secret are configured.
     *
     * @return bool
     */
    public static function is_configured(): bool {
        $url = trim((string) get_config('qtype_weblab', 'runnerurl'));
        $secret = trim((string) get_config('qtype_weblab', 'runnersecret'));
        return $url !== '' && $secret !== '';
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
     * Execute browser probes on the configured headless runner.
     *
     * @param array $files student files ({html, css, js} or site map)
     * @param array $probes probes by check index
     * @return array|null observations by check index, or null when unavailable/failed
     */
    public static function measure(array $files, array $probes): ?array {
        global $CFG;
        if (empty($probes) || !self::is_configured()) {
            return null;
        }
        require_once($CFG->libdir . '/filelib.php');
        $base = rtrim(trim((string) get_config('qtype_weblab', 'runnerurl')), '/');
        $secret = trim((string) get_config('qtype_weblab', 'runnersecret'));
        $timeout = max(3, min(60, (int) (get_config('qtype_weblab', 'runnertimeout') ?: 15)));

        $body = json_encode(['files' => $files, 'probes' => $probes]);
        if (!is_string($body)) {
            return null;
        }
        $nonce = bin2hex(random_bytes(16));
        $headers = self::sign($body, $secret, (string) ($CFG->wwwroot ?? ''), time(), $nonce);

        $curl = new \curl();
        $curl->setHeader($headers);
        $response = $curl->post($base . '/weblab/probe', $body, [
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
