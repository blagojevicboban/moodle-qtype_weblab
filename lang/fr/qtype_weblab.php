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
 * Strings for component 'qtype_weblab', language 'fr'.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['a11y_button_name'] = 'chaque bouton possède un nom (texte ou aria-label)';
$string['a11y_heading_order'] = 'les titres ne sautent aucun niveau';
$string['a11y_img_alt'] = 'chaque image possède un texte alternatif (alt)';
$string['a11y_input_label'] = 'chaque champ de formulaire possède une étiquette (label)';
$string['a11y_link_name'] = 'chaque lien possède un nom (texte, aria-label ou texte alt d\'image)';
$string['a11y_table_headers'] = 'chaque tableau possède des cellules d\'en-tête (th)';
$string['aihints'] = 'Indices Lab Tutor';
$string['aihints_desc'] = 'Autoriser les étudiants à demander des indices progressifs à Lab Tutor sur cette question';
$string['aihints_help'] = 'Lorsque cette option est activée et que le plugin facultatif Lab Tutor (local_labtutor) est actif sur le site, les étudiants peuvent demander des indices progressifs sans voir la solution.';
$string['allpages'] = 'chaque page';
$string['area_local'] = 'localStorage';
$string['area_session'] = 'sessionStorage';
$string['attributemissing'] = 'aucun attribut {$a}';
$string['browsernote'] = 'Les vérifications marquées « Navigateur » sont mesurées dans votre navigateur et ne comptent pas dans la note.';
$string['builder_add'] = 'Ajouter une vérification';
$string['builder_addtype'] = 'Type de la nouvelle vérification';
$string['builder_badjson'] = 'La configuration ci-dessous n\'est pas un JSON valide. Corrigez-la pour utiliser le constructeur de vérifications.';
$string['builder_browser'] = 'Mesuré dans le navigateur';
$string['builder_checknumber'] = 'Vérification {$a}';
$string['builder_checks'] = 'Vérifications';
$string['builder_down'] = 'Descendre la vérification {$a}';
$string['builder_gradebrowser'] = 'Les vérifications du navigateur comptent dans la note';
$string['builder_gradebrowser_desc'] = 'Un étudiant qui maîtrise les outils du navigateur peut modifier une mesure locale ; laissez donc cette option désactivée pour les examens.';
$string['builder_mark'] = 'Note : {$a}%';
$string['builder_nochecks'] = 'Aucune vérification pour le moment : la question est notée par l\'enseignant.';
$string['builder_nomark'] = 'Aucune vérification ne compte dans la note.';
$string['builder_remove'] = 'Supprimer la vérification {$a}';
$string['builder_reset'] = 'Repartir des fichiers initiaux';
$string['builder_run'] = 'Exécuter les vérifications';
$string['builder_running'] = 'Exécution des vérifications...';
$string['builder_server'] = 'Vérifié sur le serveur';
$string['builder_solution'] = 'Tester avec une solution';
$string['builder_solution_desc'] = 'Écrivez une solution comme le ferait un étudiant et exécutez les vérifications dessus. La solution est enregistrée avec la question et n\'est jamais montrée aux étudiants.';
$string['builder_up'] = 'Monter la vérification {$a}';
$string['cachedef_observations'] = 'Mesures du runner headless';
$string['check_a11y_check'] = 'Accessibilité : {$a}.';
$string['check_api_requests'] = 'La page a envoyé {$a->method} {$a->path}{$a->status} : {$a->count} fois.';
$string['check_api_state'] = 'Après les actions, la ressource {$a->resource} possède : {$a->rules}.';
$string['check_canvas_calls'] = 'Appels à la méthode canvas {$a->method} : {$a->count}.';
$string['check_canvas_pixel'] = 'Le pixel ({$a->x}, {$a->y}) de {$a->selector} a la couleur {$a->expected}.';
$string['check_cookie_absent'] = 'Après les actions, la page n\'a aucun cookie {$a->name}.';
$string['check_cookie_set'] = 'La page a défini le cookie {$a->name}{$a->value}.';
$string['check_css_computed'] = 'À la largeur {$a->viewport}, {$a->property} de {$a->selector} vaut {$a->expected}.';
$string['check_css_computed_count'] = 'À la largeur {$a->viewport}, {$a->selector} comporte {$a->expected} pistes dans {$a->property}.';
$string['check_css_rule_exists'] = 'Le CSS contient la règle {$a}.';
$string['check_dom_attr'] = 'Chaque élément {$a->selector} possède l\'attribut {$a->attribute}.';
$string['check_dom_attr_value'] = 'L\'attribut {$a->attribute} de {$a->selector} vaut "{$a->expected}".';
$string['check_dom_count'] = 'Nombre d\'éléments {$a->selector} : {$a->range}.';
$string['check_dom_exists'] = 'La page contient {$a->selector}.';
$string['check_dom_text'] = 'Le texte de {$a->selector} vaut "{$a->expected}".';
$string['check_dom_text_contains'] = 'Le texte de {$a->selector} contient "{$a->expected}".';
$string['check_dom_text_regex'] = 'Le texte de {$a->selector} correspond au motif {$a->expected}.';
$string['check_form_request'] = 'Un formulaire a été envoyé avec la méthode {$a->method}, l\'action {$a->action} et les champs {$a->fields}.';
$string['check_html_valid'] = 'Le HTML ne comporte aucune erreur telle que balise non fermée ou mal imbriquée.';
$string['check_infile'] = '{$a->file} : {$a->check}';
$string['check_js_function'] = '{$a->name}({$a->args}) renvoie {$a->expected}.';
$string['check_js_interaction'] = 'Après les actions, la page contient {$a->count} éléments {$a->selector}.';
$string['check_link_resolves'] = 'Les liens ({$a->selector}) de {$a->file} mènent à des fichiers et ancres du site.';
$string['check_same_element'] = '{$a->selector} est identique sur ces pages : {$a->pages}.';
$string['check_same_text'] = 'Le texte de {$a->selector} est identique sur ces pages : {$a->pages}.';
$string['check_storage_absent'] = 'Après les actions, {$a->area}Storage ne contient pas d\'entrée {$a->key}.';
$string['check_storage_item'] = 'La page a enregistré {$a->key}{$a->value} dans {$a->area}Storage.';
$string['compare_markup'] = 'Éléments, attributs et texte';
$string['compare_text'] = 'Texte uniquement';
$string['config'] = 'Configuration de l\'exercice (weblab-v1 JSON)';
$string['config_help'] = 'Les fichiers de départ (html, css, js), les onglets modifiables (editable, readonly, hidden), la largeur initiale (desktop, tablet, mobile), les bibliothèques et les vérifications (assertions). Les vérifications dom_exists, dom_count, dom_text, dom_attr, a11y_check, css_rule_exists, html_valid, link_resolves et same_element_on_pages sont évaluées sur le serveur et donnent la note. Les vérifications navigateur (css_computed, css_computed_count, js_interaction, js_function, canvas_calls, canvas_pixel, api_state, api_requests) sont mesurées dans le navigateur de l\'étudiant et ne comptent dans la note qu\'avec "gradebrowser": true. Sans vérifications, l\'enseignant note la réponse. Le constructeur et le test de solution ci-dessus modifient assertions, gradebrowser et solution ; la solution est enregistrée avec la question et n\'est jamais envoyée aux étudiants. Lorsque files est une table de chemins ("index.html", "css/style.css"), l\'exercice est un site multi-fichiers et une vérification peut indiquer son fichier.';
$string['error_api'] = 'L\'API n\'est pas valide : au plus 10 ressources de 200 objets maximum chacune, 100 Ko au total et 10 utilisateurs maximum.';
$string['error_assertions'] = 'Les vérifications (assertions) doivent être une liste.';
$string['error_check'] = 'Vérification {$a->number} : {$a->problem}';
$string['error_check_actions'] = 'js_interaction nécessite actions (click ou input, chacune avec un sélecteur) et check.selector.';
$string['error_check_allow'] = 'allow doit lister des règles HTML connues : unclosed, misnested, stray_end, void_end, self_closing, p_block, comment, duplicate_id, duplicate_attr, doctype, charset, lang.';
$string['error_check_area'] = 'area doit valoir local ou session.';
$string['error_check_attribute'] = 'dom_attr nécessite un attribut.';
$string['error_check_colour'] = 'la couleur doit être #rgb, #rrggbb, rgb(r, g, b) ou transparent.';
$string['error_check_compare'] = 'compare doit valoir markup ou text.';
$string['error_check_cookie'] = 'cookie_set nécessite le nom d\'un cookie (sans espace, "=", ";" ni ",").';
$string['error_check_expected'] = 'la valeur attendue est manquante.';
$string['error_check_fields'] = 'fields doit être un objet contenant les noms et valeurs des champs du formulaire, par ex. {"name": "Ana"}.';
$string['error_check_file'] = 'file doit être le chemin d\'un fichier .html du site (ou .css pour css_rule_exists).';
$string['error_check_formmethod'] = 'method doit valoir GET ou POST.';
$string['error_check_function'] = 'js_function nécessite le nom d\'une fonction.';
$string['error_check_httpmethod'] = 'method doit valoir GET, POST, PUT, PATCH ou DELETE.';
$string['error_check_item'] = 'has et lacks doivent être un objet contenant les champs d\'un élément, par ex. {"done": true}.';
$string['error_check_key'] = 'storage_item nécessite la clé d\'un élément (100 caractères maximum).';
$string['error_check_method'] = 'canvas_calls nécessite le nom d\'une méthode canvas, par ex. fillRect.';
$string['error_check_pages'] = 'pages doit lister au moins deux fichiers .html.';
$string['error_check_path'] = 'api_requests nécessite un chemin commençant par /api/, par ex. /api/todos/:id.';
$string['error_check_point'] = 'canvas_pixel nécessite x et y supérieurs ou égaux à 0.';
$string['error_check_resource'] = 'api_state nécessite le nom d\'une ressource de l\'API, par ex. todos.';
$string['error_check_rule'] = 'règle d\'accessibilité inconnue.';
$string['error_check_selector'] = 'le sélecteur CSS est manquant ou non pris en charge.';
$string['error_check_status'] = 'status doit être un nombre compris entre 100 et 599.';
$string['error_check_type'] = 'type de vérification inconnu.';
$string['error_check_viewport'] = 'viewport doit valoir desktop, tablet ou mobile.';
$string['error_check_weight'] = 'le coefficient doit être un nombre supérieur ou égal à 0.';
$string['error_config'] = 'Ce n\'est pas une configuration weblab-v1.';
$string['error_file'] = 'Le fichier {$a} n\'est pas un texte ou dépasse 256 Ko.';
$string['error_linkmode'] = 'linkmode doit valoir auto ou manual.';
$string['error_media'] = 'Les fichiers médias ne sont pas valides : au plus 12 images, audios ou vidéos (png, jpg, gif, webp, mp3, ogg, wav, mp4, webm), 200 Ko chacun et 700 Ko au total.';
$string['error_rubric'] = 'La grille d\'évaluation doit contenir au plus 12 critères.';
$string['error_rubric_points'] = 'Les points d\'un critère doivent être un nombre supérieur à 0 et au plus égal à 100.';
$string['error_rubric_text'] = 'Chaque critère nécessite un texte de 200 caractères maximum.';
$string['error_site'] = 'Les fichiers du site ne sont pas valides : index.html et au plus 30 fichiers .html, .css et .js, 256 Ko chacun et 1 Mo au total.';
$string['error_solution'] = 'La solution dans la configuration doit contenir les fichiers html, css et js sous forme de texte.';
$string['error_solution_site'] = 'La solution dans la configuration n\'est pas un site valide : index.html et fichiers dans les limites d\'un site.';
$string['field_absent'] = 'L\'élément ne doit pas exister';
$string['field_actions'] = 'Actions, une par ligne : click sélecteur, ou input sélecteur = valeur';
$string['field_allow'] = 'Règles non comptées (facultatif), par ex. doctype, lang';
$string['field_area'] = 'Stockage';
$string['field_args'] = 'Arguments (valeurs JSON séparées par des virgules)';
$string['field_atrule'] = 'Règle @ (facultatif), par ex. @media (min-width: 768px)';
$string['field_attribute'] = 'Attribut';
$string['field_calls'] = 'Nombre exact d\'appels';
$string['field_checkcount'] = 'Nombre attendu d\'éléments (vide : au moins un)';
$string['field_checkselector'] = 'Puis compter les éléments';
$string['field_colour'] = 'Couleur : #rrggbb, rgb(r, g, b) ou transparent';
$string['field_compare'] = 'Ce qui est comparé';
$string['field_cookiename'] = 'Nom du cookie';
$string['field_cookievalue'] = 'Valeur du cookie (vide : quelconque)';
$string['field_count'] = 'Nombre exact';
$string['field_expected'] = 'Valeur attendue';
$string['field_expectedtracks'] = 'Nombre de pistes (tracks)';
$string['field_file'] = 'Fichier (vide : index.html ; pour règle CSS : toutes les feuilles de style)';
$string['field_formaction'] = 'Action du formulaire (vide : quelconque)';
$string['field_formfields'] = 'Champs envoyés (objet JSON, par ex. {"name": "Ana"})';
$string['field_formmethod'] = 'Méthode du formulaire (vide : quelconque)';
$string['field_has'] = 'Il existe un élément avec ces champs (objet JSON)';
$string['field_httpmethod'] = 'Méthode HTTP (vide : quelconque)';
$string['field_ignorecase'] = 'Ignorer la casse';
$string['field_items'] = 'Nombre exact d\'éléments';
$string['field_lacks'] = 'Il n\'existe aucun élément avec ces champs (objet JSON)';
$string['field_linkselector'] = 'Liens à vérifier (vide : a[href])';
$string['field_match'] = 'Comparaison';
$string['field_max'] = 'Au plus';
$string['field_message'] = 'Message à la place de la description (facultatif)';
$string['field_method'] = 'Méthode canvas, par ex. fillRect ou arc';
$string['field_min'] = 'Au moins';
$string['field_name'] = 'Nom de la fonction';
$string['field_optactions'] = 'Actions préalables (facultatif), une par ligne : click sélecteur, ou input sélecteur = valeur';
$string['field_pages'] = 'Pages, séparées par des virgules (vide : toutes les pages)';
$string['field_path'] = 'Chemin, par ex. /api/todos/:id';
$string['field_property'] = 'Propriété CSS';
$string['field_resource'] = 'Ressource de l\'API, par ex. todos';
$string['field_result'] = 'Résultat attendu (valeur JSON ou texte)';
$string['field_rule'] = 'Règle';
$string['field_selector'] = 'Sélecteur CSS';
$string['field_status'] = 'Statut de la réponse (vide : quelconque)';
$string['field_storagekey'] = 'Clé';
$string['field_storagevalue'] = 'Valeur (vide : quelconque)';
$string['field_tolerance'] = 'Écart autorisé par canal de couleur (vide : 16)';
$string['field_value'] = 'Valeur';
$string['field_viewport'] = 'Largeur';
$string['field_weight'] = 'Coefficient';
$string['field_x'] = 'x en pixels canvas';
$string['field_y'] = 'y en pixels canvas';
$string['found'] = 'Trouvé : {$a}';
$string['match_contains'] = 'Contient';
$string['match_equals'] = 'Est égal à';
$string['match_regex'] = 'Expression régulière';
$string['measuring'] = 'Vérification de votre solution...';
$string['method_any'] = 'toute méthode';
$string['nofile'] = 'aucun fichier {$a}';
$string['noresponse'] = 'Aucun code saisi.';
$string['pleasewritecode'] = 'Veuillez écrire du code.';
$string['pluginname'] = 'WebLab';
$string['pluginname_help'] = 'L\'étudiant écrit du HTML, du CSS et du JavaScript et voit la page en direct dans un aperçu sécurisé avec console et sélecteur de largeur. Les vérifications de structure, CSS et accessibilité notent automatiquement ; sans vérifications, l\'enseignant note la réponse.';
$string['pluginname_link'] = 'question/type/weblab';
$string['pluginnameadding'] = 'Ajout d\'une question WebLab';
$string['pluginnameediting'] = 'Modification d\'une question WebLab';
$string['pluginnamesummary'] = 'Programmation web : l\'étudiant écrit HTML, CSS et JavaScript avec un aperçu sécurisé en direct.';
$string['privacy:metadata:runner'] = 'Lorsque l\'administrateur configure un runner headless (serveur CodeLab Runner) ou autorise la clé de connexion de CodeLab, les fichiers d\'une réponse y sont envoyés pour mesurer les vérifications navigateur comptant dans la note. Le nom et l\'identifiant de l\'étudiant ne sont pas transmis. Les réponses sont conservées par le moteur de questions.';
$string['privacy:metadata:runner:files'] = 'Le HTML, CSS et JavaScript écrits par l\'étudiant';
$string['privacy:metadata:runner:site'] = 'Un court identifiant du site Moodle, dérivé de son adresse ou indiqué dans la clé de connexion';
$string['range_between'] = '{$a->min} à {$a->max}';
$string['range_max'] = 'au plus {$a}';
$string['range_min'] = 'au moins {$a}';
$string['result_failed'] = 'Échec';
$string['result_notmeasured'] = 'Non mesuré';
$string['result_passed'] = 'Réussi';
$string['results'] = 'Vérifications réussies : {$a->passed} sur {$a->total}';
$string['rubric_add'] = 'Ajouter un critère';
$string['rubric_edit'] = 'Grille pour notation manuelle';
$string['rubric_edit_desc'] = 'Facultatif. L\'étudiant voit les critères ; l\'enseignant les coche lors de la notation et la note est calculée proportionnellement aux points.';
$string['rubric_grade'] = 'Grille';
$string['rubric_points'] = '{$a} points';
$string['rubric_pointsfield'] = 'Points';
$string['rubric_remove'] = 'Supprimer le critère {$a}';
$string['rubric_suggested'] = 'Note d\'après les critères cochés : {$a->mark} sur {$a->max}';
$string['rubric_text'] = 'Critère {$a}';
$string['rubric_title'] = 'Comment cela sera noté';
$string['rubric_total'] = 'Au total {$a} points.';
$string['runnersecret'] = 'Secret du runner headless';
$string['runnersecret_desc'] = 'Secret HMAC partagé identique à CODELAB_SECRET sur le serveur CodeLab Runner.';
$string['runnertimeout'] = 'Délai d\'attente du runner headless (secondes)';
$string['runnertimeout_desc'] = 'Durée maximale d\'attente pour la vérification navigateur côté serveur (3 à 60 secondes).';
$string['runnerurl'] = 'URL du runner headless';
$string['runnerurl_desc'] = 'Facultatif. Adresse de votre propre CodeLab Runner (gratuit, open source : github.com/blagojevicboban/codelab-runner) avec Playwright et Chromium installés. Lorsqu\'elle est renseignée, le HTML, CSS et JavaScript d\'une réponse sont envoyés à ce serveur pour mesurer les vérifications navigateur comptant dans la note. Il mesure les styles calculés, pistes de grille, fonctions et interactions dans les exercices à trois fichiers sans bibliothèques, médias ni fausse API ; toute autre vérification, ou lorsque le runner est indisponible, utilise la valeur mesurée dans le navigateur de l\'étudiant. Laissez vide pour ne rien envoyer.';
$string['source_browser'] = 'Navigateur';
$string['state_count'] = 'exactement {$a} éléments';
$string['state_has'] = 'un élément avec {$a}';
$string['state_lacks'] = 'aucun élément avec {$a}';
$string['state_max'] = 'au plus {$a} éléments';
$string['state_min'] = 'au moins {$a} éléments';
$string['summary'] = 'HTML {$a->html} caractères, CSS {$a->css} caractères, JavaScript {$a->js} caractères.';
$string['summary_site'] = 'Site de {$a->files} fichiers, {$a->characters} caractères.';
$string['type_a11y_check'] = 'Accessibilité';
$string['type_api_requests'] = 'Requêtes à l\'API';
$string['type_api_state'] = 'État de l\'API';
$string['type_canvas_calls'] = 'Appels de méthodes canvas';
$string['type_canvas_pixel'] = 'Couleur d\'un pixel canvas';
$string['type_cookie_set'] = 'Cookie';
$string['type_css_computed'] = 'Style calculé';
$string['type_css_computed_count'] = 'Nombre de pistes de grille';
$string['type_css_rule_exists'] = 'Règle CSS';
$string['type_dom_attr'] = 'Attribut d\'éléments';
$string['type_dom_count'] = 'Nombre d\'éléments';
$string['type_dom_exists'] = 'L\'élément existe';
$string['type_dom_text'] = 'Texte d\'un élément';
$string['type_form_request'] = 'Formulaire envoyé';
$string['type_html_valid'] = 'HTML valide';
$string['type_js_function'] = 'Résultat de fonction';
$string['type_js_interaction'] = 'Clics et saisies';
$string['type_link_resolves'] = 'Les liens mènent à une cible';
$string['type_same_element_on_pages'] = 'Même élément sur les pages';
$string['type_storage_item'] = 'localStorage et sessionStorage';
$string['usecodelabkey'] = 'Utiliser la clé de connexion de CodeLab';
$string['usecodelabkey_desc'] = 'Lorsque l\'URL ou le secret du runner ci-dessus est vide, utilise le runner hébergé dont la clé de connexion est configurée dans le plugin CodeLab pour TinyMCE (tiny_codelab). Le HTML, CSS et JavaScript des réponses sont alors envoyés à ce service et les vérifications comptent dans ses limites. Si ce service ne dispose pas de navigateur headless, la valeur mesurée dans le navigateur de l\'étudiant compte.';
$string['weblabheader'] = 'WebLab';
