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
 * Language strings for qtype_weblab, language 'en'.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['a11y_button_name'] = 'every button has a name (text or aria-label)';
$string['a11y_heading_order'] = 'headings do not skip levels';
$string['a11y_img_alt'] = 'every image has alt text';
$string['a11y_input_label'] = 'every form field has a label';
$string['a11y_link_name'] = 'every link has a name (text, aria-label or image alt text)';
$string['a11y_table_headers'] = 'every table has header cells (th)';
$string['allpages'] = 'every page';
$string['area_local'] = 'localStorage';
$string['area_session'] = 'sessionStorage';
$string['attributemissing'] = 'no attribute {$a}';
$string['browsernote'] = 'Checks marked "Browser" are measured in your browser and do not count towards the mark.';
$string['builder_add'] = 'Add check';
$string['builder_addtype'] = 'Type of the new check';
$string['builder_badjson'] = 'The configuration below is not valid JSON. Fix it to use the check builder.';
$string['builder_browser'] = 'Measured in the browser';
$string['builder_checknumber'] = 'Check {$a}';
$string['builder_checks'] = 'Checks';
$string['builder_down'] = 'Move check {$a} down';
$string['builder_gradebrowser'] = 'Browser checks count towards the mark';
$string['builder_gradebrowser_desc'] = 'A student who knows the browser tools can change a browser measurement, so leave this off for exams.';
$string['builder_mark'] = 'Mark: {$a}%';
$string['builder_nochecks'] = 'No checks yet: the question is graded by the teacher.';
$string['builder_nomark'] = 'No check counts towards the mark.';
$string['builder_remove'] = 'Remove check {$a}';
$string['builder_reset'] = 'Start from the starting files';
$string['builder_run'] = 'Run the checks';
$string['builder_running'] = 'Running the checks...';
$string['builder_server'] = 'Checked on the server';
$string['builder_solution'] = 'Test with a solution';
$string['builder_solution_desc'] = 'Write a solution as a student would and run the checks on it. The solution is saved with the question and is never shown to students.';
$string['builder_up'] = 'Move check {$a} up';
$string['cachedef_observations'] = 'Measurements of the headless runner';
$string['check_a11y_check'] = 'Accessibility: {$a}.';
$string['check_api_requests'] = 'The page sent {$a->method} {$a->path}{$a->status}: {$a->count} times.';
$string['check_api_state'] = 'After the actions the resource {$a->resource} has: {$a->rules}.';
$string['check_canvas_calls'] = 'Calls of the canvas method {$a->method}: {$a->count}.';
$string['check_canvas_pixel'] = 'The pixel ({$a->x}, {$a->y}) of {$a->selector} has the colour {$a->expected}.';
$string['check_cookie_absent'] = 'After the actions the page has no cookie {$a->name}.';
$string['check_cookie_set'] = 'The page set the cookie {$a->name}{$a->value}.';
$string['check_css_computed'] = 'At the {$a->viewport} width, {$a->property} of {$a->selector} is {$a->expected}.';
$string['check_css_computed_count'] = 'At the {$a->viewport} width, {$a->selector} has {$a->expected} tracks in {$a->property}.';
$string['check_css_rule_exists'] = 'The CSS has the rule {$a}.';
$string['check_dom_attr'] = 'Every {$a->selector} element has the attribute {$a->attribute}.';
$string['check_dom_attr_value'] = 'The attribute {$a->attribute} of {$a->selector} is "{$a->expected}".';
$string['check_dom_count'] = 'Number of {$a->selector} elements: {$a->range}.';
$string['check_dom_exists'] = 'The page contains {$a->selector}.';
$string['check_dom_text'] = 'The text of {$a->selector} is "{$a->expected}".';
$string['check_dom_text_contains'] = 'The text of {$a->selector} contains "{$a->expected}".';
$string['check_dom_text_regex'] = 'The text of {$a->selector} matches the pattern {$a->expected}.';
$string['check_form_request'] = 'A form was submitted with method {$a->method}, action {$a->action} and fields {$a->fields}.';
$string['check_html_valid'] = 'The HTML has no mistakes such as unclosed or wrongly nested elements.';
$string['check_infile'] = '{$a->file}: {$a->check}';
$string['check_js_function'] = '{$a->name}({$a->args}) returns {$a->expected}.';
$string['check_js_interaction'] = 'After the actions the page has {$a->count} {$a->selector} elements.';
$string['check_link_resolves'] = 'The links ({$a->selector}) of {$a->file} lead to files and anchors of the site.';
$string['check_same_element'] = '{$a->selector} is the same on these pages: {$a->pages}.';
$string['check_same_text'] = 'The text of {$a->selector} is the same on these pages: {$a->pages}.';
$string['check_storage_absent'] = 'After the actions {$a->area}Storage has no item {$a->key}.';
$string['check_storage_item'] = 'The page stored {$a->key}{$a->value} in {$a->area}Storage.';
$string['compare_markup'] = 'Elements, attributes and text';
$string['compare_text'] = 'Text only';
$string['config'] = 'Exercise configuration (weblab-v1 JSON)';
$string['config_help'] = 'The starting files (html, css, js), which tabs the student can edit (editable, readonly, hidden), the starting width (desktop, tablet, mobile), libraries and the checks (assertions). Checks of the types dom_exists, dom_count, dom_text, dom_attr, a11y_check, css_rule_exists, html_valid, link_resolves and same_element_on_pages are verified on the server and give the mark. Browser checks (css_computed, css_computed_count, js_interaction, js_function, canvas_calls, canvas_pixel, api_state, api_requests) are measured in the student\'s browser; they count towards the mark only with "gradebrowser": true. Without checks the teacher grades the response. The check builder and the solution test above this field edit its assertions, gradebrowser and solution keys; the solution is saved with the question and never sent to students. When files is a map of paths ("index.html", "css/style.css"), the exercise is a site of several files and a check may name its file.';
$string['error_api'] = 'The API is not valid: up to 10 resources with at most 200 objects each, up to 100 KB and up to 10 users.';
$string['error_assertions'] = 'The checks (assertions) must be a list.';
$string['error_check'] = 'Check {$a->number}: {$a->problem}';
$string['error_check_actions'] = 'js_interaction needs actions (click or input, each with a selector) and check.selector.';
$string['error_check_allow'] = 'allow must list known HTML rules: unclosed, misnested, stray_end, void_end, self_closing, p_block, comment, duplicate_id, duplicate_attr, doctype, charset, lang.';
$string['error_check_area'] = 'area must be local or session.';
$string['error_check_attribute'] = 'dom_attr needs an attribute.';
$string['error_check_colour'] = 'the colour must be #rgb, #rrggbb, rgb(r, g, b) or transparent.';
$string['error_check_compare'] = 'compare must be markup or text.';
$string['error_check_cookie'] = 'cookie_set needs the name of a cookie (no spaces, "=", ";" or ",").';
$string['error_check_expected'] = 'the expected value is missing.';
$string['error_check_fields'] = 'fields must be an object with the names and values of the form fields, for example {"name": "Ana"}.';
$string['error_check_file'] = 'file must be the path of an .html file of the site (of a .css file for css_rule_exists).';
$string['error_check_formmethod'] = 'method must be GET or POST.';
$string['error_check_function'] = 'js_function needs the name of a function.';
$string['error_check_httpmethod'] = 'method must be GET, POST, PUT, PATCH or DELETE.';
$string['error_check_item'] = 'has and lacks must be an object with the fields of an item, for example {"done": true}.';
$string['error_check_key'] = 'storage_item needs the key of an item (up to 100 characters).';
$string['error_check_method'] = 'canvas_calls needs the name of a canvas method, for example fillRect.';
$string['error_check_pages'] = 'pages must list at least two .html files.';
$string['error_check_path'] = 'api_requests needs a path that starts with /api/, for example /api/todos/:id.';
$string['error_check_point'] = 'canvas_pixel needs x and y of 0 or more.';
$string['error_check_resource'] = 'api_state needs the name of a resource of the API, for example todos.';
$string['error_check_rule'] = 'unknown accessibility rule.';
$string['error_check_selector'] = 'the CSS selector is missing or not supported.';
$string['error_check_status'] = 'status must be a number from 100 to 599.';
$string['error_check_type'] = 'unknown check type.';
$string['error_check_viewport'] = 'the viewport must be desktop, tablet or mobile.';
$string['error_check_weight'] = 'the weight must be a number of 0 or more.';
$string['error_config'] = 'This is not a weblab-v1 configuration.';
$string['error_file'] = 'The file {$a} is not text or is larger than 256 KB.';
$string['error_linkmode'] = 'linkmode must be auto or manual.';
$string['error_media'] = 'The media files are not valid: at most 12 images, audio or video files (png, jpg, gif, webp, mp3, ogg, wav, mp4, webm), 200 KB each and 700 KB together.';
$string['error_rubric'] = 'The rubric must be a list of at most 12 criteria.';
$string['error_rubric_points'] = 'The points of a criterion must be a number above 0 and at most 100.';
$string['error_rubric_text'] = 'Every criterion needs a text of at most 200 characters.';
$string['error_site'] = 'The files of the site are not valid: index.html and at most 30 .html, .css and .js files, 256 KB each and 1 MB together.';
$string['error_solution'] = 'The solution in the configuration must hold the html, css and js files as text.';
$string['error_solution_site'] = 'The solution in the configuration is not a valid site: index.html and files within the limits of a site.';
$string['field_absent'] = 'The item must not exist';
$string['field_actions'] = 'Actions, one per line: click selector, or input selector = value';
$string['field_allow'] = 'Rules not counted (optional), for example doctype, lang';
$string['field_area'] = 'Storage';
$string['field_args'] = 'Arguments (JSON values separated by commas)';
$string['field_atrule'] = 'At-rule (optional), for example @media (min-width: 768px)';
$string['field_attribute'] = 'Attribute';
$string['field_calls'] = 'Exact number of calls';
$string['field_checkcount'] = 'Expected number of elements (empty: at least one)';
$string['field_checkselector'] = 'Then count the elements';
$string['field_colour'] = 'Colour: #rrggbb, rgb(r, g, b) or transparent';
$string['field_compare'] = 'What is compared';
$string['field_cookiename'] = 'Cookie name';
$string['field_cookievalue'] = 'Cookie value (empty: any)';
$string['field_count'] = 'Exact number';
$string['field_expected'] = 'Expected value';
$string['field_expectedtracks'] = 'Number of tracks';
$string['field_file'] = 'File (empty: index.html; for a CSS rule: every style sheet)';
$string['field_formaction'] = 'Action of the form (empty: any)';
$string['field_formfields'] = 'Fields sent (JSON object, for example {"name": "Ana"})';
$string['field_formmethod'] = 'Method of the form (empty: any)';
$string['field_has'] = 'There is an item with these fields (JSON object)';
$string['field_httpmethod'] = 'HTTP method (empty: any)';
$string['field_ignorecase'] = 'Ignore upper and lower case';
$string['field_items'] = 'Exact number of items';
$string['field_lacks'] = 'There is no item with these fields (JSON object)';
$string['field_linkselector'] = 'Links to look at (empty: a[href])';
$string['field_match'] = 'Comparison';
$string['field_max'] = 'At most';
$string['field_message'] = 'Message instead of the description (optional)';
$string['field_method'] = 'Canvas method, for example fillRect or arc';
$string['field_min'] = 'At least';
$string['field_name'] = 'Function name';
$string['field_optactions'] = 'Actions first (optional), one per line: click selector, or input selector = value';
$string['field_pages'] = 'Pages, separated by commas (empty: every page)';
$string['field_path'] = 'Path, for example /api/todos/:id';
$string['field_property'] = 'CSS property';
$string['field_resource'] = 'Resource of the API, for example todos';
$string['field_result'] = 'Expected result (JSON value or text)';
$string['field_rule'] = 'Rule';
$string['field_selector'] = 'CSS selector';
$string['field_status'] = 'Status of the answer (empty: any)';
$string['field_storagekey'] = 'Key';
$string['field_storagevalue'] = 'Value (empty: any)';
$string['field_tolerance'] = 'Allowed difference per colour channel (empty: 16)';
$string['field_value'] = 'Value';
$string['field_viewport'] = 'Width';
$string['field_weight'] = 'Weight';
$string['field_x'] = 'x in canvas pixels';
$string['field_y'] = 'y in canvas pixels';
$string['found'] = 'Found: {$a}';
$string['match_contains'] = 'Contains';
$string['match_equals'] = 'Equals';
$string['match_regex'] = 'Regular expression';
$string['measuring'] = 'Checking your solution...';
$string['method_any'] = 'any method';
$string['nofile'] = 'no file {$a}';
$string['noresponse'] = 'No code written.';
$string['pleasewritecode'] = 'Please write some code.';
$string['pluginname'] = 'WebLab';
$string['pluginname_help'] = 'The student writes HTML, CSS and JavaScript and sees the page live in a secure preview, with a console and a width switch. Checks of the page structure, the CSS and accessibility grade the response automatically; without checks the teacher grades it.';
$string['pluginname_link'] = 'question/type/weblab';
$string['pluginnameadding'] = 'Adding a WebLab question';
$string['pluginnameediting'] = 'Editing a WebLab question';
$string['pluginnamesummary'] = 'Web programming: the student writes HTML, CSS and JavaScript with a live, secure preview.';
$string['privacy:metadata:runner'] = 'When the administrator sets a headless runner (a CodeLab Runner server) or allows the connection key of CodeLab, the files of an answer are sent there to measure the browser checks that count towards the mark. The name and the id of the student are not sent. Answers themselves are kept by the question engine, which exports and deletes them.';
$string['privacy:metadata:runner:files'] = 'The HTML, CSS and JavaScript the student wrote';
$string['privacy:metadata:runner:site'] = 'A short identifier of the Moodle site, made from its address or given in the connection key';
$string['range_between'] = '{$a->min} to {$a->max}';
$string['range_max'] = 'at most {$a}';
$string['range_min'] = 'at least {$a}';
$string['result_failed'] = 'Not passed';
$string['result_notmeasured'] = 'Not measured';
$string['result_passed'] = 'Passed';
$string['results'] = 'Checks passed: {$a->passed} of {$a->total}';
$string['rubric_add'] = 'Add criterion';
$string['rubric_edit'] = 'Rubric for grading by hand';
$string['rubric_edit_desc'] = 'Optional. The student sees the criteria; the teacher ticks them while grading and the mark is filled in, in proportion to the points.';
$string['rubric_grade'] = 'Rubric';
$string['rubric_points'] = '{$a} points';
$string['rubric_pointsfield'] = 'Points';
$string['rubric_remove'] = 'Remove criterion {$a}';
$string['rubric_suggested'] = 'Mark from the ticked criteria: {$a->mark} of {$a->max}';
$string['rubric_text'] = 'Criterion {$a}';
$string['rubric_title'] = 'How this will be marked';
$string['rubric_total'] = 'Together {$a} points.';
$string['runnersecret'] = 'Headless runner secret';
$string['runnersecret_desc'] = 'Shared HMAC secret matching CODELAB_SECRET on the CodeLab Runner server.';
$string['runnertimeout'] = 'Headless runner timeout (seconds)';
$string['runnertimeout_desc'] = 'Maximum time to wait for server-side browser verification (3 to 60 seconds).';
$string['runnerurl'] = 'Headless runner URL';
$string['runnerurl_desc'] = 'Optional. Address of your own CodeLab Runner (free, open source: github.com/blagojevicboban/codelab-runner) with Playwright and Chromium installed. When it is set, the HTML, CSS and JavaScript of an answer are sent to that server, which measures the browser checks that count towards the mark. It measures computed styles, grid tracks, functions and interactions in exercises of three files without libraries, media or a fake API; every other check, and every check while the runner is not available, uses the value measured in the browser of the student. Leave empty to send nothing.';
$string['source_browser'] = 'Browser';
$string['state_count'] = 'exactly {$a} items';
$string['state_has'] = 'an item with {$a}';
$string['state_lacks'] = 'no item with {$a}';
$string['state_max'] = 'at most {$a} items';
$string['state_min'] = 'at least {$a} items';
$string['summary'] = 'HTML {$a->html} characters, CSS {$a->css} characters, JavaScript {$a->js} characters.';
$string['summary_site'] = 'Site of {$a->files} files, {$a->characters} characters.';
$string['type_a11y_check'] = 'Accessibility';
$string['type_api_requests'] = 'Requests to the API';
$string['type_api_state'] = 'State of the API';
$string['type_canvas_calls'] = 'Canvas method calls';
$string['type_canvas_pixel'] = 'Canvas pixel colour';
$string['type_cookie_set'] = 'Cookie';
$string['type_css_computed'] = 'Computed style';
$string['type_css_computed_count'] = 'Number of grid tracks';
$string['type_css_rule_exists'] = 'CSS rule';
$string['type_dom_attr'] = 'Attribute of elements';
$string['type_dom_count'] = 'Number of elements';
$string['type_dom_exists'] = 'Element exists';
$string['type_dom_text'] = 'Text of an element';
$string['type_form_request'] = 'Form submitted';
$string['type_html_valid'] = 'Valid HTML';
$string['type_js_function'] = 'Function result';
$string['type_js_interaction'] = 'Clicks and input';
$string['type_link_resolves'] = 'Links lead somewhere';
$string['type_same_element_on_pages'] = 'Same element on the pages';
$string['type_storage_item'] = 'localStorage and sessionStorage';
$string['usecodelabkey'] = 'Use the connection key of CodeLab';
$string['usecodelabkey_desc'] = 'When the runner URL or secret above is empty, use the hosted runner whose connection key is set in the CodeLab plugin for TinyMCE (tiny_codelab). The HTML, CSS and JavaScript of the answers are then sent to that service, and the checks count toward its limits. If that service has no headless browser, the value measured in the browser of the student counts.';
$string['weblabheader'] = 'WebLab';
