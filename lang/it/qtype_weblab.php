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
 * Strings for component 'qtype_weblab', language 'it'.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['a11y_button_name'] = 'ogni pulsante ha un nome (testo o aria-label)';
$string['a11y_heading_order'] = 'le intestazioni non saltano livelli';
$string['a11y_img_alt'] = 'ogni immagine ha un testo alternativo (alt)';
$string['a11y_input_label'] = 'ogni campo del modulo ha un\'etichetta (label)';
$string['a11y_link_name'] = 'ogni link ha un nome (testo, aria-label o testo alt dell\'immagine)';
$string['a11y_table_headers'] = 'ogni tabella ha celle di intestazione (th)';
$string['aihints'] = 'Suggerimenti Lab Tutor';
$string['aihints_desc'] = 'Consenti agli studenti di chiedere suggerimenti progressivi a Lab Tutor per questa domanda';
$string['aihints_help'] = 'Quando è attivo e il plugin facoltativo Lab Tutor (local_labtutor) è abilitato sul sito, gli studenti possono chiedere suggerimenti progressivi senza vedere la soluzione.';
$string['allpages'] = 'ogni pagina';
$string['area_local'] = 'localStorage';
$string['area_session'] = 'sessionStorage';
$string['attributemissing'] = 'nessun attributo {$a}';
$string['browsernote'] = 'I controlli contrassegnati "Browser" sono misurati nel tuo browser e non contano per il voto.';
$string['builder_add'] = 'Aggiungi controllo';
$string['builder_addtype'] = 'Tipo del nuovo controllo';
$string['builder_badjson'] = 'La configurazione qui sotto non è un JSON valido. Correggila per usare il costruttore di controlli.';
$string['builder_browser'] = 'Misurato nel browser';
$string['builder_checknumber'] = 'Controllo {$a}';
$string['builder_checks'] = 'Controlli';
$string['builder_down'] = 'Sposta controllo {$a} in basso';
$string['builder_gradebrowser'] = 'I controlli del browser contano per il voto';
$string['builder_gradebrowser_desc'] = 'Uno studente che conosce gli strumenti del browser può alterare una misura locale, quindi lascia disattivata questa opzione per gli esami.';
$string['builder_mark'] = 'Voto: {$a}%';
$string['builder_nochecks'] = 'Nessun controllo ancora: la domanda è valutata dal docente.';
$string['builder_nomark'] = 'Nessun controllo conta per il voto.';
$string['builder_remove'] = 'Rimuovi controllo {$a}';
$string['builder_reset'] = 'Riparti dai file iniziali';
$string['builder_run'] = 'Esegui i controlli';
$string['builder_running'] = 'Esecuzione controlli...';
$string['builder_server'] = 'Verificato sul server';
$string['builder_solution'] = 'Testa con una soluzione';
$string['builder_solution_desc'] = 'Scrivi una soluzione come farebbe uno studente ed esegui i controlli su di essa. La soluzione viene salvata con la domanda e non viene mai mostrata agli studenti.';
$string['builder_up'] = 'Sposta controllo {$a} in alto';
$string['cachedef_observations'] = 'Misure del runner headless';
$string['check_a11y_check'] = 'Accessibilità: {$a}.';
$string['check_api_requests'] = 'La pagina ha inviato {$a->method} {$a->path}{$a->status}: {$a->count} volte.';
$string['check_api_state'] = 'Dopo le azioni la risorsa {$a->resource} ha: {$a->rules}.';
$string['check_canvas_calls'] = 'Chiamate al metodo canvas {$a->method}: {$a->count}.';
$string['check_canvas_pixel'] = 'Il pixel ({$a->x}, {$a->y}) di {$a->selector} ha il colore {$a->expected}.';
$string['check_cookie_absent'] = 'Dopo le azioni la pagina non ha alcun cookie {$a->name}.';
$string['check_cookie_set'] = 'La pagina ha impostato il cookie {$a->name}{$a->value}.';
$string['check_css_computed'] = 'Alla larghezza {$a->viewport}, {$a->property} di {$a->selector} è {$a->expected}.';
$string['check_css_computed_count'] = 'Alla larghezza {$a->viewport}, {$a->selector} ha {$a->expected} tracce in {$a->property}.';
$string['check_css_rule_exists'] = 'Il CSS contiene la regola {$a}.';
$string['check_dom_attr'] = 'Ogni elemento {$a->selector} ha l\'attributo {$a->attribute}.';
$string['check_dom_attr_value'] = 'L\'attributo {$a->attribute} di {$a->selector} è "{$a->expected}".';
$string['check_dom_count'] = 'Numero di elementi {$a->selector}: {$a->range}.';
$string['check_dom_exists'] = 'La pagina contiene {$a->selector}.';
$string['check_dom_text'] = 'Il testo di {$a->selector} è "{$a->expected}".';
$string['check_dom_text_contains'] = 'Il testo di {$a->selector} contiene "{$a->expected}".';
$string['check_dom_text_regex'] = 'Il testo di {$a->selector} corrisponde al modello {$a->expected}.';
$string['check_form_request'] = 'È stato inviato un modulo con metodo {$a->method}, azione {$a->action} e campi {$a->fields}.';
$string['check_html_valid'] = 'L\'HTML non presenta errori come elementi non chiusi o annidati male.';
$string['check_infile'] = '{$a->file}: {$a->check}';
$string['check_js_function'] = '{$a->name}({$a->args}) restituisce {$a->expected}.';
$string['check_js_interaction'] = 'Dopo le azioni la pagina ha {$a->count} elementi {$a->selector}.';
$string['check_link_resolves'] = 'I link ({$a->selector}) di {$a->file} conducono a file e ancore del sito.';
$string['check_same_element'] = '{$a->selector} è uguale in queste pagine: {$a->pages}.';
$string['check_same_text'] = 'Il testo di {$a->selector} è uguale in queste pagine: {$a->pages}.';
$string['check_storage_absent'] = 'Dopo le azioni {$a->area}Storage non ha la voce {$a->key}.';
$string['check_storage_item'] = 'La pagina ha salvato {$a->key}{$a->value} in {$a->area}Storage.';
$string['compare_markup'] = 'Elementi, attributi e testo';
$string['compare_text'] = 'Solo testo';
$string['config'] = 'Configurazione esercizio (weblab-v1 JSON)';
$string['config_help'] = 'I file iniziali (html, css, js), quali schede lo studente può modificare (editable, readonly, hidden), la larghezza iniziale (desktop, tablet, mobile), le librerie e i controlli (assertions). I controlli dom_exists, dom_count, dom_text, dom_attr, a11y_check, css_rule_exists, html_valid, link_resolves e same_element_on_pages sono verificati sul server e danno il voto. I controlli del browser (css_computed, css_computed_count, js_interaction, js_function, canvas_calls, canvas_pixel, api_state, api_requests) sono misurati nel browser dello studente e contano per il voto solo con "gradebrowser": true. Senza controlli il docente valuta la risposta. Il costruttore e il test della soluzione sopra questo campo modificano assertions, gradebrowser e solution; la soluzione viene salvata con la domanda e non viene mai inviata agli studenti. Quando files è una mappa di percorsi ("index.html", "css/style.css"), l\'esercizio è un sito multi-file e un controllo può indicare il proprio file.';
$string['error_api'] = 'L\'API non è valida: fino a 10 risorse con al massimo 200 oggetti ciascuna, fino a 100 KB e fino a 10 utenti.';
$string['error_assertions'] = 'I controlli (assertions) devono essere un elenco.';
$string['error_check'] = 'Controllo {$a->number}: {$a->problem}';
$string['error_check_actions'] = 'js_interaction richiede actions (click o input, ciascuna con selettore) e check.selector.';
$string['error_check_allow'] = 'allow deve elencare regole HTML note: unclosed, misnested, stray_end, void_end, self_closing, p_block, comment, duplicate_id, duplicate_attr, doctype, charset, lang.';
$string['error_check_area'] = 'area deve essere local o session.';
$string['error_check_attribute'] = 'dom_attr richiede un attributo.';
$string['error_check_colour'] = 'il colore deve essere #rgb, #rrggbb, rgb(r, g, b) o transparent.';
$string['error_check_compare'] = 'compare deve essere markup o text.';
$string['error_check_cookie'] = 'cookie_set richiede il nome di un cookie (senza spazi, "=", ";" o ",").';
$string['error_check_expected'] = 'manca il valore atteso.';
$string['error_check_fields'] = 'fields deve essere un oggetto con nomi e valori dei campi del modulo, ad es. {"name": "Ana"}.';
$string['error_check_file'] = 'file deve essere il percorso di un file .html del sito (o .css per css_rule_exists).';
$string['error_check_formmethod'] = 'method deve essere GET o POST.';
$string['error_check_function'] = 'js_function richiede il nome di una funzione.';
$string['error_check_httpmethod'] = 'method deve essere GET, POST, PUT, PATCH o DELETE.';
$string['error_check_item'] = 'has e lacks devono essere un oggetto con i campi di una voce, ad es. {"done": true}.';
$string['error_check_key'] = 'storage_item richiede la chiave di una voce (massimo 100 caratteri).';
$string['error_check_method'] = 'canvas_calls richiede il nome di un metodo canvas, ad es. fillRect.';
$string['error_check_pages'] = 'pages deve elencare almeno due file .html.';
$string['error_check_path'] = 'api_requests richiede un percorso che inizi con /api/, ad es. /api/todos/:id.';
$string['error_check_point'] = 'canvas_pixel richiede x e y maggiori o uguali a 0.';
$string['error_check_resource'] = 'api_state richiede il nome di una risorsa dell\'API, ad es. todos.';
$string['error_check_rule'] = 'regola di accessibilità sconosciuta.';
$string['error_check_selector'] = 'il selettore CSS manca o non è supportato.';
$string['error_check_status'] = 'status deve essere un numero da 100 a 599.';
$string['error_check_type'] = 'tipo di controllo sconosciuto.';
$string['error_check_viewport'] = 'viewport deve essere desktop, tablet o mobile.';
$string['error_check_weight'] = 'il peso deve essere un numero maggiore o uguale a 0.';
$string['error_config'] = 'Questa non è una configurazione weblab-v1.';
$string['error_file'] = 'Il file {$a} non è testo o supera i 256 KB.';
$string['error_linkmode'] = 'linkmode deve essere auto o manual.';
$string['error_media'] = 'I file multimediali non sono validi: al massimo 12 immagini, audio o video (png, jpg, gif, webp, mp3, ogg, wav, mp4, webm), 200 KB ciascuno e 700 KB in totale.';
$string['error_rubric'] = 'La rubrica deve essere un elenco di al massimo 12 criteri.';
$string['error_rubric_points'] = 'I punti di un criterio devono essere un numero maggiore di 0 e al massimo 100.';
$string['error_rubric_text'] = 'Ogni criterio richiede un testo di al massimo 200 caratteri.';
$string['error_site'] = 'I file del sito non sono validi: index.html e al massimo 30 file .html, .css e .js, 256 KB ciascuno e 1 MB in totale.';
$string['error_solution'] = 'La soluzione nella configurazione deve contenere i file html, css e js come testo.';
$string['error_solution_site'] = 'La soluzione nella configurazione non è un sito valido: index.html e file entro i limiti di un sito.';
$string['field_absent'] = 'La voce non deve esistere';
$string['field_actions'] = 'Azioni, una per riga: click selettore, oppure input selettore = valore';
$string['field_allow'] = 'Regole non conteggiate (facoltativo), ad es. doctype, lang';
$string['field_area'] = 'Archiviazione';
$string['field_args'] = 'Argomenti (valori JSON separati da virgole)';
$string['field_atrule'] = 'Regola @ (facoltativo), ad es. @media (min-width: 768px)';
$string['field_attribute'] = 'Attributo';
$string['field_calls'] = 'Numero esatto di chiamate';
$string['field_checkcount'] = 'Numero atteso di elementi (vuoto: almeno uno)';
$string['field_checkselector'] = 'Poi conta gli elementi';
$string['field_colour'] = 'Colore: #rrggbb, rgb(r, g, b) o transparent';
$string['field_compare'] = 'Cosa viene confrontato';
$string['field_cookiename'] = 'Nome del cookie';
$string['field_cookievalue'] = 'Valore del cookie (vuoto: qualsiasi)';
$string['field_count'] = 'Numero esatto';
$string['field_expected'] = 'Valore atteso';
$string['field_expectedtracks'] = 'Numero di tracce (tracks)';
$string['field_file'] = 'File (vuoto: index.html; per regola CSS: tutti i fogli di stile)';
$string['field_formaction'] = 'Action del modulo (vuoto: qualsiasi)';
$string['field_formfields'] = 'Campi inviati (oggetto JSON, ad es. {"name": "Ana"})';
$string['field_formmethod'] = 'Metodo del modulo (vuoto: qualsiasi)';
$string['field_has'] = 'Esiste una voce con questi campi (oggetto JSON)';
$string['field_httpmethod'] = 'Metodo HTTP (vuoto: qualsiasi)';
$string['field_ignorecase'] = 'Ignora maiuscole e minuscole';
$string['field_items'] = 'Numero esatto di voci';
$string['field_lacks'] = 'Non esiste alcuna voce con questi campi (oggetto JSON)';
$string['field_linkselector'] = 'Link da controllare (vuoto: a[href])';
$string['field_match'] = 'Confronto';
$string['field_max'] = 'Al massimo';
$string['field_message'] = 'Messaggio al posto della descrizione (facoltativo)';
$string['field_method'] = 'Metodo canvas, ad es. fillRect o arc';
$string['field_min'] = 'Almeno';
$string['field_name'] = 'Nome funzione';
$string['field_optactions'] = 'Azioni preliminari (facoltativo), una per riga: click selettore, oppure input selettore = valore';
$string['field_pages'] = 'Pagine, separate da virgole (vuoto: tutte le pagine)';
$string['field_path'] = 'Percorso, ad es. /api/todos/:id';
$string['field_property'] = 'Proprietà CSS';
$string['field_resource'] = 'Risorsa dell\'API, ad es. todos';
$string['field_result'] = 'Risultato atteso (valore JSON o testo)';
$string['field_rule'] = 'Regola';
$string['field_selector'] = 'Selettore CSS';
$string['field_status'] = 'Stato della risposta (vuoto: qualsiasi)';
$string['field_storagekey'] = 'Chiave';
$string['field_storagevalue'] = 'Valore (vuoto: qualsiasi)';
$string['field_tolerance'] = 'Differenza consentita per canale colore (vuoto: 16)';
$string['field_value'] = 'Valore';
$string['field_viewport'] = 'Larghezza';
$string['field_weight'] = 'Peso';
$string['field_x'] = 'x in pixel canvas';
$string['field_y'] = 'y in pixel canvas';
$string['found'] = 'Trovato: {$a}';
$string['match_contains'] = 'Contiene';
$string['match_equals'] = 'È uguale a';
$string['match_regex'] = 'Espressione regolare';
$string['measuring'] = 'Verifica della tua soluzione...';
$string['method_any'] = 'qualsiasi metodo';
$string['nofile'] = 'nessun file {$a}';
$string['noresponse'] = 'Nessun codice scritto.';
$string['pleasewritecode'] = 'Scrivi del codice.';
$string['pluginname'] = 'WebLab';
$string['pluginname_help'] = 'Lo studente scrive HTML, CSS e JavaScript e vede la pagina dal vivo in un\'anteprima sicura con console e selettore di larghezza. I controlli di struttura, CSS e accessibilità valutano automaticamente; senza controlli valuta il docente.';
$string['pluginname_link'] = 'question/type/weblab';
$string['pluginnameadding'] = 'Aggiunta di una domanda WebLab';
$string['pluginnameediting'] = 'Modifica di una domanda WebLab';
$string['pluginnamesummary'] = 'Programmazione web: lo studente scrive HTML, CSS e JavaScript con anteprima sicura dal vivo.';
$string['privacy:metadata:runner'] = 'Quando l\'amministratore imposta un runner headless (server CodeLab Runner) o consente la chiave di connessione di CodeLab, i file di una risposta vengono inviati lì per misurare i controlli browser che contano per il voto. Nome e id dello studente non vengono inviati. Le risposte sono conservate dal motore delle domande.';
$string['privacy:metadata:runner:files'] = 'L\'HTML, il CSS e il JavaScript scritti dallo studente';
$string['privacy:metadata:runner:site'] = 'Un breve identificativo del sito Moodle, ricavato dal suo indirizzo o indicato nella chiave di connessione';
$string['range_between'] = 'da {$a->min} a {$a->max}';
$string['range_max'] = 'al massimo {$a}';
$string['range_min'] = 'almeno {$a}';
$string['result_failed'] = 'Non superato';
$string['result_notmeasured'] = 'Non misurato';
$string['result_passed'] = 'Superato';
$string['results'] = 'Controlli superati: {$a->passed} su {$a->total}';
$string['rubric_add'] = 'Aggiungi criterio';
$string['rubric_edit'] = 'Rubrica per valutazione manuale';
$string['rubric_edit_desc'] = 'Facoltativa. Lo studente vede i criteri; il docente li spunta durante la valutazione e il voto viene calcolato in proporzione ai punti.';
$string['rubric_grade'] = 'Rubrica';
$string['rubric_points'] = '{$a} punti';
$string['rubric_pointsfield'] = 'Punti';
$string['rubric_remove'] = 'Rimuovi criterio {$a}';
$string['rubric_suggested'] = 'Voto dai criteri spuntati: {$a->mark} su {$a->max}';
$string['rubric_text'] = 'Criterio {$a}';
$string['rubric_title'] = 'Come verrà valutato';
$string['rubric_total'] = 'In totale {$a} punti.';
$string['runnersecret'] = 'Segreto del runner headless';
$string['runnersecret_desc'] = 'Segreto HMAC condiviso corrispondente a CODELAB_SECRET sul server CodeLab Runner.';
$string['runnertimeout'] = 'Timeout del runner headless (secondi)';
$string['runnertimeout_desc'] = 'Tempo massimo di attesa per la verifica browser lato server (da 3 a 60 secondi).';
$string['runnerurl'] = 'URL del runner headless';
$string['runnerurl_desc'] = 'Facoltativo. Indirizzo del tuo CodeLab Runner (gratuito, open source: github.com/blagojevicboban/codelab-runner) con Playwright e Chromium installati. Quando impostato, l\'HTML, il CSS e il JavaScript di una risposta vengono inviati a quel server per misurare i controlli browser che contano per il voto. Misura stili calcolati, tracce di griglia, funzioni e interazioni in esercizi di tre file senza librerie, media o finta API; ogni altro controllo, o quando il runner non è disponibile, usa il valore misurato nel browser dello studente. Lascia vuoto per non inviare nulla.';
$string['source_browser'] = 'Browser';
$string['state_count'] = 'esattamente {$a} voci';
$string['state_has'] = 'una voce con {$a}';
$string['state_lacks'] = 'nessuna voce con {$a}';
$string['state_max'] = 'al massimo {$a} voci';
$string['state_min'] = 'almeno {$a} voci';
$string['summary'] = 'HTML {$a->html} caratteri, CSS {$a->css} caratteri, JavaScript {$a->js} caratteri.';
$string['summary_site'] = 'Sito di {$a->files} file, {$a->characters} caratteri.';
$string['type_a11y_check'] = 'Accessibilità';
$string['type_api_requests'] = 'Richieste all\'API';
$string['type_api_state'] = 'Stato dell\'API';
$string['type_canvas_calls'] = 'Chiamate a metodi canvas';
$string['type_canvas_pixel'] = 'Colore pixel canvas';
$string['type_cookie_set'] = 'Cookie';
$string['type_css_computed'] = 'Stile calcolato';
$string['type_css_computed_count'] = 'Numero di tracce della griglia';
$string['type_css_rule_exists'] = 'Regola CSS';
$string['type_dom_attr'] = 'Attributo di elementi';
$string['type_dom_count'] = 'Numero di elementi';
$string['type_dom_exists'] = 'Elemento esistente';
$string['type_dom_text'] = 'Testo di un elemento';
$string['type_form_request'] = 'Modulo inviato';
$string['type_html_valid'] = 'HTML valido';
$string['type_js_function'] = 'Risultato di funzione';
$string['type_js_interaction'] = 'Clic e input';
$string['type_link_resolves'] = 'I link portano a una destinazione';
$string['type_same_element_on_pages'] = 'Stesso elemento sulle pagine';
$string['type_storage_item'] = 'localStorage e sessionStorage';
$string['usecodelabkey'] = 'Usa la chiave di connessione di CodeLab';
$string['usecodelabkey_desc'] = 'Quando l\'URL o il segreto del runner sopra è vuoto, usa il runner ospitato la cui chiave di connessione è impostata nel plugin CodeLab per TinyMCE (tiny_codelab). L\'HTML, il CSS e il JavaScript delle risposte vengono quindi inviati a quel servizio e i controlli contano nei suoi limiti. Se quel servizio non dispone di browser headless, conta il valore misurato nel browser dello studente.';
$string['weblabheader'] = 'WebLab';
