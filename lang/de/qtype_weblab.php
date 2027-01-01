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
 * Strings for component 'qtype_weblab', language 'de'.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['a11y_button_name'] = 'jede Schaltfläche hat einen Namen (Text oder aria-label)';
$string['a11y_heading_order'] = 'Überschriften überspringen keine Ebenen';
$string['a11y_img_alt'] = 'jedes Bild hat einen Alternativtext (alt)';
$string['a11y_input_label'] = 'jedes Formularfeld hat ein Label';
$string['a11y_link_name'] = 'jeder Link hat einen Namen (Text, aria-label oder Bild-alt-Text)';
$string['a11y_table_headers'] = 'jede Tabelle hat Kopfzellen (th)';
$string['aihints'] = 'Lab-Tutor-Hinweise';
$string['aihints_desc'] = 'Lernenden erlauben, bei dieser Frage schrittweise Hinweise vom Lab Tutor anzufordern';
$string['aihints_help'] = 'Wenn aktiviert und das optionale Plugin Lab Tutor (local_labtutor) auf der Website aktiv ist, können Lernende schrittweise Hinweise anfordern, ohne die Lösung zu sehen.';
$string['allpages'] = 'jede Seite';
$string['area_local'] = 'localStorage';
$string['area_session'] = 'sessionStorage';
$string['attributemissing'] = 'kein Attribut {$a}';
$string['browsernote'] = 'Prüfungen mit der Kennzeichnung "Browser" werden in Ihrem Browser gemessen und zählen nicht zur Note.';
$string['builder_add'] = 'Prüfung hinzufügen';
$string['builder_addtype'] = 'Typ der neuen Prüfung';
$string['builder_badjson'] = 'Die Konfiguration unten ist kein gültiges JSON. Korrigieren Sie sie, um den Prüfungseditor zu verwenden.';
$string['builder_browser'] = 'Im Browser gemessen';
$string['builder_checknumber'] = 'Prüfung {$a}';
$string['builder_checks'] = 'Prüfungen';
$string['builder_down'] = 'Prüfung {$a} nach unten verschieben';
$string['builder_gradebrowser'] = 'Browser-Prüfungen zählen zur Note';
$string['builder_gradebrowser_desc'] = 'Lernende, die die Browser-Entwicklertools kennen, können eine Browsermessung manipulieren; lassen Sie dies für Prüfungen ausgeschaltet.';
$string['builder_mark'] = 'Note: {$a}%';
$string['builder_nochecks'] = 'Noch keine Prüfungen: Die Frage wird von der Lehrkraft bewertet.';
$string['builder_nomark'] = 'Keine Prüfung zählt zur Note.';
$string['builder_remove'] = 'Prüfung {$a} entfernen';
$string['builder_reset'] = 'Mit den Startdateien beginnen';
$string['builder_run'] = 'Prüfungen ausführen';
$string['builder_running'] = 'Prüfungen laufen...';
$string['builder_server'] = 'Auf dem Server geprüft';
$string['builder_solution'] = 'Mit einer Lösung testen';
$string['builder_solution_desc'] = 'Schreiben Sie eine Lösung wie ein Lernender und führen Sie die Prüfungen darauf aus. Die Lösung wird mit der Frage gespeichert und Lernenden nie angezeigt.';
$string['builder_up'] = 'Prüfung {$a} nach oben verschieben';
$string['cachedef_observations'] = 'Messungen des Headless-Runners';
$string['check_a11y_check'] = 'Barrierefreiheit: {$a}.';
$string['check_api_requests'] = 'Die Seite hat {$a->method} {$a->path}{$a->status} gesendet: {$a->count}-mal.';
$string['check_api_state'] = 'Nach den Aktionen hat die Ressource {$a->resource}: {$a->rules}.';
$string['check_canvas_calls'] = 'Aufrufe der Canvas-Methode {$a->method}: {$a->count}.';
$string['check_canvas_pixel'] = 'Das Pixel ({$a->x}, {$a->y}) von {$a->selector} hat die Farbe {$a->expected}.';
$string['check_cookie_absent'] = 'Nach den Aktionen hat die Seite kein Cookie {$a->name}.';
$string['check_cookie_set'] = 'Die Seite hat das Cookie {$a->name}{$a->value} gesetzt.';
$string['check_css_computed'] = 'Bei Breite {$a->viewport} ist {$a->property} von {$a->selector} gleich {$a->expected}.';
$string['check_css_computed_count'] = 'Bei Breite {$a->viewport} hat {$a->selector} {$a->expected} Tracks in {$a->property}.';
$string['check_css_rule_exists'] = 'Das CSS enthält die Regel {$a}.';
$string['check_dom_attr'] = 'Jedes Element {$a->selector} hat das Attribut {$a->attribute}.';
$string['check_dom_attr_value'] = 'Das Attribut {$a->attribute} von {$a->selector} ist "{$a->expected}".';
$string['check_dom_count'] = 'Anzahl der Elemente {$a->selector}: {$a->range}.';
$string['check_dom_exists'] = 'Die Seite enthält {$a->selector}.';
$string['check_dom_text'] = 'Der Text von {$a->selector} ist "{$a->expected}".';
$string['check_dom_text_contains'] = 'Der Text von {$a->selector} enthält "{$a->expected}".';
$string['check_dom_text_regex'] = 'Der Text von {$a->selector} entspricht dem Muster {$a->expected}.';
$string['check_form_request'] = 'Ein Formular wurde mit Methode {$a->method}, Ziel {$a->action} und Feldern {$a->fields} gesendet.';
$string['check_html_valid'] = 'Das HTML enthält keine Fehler wie ungeschlossene oder falsch verschachtelte Elemente.';
$string['check_infile'] = '{$a->file}: {$a->check}';
$string['check_js_function'] = '{$a->name}({$a->args}) liefert {$a->expected}.';
$string['check_js_interaction'] = 'Nach den Aktionen hat die Seite {$a->count} Elemente {$a->selector}.';
$string['check_link_resolves'] = 'Die Links ({$a->selector}) von {$a->file} führen zu Dateien und Ankern der Website.';
$string['check_same_element'] = '{$a->selector} ist auf diesen Seiten identisch: {$a->pages}.';
$string['check_same_text'] = 'Der Text von {$a->selector} ist auf diesen Seiten identisch: {$a->pages}.';
$string['check_storage_absent'] = 'Nach den Aktionen enthält {$a->area}Storage keinen Eintrag {$a->key}.';
$string['check_storage_item'] = 'Die Seite hat {$a->key}{$a->value} in {$a->area}Storage gespeichert.';
$string['compare_markup'] = 'Elemente, Attribute und Text';
$string['compare_text'] = 'Nur Text';
$string['config'] = 'Aufgabenkonfiguration (weblab-v1 JSON)';
$string['config_help'] = 'Startdateien (html, css, js), bearbeitbare Tabs (editable, readonly, hidden), Startbreite (desktop, tablet, mobile), Bibliotheken und Prüfungen (assertions). Prüfungen vom Typ dom_exists, dom_count, dom_text, dom_attr, a11y_check, css_rule_exists, html_valid, link_resolves und same_element_on_pages werden auf dem Server geprüft und ergeben die Note. Browser-Prüfungen (css_computed, css_computed_count, js_interaction, js_function, canvas_calls, canvas_pixel, api_state, api_requests) werden im Browser der Lernenden gemessen und zählen nur mit "gradebrowser": true zur Note. Ohne Prüfungen bewertet die Lehrkraft die Antwort. Der Prüfungseditor und der Lösungstest über diesem Feld bearbeiten assertions, gradebrowser und solution; die Lösung wird mit der Frage gespeichert und Lernenden nie gesendet. Wenn files eine Pfadzuordnung ist ("index.html", "css/style.css"), ist die Aufgabe eine mehrseitige Website und eine Prüfung kann ihre Datei angeben.';
$string['error_api'] = 'Die API ist ungültig: höchstens 10 Ressourcen mit je maximal 200 Objekten, höchstens 100 KB und höchstens 10 Benutzer.';
$string['error_assertions'] = 'Die Prüfungen (assertions) müssen eine Liste sein.';
$string['error_check'] = 'Prüfung {$a->number}: {$a->problem}';
$string['error_check_actions'] = 'js_interaction benötigt actions (click oder input, jeweils mit Selektor) und check.selector.';
$string['error_check_allow'] = 'allow muss bekannte HTML-Regeln auflisten: unclosed, misnested, stray_end, void_end, self_closing, p_block, comment, duplicate_id, duplicate_attr, doctype, charset, lang.';
$string['error_check_area'] = 'area muss local oder session sein.';
$string['error_check_attribute'] = 'dom_attr benötigt ein Attribut.';
$string['error_check_colour'] = 'Die Farbe muss #rgb, #rrggbb, rgb(r, g, b) oder transparent sein.';
$string['error_check_compare'] = 'compare muss markup oder text sein.';
$string['error_check_cookie'] = 'cookie_set benötigt den Namen eines Cookies (ohne Leerzeichen, "=", ";" oder ",").';
$string['error_check_expected'] = 'Der erwartete Wert fehlt.';
$string['error_check_fields'] = 'fields muss ein Objekt mit Namen und Werten der Formularfelder sein, z. B. {"name": "Ana"}.';
$string['error_check_file'] = 'file muss der Pfad einer .html-Datei der Website sein (bzw. einer .css-Datei für css_rule_exists).';
$string['error_check_formmethod'] = 'method muss GET oder POST sein.';
$string['error_check_function'] = 'js_function benötigt den Namen einer Funktion.';
$string['error_check_httpmethod'] = 'method muss GET, POST, PUT, PATCH oder DELETE sein.';
$string['error_check_item'] = 'has und lacks müssen ein Objekt mit Feldern eines Eintrags sein, z. B. {"done": true}.';
$string['error_check_key'] = 'storage_item benötigt den Schlüssel eines Eintrags (höchstens 100 Zeichen).';
$string['error_check_method'] = 'canvas_calls benötigt den Namen einer Canvas-Methode, z. B. fillRect.';
$string['error_check_pages'] = 'pages muss mindestens zwei .html-Dateien auflisten.';
$string['error_check_path'] = 'api_requests benötigt einen Pfad beginnend mit /api/, z. B. /api/todos/:id.';
$string['error_check_point'] = 'canvas_pixel benötigt x und y größer oder gleich 0.';
$string['error_check_resource'] = 'api_state benötigt den Namen einer API-Ressource, z. B. todos.';
$string['error_check_rule'] = 'Unbekannte Barrierefreiheitsregel.';
$string['error_check_selector'] = 'Der CSS-Selektor fehlt oder wird nicht unterstützt.';
$string['error_check_status'] = 'status muss eine Zahl von 100 bis 599 sein.';
$string['error_check_type'] = 'Unbekannter Prüfungstyp.';
$string['error_check_viewport'] = 'viewport muss desktop, tablet oder mobile sein.';
$string['error_check_weight'] = 'Die Gewichtung muss eine Zahl größer oder gleich 0 sein.';
$string['error_config'] = 'Dies ist keine gültige weblab-v1-Konfiguration.';
$string['error_file'] = 'Die Datei {$a} ist kein Text oder größer als 256 KB.';
$string['error_linkmode'] = 'linkmode muss auto oder manual sein.';
$string['error_media'] = 'Die Mediendateien sind ungültig: höchstens 12 Bild-, Audio- oder Videodateien (png, jpg, gif, webp, mp3, ogg, wav, mp4, webm), je maximal 200 KB und insgesamt 700 KB.';
$string['error_rubric'] = 'Die Bewertungsrubrik darf höchstens 12 Kriterien enthalten.';
$string['error_rubric_points'] = 'Die Punkte eines Kriteriums müssen eine Zahl über 0 und höchstens 100 sein.';
$string['error_rubric_text'] = 'Jedes Kriterium benötigt einen Text mit höchstens 200 Zeichen.';
$string['error_site'] = 'Die Dateien der Website sind ungültig: index.html und höchstens 30 .html-, .css- und .js-Dateien, je maximal 256 KB und insgesamt 1 MB.';
$string['error_solution'] = 'Die Lösung in der Konfiguration muss die Dateien html, css und js als Text enthalten.';
$string['error_solution_site'] = 'Die Lösung in der Konfiguration ist keine gültige Website: index.html und Dateien innerhalb der Grenzen einer Website.';
$string['field_absent'] = 'Der Eintrag darf nicht existieren';
$string['field_actions'] = 'Aktionen, eine pro Zeile: click Selektor, oder input Selektor = Wert';
$string['field_allow'] = 'Nicht gezählte Regeln (optional), z. B. doctype, lang';
$string['field_area'] = 'Speicher';
$string['field_args'] = 'Argumente (JSON-Werte, kommagetrennt)';
$string['field_atrule'] = 'At-Regel (optional), z. B. @media (min-width: 768px)';
$string['field_attribute'] = 'Attribut';
$string['field_calls'] = 'Genaue Anzahl der Aufrufe';
$string['field_checkcount'] = 'Erwartete Elementanzahl (leer: mindestens eines)';
$string['field_checkselector'] = 'Danach diese Elemente zählen';
$string['field_colour'] = 'Farbe: #rrggbb, rgb(r, g, b) oder transparent';
$string['field_compare'] = 'Was verglichen wird';
$string['field_cookiename'] = 'Cookie-Name';
$string['field_cookievalue'] = 'Cookie-Wert (leer: beliebig)';
$string['field_count'] = 'Genaue Anzahl';
$string['field_expected'] = 'Erwarteter Wert';
$string['field_expectedtracks'] = 'Anzahl der Tracks';
$string['field_file'] = 'Datei (leer: index.html; für CSS-Regel: jedes Stylesheet)';
$string['field_formaction'] = 'Formular-Action (leer: beliebig)';
$string['field_formfields'] = 'Gesendete Felder (JSON-Objekt, z. B. {"name": "Ana"})';
$string['field_formmethod'] = 'Formular-Methode (leer: beliebig)';
$string['field_has'] = 'Es gibt einen Eintrag mit diesen Feldern (JSON-Objekt)';
$string['field_httpmethod'] = 'HTTP-Methode (leer: beliebig)';
$string['field_ignorecase'] = 'Groß-/Kleinschreibung ignorieren';
$string['field_items'] = 'Genaue Anzahl der Einträge';
$string['field_lacks'] = 'Es gibt keinen Eintrag mit diesen Feldern (JSON-Objekt)';
$string['field_linkselector'] = 'Zu prüfende Links (leer: a[href])';
$string['field_match'] = 'Vergleich';
$string['field_max'] = 'Höchstens';
$string['field_message'] = 'Meldung anstelle der Beschreibung (optional)';
$string['field_method'] = 'Canvas-Methode, z. B. fillRect oder arc';
$string['field_min'] = 'Mindestens';
$string['field_name'] = 'Funktionsname';
$string['field_optactions'] = 'Aktionen zuvor (optional), eine pro Zeile: click Selektor, oder input Selektor = Wert';
$string['field_pages'] = 'Seiten, kommagetrennt (leer: jede Seite)';
$string['field_path'] = 'Pfad, z. B. /api/todos/:id';
$string['field_property'] = 'CSS-Eigenschaft';
$string['field_resource'] = 'API-Ressource, z. B. todos';
$string['field_result'] = 'Erwartetes Ergebnis (JSON-Wert oder Text)';
$string['field_rule'] = 'Regel';
$string['field_selector'] = 'CSS-Selektor';
$string['field_status'] = 'Status der Antwort (leer: beliebig)';
$string['field_storagekey'] = 'Schlüssel';
$string['field_storagevalue'] = 'Wert (leer: beliebig)';
$string['field_tolerance'] = 'Zulässige Abweichung pro Farbkanal (leer: 16)';
$string['field_value'] = 'Wert';
$string['field_viewport'] = 'Breite';
$string['field_weight'] = 'Gewichtung';
$string['field_x'] = 'x in Canvas-Pixeln';
$string['field_y'] = 'y in Canvas-Pixeln';
$string['found'] = 'Gefunden: {$a}';
$string['match_contains'] = 'Enthält';
$string['match_equals'] = 'Ist gleich';
$string['match_regex'] = 'Regulärer Ausdruck';
$string['measuring'] = 'Ihre Lösung wird geprüft...';
$string['method_any'] = 'beliebige Methode';
$string['nofile'] = 'keine Datei {$a}';
$string['noresponse'] = 'Kein Code geschrieben.';
$string['pleasewritecode'] = 'Bitte schreiben Sie Code.';
$string['pluginname'] = 'WebLab';
$string['pluginname_help'] = 'Lernende schreiben HTML, CSS und JavaScript und sehen die Seite live in einer sicheren Vorschau mit Konsole und Breitenumschalter. Prüfungen von Seitenstruktur, CSS und Barrierefreiheit bewerten die Antwort automatisch; ohne Prüfungen bewertet die Lehrkraft.';
$string['pluginname_link'] = 'question/type/weblab';
$string['pluginnameadding'] = 'WebLab-Frage hinzufügen';
$string['pluginnameediting'] = 'WebLab-Frage bearbeiten';
$string['pluginnamesummary'] = 'Webprogrammierung: Lernende schreiben HTML, CSS und JavaScript mit sicherer Live-Vorschau.';
$string['privacy:metadata:runner'] = 'Wenn die Administration einen Headless-Runner (einen CodeLab-Runner-Server) einrichtet oder den Verbindungsschlüssel von CodeLab zulässt, werden die Dateien einer Antwort zur Messung bewerteter Browser-Prüfungen dorthin gesendet. Name und ID der Lernenden werden nicht übermittelt. Die Antworten selbst verwaltet die Frage-Engine.';
$string['privacy:metadata:runner:files'] = 'Das von den Lernenden geschriebene HTML, CSS und JavaScript';
$string['privacy:metadata:runner:site'] = 'Eine kurze Kennung der Moodle-Website, aus ihrer Adresse erzeugt oder im Verbindungsschlüssel angegeben';
$string['range_between'] = '{$a->min} bis {$a->max}';
$string['range_max'] = 'höchstens {$a}';
$string['range_min'] = 'mindestens {$a}';
$string['result_failed'] = 'Nicht bestanden';
$string['result_notmeasured'] = 'Nicht gemessen';
$string['result_passed'] = 'Bestanden';
$string['results'] = 'Bestandene Prüfungen: {$a->passed} von {$a->total}';
$string['rubric_add'] = 'Kriterium hinzufügen';
$string['rubric_edit'] = 'Rubrik für manuelle Bewertung';
$string['rubric_edit_desc'] = 'Optional. Lernende sehen die Kriterien; die Lehrkraft hakt sie bei der Bewertung ab und die Note wird anteilig nach Punkten berechnet.';
$string['rubric_grade'] = 'Rubrik';
$string['rubric_points'] = '{$a} Punkte';
$string['rubric_pointsfield'] = 'Punkte';
$string['rubric_remove'] = 'Kriterium {$a} entfernen';
$string['rubric_suggested'] = 'Note aus den abgehakten Kriterien: {$a->mark} von {$a->max}';
$string['rubric_text'] = 'Kriterium {$a}';
$string['rubric_title'] = 'Wie dies bewertet wird';
$string['rubric_total'] = 'Insgesamt {$a} Punkte.';
$string['runnersecret'] = 'Geheimnis des Headless-Runners';
$string['runnersecret_desc'] = 'Gemeinsames HMAC-Geheimnis entsprechend CODELAB_SECRET auf dem CodeLab-Runner-Server.';
$string['runnertimeout'] = 'Zeitlimit des Headless-Runners (Sekunden)';
$string['runnertimeout_desc'] = 'Maximale Wartezeit für die serverseitige Browser-Prüfung (3 bis 60 Sekunden).';
$string['runnerurl'] = 'URL des Headless-Runners';
$string['runnerurl_desc'] = 'Optional. Adresse Ihres eigenen CodeLab-Runners (frei, Open Source: github.com/blagojevicboban/codelab-runner) mit installiertem Playwright und Chromium. Ist sie gesetzt, werden HTML, CSS und JavaScript einer Antwort zur Messung bewerteter Browser-Prüfungen an diesen Server gesendet. Er misst berechnete Stile, Grid-Tracks, Funktionen und Interaktionen in Aufgaben aus drei Dateien ohne Bibliotheken, Medien oder Fake-API; jede andere Prüfung sowie jede Prüfung bei nicht erreichbarem Runner nutzt den im Browser der Lernenden gemessenen Wert. Leer lassen, um nichts zu senden.';
$string['source_browser'] = 'Browser';
$string['state_count'] = 'genau {$a} Einträge';
$string['state_has'] = 'ein Eintrag mit {$a}';
$string['state_lacks'] = 'kein Eintrag mit {$a}';
$string['state_max'] = 'höchstens {$a} Einträge';
$string['state_min'] = 'mindestens {$a} Einträge';
$string['summary'] = 'HTML {$a->html} Zeichen, CSS {$a->css} Zeichen, JavaScript {$a->js} Zeichen.';
$string['summary_site'] = 'Website aus {$a->files} Dateien, {$a->characters} Zeichen.';
$string['type_a11y_check'] = 'Barrierefreiheit';
$string['type_api_requests'] = 'Anfragen an die API';
$string['type_api_state'] = 'Zustand der API';
$string['type_canvas_calls'] = 'Canvas-Methodenaufrufe';
$string['type_canvas_pixel'] = 'Canvas-Pixelfarbe';
$string['type_cookie_set'] = 'Cookie';
$string['type_css_computed'] = 'Berechneter Stil';
$string['type_css_computed_count'] = 'Anzahl der Grid-Tracks';
$string['type_css_rule_exists'] = 'CSS-Regel';
$string['type_dom_attr'] = 'Attribut von Elementen';
$string['type_dom_count'] = 'Anzahl von Elementen';
$string['type_dom_exists'] = 'Element existiert';
$string['type_dom_text'] = 'Text eines Elements';
$string['type_form_request'] = 'Formular abgesendet';
$string['type_html_valid'] = 'Gültiges HTML';
$string['type_js_function'] = 'Funktionsergebnis';
$string['type_js_interaction'] = 'Klicks und Eingaben';
$string['type_link_resolves'] = 'Links führen zu einem Ziel';
$string['type_same_element_on_pages'] = 'Gleiches Element auf den Seiten';
$string['type_storage_item'] = 'localStorage und sessionStorage';
$string['usecodelabkey'] = 'Verbindungsschlüssel von CodeLab verwenden';
$string['usecodelabkey_desc'] = 'Wenn Runner-URL oder Geheimnis oben leer sind, wird der gehostete Runner verwendet, dessen Verbindungsschlüssel im CodeLab-Plugin für TinyMCE (tiny_codelab) eingetragen ist. HTML, CSS und JavaScript der Antworten werden dann an diesen Dienst gesendet und die Prüfungen zählen gegen dessen Kontingent. Verfügt der Dienst über keinen Headless-Browser, zählt der im Browser der Lernenden gemessene Wert.';
$string['weblabheader'] = 'WebLab';
