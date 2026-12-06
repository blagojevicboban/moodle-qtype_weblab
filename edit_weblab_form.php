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
