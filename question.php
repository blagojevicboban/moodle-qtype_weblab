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

/**
 * A question in which the student writes HTML, CSS and JavaScript with a live preview.
 *
 * Phase 0: the response is graded by the teacher; automatic checks come in phase 3.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_weblab_question extends question_with_responses {
    /** @var string weblab-v1 JSON: starting files, tabs, viewport, libraries and checks. */
    public $config = '';

    /** @var string[] The files of a response. */
    public const FILES = ['html', 'css', 'js'];

    /** @var int Largest accepted size of one file in bytes (the same limit as the preview). */
    public const MAX_FILE_BYTES = 262144;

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
     * The starting content of every file.
     *
     * @return array file name => content
     */
    public function get_start_files(): array {
        $files = $this->get_config()['files'] ?? [];
        $result = [];
        foreach (self::FILES as $name) {
            $result[$name] = isset($files[$name]) && is_string($files[$name]) ? $files[$name] : '';
        }
        return $result;
    }

    /**
     * Teacher grading.
     *
     * @param question_attempt $qa
     * @param string $preferredbehaviour
     * @return question_behaviour
     */
    public function make_behaviour(question_attempt $qa, $preferredbehaviour) {
        return question_engine::make_behaviour('manualgraded', $qa, $preferredbehaviour);
    }

    /**
     * Expected response variables: the three files.
     *
     * @return array
     */
    public function get_expected_data(): array {
        return ['html' => PARAM_RAW, 'css' => PARAM_RAW, 'js' => PARAM_RAW];
    }

    /**
     * A response is complete when some file has content within the size limit.
     *
     * @param array $response
     * @return bool
     */
    public function is_complete_response(array $response): bool {
        $any = false;
        foreach (self::FILES as $name) {
            $content = $response[$name] ?? '';
            if (!is_string($content) || strlen($content) > self::MAX_FILE_BYTES) {
                return false;
            }
            $any = $any || trim($content) !== '';
        }
        return $any;
    }

    /**
     * Same as complete: anything written can be graded by the teacher.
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
     * Are two responses the same?
     *
     * @param array $prevresponse
     * @param array $newresponse
     * @return bool
     */
    public function is_same_response(array $prevresponse, array $newresponse): bool {
        foreach (self::FILES as $name) {
            if (($prevresponse[$name] ?? '') !== ($newresponse[$name] ?? '')) {
                return false;
            }
        }
        return true;
    }

    /**
     * Plain-text summary of the response: the size of every file.
     *
     * @param array $response
     * @return string
     */
    public function summarise_response(array $response): string {
        if (!$this->is_complete_response($response)) {
            return get_string('noresponse', 'qtype_weblab');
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
     * @return array
     */
    public function get_correct_response(): array {
        return [];
    }
}
