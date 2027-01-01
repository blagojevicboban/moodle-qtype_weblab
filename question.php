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

/**
 * WebLab question definition class.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/question/type/questionbase.php');

use qtype_weblab\local\runner;
use qtype_weblab\local\site;
use qtype_weblab\local\verifier;

/**
 * A question in which the student writes HTML, CSS and JavaScript with a live preview.
 *
 * The files are either the three files html, css and js, each a variable of the response, or a site of several files
 * (see qtype_weblab\local\site), whose map of paths is the variable "sitefiles" as JSON.
 *
 * With checks that count towards the mark (server-verified checks, and browser checks when "gradebrowser" is on) the
 * question is graded automatically; without them the teacher grades it.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_weblab_question extends question_graded_automatically {
    /** @var string weblab-v1 JSON: starting files, tabs, viewport, libraries and checks. */
    public $config = '';

    /** @var int|bool May students ask the Lab Tutor for hints on this question. */
    public $aihints = 0;

    /** @var string[] The files of a response. */
    public const FILES = ['html', 'css', 'js'];

    /** @var int Largest accepted size of one file in bytes (the same limit as the preview). */
    public const MAX_FILE_BYTES = 262144;

    /** @var string The response variable of a site. */
    public const SITE_VAR = 'sitefiles';

    /** @var int Largest accepted size of the browser measurements in bytes. */
    public const MAX_OBSERVATIONS_BYTES = 65536;

    /**
     * The configuration as an array.
     *
     * @return array
     */
    public function get_config(): array {
        $config = json_decode($this->config ?: '[]', true);
        return is_array($config) ? $config : [];
    }

    /**
     * The configuration the browser gets: everything except the checks, whose expected values stay on the server.
     *
     * @return array
     */
    public function get_client_config(): array {
        $config = $this->get_config();
        unset($config['assertions'], $config['gradebrowser'], $config['solution']);
        return $config;
    }

    /**
     * The checks of the question.
     *
     * @return array
     */
    public function get_assertions(): array {
        $assertions = $this->get_config()['assertions'] ?? [];
        return is_array($assertions) ? array_values($assertions) : [];
    }

    /**
     * The criteria the teacher ticks while grading by hand.
     *
     * @return array[] each ['text' => string, 'points' => float]
     */
    public function get_rubric(): array {
        return \qtype_weblab\local\rubric::criteria($this->get_config());
    }

    /**
     * Whether browser-reported checks count towards the mark.
     *
     * @return bool
     */
    public function grades_browser_checks(): bool {
        return !empty($this->get_config()['gradebrowser']);
    }

    /**
     * Whether some check counts towards the mark, so the question is graded automatically.
     *
     * @return bool
     */
    public function has_graded_checks(): bool {
        foreach ($this->get_assertions() as $assertion) {
            if (verifier::definition_error($assertion) !== null) {
                continue;
            }
            if (in_array($assertion['type'], verifier::SERVER_TYPES, true) || $this->grades_browser_checks()) {
                return true;
            }
        }
        return false;
    }

    /**
     * What the browser has to measure (browser checks without their expected values).
     *
     * @return array
     */
    public function get_probes(): array {
        return verifier::probes($this->get_assertions());
    }

    /**
     * Whether the exercise is a site of several files.
     *
     * @return bool
     */
    public function is_site(): bool {
        return site::is_site($this->get_config()['files'] ?? null);
    }

    /**
     * The files of a response.
     *
     * @param array $response
     * @return array|null {html, css, js}, or the map of paths of a site; null when the files are not within the limits
     */
    public function get_response_files(array $response): ?array {
        if (!$this->is_site()) {
            return self::get_classic_files($response);
        }
        if (isset($response[self::SITE_VAR])) {
            return site::decode($response[self::SITE_VAR]);
        }
        // A response of three files, from a version of the question before it became a site.
        $classic = self::get_classic_files($response);
        return $classic === null ? null : site::from_classic($classic);
    }

    /**
     * The three files of a response.
     *
     * @param array $response
     * @return array|null null when a file is not text or too large
     */
    private static function get_classic_files(array $response): ?array {
        $files = [];
        foreach (self::FILES as $name) {
            $content = $response[$name] ?? '';
            if (!is_string($content) || strlen($content) > self::MAX_FILE_BYTES) {
                return null;
            }
            $files[$name] = $content;
        }
        return $files;
    }

    /**
     * The starting content of every file.
     *
     * @return array file name => content ({html, css, js}, or the map of paths of a site)
     */
    public function get_start_files(): array {
        $files = $this->get_config()['files'] ?? [];
        if ($this->is_site()) {
            return site::files($files);
        }
        $result = [];
        foreach (self::FILES as $name) {
            $result[$name] = isset($files[$name]) && is_string($files[$name]) ? $files[$name] : '';
        }
        return $result;
    }

    /**
     * Automatic grading with checks, the teacher grades a question without them.
     *
     * @param question_attempt $qa
     * @param string $preferredbehaviour
     * @return question_behaviour
     */
    public function make_behaviour(question_attempt $qa, $preferredbehaviour) {
        if (!$this->has_graded_checks()) {
            return question_engine::make_behaviour('manualgraded', $qa, $preferredbehaviour);
        }
        return parent::make_behaviour($qa, $preferredbehaviour);
    }

    /**
     * Expected response variables: the three files (or the site) and the browser measurements.
     *
     * @return array
     */
    public function get_expected_data(): array {
        if ($this->is_site()) {
            return [self::SITE_VAR => PARAM_RAW, 'observations' => PARAM_RAW];
        }
        return ['html' => PARAM_RAW, 'css' => PARAM_RAW, 'js' => PARAM_RAW, 'observations' => PARAM_RAW];
    }

    /**
     * A response is complete when some file has content within the size limit.
     *
     * @param array $response
     * @return bool
     */
    public function is_complete_response(array $response): bool {
        foreach ($this->get_response_files($response) ?? [] as $content) {
            if (trim($content) !== '') {
                return true;
            }
        }
        return false;
    }

    /**
     * Same as complete.
     *
     * @param array $response
     * @return bool
     */
    public function is_gradable_response(array $response): bool {
        return $this->is_complete_response($response);
    }

    /**
     * Validation message for an incomplete response.
     *
     * @param array $response
     * @return string
     */
    public function get_validation_error(array $response): string {
        return $this->is_complete_response($response) ? '' : get_string('pleasewritecode', 'qtype_weblab');
    }

    /**
     * Are two responses the same? The measurements follow from the files, so only the files are compared.
     *
     * @param array $prevresponse
     * @param array $newresponse
     * @return bool
     */
    public function is_same_response(array $prevresponse, array $newresponse): bool {
        foreach (array_merge(self::FILES, [self::SITE_VAR]) as $name) {
            if (($prevresponse[$name] ?? '') !== ($newresponse[$name] ?? '')) {
                return false;
            }
        }
        return true;
    }

    /**
     * The browser measurements of a response.
     *
     * @param array $response
     * @return array by check index
     */
    public static function get_observations(array $response): array {
        $raw = $response['observations'] ?? '';
        if (!is_string($raw) || $raw === '' || strlen($raw) > self::MAX_OBSERVATIONS_BYTES) {
            return [];
        }
        $data = json_decode($raw, true);
        return is_array($data) ? $data : [];
    }

    /**
     * Run the checks on a response.
     *
     * @param array $response
     * @return array see verifier::run()
     */
    public function evaluate(array $response): array {
        $empty = $this->is_site() ? [site::HOME => ''] : ['html' => '', 'css' => '', 'js' => ''];
        $files = $this->get_response_files($response) ?? $empty;
        $observations = self::get_observations($response);
        if ($this->grades_browser_checks() && $this->is_complete_response($response)) {
            $observations = runner::verify($observations, $files, $this->get_probes(), $this->get_config());
        }
        $verifier = new verifier($files);
        return $verifier->run($this->get_assertions(), $observations, $this->grades_browser_checks());
    }

    /**
     * Grade a response by its checks.
     *
     * @param array $response
     * @return array [fraction, question_state]
     */
    public function grade_response(array $response): array {
        $fraction = $this->evaluate($response)['fraction'] ?? 0.0;
        return [$fraction, question_state::graded_state_for_fraction($fraction)];
    }

    /**
     * Plain-text summary of the response: the size of every file, or of the whole site.
     *
     * @param array $response
     * @return string
     */
    public function summarise_response(array $response): string {
        if (!$this->is_complete_response($response)) {
            return get_string('noresponse', 'qtype_weblab');
        }
        if ($this->is_site()) {
            $files = $this->get_response_files($response);
            return get_string('summary_site', 'qtype_weblab', [
                'files' => count($files),
                'characters' => array_sum(array_map([core_text::class, 'strlen'], $files)),
            ]);
        }
        return get_string('summary', 'qtype_weblab', [
            'html' => core_text::strlen($response['html'] ?? ''),
            'css' => core_text::strlen($response['css'] ?? ''),
            'js' => core_text::strlen($response['js'] ?? ''),
        ]);
    }

    /**
     * There is no single correct page.
     *
     * @return array|null
     */
    public function get_correct_response(): ?array {
        return null;
    }
}
