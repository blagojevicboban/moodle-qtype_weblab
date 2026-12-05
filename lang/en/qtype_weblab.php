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
$string['check_a11y_check'] = 'Accessibility: {$a}.';
$string['check_canvas_calls'] = 'The canvas method {$a->method} is called: {$a->count} times.';
$string['check_canvas_pixel'] = 'The pixel ({$a->x}, {$a->y}) of {$a->selector} has the colour {$a->expected}.';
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
$string['check_html_valid'] = 'The HTML has no mistakes such as unclosed or wrongly nested elements.';
$string['check_js_function'] = '{$a->name}({$a->args}) returns {$a->expected}.';
$string['check_js_interaction'] = 'After the actions the page has {$a->count} {$a->selector} elements.';
$string['config'] = 'Exercise configuration (weblab-v1 JSON)';
$string['config_help'] = 'The starting files (html, css, js), which tabs the student can edit (editable, readonly, hidden), the starting width (desktop, tablet, mobile), libraries and the checks (assertions). Checks of the types dom_exists, dom_count, dom_text, dom_attr, a11y_check and css_rule_exists are verified on the server and give the mark. Browser checks (css_computed, css_computed_count, js_interaction, js_function, canvas_calls, canvas_pixel) are measured in the student\'s browser; they count towards the mark only with "gradebrowser": true. Without checks the teacher grades the response. The check builder and the solution test above this field edit its assertions, gradebrowser and solution keys; the solution is saved with the question and never sent to students.';
$string['error_assertions'] = 'The checks (assertions) must be a list.';
$string['error_check'] = 'Check {$a->number}: {$a->problem}';
$string['error_check_actions'] = 'js_interaction needs actions (click or input, each with a selector) and check.selector.';
$string['error_check_allow'] = 'allow must list known HTML rules: unclosed, misnested, stray_end, void_end, self_closing, p_block, comment, duplicate_id, duplicate_attr, doctype, charset, lang.';
$string['error_check_attribute'] = 'dom_attr needs an attribute.';
$string['error_check_colour'] = 'the colour must be #rgb, #rrggbb, rgb(r, g, b) or transparent.';
$string['error_check_expected'] = 'the expected value is missing.';
$string['error_check_function'] = 'js_function needs the name of a function.';
$string['error_check_method'] = 'canvas_calls needs the name of a canvas method, for example fillRect.';
$string['error_check_point'] = 'canvas_pixel needs x and y of 0 or more.';
$string['error_check_rule'] = 'unknown accessibility rule.';
$string['error_check_selector'] = 'the CSS selector is missing or not supported.';
$string['error_check_type'] = 'unknown check type.';
$string['error_check_viewport'] = 'the viewport must be desktop, tablet or mobile.';
$string['error_check_weight'] = 'the weight must be a number of 0 or more.';
$string['error_config'] = 'This is not a weblab-v1 configuration.';
$string['error_file'] = 'The file {$a} is not text or is larger than 256 KB.';
$string['error_solution'] = 'The solution in the configuration must hold the html, css and js files as text.';
$string['field_actions'] = 'Actions, one per line: click selector, or input selector = value';
$string['field_allow'] = 'Rules not counted (optional), for example doctype, lang';
$string['field_args'] = 'Arguments (JSON values separated by commas)';
$string['field_atrule'] = 'At-rule (optional), for example @media (min-width: 768px)';
$string['field_attribute'] = 'Attribute';
$string['field_calls'] = 'Exact number of calls';
$string['field_checkcount'] = 'Expected number of elements (empty: at least one)';
$string['field_checkselector'] = 'Then count the elements';
$string['field_colour'] = 'Colour: #rrggbb, rgb(r, g, b) or transparent';
$string['field_count'] = 'Exact number';
$string['field_expected'] = 'Expected value';
$string['field_expectedtracks'] = 'Number of tracks';
$string['field_ignorecase'] = 'Ignore upper and lower case';
$string['field_match'] = 'Comparison';
$string['field_max'] = 'At most';
$string['field_message'] = 'Message instead of the description (optional)';
$string['field_method'] = 'Canvas method, for example fillRect or arc';
$string['field_min'] = 'At least';
$string['field_name'] = 'Function name';
$string['field_property'] = 'CSS property';
$string['field_result'] = 'Expected result (JSON value or text)';
$string['field_rule'] = 'Rule';
$string['field_selector'] = 'CSS selector';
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
$string['noresponse'] = 'No code written.';
$string['pleasewritecode'] = 'Please write some code.';
$string['pluginname'] = 'WebLab';
$string['pluginname_help'] = 'The student writes HTML, CSS and JavaScript and sees the page live in a secure preview, with a console and a width switch. Checks of the page structure, the CSS and accessibility grade the response automatically; without checks the teacher grades it.';
$string['pluginname_link'] = 'question/type/weblab';
$string['pluginnameadding'] = 'Adding a WebLab question';
$string['pluginnameediting'] = 'Editing a WebLab question';
$string['pluginnamesummary'] = 'Web programming: the student writes HTML, CSS and JavaScript with a live, secure preview.';
$string['privacy:metadata'] = 'The WebLab question type does not store any personal data beyond the question engine.';
$string['range_between'] = '{$a->min} to {$a->max}';
$string['range_max'] = 'at most {$a}';
$string['range_min'] = 'at least {$a}';
$string['result_failed'] = 'Not passed';
$string['result_notmeasured'] = 'Not measured';
$string['result_passed'] = 'Passed';
$string['results'] = 'Checks passed: {$a->passed} of {$a->total}';
$string['source_browser'] = 'Browser';
$string['summary'] = 'HTML {$a->html} characters, CSS {$a->css} characters, JavaScript {$a->js} characters.';
$string['type_a11y_check'] = 'Accessibility';
$string['type_canvas_calls'] = 'Canvas method calls';
$string['type_canvas_pixel'] = 'Canvas pixel colour';
$string['type_css_computed'] = 'Computed style';
$string['type_css_computed_count'] = 'Number of grid tracks';
$string['type_css_rule_exists'] = 'CSS rule';
$string['type_dom_attr'] = 'Attribute of elements';
$string['type_dom_count'] = 'Number of elements';
$string['type_dom_exists'] = 'Element exists';
$string['type_dom_text'] = 'Text of an element';
$string['type_html_valid'] = 'Valid HTML';
$string['type_js_function'] = 'Function result';
$string['type_js_interaction'] = 'Clicks and input';
$string['weblabheader'] = 'WebLab';
