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
$string['check_a11y_check'] = 'Accessibility: {$a}.';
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
$string['check_js_function'] = '{$a->name}({$a->args}) returns {$a->expected}.';
$string['check_js_interaction'] = 'After the actions the page has {$a->count} {$a->selector} elements.';
$string['config'] = 'Exercise configuration (weblab-v1 JSON)';
$string['config_help'] = 'The starting files (html, css, js), which tabs the student can edit (editable, readonly, hidden), the starting width (desktop, tablet, mobile), libraries and the checks (assertions). Checks of the types dom_exists, dom_count, dom_text, dom_attr, a11y_check and css_rule_exists are verified on the server and give the mark. Browser checks (css_computed, css_computed_count, js_interaction, js_function) are measured in the student\'s browser; they count towards the mark only with "gradebrowser": true. Without checks the teacher grades the response.';
$string['error_assertions'] = 'The checks (assertions) must be a list.';
$string['error_check'] = 'Check {$a->number}: {$a->problem}';
$string['error_check_actions'] = 'js_interaction needs actions (click or input, each with a selector) and check.selector.';
$string['error_check_attribute'] = 'dom_attr needs an attribute.';
$string['error_check_expected'] = 'the expected value is missing.';
$string['error_check_function'] = 'js_function needs the name of a function.';
$string['error_check_rule'] = 'unknown accessibility rule.';
$string['error_check_selector'] = 'the CSS selector is missing or not supported.';
$string['error_check_type'] = 'unknown check type.';
$string['error_check_viewport'] = 'the viewport must be desktop, tablet or mobile.';
$string['error_check_weight'] = 'the weight must be a number of 0 or more.';
$string['error_config'] = 'This is not a weblab-v1 configuration.';
$string['error_file'] = 'The file {$a} is not text or is larger than 256 KB.';
$string['found'] = 'Found: {$a}';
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
$string['weblabheader'] = 'WebLab';
