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
 * Language strings for qtype_weblab, language 'sr_cr'.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['a11y_button_name'] = 'свако дугме има назив (текст или aria-label)';
$string['a11y_heading_order'] = 'наслови не прескачу нивое';
$string['a11y_img_alt'] = 'свака слика има алтернативни текст';
$string['a11y_input_label'] = 'свако поље форме има лабелу';
$string['a11y_link_name'] = 'сваки линк има назив (текст, aria-label или алтернативни текст слике)';
$string['a11y_table_headers'] = 'свака табела има ћелије заглавља (th)';
$string['browsernote'] = 'Провере означене са "Прегледач" мери твој прегледач и оне не утичу на оцену.';
$string['check_a11y_check'] = 'Приступачност: {$a}.';
$string['check_css_computed'] = 'На ширини {$a->viewport}, {$a->property} за {$a->selector} је {$a->expected}.';
$string['check_css_computed_count'] = 'На ширини {$a->viewport}, {$a->selector} има {$a->expected} трака у {$a->property}.';
$string['check_css_rule_exists'] = 'CSS садржи правило {$a}.';
$string['check_dom_attr'] = 'Сваки елемент {$a->selector} има атрибут {$a->attribute}.';
$string['check_dom_attr_value'] = 'Атрибут {$a->attribute} елемента {$a->selector} је "{$a->expected}".';
$string['check_dom_count'] = 'Број елемената {$a->selector}: {$a->range}.';
$string['check_dom_exists'] = 'Страница садржи {$a->selector}.';
$string['check_dom_text'] = 'Текст елемента {$a->selector} је "{$a->expected}".';
$string['check_dom_text_contains'] = 'Текст елемента {$a->selector} садржи "{$a->expected}".';
$string['check_dom_text_regex'] = 'Текст елемента {$a->selector} одговара обрасцу {$a->expected}.';
$string['check_js_function'] = '{$a->name}({$a->args}) враћа {$a->expected}.';
$string['check_js_interaction'] = 'После радњи страница има {$a->count} елемената {$a->selector}.';
$string['config'] = 'Подешавање вежбе (weblab-v1 JSON)';
$string['config_help'] = 'Почетни фајлови (html, css, js), које табове ученик може да мења (editable, readonly, hidden), почетна ширина (desktop, tablet, mobile), библиотеке и провере (assertions). Провере врсте dom_exists, dom_count, dom_text, dom_attr, а11y_check и css_rule_exists проверава сервер и оне дају оцену. Провере у прегледачу (css_computed, css_computed_count, js_interaction, js_function) мери прегледач ученика; оне улазе у оцену само уз "gradebrowser": true. Без провера одговор оцењује наставник.';
$string['error_assertions'] = 'Провере (assertions) морају бити листа.';
$string['error_check'] = 'Провера {$a->number}: {$a->problem}';
$string['error_check_actions'] = 'js_interaction тражи радње (click или input, свака са селектором) и check.selector.';
$string['error_check_attribute'] = 'dom_attr тражи атрибут.';
$string['error_check_expected'] = 'недостаје очекивана вредност.';
$string['error_check_function'] = 'js_function тражи име функције.';
$string['error_check_rule'] = 'непознато правило приступачности.';
$string['error_check_selector'] = 'CSS селектор недостаје или није подржан.';
$string['error_check_type'] = 'непозната врста провере.';
$string['error_check_viewport'] = 'ширина мора бити desktop, tablet или mobile.';
$string['error_check_weight'] = 'тежина мора бити број 0 или већи.';
$string['error_config'] = 'Ово није weblab-v1 подешавање.';
$string['error_file'] = 'Фајл {$a} није текст или је већи од 256 KB.';
$string['found'] = 'Пронађено: {$a}';
$string['noresponse'] = 'Код није написан.';
$string['pleasewritecode'] = 'Напиши неки код.';
$string['pluginname'] = 'WebLab';
$string['pluginname_help'] = 'Ученик пише HTML, CSS и JavaScript и одмах види страницу у безбедном прегледу, са конзолом и избором ширине. Провере структуре странице, CSS-а и приступачности аутоматски оцењују одговор; без провера одговор оцењује наставник.';
$string['pluginname_link'] = 'question/type/weblab';
$string['pluginnameadding'] = 'Додавање WebLab питања';
$string['pluginnameediting'] = 'Уређивање WebLab питања';
$string['pluginnamesummary'] = 'Веб програмирање: ученик пише HTML, CSS и JavaScript уз жив, безбедан преглед.';
$string['privacy:metadata'] = 'Тип питања WebLab не чува личне податке осим оних у систему питања.';
$string['range_between'] = 'од {$a->min} до {$a->max}';
$string['range_max'] = 'највише {$a}';
$string['range_min'] = 'најмање {$a}';
$string['result_failed'] = 'Није прошло';
$string['result_notmeasured'] = 'Није измерено';
$string['result_passed'] = 'Прошло';
$string['results'] = 'Прошло провера: {$a->passed} од {$a->total}';
$string['source_browser'] = 'Прегледач';
$string['summary'] = 'HTML {$a->html} знакова, CSS {$a->css} знакова, JavaScript {$a->js} знакова.';
$string['weblabheader'] = 'WebLab';
