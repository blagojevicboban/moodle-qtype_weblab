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
 * Unit tests for the optional headless runner client.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_weblab\local\runner
 */
final class runner_test extends \advanced_testcase {
    /**
     * Configuration check requires both URL and secret.
     */
    public function test_is_configured(): void {
        $this->resetAfterTest();
        $this->assertFalse(runner::is_configured());

        set_config('runnerurl', 'https://runner.example.com', 'qtype_weblab');
        $this->assertFalse(runner::is_configured());

        set_config('runnersecret', 'top-secret', 'qtype_weblab');
        $this->assertTrue(runner::is_configured());
    }

    /**
     * The connection key of CodeLab is used only when the administrator allows it, with the site of the key.
     */
    public function test_connection_key_of_codelab(): void {
        $this->resetAfterTest();
        $key = base64_encode(json_encode(['url' => 'wss://cloud.example.com/', 'site' => 'school-1', 'secret' => 'key-secret']));
        set_config('cloudkey', $key, 'tiny_codelab');
        $this->assertNull(runner::connection());

        set_config('usecodelabkey', 1, 'qtype_weblab');
        $this->assertSame(
            ['url' => 'https://cloud.example.com', 'secret' => 'key-secret', 'site' => 'school-1'],
            runner::connection()
        );
        $this->assertTrue(runner::is_configured());

        // The runner of this plugin comes first.
        set_config('runnerurl', 'https://runner.example.com/', 'qtype_weblab');
        set_config('runnersecret', 'top-secret', 'qtype_weblab');
        $this->assertSame(
            ['url' => 'https://runner.example.com', 'secret' => 'top-secret', 'site' => runner::site_id()],
            runner::connection()
        );
    }

    /**
     * Keys that cannot be used: empty, damaged, without a secret, or with an address that is not encrypted.
     */
    public function test_unusable_connection_keys(): void {
        $encode = fn(array $data): string => base64_encode(json_encode($data));
        $this->assertNull(runner::decode_key(''));
        $this->assertNull(runner::decode_key('not a key'));
        $this->assertNull(runner::decode_key($encode(['url' => 'wss://cloud.example.com'])));
        $this->assertNull(runner::decode_key($encode(['url' => 'ws://cloud.example.com', 'secret' => 's'])));
        $this->assertNull(runner::decode_key($encode(['url' => ['wss://a'], 'secret' => 's'])));
        $this->assertSame(runner::site_id(), runner::decode_key($encode(['url' => 'wss://a.example', 'secret' => 's']))['site']);
    }

    /**
     * Request signing matches CodeLab Runner HMAC-SHA256 base64url headers.
     */
    public function test_sign(): void {
        $body = '{"files":{},"probes":{}}';
        $headers = runner::sign($body, 'mysecret', 'https://moodle.example.com', 1700000000, 'abcdef1234567890');
        $this->assertContains('Content-Type: application/json', $headers);
        $this->assertContains('X-CodeLab-Site: https://moodle.example.com', $headers);
        $this->assertContains('X-CodeLab-Time: 1700000000', $headers);
        $this->assertContains('X-CodeLab-Nonce: abcdef1234567890', $headers);

        $expected = rtrim(strtr(base64_encode(
            hash_hmac('sha256', "1700000000\nabcdef1234567890\n" . $body, 'mysecret', true)
        ), '+/', '-_'), '=');
        $this->assertContains('X-CodeLab-Signature: ' . $expected, $headers);
    }

    /** @var array[] One probe of each kind: two the runner measures and one it does not. */
    private const PROBES = [
        0 => ['type' => 'css_computed', 'viewport' => 'desktop', 'selector' => 'p', 'property' => 'color'],
        2 => ['type' => 'js_function', 'viewport' => 'desktop', 'name' => 'add', 'args' => [1, 2]],
        3 => ['type' => 'cookie_set', 'viewport' => 'desktop', 'actions' => []],
    ];

