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
$string['allpages'] = 'sve stranice';
$string['area_local'] = 'localStorage';
$string['area_session'] = 'sessionStorage';
$string['attributemissing'] = 'nema atributa {$a}';
$string['browsernote'] = 'Provere označene sa "Pregledač" meri tvoj pregledač i one ne utiču na ocenu.';
$string['builder_add'] = 'Dodaj proveru';
$string['builder_addtype'] = 'Vrsta nove provere';
$string['builder_badjson'] = 'Konfiguracija ispod nije ispravan JSON. Ispravite je da biste koristili graditelj provera.';
$string['builder_browser'] = 'Meri se u browseru';
$string['builder_checknumber'] = 'Provera {$a}';
$string['builder_checks'] = 'Provere';
$string['builder_down'] = 'Pomeri proveru {$a} naniže';
$string['builder_gradebrowser'] = 'Provere iz browsera ulaze u ocenu';
$string['builder_gradebrowser_desc'] = 'Učenik koji poznaje alate browsera može da promeni merenje u browseru, zato ovo ne uključujte za ispite.';
$string['builder_mark'] = 'Ocena: {$a}%';
$string['builder_nochecks'] = 'Još nema provera: pitanje ocenjuje nastavnik.';
$string['builder_nomark'] = 'Nijedna provera ne ulazi u ocenu.';
$string['builder_remove'] = 'Ukloni proveru {$a}';
$string['builder_reset'] = 'Počni od početnih fajlova';
$string['builder_run'] = 'Pokreni provere';
$string['builder_running'] = 'Provere su u toku...';
$string['builder_server'] = 'Proverava se na serveru';
$string['builder_solution'] = 'Isprobaj na rešenju';
$string['builder_solution_desc'] = 'Napišite rešenje kao što bi ga napisao učenik i pokrenite provere na njemu. Rešenje se čuva uz pitanje i nikad se ne prikazuje učenicima.';
$string['builder_up'] = 'Pomeri proveru {$a} naviše';
$string['cachedef_observations'] = 'Merenja headless runnera';
$string['check_a11y_check'] = 'Pristupačnost: {$a}.';
$string['check_api_requests'] = 'Stranica je poslala {$a->method} {$a->path}{$a->status}: {$a->count} puta.';
$string['check_api_state'] = 'Posle radnji resurs {$a->resource} ima: {$a->rules}.';
$string['check_canvas_calls'] = 'Metoda platna {$a->method} poziva se ovoliko puta: {$a->count}.';
$string['check_canvas_pixel'] = 'Piksel ({$a->x}, {$a->y}) elementa {$a->selector} ima boju {$a->expected}.';
$string['check_cookie_absent'] = 'Posle radnji stranica nema kolačić {$a->name}.';
$string['check_cookie_set'] = 'Stranica je postavila kolačić {$a->name}{$a->value}.';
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
$string['check_form_request'] = 'Forma je poslata metodom {$a->method}, sa akcijom {$a->action} i poljima {$a->fields}.';
$string['check_html_valid'] = 'HTML nema grešaka kao što su nezatvoreni ili pogrešno ugnežđeni elementi.';
$string['check_infile'] = '{$a->file}: {$a->check}';
$string['check_js_function'] = '{$a->name}({$a->args}) vraća {$a->expected}.';
$string['check_js_interaction'] = 'Posle radnji stranica ima {$a->count} elemenata {$a->selector}.';
$string['check_link_resolves'] = 'Veze ({$a->selector}) na strani {$a->file} vode na postojeće fajlove i sidra sajta.';
$string['check_same_element'] = '{$a->selector} je isti na ovim stranicama: {$a->pages}.';
$string['check_same_text'] = 'Tekst elementa {$a->selector} je isti na ovim stranicama: {$a->pages}.';
$string['check_storage_absent'] = 'Posle radnji {$a->area}Storage nema stavku {$a->key}.';
$string['check_storage_item'] = 'Stranica je upisala {$a->key}{$a->value} u {$a->area}Storage.';
$string['compare_markup'] = 'Elementi, atributi i tekst';
$string['compare_text'] = 'Samo tekst';
$string['config'] = 'Podešavanje vežbe (weblab-v1 JSON)';
$string['config_help'] = 'Početni fajlovi (html, css, js), koje tabove učenik može da menja (editable, readonly, hidden), početna širina (desktop, tablet, mobile), biblioteke i provere (assertions). Provere vrste dom_exists, dom_count, dom_text, dom_attr, a11y_check, css_rule_exists, html_valid, link_resolves i same_element_on_pages proverava server i one daju ocenu. Provere u pregledaču (css_computed, css_computed_count, js_interaction, js_function, canvas_calls, canvas_pixel, api_state, api_requests) meri pregledač učenika; one ulaze u ocenu samo uz "gradebrowser": true. Bez provera odgovor ocenjuje nastavnik. Graditelj provera i provera na rešenju iznad ovog polja menjaju njegove ključeve assertions, gradebrowser i solution; rešenje se čuva uz pitanje i nikad se ne šalje učenicima. Kada je files mapa putanja ("index.html", "css/style.css"), vežba je sajt od više fajlova i provera može da navede svoj fajl.';
$string['error_api'] = 'API nije ispravan: najviše 10 resursa sa najviše 200 objekata, do 100 KB i najviše 10 korisnika.';
$string['error_assertions'] = 'Provere (assertions) moraju biti lista.';
$string['error_check'] = 'Provera {$a->number}: {$a->problem}';
$string['error_check_actions'] = 'js_interaction traži radnje (click ili input, svaka sa selektorom) i check.selector.';
$string['error_check_allow'] = 'allow mora navoditi poznata HTML pravila: unclosed, misnested, stray_end, void_end, self_closing, p_block, comment, duplicate_id, duplicate_attr, doctype, charset, lang.';
$string['error_check_area'] = 'area mora biti local ili session.';
$string['error_check_attribute'] = 'dom_attr traži atribut.';
$string['error_check_colour'] = 'boja mora biti #rgb, #rrggbb, rgb(r, g, b) ili transparent.';
$string['error_check_compare'] = 'compare mora biti markup ili text.';
$string['error_check_cookie'] = 'cookie_set traži ime kolačića (bez razmaka, „=“, „;“ i „,“).';
$string['error_check_expected'] = 'nedostaje očekivana vrednost.';
$string['error_check_fields'] = 'fields mora biti objekat sa imenima i vrednostima polja forme, na primer {"name": "Ana"}.';
$string['error_check_file'] = 'file mora biti putanja .html fajla sajta (za css_rule_exists putanja .css fajla).';
$string['error_check_formmethod'] = 'method mora biti GET ili POST.';
$string['error_check_function'] = 'js_function traži ime funkcije.';
$string['error_check_httpmethod'] = 'method mora biti GET, POST, PUT, PATCH ili DELETE.';
$string['error_check_item'] = 'has i lacks moraju biti objekat sa poljima stavke, na primer {"done": true}.';
$string['error_check_key'] = 'storage_item traži ključ stavke (do 100 znakova).';
$string['error_check_method'] = 'canvas_calls traži ime metode platna, na primer fillRect.';
$string['error_check_pages'] = 'pages mora da navede bar dva .html fajla.';
$string['error_check_path'] = 'api_requests traži putanju koja počinje sa /api/, na primer /api/todos/:id.';
$string['error_check_point'] = 'canvas_pixel traži x i y jednake 0 ili veće.';
$string['error_check_resource'] = 'api_state traži ime resursa API-ja, na primer todos.';
$string['error_check_rule'] = 'nepoznato pravilo pristupačnosti.';
$string['error_check_selector'] = 'CSS selektor nedostaje ili nije podržan.';
$string['error_check_status'] = 'status mora biti broj od 100 do 599.';
$string['error_check_type'] = 'nepoznata vrsta provere.';
$string['error_check_viewport'] = 'širina mora biti desktop, tablet ili mobile.';
$string['error_check_weight'] = 'težina mora biti broj 0 ili veći.';
$string['error_config'] = 'Ovo nije weblab-v1 podešavanje.';
$string['error_file'] = 'Fajl {$a} nije tekst ili je veći od 256 KB.';
$string['error_linkmode'] = 'linkmode mora biti auto ili manual.';
$string['error_media'] = 'Medijski fajlovi nisu ispravni: najviše 12 slika, zvučnih ili video fajlova (png, jpg, gif, webp, mp3, ogg, wav, mp4, webm), 200 KB svaki i 700 KB zajedno.';
$string['error_rubric'] = 'Rubrika mora biti lista od najviše 12 kriterijuma.';
$string['error_rubric_points'] = 'Bodovi kriterijuma moraju biti broj veći od 0 i najviše 100.';
$string['error_rubric_text'] = 'Svaki kriterijum mora imati tekst od najviše 200 znakova.';
$string['error_site'] = 'Fajlovi sajta nisu ispravni: index.html i najviše 30 fajlova .html, .css i .js, po 256 KB i ukupno 1 MB.';
$string['error_solution'] = 'Rešenje u konfiguraciji mora da sadrži fajlove html, css i js kao tekst.';
$string['error_solution_site'] = 'Rešenje u konfiguraciji nije ispravan sajt: index.html i fajlovi u granicama sajta.';
$string['field_absent'] = 'Stavka ne sme da postoji';
$string['field_actions'] = 'Radnje, jedna po redu: click selektor, ili input selektor = vrednost';
$string['field_allow'] = 'Pravila koja se ne računaju (opciono), na primer doctype, lang';
$string['field_area'] = 'Skladište';
$string['field_args'] = 'Argumenti (JSON vrednosti odvojene zarezima)';
$string['field_atrule'] = 'At-pravilo (nije obavezno), na primer @media (min-width: 768px)';
$string['field_attribute'] = 'Atribut';
$string['field_calls'] = 'Tačan broj poziva';
$string['field_checkcount'] = 'Očekivani broj elemenata (prazno: bar jedan)';
$string['field_checkselector'] = 'Zatim prebroj elemente';
$string['field_colour'] = 'Boja: #rrggbb, rgb(r, g, b) ili transparent';
$string['field_compare'] = 'Šta se poredi';
$string['field_cookiename'] = 'Ime kolačića';
$string['field_cookievalue'] = 'Vrednost kolačića (prazno: bilo koja)';
$string['field_count'] = 'Tačan broj';
$string['field_expected'] = 'Očekivana vrednost';
$string['field_expectedtracks'] = 'Broj kolona ili redova';
$string['field_file'] = 'Fajl (prazno: index.html; za CSS pravilo: svi stilski fajlovi)';
$string['field_formaction'] = 'Akcija forme (prazno: bilo koja)';
$string['field_formfields'] = 'Poslata polja (JSON objekat, na primer {"name": "Ana"})';
$string['field_formmethod'] = 'Metoda forme (prazno: bilo koja)';
$string['field_has'] = 'Postoji stavka sa ovim poljima (JSON objekat)';
$string['field_httpmethod'] = 'HTTP metoda (prazno: bilo koja)';
$string['field_ignorecase'] = 'Zanemari velika i mala slova';
$string['field_items'] = 'Tačan broj stavki';
$string['field_lacks'] = 'Ne postoji stavka sa ovim poljima (JSON objekat)';
$string['field_linkselector'] = 'Koje veze se gledaju (prazno: a[href])';
$string['field_match'] = 'Poređenje';
$string['field_max'] = 'Najviše';
$string['field_message'] = 'Poruka umesto opisa (nije obavezno)';
$string['field_method'] = 'Metoda platna, na primer fillRect ili arc';
$string['field_min'] = 'Najmanje';
$string['field_name'] = 'Ime funkcije';
$string['field_optactions'] = 'Prvo radnje (nije obavezno), jedna po redu: click selektor, ili input selektor = vrednost';
$string['field_pages'] = 'Stranice, odvojene zarezima (prazno: sve)';
$string['field_path'] = 'Putanja, na primer /api/todos/:id';
$string['field_property'] = 'CSS svojstvo';
$string['field_resource'] = 'Resurs API-ja, na primer todos';
$string['field_result'] = 'Očekivani rezultat (JSON vrednost ili tekst)';
$string['field_rule'] = 'Pravilo';
$string['field_selector'] = 'CSS selektor';
$string['field_status'] = 'Status odgovora (prazno: bilo koji)';
$string['field_storagekey'] = 'Ključ';
$string['field_storagevalue'] = 'Vrednost (prazno: bilo koja)';
$string['field_tolerance'] = 'Dozvoljena razlika po kanalu boje (prazno: 16)';
$string['field_value'] = 'Vrednost';
$string['field_viewport'] = 'Širina';
$string['field_weight'] = 'Težina';
$string['field_x'] = 'x u pikselima platna';
$string['field_y'] = 'y u pikselima platna';
$string['found'] = 'Pronađeno: {$a}';
$string['match_contains'] = 'Sadrži';
$string['match_equals'] = 'Jednako';
$string['match_regex'] = 'Regularni izraz';
$string['measuring'] = 'Proveravam rešenje...';
$string['method_any'] = 'bilo koja metoda';
$string['nofile'] = 'nema fajla {$a}';
$string['noresponse'] = 'Kod nije napisan.';
$string['pleasewritecode'] = 'Napiši neki kod.';
$string['pluginname'] = 'WebLab';
$string['pluginname_help'] = 'Učenik piše HTML, CSS i JavaScript i odmah vidi stranicu u bezbednom pregledu, sa konzolom i izborom širine. Provere strukture stranice, CSS-a i pristupačnosti automatski ocenjuju odgovor; bez provera odgovor ocenjuje nastavnik.';
$string['pluginname_link'] = 'question/type/weblab';
$string['pluginnameadding'] = 'Dodavanje WebLab pitanja';
$string['pluginnameediting'] = 'Uređivanje WebLab pitanja';
$string['pluginnamesummary'] = 'Web programiranje: učenik piše HTML, CSS i JavaScript uz živ, bezbedan pregled.';
$string['privacy:metadata:runner'] = 'Kada administrator podesi headless runner (CodeLab Runner server) ili dozvoli CodeLab ključ za povezivanje, fajlovi odgovora se šalju tamo da se izmere provere u pregledaču koje se boduju. Ime i ID učenika se ne šalju. Same odgovore čuva sistem pitanja, koji ih izvozi i briše.';
$string['privacy:metadata:runner:files'] = 'HTML, CSS i JavaScript koje je učenik napisao';
$string['privacy:metadata:runner:site'] = 'Kratka oznaka Moodle sajta, napravljena od njegove adrese ili navedena u ključu za povezivanje';
$string['range_between'] = 'od {$a->min} do {$a->max}';
$string['range_max'] = 'najviše {$a}';
$string['range_min'] = 'najmanje {$a}';
$string['result_failed'] = 'Nije prošlo';
$string['result_notmeasured'] = 'Nije izmereno';
$string['result_passed'] = 'Prošlo';
$string['results'] = 'Prošlo provera: {$a->passed} od {$a->total}';
$string['rubric_add'] = 'Dodaj kriterijum';
$string['rubric_edit'] = 'Rubrika za ručno ocenjivanje';
$string['rubric_edit_desc'] = 'Nije obavezno. Učenik vidi kriterijume; nastavnik ih štiklira pri ocenjivanju i ocena se upisuje srazmerno bodovima.';
$string['rubric_grade'] = 'Rubrika';
$string['rubric_points'] = '{$a} bodova';
$string['rubric_pointsfield'] = 'Bodovi';
$string['rubric_remove'] = 'Ukloni kriterijum {$a}';
$string['rubric_suggested'] = 'Ocena prema štikliranim kriterijumima: {$a->mark} od {$a->max}';
$string['rubric_text'] = 'Kriterijum {$a}';
$string['rubric_title'] = 'Kako će se ocenjivati';
$string['rubric_total'] = 'Ukupno {$a} bodova.';
$string['runnersecret'] = 'Tajni ključ headless runnera';
$string['runnersecret_desc'] = 'Deljeni HMAC ključ koji odgovara CODELAB_SECRET na CodeLab Runner serveru.';
$string['runnertimeout'] = 'Vremensko ograničenje runnera (sekunde)';
$string['runnertimeout_desc'] = 'Najduže vreme čekanja na serversku proveru u pregledaču (3 do 60 sekundi).';
$string['runnerurl'] = 'URL headless runnera';
$string['runnerurl_desc'] = 'Opciono. Adresa sopstvenog CodeLab Runner servera (besplatan, otvorenog koda: github.com/blagojevicboban/codelab-runner) sa instaliranim Playwright-om i Chromium-om. Kada je podešena, HTML, CSS i JavaScript odgovora šalju se na taj server, koji meri provere u pregledaču koje se boduju. Meri izračunate stilove, kolone mreže, funkcije i interakcije u zadacima od tri fajla bez biblioteka, medija i lažnog API-ja; za sve ostale provere, i dok runner nije dostupan, važi vrednost izmerena u pregledaču učenika. Ostavite prazno da se ništa ne šalje.';
$string['source_browser'] = 'Pregledač';
$string['state_count'] = 'tačno {$a} stavki';
$string['state_has'] = 'stavku sa {$a}';
$string['state_lacks'] = 'nijednu stavku sa {$a}';
$string['state_max'] = 'najviše {$a} stavki';
$string['state_min'] = 'najmanje {$a} stavki';
$string['summary'] = 'HTML {$a->html} znakova, CSS {$a->css} znakova, JavaScript {$a->js} znakova.';
$string['summary_site'] = 'Sajt: fajlova {$a->files}, znakova {$a->characters}.';
$string['type_a11y_check'] = 'Pristupačnost';
$string['type_api_requests'] = 'Zahtevi ka API-ju';
$string['type_api_state'] = 'Stanje API-ja';
$string['type_canvas_calls'] = 'Pozivi metode platna';
$string['type_canvas_pixel'] = 'Boja piksela platna';
$string['type_cookie_set'] = 'Kolačić';
$string['type_css_computed'] = 'Izračunati stil';
$string['type_css_computed_count'] = 'Broj kolona mreže';
$string['type_css_rule_exists'] = 'CSS pravilo';
$string['type_dom_attr'] = 'Atribut elemenata';
$string['type_dom_count'] = 'Broj elemenata';
$string['type_dom_exists'] = 'Element postoji';
$string['type_dom_text'] = 'Tekst elementa';
$string['type_form_request'] = 'Forma poslata';
$string['type_html_valid'] = 'Ispravan HTML';
$string['type_js_function'] = 'Rezultat funkcije';
$string['type_js_interaction'] = 'Klikovi i unos';
$string['type_link_resolves'] = 'Veze vode na postojeće fajlove';
$string['type_same_element_on_pages'] = 'Isti element na stranicama';
$string['type_storage_item'] = 'localStorage i sessionStorage';
$string['usecodelabkey'] = 'Koristi CodeLab ključ za povezivanje';
$string['usecodelabkey_desc'] = 'Kada su adresa ili tajni ključ runnera iznad prazni, koristi se runner čiji je ključ za povezivanje unet u CodeLab dodatku za TinyMCE (tiny_codelab). HTML, CSS i JavaScript odgovora se tada šalju tom servisu, a provere se računaju u njegova ograničenja. Ako taj servis nema headless pregledač, važi vrednost izmerena u pregledaču učenika.';
$string['weblabheader'] = 'WebLab';
