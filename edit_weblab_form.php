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
 * Editing form for WebLab questions.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use qtype_weblab\local\site;

/**
 * WebLab question editing form: the weblab-v1 configuration (the visual builder comes in phase 3b).
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_weblab_edit_form extends question_edit_form {
    /** @var string Configuration of a new question. */
    public const DEFAULT_CONFIG = '{"schema": "weblab-v1", "files": {"html": "", "css": "", "js": ""}, ' .
        '"tabs": {"html": "editable", "css": "editable", "js": "editable"}, "viewport": "desktop", "libs": [], "assertions": []}';

    /**
     * Add the WebLab fields.
     *
     * @param MoodleQuickForm $mform
     */
    protected function definition_inner($mform) {
        global $PAGE;
        $mform->addElement('header', 'weblabheader', get_string('weblabheader', 'qtype_weblab'));
        $mform->setExpanded('weblabheader');
        // The visual builder of the checks and the solution test (qtype_weblab/edit) work on the configuration below.
        $mform->addElement('html', html_writer::div('', 'qtype-weblab-builder', ['data-region' => 'qtype-weblab-builder']));
        $mform->addElement('html', html_writer::div('', 'qtype-weblab-rubric', ['data-region' => 'qtype-weblab-rubric']));
        $PAGE->requires->js_call_amd('qtype_weblab/rubric_edit', 'init');
        $PAGE->requires->js_call_amd('qtype_weblab/edit', 'init', [[
            'contextid' => $this->context->id,
            'allowedLibs' => \filter_weblab\text_filter::allowed_libs(),
            'allowedHosts' => \filter_weblab\text_filter::allowed_hosts(),
        ]]);
        $mform->addElement(
            'textarea',
            'config',
            get_string('config', 'qtype_weblab'),
            ['rows' => 14, 'cols' => 80, 'class' => 'text-monospace']
        );
        $mform->setType('config', PARAM_RAW);
        $mform->setDefault('config', self::DEFAULT_CONFIG);
        $mform->addHelpButton('config', 'config', 'qtype_weblab');

        $mform->addElement(
            'advcheckbox',
            'aihints',
            get_string('aihints', 'qtype_weblab'),
            get_string('aihints_desc', 'qtype_weblab')
        );
        $mform->addHelpButton('aihints', 'aihints', 'qtype_weblab');
        $mform->setDefault('aihints', 0);
    }

    /**
     * What is wrong with the three files and the solution of a configuration.
     *
     * @param array $config
     * @return string|null the message
     */
    private static function files_error(array $config): ?string {
        foreach (qtype_weblab_question::FILES as $name) {
            $content = $config['files'][$name] ?? '';
            if (!is_string($content) || strlen($content) > qtype_weblab_question::MAX_FILE_BYTES) {
                return get_string('error_file', 'qtype_weblab', $name);
            }
        }
        $solution = $config['solution'] ?? [];
        if (!is_array($solution)) {
            return get_string('error_solution', 'qtype_weblab');
        }
        foreach (qtype_weblab_question::FILES as $name) {
            $content = $solution[$name] ?? '';
            if (!is_string($content) || strlen($content) > qtype_weblab_question::MAX_FILE_BYTES) {
                return get_string('error_solution', 'qtype_weblab');
            }
        }
        return null;
    }

    /**
     * What is wrong with the site and the solution of a configuration.
     *
     * @param array $config
     * @return string|null the message
     */
    private static function site_error(array $config): ?string {
        if (!site::is_valid($config['files'])) {
            return get_string('error_site', 'qtype_weblab');
        }
        if (isset($config['linkmode']) && !in_array($config['linkmode'], site::LINK_MODES, true)) {
            return get_string('error_linkmode', 'qtype_weblab');
        }
        if (!empty($config['solution']) && !site::is_valid($config['solution'])) {
            return get_string('error_solution_site', 'qtype_weblab');
        }
        return null;
    }

    /** @var string A path of a media file. */
    private const MEDIA_PATH = '~^(?:[A-Za-z0-9_][A-Za-z0-9_.-]*/)*[A-Za-z0-9_][A-Za-z0-9_.-]*'
        . '\.(png|jpe?g|gif|webp|mp3|ogg|wav|mp4|webm)$~Di';

    /**
     * Whether the media files of a configuration are within the limits of the widget (12 files, 200 KB each as a
     * data URI of base64, 700 KB together).
     *
     * @param mixed $media path => ['data' => data URI, 'source' => text]
     * @return bool
     */
    private static function media_valid($media): bool {
        if (!is_array($media) || count($media) > 12) {
            return false;
        }
        $total = 0;
        foreach ($media as $path => $entry) {
            $data = is_array($entry) ? ($entry['data'] ?? null) : null;
            if (
                !preg_match(self::MEDIA_PATH, (string) $path)
                || !is_string($data) || !preg_match('~^data:[a-z]+/[a-z0-9.+-]+;base64,[A-Za-z0-9+/]*={0,2}$~D', $data)
                || strlen($data) > 280000
            ) {
                return false;
            }
            $total += strlen($data);
        }
        return $total <= 950000;
    }

    /**
     * Whether the fake REST API of a configuration is within the limits of the widget (10 resources of at most 200 objects,
     * 100 KB, at most 10 users).
     *
     * @param mixed $api {data: {name: [object]}, delay, auth: {users, rules}}
     * @return bool
     */
    private static function api_valid($api): bool {
        if (!is_array($api) || !is_array($api['data'] ?? null) || !$api['data'] || count($api['data']) > 10) {
            return false;
        }
        foreach ($api['data'] as $name => $items) {
            $badname = !preg_match('/^[A-Za-z][A-Za-z0-9_-]{0,39}$/', (string) $name);
            $baditems = !is_array($items) || !array_is_list($items) || count($items) > 200 ||
                array_filter($items, fn($item) => !is_array($item) || array_is_list($item) && $item);
            if ($badname || $baditems) {
                return false;
            }
        }
        $users = $api['auth']['users'] ?? [];
        if (!is_array($users)) {
            return false;
        }
        $badusers = array_filter($users, fn($u) => !is_array($u) || !is_string($u['username'] ?? null));
        if (!is_array($users) || count($users) > 10 || $badusers) {
            return false;
        }
        return strlen(json_encode($api['data'])) <= 100000;
    }

    /**
     * Validate the configuration.
     *
     * @param array $fromform
     * @param array $files
     * @return array errors by field
     */
    public function validation($fromform, $files) {
        $errors = parent::validation($fromform, $files);
        $config = json_decode($fromform['config'] ?? '', true);
        if (!is_array($config) || ($config['schema'] ?? '') !== 'weblab-v1') {
            $errors['config'] = get_string('error_config', 'qtype_weblab');
        } else {
            $problem = site::is_site($config['files'] ?? null) ? self::site_error($config) : self::files_error($config);
            if ($problem !== null) {
                $errors['config'] = $problem;
            }
            if (!isset($errors['config']) && isset($config['media']) && !self::media_valid($config['media'])) {
                $errors['config'] = get_string('error_media', 'qtype_weblab');
            }
            if (!isset($errors['config']) && isset($config['api']) && !self::api_valid($config['api'])) {
                $errors['config'] = get_string('error_api', 'qtype_weblab');
            }
            $rubricerror = \qtype_weblab\local\rubric::error($config['rubric'] ?? null);
            if (!isset($errors['config']) && $rubricerror !== null) {
                $errors['config'] = get_string($rubricerror, 'qtype_weblab');
            }
            $assertions = $config['assertions'] ?? [];
            if (!isset($errors['config']) && !is_array($assertions)) {
                $errors['config'] = get_string('error_assertions', 'qtype_weblab');
            } else if (!isset($errors['config'])) {
                foreach (array_values($assertions) as $i => $assertion) {
                    $problem = \qtype_weblab\local\verifier::definition_error($assertion);
                    if ($problem !== null) {
                        $errors['config'] = get_string('error_check', 'qtype_weblab', [
                            'number' => $i + 1,
                            'problem' => get_string($problem, 'qtype_weblab'),
                        ]);
                        break;
                    }
                }
            }
        }
        return $errors;
    }

    /**
     * Question type identifier.
     *
     * @return string
     */
    public function qtype(): string {
        return 'weblab';
    }
}
