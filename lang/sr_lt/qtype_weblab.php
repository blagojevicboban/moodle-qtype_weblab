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
 * Language strings for qtype_weblab, language 'sr_lt'.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['a11y_button_name'] = 'svako dugme ima naziv (tekst ili aria-label)';
$string['a11y_heading_order'] = 'naslovi ne preskaču nivoe';
$string['a11y_img_alt'] = 'svaka slika ima alternativni tekst';
$string['a11y_input_label'] = 'svako polje forme ima labelu';
$string['a11y_link_name'] = 'svaki link ima naziv (tekst, aria-label ili alternativni tekst slike)';
$string['a11y_table_headers'] = 'svaka tabela ima ćelije zaglavlja (th)';
$string['browsernote'] = 'Provere označene sa "Pregledač" meri tvoj pregledač i one ne utiču na ocenu.';
$string['check_a11y_check'] = 'Pristupačnost: {$a}.';
$string['check_css_computed'] = 'Na širini {$a->viewport}, {$a->property} za {$a->selector} je {$a->expected}.';
$string['check_css_computed_count'] = 'Na širini {$a->viewport}, {$a->selector} ima {$a->expected} traka u {$a->property}.';
$string['check_css_rule_exists'] = 'CSS sadrži pravilo {$a}.';
$string['check_dom_attr'] = 'Svaki element {$a->selector} ima atribut {$a->attribute}.';
$string['check_dom_attr_value'] = 'Atribut {$a->attribute} elementa {$a->selector} je "{$a->expected}".';
$string['check_dom_count'] = 'Broj elemenata {$a->selector}: {$a->range}.';
$string['check_dom_exists'] = 'Stranica sadrži {$a->selector}.';
$string['check_dom_text'] = 'Tekst elementa {$a->selector} je "{$a->expected}".';
$string['check_dom_text_contains'] = 'Tekst elementa {$a->selector} sadrži "{$a->expected}".';
$string['check_dom_text_regex'] = 'Tekst elementa {$a->selector} odgovara obrascu {$a->expected}.';
$string['check_js_function'] = '{$a->name}({$a->args}) vraća {$a->expected}.';
$string['check_js_interaction'] = 'Posle radnji stranica ima {$a->count} elemenata {$a->selector}.';
$string['config'] = 'Podešavanje vežbe (weblab-v1 JSON)';
$string['config_help'] = 'Početni fajlovi (html, css, js), koje tabove učenik može da menja (editable, readonly, hidden), početna širina (desktop, tablet, mobile), biblioteke i provere (assertions). Provere vrste dom_exists, dom_count, dom_text, dom_attr, a11y_check i css_rule_exists proverava server i one daju ocenu. Provere u pregledaču (css_computed, css_computed_count, js_interaction, js_function) meri pregledač učenika; one ulaze u ocenu samo uz "gradebrowser": true. Bez provera odgovor ocenjuje nastavnik.';
$string['error_assertions'] = 'Provere (assertions) moraju biti lista.';
$string['error_check'] = 'Provera {$a->number}: {$a->problem}';
$string['error_check_actions'] = 'js_interaction traži radnje (click ili input, svaka sa selektorom) i check.selector.';
$string['error_check_attribute'] = 'dom_attr traži atribut.';
$string['error_check_expected'] = 'nedostaje očekivana vrednost.';
$string['error_check_function'] = 'js_function traži ime funkcije.';
$string['error_check_rule'] = 'nepoznato pravilo pristupačnosti.';
$string['error_check_selector'] = 'CSS selektor nedostaje ili nije podržan.';
$string['error_check_type'] = 'nepoznata vrsta provere.';
$string['error_check_viewport'] = 'širina mora biti desktop, tablet ili mobile.';
$string['error_check_weight'] = 'težina mora biti broj 0 ili veći.';
$string['error_config'] = 'Ovo nije weblab-v1 podešavanje.';
$string['error_file'] = 'Fajl {$a} nije tekst ili je veći od 256 KB.';
$string['found'] = 'Pronađeno: {$a}';
$string['noresponse'] = 'Kod nije napisan.';
$string['pleasewritecode'] = 'Napiši neki kod.';
$string['pluginname'] = 'WebLab';
$string['pluginname_help'] = 'Učenik piše HTML, CSS i JavaScript i odmah vidi stranicu u bezbednom pregledu, sa konzolom i izborom širine. Provere strukture stranice, CSS-a i pristupačnosti automatski ocenjuju odgovor; bez provera odgovor ocenjuje nastavnik.';
$string['pluginname_link'] = 'question/type/weblab';
$string['pluginnameadding'] = 'Dodavanje WebLab pitanja';
$string['pluginnameediting'] = 'Uređivanje WebLab pitanja';
$string['pluginnamesummary'] = 'Web programiranje: učenik piše HTML, CSS i JavaScript uz živ, bezbedan pregled.';
$string['privacy:metadata'] = 'Tip pitanja WebLab ne čuva lične podatke osim onih u sistemu pitanja.';
$string['range_between'] = 'od {$a->min} do {$a->max}';
$string['range_max'] = 'najviše {$a}';
$string['range_min'] = 'najmanje {$a}';
$string['result_failed'] = 'Nije prošlo';
$string['result_notmeasured'] = 'Nije izmereno';
$string['result_passed'] = 'Prošlo';
$string['results'] = 'Prošlo provera: {$a->passed} od {$a->total}';
$string['source_browser'] = 'Pregledač';
$string['summary'] = 'HTML {$a->html} znakova, CSS {$a->css} znakova, JavaScript {$a->js} znakova.';
$string['weblabheader'] = 'WebLab';
