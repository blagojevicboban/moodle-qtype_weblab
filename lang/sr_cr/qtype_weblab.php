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
$string['allpages'] = 'све странице';
$string['area_local'] = 'localStorage';
$string['area_session'] = 'sessionStorage';
$string['attributemissing'] = 'нема атрибута {$a}';
$string['browsernote'] = 'Провере означене са "Прегледач" мери твој прегледач и оне не утичу на оцену.';
$string['builder_add'] = 'Додај проверу';
$string['builder_addtype'] = 'Врста нове провере';
$string['builder_badjson'] = 'Конфигурација испод није исправан JSON. Исправите је да бисте користили градитељ провера.';
$string['builder_browser'] = 'Мери се у броwсеру';
$string['builder_checknumber'] = 'Провера {$a}';
$string['builder_checks'] = 'Провере';
$string['builder_down'] = 'Помери проверу {$a} наниже';
$string['builder_gradebrowser'] = 'Провере из броwсера улазе у оцену';
$string['builder_gradebrowser_desc'] = 'Ученик који познаје алате броwсера може да промени мерење у броwсеру, зато ово не укључујте за испите.';
$string['builder_mark'] = 'Оцена: {$a}%';
$string['builder_nochecks'] = 'Још нема провера: питање оцењује наставник.';
$string['builder_nomark'] = 'Ниједна провера не улази у оцену.';
$string['builder_remove'] = 'Уклони проверу {$a}';
$string['builder_reset'] = 'Почни од почетних фајлова';
$string['builder_run'] = 'Покрени провере';
$string['builder_running'] = 'Провере су у току...';
$string['builder_server'] = 'Проверава се на серверу';
$string['builder_solution'] = 'Испробај на решењу';
$string['builder_solution_desc'] = 'Напишите решење као што би га написао ученик и покрените провере на њему. Решење се чува уз питање и никад се не приказује ученицима.';
$string['builder_up'] = 'Помери проверу {$a} навише';
$string['cachedef_observations'] = 'Мерења headless runner-а';
$string['check_a11y_check'] = 'Приступачност: {$a}.';
$string['check_api_requests'] = 'Страница је послала {$a->method} {$a->path}{$a->status}: {$a->count} пута.';
$string['check_api_state'] = 'После радњи ресурс {$a->resource} има: {$a->rules}.';
$string['check_canvas_calls'] = 'Метода платна {$a->method} позива се оволико пута: {$a->count}.';
$string['check_canvas_pixel'] = 'Пиксел ({$a->x}, {$a->y}) елемента {$a->selector} има боју {$a->expected}.';
$string['check_cookie_absent'] = 'После радњи страница нема колачић {$a->name}.';
$string['check_cookie_set'] = 'Страница је поставила колачић {$a->name}{$a->value}.';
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
$string['check_form_request'] = 'Форма је послата методом {$a->method}, са акцијом {$a->action} и пољима {$a->fields}.';
$string['check_html_valid'] = 'HTML нема грешака као што су незатворени или погрешно угнежђени елементи.';
$string['check_infile'] = '{$a->file}: {$a->check}';
$string['check_js_function'] = '{$a->name}({$a->args}) враћа {$a->expected}.';
$string['check_js_interaction'] = 'После радњи страница има {$a->count} елемената {$a->selector}.';
$string['check_link_resolves'] = 'Везе ({$a->selector}) на страни {$a->file} воде на постојеће фајлове и сидра сајта.';
$string['check_same_element'] = '{$a->selector} је исти на овим страницама: {$a->pages}.';
$string['check_same_text'] = 'Текст елемента {$a->selector} је исти на овим страницама: {$a->pages}.';
$string['check_storage_absent'] = 'После радњи {$a->area}Storage нема ставку {$a->key}.';
$string['check_storage_item'] = 'Страница је уписала {$a->key}{$a->value} у {$a->area}Storage.';
$string['compare_markup'] = 'Елементи, атрибути и текст';
$string['compare_text'] = 'Само текст';
$string['config'] = 'Подешавање вежбе (weblab-v1 JSON)';
$string['config_help'] = 'Почетни фајлови (html, css, js), које табове ученик може да мења (editable, readonly, hidden), почетна ширина (desktop, tablet, mobile), библиотеке и провере (assertions). Провере врсте dom_exists, dom_count, dom_text, dom_attr, a11y_check, css_rule_exists, html_valid, link_resolves и same_element_on_pages проверава сервер и оне дају оцену. Провере у прегледачу (css_computed, css_computed_count, js_interaction, js_function, canvas_calls, canvas_pixel, api_state, api_requests) мери прегледач ученика; оне улазе у оцену само уз "gradebrowser": true. Без провера одговор оцењује наставник. Градитељ провера и провера на решењу изнад овог поља мењају његове кључеве assertions, gradebrowser и solution; решење се чува уз питање и никад се не шаље ученицима. Када је files мапа путања ("index.html", "css/style.css"), вежба је сајт од више фајлова и провера може да наведе свој фајл.';
$string['error_api'] = 'API није исправан: највише 10 ресурса са највише 200 објеката, до 100 KB и највише 10 корисника.';
$string['error_assertions'] = 'Провере (assertions) морају бити листа.';
$string['error_check'] = 'Провера {$a->number}: {$a->problem}';
$string['error_check_actions'] = 'js_interaction тражи радње (click или input, свака са селектором) и check.selector.';
$string['error_check_allow'] = 'allow мора наводити позната HTML правила: unclosed, misnested, stray_end, void_end, self_closing, p_block, comment, duplicate_id, duplicate_attr, doctype, charset, lang.';
$string['error_check_area'] = 'area мора бити local или session.';
$string['error_check_attribute'] = 'dom_attr тражи атрибут.';
$string['error_check_colour'] = 'боја мора бити #rgb, #rrggbb, rgb(r, g, b) или transparent.';
$string['error_check_compare'] = 'compare мора бити markup или text.';
$string['error_check_cookie'] = 'cookie_set тражи име колачића (без размака, „=“, „;“ и „,“).';
$string['error_check_expected'] = 'недостаје очекивана вредност.';
$string['error_check_fields'] = 'fields мора бити објекат са именима и вредностима поља форме, на пример {"name": "Ана"}.';
$string['error_check_file'] = 'file мора бити путања .html фајла сајта (за css_rule_exists путања .css фајла).';
$string['error_check_formmethod'] = 'method мора бити GET или POST.';
$string['error_check_function'] = 'js_function тражи име функције.';
$string['error_check_httpmethod'] = 'method мора бити GET, POST, PUT, PATCH или DELETE.';
$string['error_check_item'] = 'has и lacks морају бити објекат са пољима ставке, на пример {"done": true}.';
$string['error_check_key'] = 'storage_item тражи кључ ставке (до 100 знакова).';
$string['error_check_method'] = 'canvas_calls тражи име методе платна, на пример fillRect.';
$string['error_check_pages'] = 'pages мора да наведе бар два .html фајла.';
$string['error_check_path'] = 'api_requests тражи путању која почиње са /api/, на пример /api/todos/:id.';
$string['error_check_point'] = 'canvas_pixel тражи x и y једнаке 0 или веће.';
$string['error_check_resource'] = 'api_state тражи име ресурса API-ја, на пример todos.';
$string['error_check_rule'] = 'непознато правило приступачности.';
$string['error_check_selector'] = 'CSS селектор недостаје или није подржан.';
$string['error_check_status'] = 'status мора бити број од 100 до 599.';
$string['error_check_type'] = 'непозната врста провере.';
$string['error_check_viewport'] = 'ширина мора бити desktop, tablet или mobile.';
$string['error_check_weight'] = 'тежина мора бити број 0 или већи.';
$string['error_config'] = 'Ово није weblab-v1 подешавање.';
$string['error_file'] = 'Фајл {$a} није текст или је већи од 256 KB.';
$string['error_linkmode'] = 'linkmode мора бити auto или manual.';
$string['error_media'] = 'Медијски фајлови нису исправни: највише 12 слика, звучних или видео фајлова (png, jpg, gif, webp, mp3, ogg, wav, mp4, webm), 200 KB сваки и 700 KB заједно.';
$string['error_rubric'] = 'Рубрика мора бити листа од највише 12 критеријума.';
$string['error_rubric_points'] = 'Бодови критеријума морају бити број већи од 0 и највише 100.';
$string['error_rubric_text'] = 'Сваки критеријум мора имати текст од највише 200 знакова.';
$string['error_site'] = 'Фајлови сајта нису исправни: index.html и највише 30 фајлова .html, .css и .js, по 256 KB и укупно 1 MB.';
$string['error_solution'] = 'Решење у конфигурацији мора да садржи фајлове html, css и js као текст.';
$string['error_solution_site'] = 'Решење у конфигурацији није исправан сајт: index.html и фајлови у границама сајта.';
$string['field_absent'] = 'Ставка не сме да постоји';
$string['field_actions'] = 'Радње, једна по реду: click селектор, или input селектор = вредност';
$string['field_allow'] = 'Правила која се не рачунају (опционо), на пример doctype, lang';
$string['field_area'] = 'Складиште';
$string['field_args'] = 'Аргументи (JSON вредности одвојене зарезима)';
$string['field_atrule'] = 'Ат-правило (није обавезно), на пример @media (min-width: 768px)';
$string['field_attribute'] = 'Атрибут';
$string['field_calls'] = 'Тачан број позива';
$string['field_checkcount'] = 'Очекивани број елемената (празно: бар један)';
$string['field_checkselector'] = 'Затим преброј елементе';
$string['field_colour'] = 'Боја: #rrggbb, rgb(r, g, b) или transparent';
$string['field_compare'] = 'Шта се пореди';
$string['field_cookiename'] = 'Име колачића';
$string['field_cookievalue'] = 'Вредност колачића (празно: било која)';
$string['field_count'] = 'Тачан број';
$string['field_expected'] = 'Очекивана вредност';
$string['field_expectedtracks'] = 'Број колона или редова';
$string['field_file'] = 'Фајл (празно: index.html; за CSS правило: сви стилски фајлови)';
$string['field_formaction'] = 'Акција форме (празно: било која)';
$string['field_formfields'] = 'Послата поља (JSON објекат, на пример {"name": "Ана"})';
$string['field_formmethod'] = 'Метода форме (празно: било која)';
$string['field_has'] = 'Постоји ставка са овим пољима (JSON објекат)';
$string['field_httpmethod'] = 'HTTP метода (празно: било која)';
$string['field_ignorecase'] = 'Занемари велика и мала слова';
$string['field_items'] = 'Тачан број ставки';
$string['field_lacks'] = 'Не постоји ставка са овим пољима (JSON објекат)';
$string['field_linkselector'] = 'Које везе се гледају (празно: a[href])';
$string['field_match'] = 'Поређење';
$string['field_max'] = 'Највише';
$string['field_message'] = 'Порука уместо описа (није обавезно)';
$string['field_method'] = 'Метода платна, на пример fillRect или arc';
$string['field_min'] = 'Најмање';
$string['field_name'] = 'Име функције';
$string['field_optactions'] = 'Прво радње (није обавезно), једна по реду: click селектор, или input селектор = вредност';
$string['field_pages'] = 'Странице, одвојене зарезима (празно: све)';
$string['field_path'] = 'Путања, на пример /api/todos/:id';
$string['field_property'] = 'CSS својство';
$string['field_resource'] = 'Ресурс API-ја, на пример todos';
$string['field_result'] = 'Очекивани резултат (JSON вредност или текст)';
$string['field_rule'] = 'Правило';
$string['field_selector'] = 'CSS селектор';
$string['field_status'] = 'Статус одговора (празно: било који)';
$string['field_storagekey'] = 'Кључ';
$string['field_storagevalue'] = 'Вредност (празно: било која)';
$string['field_tolerance'] = 'Дозвољена разлика по каналу боје (празно: 16)';
$string['field_value'] = 'Вредност';
$string['field_viewport'] = 'Ширина';
$string['field_weight'] = 'Тежина';
$string['field_x'] = 'x у пикселима платна';
$string['field_y'] = 'y у пикселима платна';
$string['found'] = 'Пронађено: {$a}';
$string['match_contains'] = 'Садржи';
$string['match_equals'] = 'Једнако';
$string['match_regex'] = 'Регуларни израз';
$string['measuring'] = 'Проверавам решење...';
$string['method_any'] = 'било која метода';
$string['nofile'] = 'нема фајла {$a}';
$string['noresponse'] = 'Код није написан.';
$string['pleasewritecode'] = 'Напиши неки код.';
$string['pluginname'] = 'WebLab';
$string['pluginname_help'] = 'Ученик пише HTML, CSS и JavaScript и одмах види страницу у безбедном прегледу, са конзолом и избором ширине. Провере структуре странице, CSS-а и приступачности аутоматски оцењују одговор; без провера одговор оцењује наставник.';
$string['pluginname_link'] = 'question/type/weblab';
$string['pluginnameadding'] = 'Додавање WebLab питања';
$string['pluginnameediting'] = 'Уређивање WebLab питања';
$string['pluginnamesummary'] = 'Веб програмирање: ученик пише HTML, CSS и JavaScript уз жив, безбедан преглед.';
$string['privacy:metadata:runner'] = 'Када администратор подеси headless runner (CodeLab Runner сервер) или дозволи CodeLab кључ за повезивање, фајлови одговора се шаљу тамо да се измере провере у прегледачу које се бодују. Име и ID ученика се не шаљу. Саме одговоре чува систем питања, који их извози и брише.';
$string['privacy:metadata:runner:files'] = 'HTML, CSS и JavaScript које је ученик написао';
$string['privacy:metadata:runner:site'] = 'Кратка ознака Moodle сајта, направљена од његове адресе или наведена у кључу за повезивање';
$string['range_between'] = 'од {$a->min} до {$a->max}';
$string['range_max'] = 'највише {$a}';
$string['range_min'] = 'најмање {$a}';
$string['result_failed'] = 'Није прошло';
$string['result_notmeasured'] = 'Није измерено';
$string['result_passed'] = 'Прошло';
$string['results'] = 'Прошло провера: {$a->passed} од {$a->total}';
$string['rubric_add'] = 'Додај критеријум';
$string['rubric_edit'] = 'Рубрика за ручно оцењивање';
$string['rubric_edit_desc'] = 'Није обавезно. Ученик види критеријуме; наставник их штиклира при оцењивању и оцена се уписује сразмерно бодовима.';
$string['rubric_grade'] = 'Рубрика';
$string['rubric_points'] = '{$a} бодова';
$string['rubric_pointsfield'] = 'Бодови';
$string['rubric_remove'] = 'Уклони критеријум {$a}';
$string['rubric_suggested'] = 'Оцена према штиклираним критеријумима: {$a->mark} од {$a->max}';
$string['rubric_text'] = 'Критеријум {$a}';
$string['rubric_title'] = 'Како ће се оцењивати';
$string['rubric_total'] = 'Укупно {$a} бодова.';
$string['runnersecret'] = 'Тајни кључ headless runner-а';
$string['runnersecret_desc'] = 'Дељени HMAC кључ који одговара CODELAB_SECRET на CodeLab Runner серверу.';
$string['runnertimeout'] = 'Временско ограничење runner-а (секунде)';
$string['runnertimeout_desc'] = 'Најдуже време чекања на серверску проверу у прегледачу (3 до 60 секунди).';
$string['runnerurl'] = 'URL headless runner-а';
$string['runnerurl_desc'] = 'Опционо. Адреса сопственог CodeLab Runner сервера (бесплатан, отвореног кода: github.com/blagojevicboban/codelab-runner) са инсталираним Playwright-ом и Chromium-ом. Када је подешена, HTML, CSS и JavaScript одговора шаљу се на тај сервер, који мери провере у прегледачу које се бодују. Мери израчунате стилове, колоне мреже, функције и интеракције у задацима од три фајла без библиотека, медија и лажног API-ја; за све остале провере, и док runner није доступан, важи вредност измерена у прегледачу ученика. Оставите празно да се ништа не шаље.';
$string['source_browser'] = 'Прегледач';
$string['state_count'] = 'тачно {$a} ставки';
$string['state_has'] = 'ставку са {$a}';
$string['state_lacks'] = 'ниједну ставку са {$a}';
$string['state_max'] = 'највише {$a} ставки';
$string['state_min'] = 'најмање {$a} ставки';
$string['summary'] = 'HTML {$a->html} знакова, CSS {$a->css} знакова, JavaScript {$a->js} знакова.';
$string['summary_site'] = 'Сајт: фајлова {$a->files}, знакова {$a->characters}.';
$string['type_a11y_check'] = 'Приступачност';
$string['type_api_requests'] = 'Захтеви ка API-ју';
$string['type_api_state'] = 'Стање API-ја';
$string['type_canvas_calls'] = 'Позиви методе платна';
$string['type_canvas_pixel'] = 'Боја пиксела платна';
$string['type_cookie_set'] = 'Колачић';
$string['type_css_computed'] = 'Израчунати стил';
$string['type_css_computed_count'] = 'Број колона мреже';
$string['type_css_rule_exists'] = 'CSS правило';
$string['type_dom_attr'] = 'Атрибут елемената';
$string['type_dom_count'] = 'Број елемената';
$string['type_dom_exists'] = 'Елемент постоји';
$string['type_dom_text'] = 'Текст елемента';
$string['type_form_request'] = 'Форма послата';
$string['type_html_valid'] = 'Исправан HTML';
$string['type_js_function'] = 'Резултат функције';
$string['type_js_interaction'] = 'Кликови и унос';
$string['type_link_resolves'] = 'Везе воде на постојеће фајлове';
$string['type_same_element_on_pages'] = 'Исти елемент на страницама';
$string['type_storage_item'] = 'localStorage и sessionStorage';
$string['usecodelabkey'] = 'Користи CodeLab кључ за повезивање';
$string['usecodelabkey_desc'] = 'Када су адреса или тајни кључ runner-а изнад празни, користи се runner чији је кључ за повезивање унет у CodeLab додатку за TinyMCE (tiny_codelab). HTML, CSS и JavaScript одговора се тада шаљу том сервису, а провере се рачунају у његова ограничења. Ако тај сервис нема headless прегледач, важи вредност измерена у прегледачу ученика.';
$string['weblabheader'] = 'WebLab';
