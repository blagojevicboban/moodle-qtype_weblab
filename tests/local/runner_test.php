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
}