    /**
     * The site is identified as in tiny_codelab, so that a runner with a secret for each site accepts the request.
     */
    public function test_site_id(): void {
        global $CFG;
        $this->assertSame(substr(sha1($CFG->wwwroot), 0, 12), runner::site_id());
    }

    /**
     * Only exercises the runner shows as the browser does are sent.
     */
    public function test_supports_exercise(): void {
        $classic = ['html' => '', 'css' => '', 'js' => ''];
        $this->assertTrue(runner::supports_exercise(['files' => $classic, 'libs' => []]));
        $this->assertFalse(runner::supports_exercise(['files' => ['index.html' => '<p>1</p>']]));
        $this->assertFalse(runner::supports_exercise(['files' => $classic, 'libs' => ['jquery']]));
        $this->assertFalse(runner::supports_exercise(['files' => $classic, 'media' => ['a.png' => ['data' => 'x']]]));
        $this->assertFalse(runner::supports_exercise(['files' => $classic, 'api' => ['data' => ['todos' => []]]]));
    }

    /**
     * The keys of the checks stay, so the observations match them.
     */
    public function test_supported_probes(): void {
        $this->assertSame([0, 2], array_keys(runner::supported_probes(self::PROBES)));
    }

    /**
     * The runner's value replaces the browser's, a page that did not report fails, unsupported checks keep the browser's.
     */
    public function test_merge(): void {
        $browser = [0 => ['value' => 'forged'], 2 => ['value' => 3], 3 => ['value' => []], 4 => ['value' => 'kept']];
        $sent = runner::supported_probes(self::PROBES) + [4 => ['type' => 'css_computed']];
        $merged = runner::merge($browser, $sent, [0 => ['value' => 'red'], 4 => ['value' => null, 'error' => 'unsupported']]);
        $this->assertSame(['value' => 'red'], $merged[0]);
        $this->assertSame('not measured', $merged[2]['error']);
        $this->assertSame(['value' => []], $merged[3]);
        $this->assertSame(['value' => 'kept'], $merged[4]);
    }

    /**
     * Without a runner the observations stay as they are; with one, an answer is measured once and a failure falls back.
     */
    public function test_verify(): void {
        $this->resetAfterTest();
        $files = ['html' => '<p>1</p>', 'css' => '', 'js' => ''];
        $config = ['files' => $files, 'libs' => []];
        $browser = [0 => ['value' => 'forged'], 2 => ['value' => 9], 3 => ['value' => []]];
        $this->assertSame($browser, runner::verify($browser, $files, self::PROBES, $config));

        set_config('runnerurl', 'https://runner.example.com', 'qtype_weblab');
        set_config('runnersecret', 'top-secret', 'qtype_weblab');
        $answer = json_encode(['ok' => true, 'observations' => ['0' => ['value' => 'red'], '2' => ['value' => 3]]]);
        \curl::mock_response($answer);
        $verified = runner::verify($browser, $files, self::PROBES, $config);
        $this->assertSame([['value' => 'red'], ['value' => 3], ['value' => []]], array_values($verified));
        // The second time the measurement comes from the cache: the mocked answer is gone.
        \curl::mock_response('{"ok": false}');
        $this->assertSame($verified, runner::verify($browser, $files, self::PROBES, $config));
        // Other files are a new request, which fails, so the browser counts.
        $other = ['html' => '<p>2</p>'] + $files;
        $this->assertSame($browser, runner::verify($browser, $other, self::PROBES, $config));
    }

    /**
     * The privacy provider tells what is sent to the runner.
     */
    public function test_privacy(): void {
        $collection = \qtype_weblab\privacy\provider::get_metadata(new \core_privacy\local\metadata\collection('qtype_weblab'));
        $items = $collection->get_collection();
        $this->assertCount(1, $items);
        $this->assertSame('runner', $items[0]->get_name());
        $this->assertSame(['files', 'site'], array_keys($items[0]->get_privacy_fields()));
    }
}
