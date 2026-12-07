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
 * Test helpers for the WebLab question type.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Test helper class for qtype_weblab.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_weblab_test_helper extends question_test_helper {
    /**
     * List of available test question templates.
     *
     * @return string[]
     */
    public function get_test_questions(): array {
        return ['grid', 'checked', 'site', 'api', 'page'];
    }

    /**
     * Configuration of the grid template.
     *
     * @return string
     */
    private static function grid_config(): string {
        return json_encode([
            'schema' => 'weblab-v1',
            'files' => [
                'html' => '<div class="grid"><div>1</div><div>2</div><div>3</div></div>',
                'css' => ".grid {\n}\n",
                'js' => '',
            ],
            'tabs' => ['html' => 'readonly', 'css' => 'editable', 'js' => 'hidden'],
            'viewport' => 'desktop',
            'libs' => [],
            'assertions' => [],
        ]);
    }

    /**
     * Configuration of the checked template: two server checks and one browser check.
     *
     * @param bool $gradebrowser whether the browser check counts
     * @return string
     */
    public static function checked_config(bool $gradebrowser = false): string {
        return json_encode([
            'schema' => 'weblab-v1',
            'files' => ['html' => '<section class="grid"></section>', 'css' => '', 'js' => ''],
            'tabs' => ['html' => 'editable', 'css' => 'editable', 'js' => 'hidden'],
            'viewport' => 'desktop',
            'libs' => [],
            'gradebrowser' => $gradebrowser,
            'assertions' => [
                ['type' => 'dom_count', 'selector' => '.grid > article', 'expected' => 3],
                ['type' => 'css_rule_exists', 'selector' => '.grid', 'property' => 'display', 'value' => 'grid', 'weight' => 2,
                    'message' => 'Use display: grid on .grid.'],
                ['type' => 'css_computed', 'selector' => '.grid', 'property' => 'column-gap', 'expected' => '16px',
                    'viewport' => 'mobile'],
            ],
        ]);
    }

    /**
     * Configuration of the api template: a to-do list on a fake REST API; the student writes the script that deletes.
     *
     * @return string
     */
    public static function api_config(): string {
        return json_encode([
            'schema' => 'weblab-v1',
            'files' => ['html' => '<ul id="list"></ul><button id="del">Delete the first task</button>', 'css' => '',
                'js' => "// Delete task 1 with fetch when the button is clicked.
"],
            'tabs' => ['html' => 'readonly', 'css' => 'hidden', 'js' => 'editable'],
            'viewport' => 'desktop',
            'libs' => [],
            'gradebrowser' => true,
            'api' => ['delay' => 200, 'data' => ['todos' => [['id' => 1, 'title' => 'Read'], ['id' => 2, 'title' => 'Write']]]],
            'assertions' => [
                ['type' => 'dom_exists', 'selector' => '#del'],
                ['type' => 'api_requests', 'method' => 'DELETE', 'path' => '/api/todos/:id', 'status' => 204,
                    'actions' => [['type' => 'click', 'selector' => '#del']]],
                ['type' => 'api_state', 'resource' => 'todos', 'count' => 1, 'lacks' => ['id' => 1],
                    'actions' => [['type' => 'click', 'selector' => '#del']]],
            ],
        ]);
    }

    /**
     * Configuration of the page template: checks of a cookie, a storage item and a form that was submitted.
     *
     * @return string
     */
    public static function page_config(): string {
        $click = [['type' => 'click', 'selector' => '#save']];
        return json_encode([
            'schema' => 'weblab-v1',
            'files' => ['html' => '<button id="save">Save</button><form id="f" method="post" action="/send">' .
                '<input name="email" value="ana@school.rs"><button id="go" type="submit">Send</button></form>', 'css' => '',
                'js' => "// Save the theme as a cookie and the name in localStorage when Save is clicked.
"],
            'tabs' => ['html' => 'readonly', 'css' => 'hidden', 'js' => 'editable'],
            'viewport' => 'desktop',
            'libs' => [],
            'gradebrowser' => true,
            'assertions' => [
                ['type' => 'cookie_set', 'name' => 'theme', 'value' => 'dark', 'actions' => $click],
                ['type' => 'storage_item', 'key' => 'name', 'value' => 'Ana', 'actions' => $click],
                ['type' => 'form_request', 'method' => 'POST', 'fields' => ['email' => 'ana@school.rs'],
                    'actions' => [['type' => 'click', 'selector' => '#go']]],
            ],
        ]);
    }

    /**
     * Configuration of the site template: two pages, two server checks.
     *
     * @return string
     */
    public static function site_config(): string {
        return json_encode([
            'schema' => 'weblab-v1',
            'files' => ['index.html' => '<h1>Home</h1>', 'about.html' => '<h1>About</h1>', 'style.css' => ''],
            'tabs' => ['index.html' => 'editable', 'style.css' => 'readonly'],
            'linkmode' => 'auto',
            'viewport' => 'desktop',
            'libs' => [],
            'assertions' => [
                ['type' => 'link_resolves'],
                ['type' => 'dom_exists', 'selector' => 'nav', 'file' => 'about.html'],
            ],
        ]);
    }

    /**
     * Makes the api question.
     *
     * @return qtype_weblab_question
     */
    public function make_weblab_question_api(): qtype_weblab_question {
        $q = $this->make_weblab_question_grid();
        $q->name = 'WebLab api';
        $q->config = self::api_config();
        return $q;
    }

    /**
     * Form data of the api question.
     *
     * @return stdClass
     */
    public function get_weblab_question_form_data_api(): stdClass {
        $form = $this->get_weblab_question_form_data_grid();
        $form->name = 'WebLab api';
        $form->config = self::api_config();
        return $form;
    }

    /**
     * Makes the page question.
     *
     * @return qtype_weblab_question
     */
    public function make_weblab_question_page(): qtype_weblab_question {
        $q = $this->make_weblab_question_grid();
        $q->name = 'WebLab page';
        $q->config = self::page_config();
        return $q;
    }

    /**
     * Form data of the page question.
     *
     * @return stdClass
     */
    public function get_weblab_question_form_data_page(): stdClass {
        $form = $this->get_weblab_question_form_data_grid();
        $form->name = 'WebLab page';
        $form->config = self::page_config();
        return $form;
    }

    /**
     * Makes the site question.
     *
     * @return qtype_weblab_question
     */
    public function make_weblab_question_site(): qtype_weblab_question {
        $q = $this->make_weblab_question_grid();
        $q->name = 'WebLab site';
        $q->config = self::site_config();
        return $q;
    }

    /**
     * Form data of the site question.
     *
     * @return stdClass
     */
    public function get_weblab_question_form_data_site(): stdClass {
        $form = $this->get_weblab_question_form_data_grid();
        $form->name = 'WebLab site';
        $form->config = self::site_config();
        return $form;
    }

    /**
     * Makes the checked question.
     *
     * @return qtype_weblab_question
     */
    public function make_weblab_question_checked(): qtype_weblab_question {
        $q = $this->make_weblab_question_grid();
        $q->name = 'WebLab checked grid';
        $q->config = self::checked_config();
        return $q;
    }

    /**
     * Form data of the checked question.
     *
     * @return stdClass
     */
    public function get_weblab_question_form_data_checked(): stdClass {
        $form = $this->get_weblab_question_form_data_grid();
        $form->name = 'WebLab checked grid';
        $form->config = self::checked_config();
        return $form;
    }

    /**
     * Makes a qtype_weblab_question instance for unit tests.
     *
     * @return qtype_weblab_question
     */
    public function make_weblab_question_grid(): qtype_weblab_question {
        question_bank::load_question_definition_classes('weblab');
        $q = new qtype_weblab_question();
        test_question_maker::initialise_a_question($q);
        $q->name = 'WebLab grid';
        $q->questiontext = 'Make a grid with three equal columns.';
        $q->generalfeedback = 'Use display: grid and grid-template-columns.';
        $q->config = self::grid_config();
        $q->qtype = question_bank::get_qtype('weblab');
        return $q;
    }

    /**
     * Gets question form data for the Behat question generator.
     *
     * @return stdClass
     */
    public function get_weblab_question_form_data_grid(): stdClass {
        $form = new stdClass();
        $form->name = 'WebLab grid';
        $form->questiontext = ['text' => 'Make a grid with three equal columns.', 'format' => FORMAT_HTML];
        $form->defaultmark = 1.0;
        $form->generalfeedback = ['text' => 'Use display: grid and grid-template-columns.', 'format' => FORMAT_HTML];
        $form->config = self::grid_config();
        $form->status = \core_question\local\bank\question_version_status::QUESTION_STATUS_READY;
        return $form;
    }
}
