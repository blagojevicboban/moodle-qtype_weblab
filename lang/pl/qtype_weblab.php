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
 * Strings for component 'qtype_weblab', language 'pl'.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['a11y_button_name'] = 'każdy przycisk ma nazwę (tekst lub aria-label)';
$string['a11y_heading_order'] = 'nagłówki nie pomijają poziomów';
$string['a11y_img_alt'] = 'każdy obraz ma tekst alternatywny (alt)';
$string['a11y_input_label'] = 'każde pole formularza ma etykietę (label)';
$string['a11y_link_name'] = 'każdy odnośnik ma nazwę (tekst, aria-label lub alt obrazu)';
$string['a11y_table_headers'] = 'każda tabela ma komórki nagłówkowe (th)';
$string['aihints'] = 'Wskazówki Lab Tutor';
$string['aihints_desc'] = 'Pozwól studentom prosić Lab Tutor o stopniowe wskazówki w tym pytaniu';
$string['aihints_help'] = 'Po włączeniu i gdy opcjonalna wtyczka Lab Tutor (local_labtutor) jest aktywna w witrynie, studenci mogą prosić o stopniowe wskazówki bez oglądania rozwiązania.';
$string['allpages'] = 'każda strona';
$string['area_local'] = 'localStorage';
$string['area_session'] = 'sessionStorage';
$string['attributemissing'] = 'brak atrybutu {$a}';
$string['browsernote'] = 'Testy oznaczone jako „Przeglądarka” są mierzone w Twojej przeglądarce i nie wliczają się do oceny.';
$string['builder_add'] = 'Dodaj test';
$string['builder_addtype'] = 'Typ nowego testu';
$string['builder_badjson'] = 'Konfiguracja poniżej nie jest poprawnym JSON-em. Popraw ją, aby korzystać z kreatora testów.';
$string['builder_browser'] = 'Mierzone w przeglądarce';
$string['builder_checknumber'] = 'Test {$a}';
$string['builder_checks'] = 'Testy';
$string['builder_down'] = 'Przesuń test {$a} w dół';
$string['builder_gradebrowser'] = 'Testy przeglądarkowe wliczają się do oceny';
$string['builder_gradebrowser_desc'] = 'Student znający narzędzia deweloperskie przeglądarki może zmienić pomiar lokalny, więc na egzaminach pozostaw tę opcję wyłączoną.';
$string['builder_mark'] = 'Ocena: {$a}%';
$string['builder_nochecks'] = 'Brak testów: pytanie ocenia nauczyciel.';
$string['builder_nomark'] = 'Żaden test nie wlicza się do oceny.';
$string['builder_remove'] = 'Usuń test {$a}';
$string['builder_reset'] = 'Zacznij od plików początkowych';
$string['builder_run'] = 'Uruchom testy';
$string['builder_running'] = 'Uruchamianie testów...';
$string['builder_server'] = 'Sprawdzane na serwerze';
$string['builder_solution'] = 'Przetestuj na rozwiązaniu';
$string['builder_solution_desc'] = 'Napisz rozwiązanie tak jak student i uruchom na nim testy. Rozwiązanie jest zapisywane z pytaniem i nigdy nie jest pokazywane studentom.';
$string['builder_up'] = 'Przesuń test {$a} w górę';
$string['cachedef_observations'] = 'Pomiary runnera headless';
$string['check_a11y_check'] = 'Dostępność: {$a}.';
$string['check_api_requests'] = 'Strona wysłała {$a->method} {$a->path}{$a->status}: {$a->count} razy.';
$string['check_api_state'] = 'Po akcjach zasób {$a->resource} spełnia: {$a->rules}.';
$string['check_canvas_calls'] = 'Wywołania metody canvas {$a->method}: {$a->count}.';
$string['check_canvas_pixel'] = 'Piksel ({$a->x}, {$a->y}) elementu {$a->selector} ma kolor {$a->expected}.';
$string['check_cookie_absent'] = 'Po akcjach strona nie ma pliku cookie {$a->name}.';
$string['check_cookie_set'] = 'Strona ustawiła plik cookie {$a->name}{$a->value}.';
$string['check_css_computed'] = 'Przy szerokości {$a->viewport} właściwość {$a->property} dla {$a->selector} wynosi {$a->expected}.';
$string['check_css_computed_count'] = 'Przy szerokości {$a->viewport} element {$a->selector} ma {$a->expected} ścieżek w {$a->property}.';
$string['check_css_rule_exists'] = 'CSS zawiera regułę {$a}.';
$string['check_dom_attr'] = 'Każdy element {$a->selector} ma atrybut {$a->attribute}.';
$string['check_dom_attr_value'] = 'Atrybut {$a->attribute} elementu {$a->selector} ma wartość "{$a->expected}".';
$string['check_dom_count'] = 'Liczba elementów {$a->selector}: {$a->range}.';
$string['check_dom_exists'] = 'Strona zawiera {$a->selector}.';
$string['check_dom_text'] = 'Tekst elementu {$a->selector} to "{$a->expected}".';
$string['check_dom_text_contains'] = 'Tekst elementu {$a->selector} zawiera "{$a->expected}".';
$string['check_dom_text_regex'] = 'Tekst elementu {$a->selector} pasuje do wzorca {$a->expected}.';
$string['check_form_request'] = 'Wysłano formularz metodą {$a->method}, pod adres {$a->action} z polami {$a->fields}.';
$string['check_html_valid'] = 'Kod HTML nie zawiera błędów, takich jak niezamknięte lub źle zagnieżdżone elementy.';
$string['check_infile'] = '{$a->file}: {$a->check}';
$string['check_js_function'] = '{$a->name}({$a->args}) zwraca {$a->expected}.';
$string['check_js_interaction'] = 'Po akcjach strona zawiera {$a->count} elementów {$a->selector}.';
$string['check_link_resolves'] = 'Odnośniki ({$a->selector}) z {$a->file} prowadzą do plików i kotwic witryny.';
$string['check_same_element'] = '{$a->selector} jest taki sam na tych stronach: {$a->pages}.';
$string['check_same_text'] = 'Tekst {$a->selector} jest taki sam na tych stronach: {$a->pages}.';
$string['check_storage_absent'] = 'Po akcjach {$a->area}Storage nie zawiera wpisu {$a->key}.';
$string['check_storage_item'] = 'Strona zapisała {$a->key}{$a->value} w {$a->area}Storage.';
$string['compare_markup'] = 'Elementy, atrybuty i tekst';
$string['compare_text'] = 'Tylko tekst';
$string['config'] = 'Konfiguracja zadania (weblab-v1 JSON)';
$string['config_help'] = 'Pliki początkowe (html, css, js), zakładki edytowalne przez studenta (editable, readonly, hidden), początkowa szerokość (desktop, tablet, mobile), biblioteki i testy (assertions). Testy dom_exists, dom_count, dom_text, dom_attr, a11y_check, css_rule_exists, html_valid, link_resolves i same_element_on_pages są weryfikowane na serwerze i dają ocenę. Testy przeglądarkowe (css_computed, css_computed_count, js_interaction, js_function, canvas_calls, canvas_pixel, api_state, api_requests) są mierzone w przeglądarce studenta i wliczają się do oceny tylko przy "gradebrowser": true. Bez testów odpowiedź ocenia nauczyciel. Kreator testów i test rozwiązania powyżej edytują klucze assertions, gradebrowser i solution; rozwiązanie zapisywane jest z pytaniem i nigdy nie jest wysyłane studentom. Gdy files jest mapą ścieżek ("index.html", "css/style.css"), zadanie jest witryną wieloplikową i test może wskazać swój plik.';
$string['error_api'] = 'API jest nieprawidłowe: do 10 zasobów po maks. 200 obiektów każdy, do 100 KB i do 10 użytkowników.';
$string['error_assertions'] = 'Testy (assertions) muszą być listą.';
$string['error_check'] = 'Test {$a->number}: {$a->problem}';
$string['error_check_actions'] = 'js_interaction wymaga actions (click lub input, każda z selektorem) oraz check.selector.';
$string['error_check_allow'] = 'allow musi wymieniać znane reguły HTML: unclosed, misnested, stray_end, void_end, self_closing, p_block, comment, duplicate_id, duplicate_attr, doctype, charset, lang.';
$string['error_check_area'] = 'area musi mieć wartość local lub session.';
$string['error_check_attribute'] = 'dom_attr wymaga atrybutu.';
$string['error_check_colour'] = 'kolor musi mieć postać #rgb, #rrggbb, rgb(r, g, b) lub transparent.';
$string['error_check_compare'] = 'compare musi mieć wartość markup lub text.';
$string['error_check_cookie'] = 'cookie_set wymaga nazwy pliku cookie (bez spacji, "=", ";" ani ",").';
$string['error_check_expected'] = 'brakuje oczekiwanej wartości.';
$string['error_check_fields'] = 'fields musi być obiektem z nazwami i wartościami pól formularza, np. {"name": "Ana"}.';
$string['error_check_file'] = 'file musi być ścieżką pliku .html witryny (lub .css dla css_rule_exists).';
$string['error_check_formmethod'] = 'method musi mieć wartość GET lub POST.';
$string['error_check_function'] = 'js_function wymaga nazwy funkcji.';
$string['error_check_httpmethod'] = 'method musi mieć wartość GET, POST, PUT, PATCH lub DELETE.';
$string['error_check_item'] = 'has i lacks muszą być obiektem z polami elementu, np. {"done": true}.';
$string['error_check_key'] = 'storage_item wymaga klucza wpisu (maks. 100 znaków).';
$string['error_check_method'] = 'canvas_calls wymaga nazwy metody canvas, np. fillRect.';
$string['error_check_pages'] = 'pages musi wymieniać co najmniej dwa pliki .html.';
$string['error_check_path'] = 'api_requests wymaga ścieżki zaczynającej się od /api/, np. /api/todos/:id.';
$string['error_check_point'] = 'canvas_pixel wymaga x i y równych co najmniej 0.';
$string['error_check_resource'] = 'api_state wymaga nazwy zasobu API, np. todos.';
$string['error_check_rule'] = 'nieznana reguła dostępności.';
$string['error_check_selector'] = 'brak selektora CSS lub nie jest on obsługiwany.';
$string['error_check_status'] = 'status musi być liczbą od 100 do 599.';
$string['error_check_type'] = 'nieznany typ testu.';
$string['error_check_viewport'] = 'viewport musi mieć wartość desktop, tablet lub mobile.';
$string['error_check_weight'] = 'waga musi być liczbą równą co najmniej 0.';
$string['error_config'] = 'To nie jest konfiguracja weblab-v1.';
$string['error_file'] = 'Plik {$a} nie jest plikiem tekstowym lub przekracza 256 KB.';
$string['error_linkmode'] = 'linkmode musi mieć wartość auto lub manual.';
$string['error_media'] = 'Pliki multimedialne są nieprawidłowe: maks. 12 obrazów, plików audio lub wideo (png, jpg, gif, webp, mp3, ogg, wav, mp4, webm), po 200 KB każdy i 700 KB łącznie.';
$string['error_rubric'] = 'Kryteria oceniania mogą zawierać co najwyżej 12 pozycji.';
$string['error_rubric_points'] = 'Punkty kryterium muszą być liczbą większą od 0 i co najwyżej 100.';
$string['error_rubric_text'] = 'Każde kryterium wymaga tekstu o długości maks. 200 znaków.';
$string['error_site'] = 'Pliki witryny są nieprawidłowe: index.html oraz maks. 30 plików .html, .css i .js, po 256 KB każdy i 1 MB łącznie.';
$string['error_solution'] = 'Rozwiązanie w konfiguracji musi zawierać pliki html, css i js jako tekst.';
$string['error_solution_site'] = 'Rozwiązanie w konfiguracji nie jest prawidłową witryną: index.html oraz pliki w granicach limitów witryny.';
$string['field_absent'] = 'Wpis nie może istnieć';
$string['field_actions'] = 'Akcje, po jednej w wierszu: click selektor, albo input selektor = wartość';
$string['field_allow'] = 'Pomijane reguły (opcjonalnie), np. doctype, lang';
$string['field_area'] = 'Magazyn';
$string['field_args'] = 'Argumenty (wartości JSON rozdzielone przecinkami)';
$string['field_atrule'] = 'Reguła @ (opcjonalnie), np. @media (min-width: 768px)';
$string['field_attribute'] = 'Atrybut';
$string['field_calls'] = 'Dokładna liczba wywołań';
$string['field_checkcount'] = 'Oczekiwana liczba elementów (puste: co najmniej jeden)';
$string['field_checkselector'] = 'Następnie policz elementy';
$string['field_colour'] = 'Kolor: #rrggbb, rgb(r, g, b) lub transparent';
$string['field_compare'] = 'Co jest porównywane';
$string['field_cookiename'] = 'Nazwa cookie';
$string['field_cookievalue'] = 'Wartość cookie (puste: dowolna)';
$string['field_count'] = 'Dokładna liczba';
$string['field_expected'] = 'Oczekiwana wartość';
$string['field_expectedtracks'] = 'Liczba ścieżek (tracks)';
$string['field_file'] = 'Plik (puste: index.html; dla reguły CSS: każdy arkusz stylów)';
$string['field_formaction'] = 'Action formularza (puste: dowolne)';
$string['field_formfields'] = 'Wysłane pola (obiekt JSON, np. {"name": "Ana"})';
$string['field_formmethod'] = 'Metoda formularza (puste: dowolna)';
$string['field_has'] = 'Istnieje element z tymi polami (obiekt JSON)';
$string['field_httpmethod'] = 'Metoda HTTP (puste: dowolna)';
$string['field_ignorecase'] = 'Ignoruj wielkość liter';
$string['field_items'] = 'Dokładna liczba elementów';
$string['field_lacks'] = 'Brak elementu z tymi polami (obiekt JSON)';
$string['field_linkselector'] = 'Sprawdzane odnośniki (puste: a[href])';
$string['field_match'] = 'Porównanie';
$string['field_max'] = 'Co najwyżej';
$string['field_message'] = 'Komunikat zamiast opisu (opcjonalnie)';
$string['field_method'] = 'Metoda canvas, np. fillRect lub arc';
$string['field_min'] = 'Co najmniej';
$string['field_name'] = 'Nazwa funkcji';
$string['field_optactions'] = 'Wcześniejsze akcje (opcjonalnie), po jednej w wierszu: click selektor, albo input selektor = wartość';
$string['field_pages'] = 'Strony, rozdzielone przecinkami (puste: wszystkie strony)';
$string['field_path'] = 'Ścieżka, np. /api/todos/:id';
$string['field_property'] = 'Właściwość CSS';
$string['field_resource'] = 'Zasób API, np. todos';
$string['field_result'] = 'Oczekiwany wynik (wartość JSON lub tekst)';
$string['field_rule'] = 'Reguła';
$string['field_selector'] = 'Selektor CSS';
$string['field_status'] = 'Status odpowiedzi (puste: dowolny)';
$string['field_storagekey'] = 'Klucz';
$string['field_storagevalue'] = 'Wartość (puste: dowolna)';
$string['field_tolerance'] = 'Dozwolona różnica na kanał koloru (puste: 16)';
$string['field_value'] = 'Wartość';
$string['field_viewport'] = 'Szerokość';
$string['field_weight'] = 'Waga';
$string['field_x'] = 'x w pikselach canvas';
$string['field_y'] = 'y w pikselach canvas';
$string['found'] = 'Znaleziono: {$a}';
$string['match_contains'] = 'Zawiera';
$string['match_equals'] = 'Równa się';
$string['match_regex'] = 'Wyrażenie regularne';
$string['measuring'] = 'Sprawdzanie Twojego rozwiązania...';
$string['method_any'] = 'dowolna metoda';
$string['nofile'] = 'brak pliku {$a}';
$string['noresponse'] = 'Nie napisano żadnego kodu.';
$string['pleasewritecode'] = 'Napisz kod.';
$string['pluginname'] = 'WebLab';
$string['pluginname_help'] = 'Student pisze HTML, CSS i JavaScript oraz ogląda stronę na żywo w bezpiecznym podglądzie z konsolą i przełącznikiem szerokości. Testy struktury strony, CSS i dostępności oceniają odpowiedź automatycznie; bez testów ocenia ją nauczyciel.';
$string['pluginname_link'] = 'question/type/weblab';
$string['pluginnameadding'] = 'Dodawanie pytania WebLab';
$string['pluginnameediting'] = 'Edycja pytania WebLab';
$string['pluginnamesummary'] = 'Programowanie webowe: student pisze HTML, CSS i JavaScript z bezpiecznym podglądem na żywo.';
$string['privacy:metadata:runner'] = 'Gdy administrator skonfiguruje runner headless (serwer CodeLab Runner) lub zezwoli na klucz połączenia CodeLab, pliki odpowiedzi są tam wysyłane w celu pomiaru testów przeglądarkowych wliczanych do oceny. Imię, nazwisko i ID studenta nie są wysyłane. Same odpowiedzi przechowuje silnik pytań.';
$string['privacy:metadata:runner:files'] = 'HTML, CSS i JavaScript napisane przez studenta';
$string['privacy:metadata:runner:site'] = 'Krótki identyfikator witryny Moodle utworzony z jej adresu lub podany w kluczu połączenia';
$string['range_between'] = 'od {$a->min} do {$a->max}';
$string['range_max'] = 'co najwyżej {$a}';
$string['range_min'] = 'co najmniej {$a}';
$string['result_failed'] = 'Niezaliczony';
$string['result_notmeasured'] = 'Niezmierzony';
$string['result_passed'] = 'Zaliczony';
$string['results'] = 'Zaliczone testy: {$a->passed} z {$a->total}';
$string['rubric_add'] = 'Dodaj kryterium';
$string['rubric_edit'] = 'Kryteria do oceniania ręcznego';
$string['rubric_edit_desc'] = 'Opcjonalne. Student widzi kryteria; nauczyciel zaznacza je podczas oceniania, a ocena wyliczana jest proporcjonalnie do punktów.';
$string['rubric_grade'] = 'Kryteria';
$string['rubric_points'] = '{$a} pkt';
$string['rubric_pointsfield'] = 'Punkty';
$string['rubric_remove'] = 'Usuń kryterium {$a}';
$string['rubric_suggested'] = 'Ocena na podstawie zaznaczonych kryteriów: {$a->mark} z {$a->max}';
$string['rubric_text'] = 'Kryterium {$a}';
$string['rubric_title'] = 'Sposób oceniania';
$string['rubric_total'] = 'Łącznie {$a} pkt.';
$string['runnersecret'] = 'Klucz tajny runnera headless';
$string['runnersecret_desc'] = 'Wspólny sekret HMAC zgodny z CODELAB_SECRET na serwerze CodeLab Runner.';
$string['runnertimeout'] = 'Limit czasu runnera headless (sekundy)';
$string['runnertimeout_desc'] = 'Maksymalny czas oczekiwania na weryfikację przeglądarkową po stronie serwera (od 3 do 60 sekund).';
$string['runnerurl'] = 'Adres URL runnera headless';
$string['runnerurl_desc'] = 'Opcjonalny. Adres własnego serwera CodeLab Runner (darmowy, open source: github.com/blagojevicboban/codelab-runner) z zainstalowanym Playwright i Chromium. Po ustawieniu HTML, CSS i JavaScript odpowiedzi są wysyłane na ten serwer w celu pomiaru testów przeglądarkowych wliczanych do oceny. Mierzy obliczone style, ścieżki siatki, funkcje i interakcje w zadaniach z trzema plikami bez bibliotek, mediów i symulowanego API; każdy inny test oraz sytuacja niedostępności runnera korzysta z pomiaru z przeglądarki studenta. Pozostaw puste, aby nic nie wysyłać.';
$string['source_browser'] = 'Przeglądarka';
$string['state_count'] = 'dokładnie {$a} elementów';
$string['state_has'] = 'element spełniający {$a}';
$string['state_lacks'] = 'brak elementu spełniającego {$a}';
$string['state_max'] = 'co najwyżej {$a} elementów';
$string['state_min'] = 'co najmniej {$a} elementów';
$string['summary'] = 'HTML {$a->html} znaków, CSS {$a->css} znaków, JavaScript {$a->js} znaków.';
$string['summary_site'] = 'Witryna z {$a->files} plików, {$a->characters} znaków.';
$string['type_a11y_check'] = 'Dostępność';
$string['type_api_requests'] = 'Żądania do API';
$string['type_api_state'] = 'Stan API';
$string['type_canvas_calls'] = 'Wywołania metod canvas';
$string['type_canvas_pixel'] = 'Kolor piksela canvas';
$string['type_cookie_set'] = 'Plik cookie';
$string['type_css_computed'] = 'Obliczony styl';
$string['type_css_computed_count'] = 'Liczba ścieżek siatki';
$string['type_css_rule_exists'] = 'Reguła CSS';
$string['type_dom_attr'] = 'Atrybut elementów';
$string['type_dom_count'] = 'Liczba elementów';
$string['type_dom_exists'] = 'Element istnieje';
$string['type_dom_text'] = 'Tekst elementu';
$string['type_form_request'] = 'Wysłany formularz';
$string['type_html_valid'] = 'Poprawny HTML';
$string['type_js_function'] = 'Wynik funkcji';
$string['type_js_interaction'] = 'Kliknięcia i wpisywanie';
$string['type_link_resolves'] = 'Odnośniki prowadzą do celu';
$string['type_same_element_on_pages'] = 'Ten sam element na stronach';
$string['type_storage_item'] = 'localStorage i sessionStorage';
$string['usecodelabkey'] = 'Użyj klucza połączenia CodeLab';
$string['usecodelabkey_desc'] = 'Gdy adres URL lub sekret runnera powyżej są puste, używany jest hostowany runner, którego klucz połączenia ustawiono we wtyczce CodeLab dla TinyMCE (tiny_codelab). HTML, CSS i JavaScript odpowiedzi są wtedy wysyłane do tej usługi, a testy liczą się do jej limitów. Jeśli usługa nie ma przeglądarki headless, liczy się pomiar z przeglądarki studenta.';
$string['weblabheader'] = 'WebLab';
