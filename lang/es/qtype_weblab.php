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
 * Strings for component 'qtype_weblab', language 'es'.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['a11y_button_name'] = 'cada botón tiene un nombre (texto o aria-label)';
$string['a11y_heading_order'] = 'los encabezados no saltan niveles';
$string['a11y_img_alt'] = 'cada imagen tiene texto alternativo (alt)';
$string['a11y_input_label'] = 'cada campo de formulario tiene una etiqueta (label)';
$string['a11y_link_name'] = 'cada enlace tiene un nombre (texto, aria-label o alt de imagen)';
$string['a11y_table_headers'] = 'cada tabla tiene celdas de encabezado (th)';
$string['aihints'] = 'Pistas de Lab Tutor';
$string['aihints_desc'] = 'Permitir que los estudiantes pidan pistas progresivas a Lab Tutor en esta pregunta';
$string['aihints_help'] = 'Cuando está activado y la extensión opcional Lab Tutor (local_labtutor) está activa en el sitio, los estudiantes pueden pedir pistas progresivas sin ver la solución.';
$string['allpages'] = 'cada página';
$string['area_local'] = 'localStorage';
$string['area_session'] = 'sessionStorage';
$string['attributemissing'] = 'sin atributo {$a}';
$string['browsernote'] = 'Las comprobaciones marcadas como "Navegador" se miden en su navegador y no cuentan para la nota.';
$string['builder_add'] = 'Añadir comprobación';
$string['builder_addtype'] = 'Tipo de la nueva comprobación';
$string['builder_badjson'] = 'La configuración inferior no es un JSON válido. Corríjala para usar el constructor de comprobaciones.';
$string['builder_browser'] = 'Medido en el navegador';
$string['builder_checknumber'] = 'Comprobación {$a}';
$string['builder_checks'] = 'Comprobaciones';
$string['builder_down'] = 'Bajar comprobación {$a}';
$string['builder_gradebrowser'] = 'Las comprobaciones del navegador cuentan para la nota';
$string['builder_gradebrowser_desc'] = 'Un estudiante que conozca las herramientas del navegador puede alterar una medición local, así que mantenga esto desactivado en exámenes.';
$string['builder_mark'] = 'Nota: {$a}%';
$string['builder_nochecks'] = 'Todavía no hay comprobaciones: la pregunta la califica el profesor.';
$string['builder_nomark'] = 'Ninguna comprobación cuenta para la nota.';
$string['builder_remove'] = 'Eliminar comprobación {$a}';
$string['builder_reset'] = 'Empezar desde los archivos iniciales';
$string['builder_run'] = 'Ejecutar las comprobaciones';
$string['builder_running'] = 'Ejecutando las comprobaciones...';
$string['builder_server'] = 'Comprobado en el servidor';
$string['builder_solution'] = 'Probar con una solución';
$string['builder_solution_desc'] = 'Escriba una solución como lo haría un estudiante y ejecute las comprobaciones sobre ella. La solución se guarda con la pregunta y nunca se muestra a los estudiantes.';
$string['builder_up'] = 'Subir comprobación {$a}';
$string['cachedef_observations'] = 'Mediciones del runner headless';
$string['check_a11y_check'] = 'Accesibilidad: {$a}.';
$string['check_api_requests'] = 'La página envió {$a->method} {$a->path}{$a->status}: {$a->count} veces.';
$string['check_api_state'] = 'Tras las acciones, el recurso {$a->resource} tiene: {$a->rules}.';
$string['check_canvas_calls'] = 'Llamadas al método canvas {$a->method}: {$a->count}.';
$string['check_canvas_pixel'] = 'El píxel ({$a->x}, {$a->y}) de {$a->selector} tiene el color {$a->expected}.';
$string['check_cookie_absent'] = 'Tras las acciones, la página no tiene la cookie {$a->name}.';
$string['check_cookie_set'] = 'La página estableció la cookie {$a->name}{$a->value}.';
$string['check_css_computed'] = 'Con ancho {$a->viewport}, {$a->property} de {$a->selector} es {$a->expected}.';
$string['check_css_computed_count'] = 'Con ancho {$a->viewport}, {$a->selector} tiene {$a->expected} pistas en {$a->property}.';
$string['check_css_rule_exists'] = 'El CSS contiene la regla {$a}.';
$string['check_dom_attr'] = 'Cada elemento {$a->selector} tiene el atributo {$a->attribute}.';
$string['check_dom_attr_value'] = 'El atributo {$a->attribute} de {$a->selector} es "{$a->expected}".';
$string['check_dom_count'] = 'Número de elementos {$a->selector}: {$a->range}.';
$string['check_dom_exists'] = 'La página contiene {$a->selector}.';
$string['check_dom_text'] = 'El texto de {$a->selector} es "{$a->expected}".';
$string['check_dom_text_contains'] = 'El texto de {$a->selector} contiene "{$a->expected}".';
$string['check_dom_text_regex'] = 'El texto de {$a->selector} coincide con el patrón {$a->expected}.';
$string['check_form_request'] = 'Se envió un formulario con método {$a->method}, acción {$a->action} y campos {$a->fields}.';
$string['check_html_valid'] = 'El HTML no tiene errores como elementos sin cerrar o mal anidados.';
$string['check_infile'] = '{$a->file}: {$a->check}';
$string['check_js_function'] = '{$a->name}({$a->args}) devuelve {$a->expected}.';
$string['check_js_interaction'] = 'Tras las acciones, la página tiene {$a->count} elementos {$a->selector}.';
$string['check_link_resolves'] = 'Los enlaces ({$a->selector}) de {$a->file} llevan a archivos y anclas del sitio.';
$string['check_same_element'] = '{$a->selector} es igual en estas páginas: {$a->pages}.';
$string['check_same_text'] = 'El texto de {$a->selector} es igual en estas páginas: {$a->pages}.';
$string['check_storage_absent'] = 'Tras las acciones, {$a->area}Storage no tiene el elemento {$a->key}.';
$string['check_storage_item'] = 'La página guardó {$a->key}{$a->value} en {$a->area}Storage.';
$string['compare_markup'] = 'Elementos, atributos y texto';
$string['compare_text'] = 'Solo texto';
$string['config'] = 'Configuración del ejercicio (weblab-v1 JSON)';
$string['config_help'] = 'Los archivos iniciales (html, css, js), qué pestañas puede editar el estudiante (editable, readonly, hidden), el ancho inicial (desktop, tablet, mobile), bibliotecas y comprobaciones (assertions). Las comprobaciones dom_exists, dom_count, dom_text, dom_attr, a11y_check, css_rule_exists, html_valid, link_resolves y same_element_on_pages se verifican en el servidor y dan la nota. Las comprobaciones de navegador (css_computed, css_computed_count, js_interaction, js_function, canvas_calls, canvas_pixel, api_state, api_requests) se miden en el navegador del estudiante y solo cuentan con "gradebrowser": true. Sin comprobaciones, el profesor califica la respuesta. El constructor y la prueba de solución encima de este campo editan assertions, gradebrowser y solution; la solución se guarda con la pregunta y nunca se envía a los estudiantes. Si files es un mapa de rutas ("index.html", "css/style.css"), el ejercicio es un sitio de varios archivos y cada comprobación puede indicar su archivo.';
$string['error_api'] = 'La API no es válida: hasta 10 recursos con como máximo 200 objetos cada uno, hasta 100 KB y hasta 10 usuarios.';
$string['error_assertions'] = 'Las comprobaciones (assertions) deben ser una lista.';
$string['error_check'] = 'Comprobación {$a->number}: {$a->problem}';
$string['error_check_actions'] = 'js_interaction necesita actions (click o input, cada una con selector) y check.selector.';
$string['error_check_allow'] = 'allow debe listar reglas HTML conocidas: unclosed, misnested, stray_end, void_end, self_closing, p_block, comment, duplicate_id, duplicate_attr, doctype, charset, lang.';
$string['error_check_area'] = 'area debe ser local o session.';
$string['error_check_attribute'] = 'dom_attr necesita un atributo.';
$string['error_check_colour'] = 'el color debe ser #rgb, #rrggbb, rgb(r, g, b) o transparent.';
$string['error_check_compare'] = 'compare debe ser markup o text.';
$string['error_check_cookie'] = 'cookie_set necesita el nombre de una cookie (sin espacios, "=", ";" ni ",").';
$string['error_check_expected'] = 'falta el valor esperado.';
$string['error_check_fields'] = 'fields debe ser un objeto con los nombres y valores de los campos del formulario, por ejemplo {"name": "Ana"}.';
$string['error_check_file'] = 'file debe ser la ruta de un archivo .html del sitio (o .css para css_rule_exists).';
$string['error_check_formmethod'] = 'method debe ser GET o POST.';
$string['error_check_function'] = 'js_function necesita el nombre de una función.';
$string['error_check_httpmethod'] = 'method debe ser GET, POST, PUT, PATCH o DELETE.';
$string['error_check_item'] = 'has y lacks deben ser un objeto con los campos de un elemento, por ejemplo {"done": true}.';
$string['error_check_key'] = 'storage_item necesita la clave de un elemento (máximo 100 caracteres).';
$string['error_check_method'] = 'canvas_calls necesita el nombre de un método de canvas, por ejemplo fillRect.';
$string['error_check_pages'] = 'pages debe listar al menos dos archivos .html.';
$string['error_check_path'] = 'api_requests necesita una ruta que empiece por /api/, por ejemplo /api/todos/:id.';
$string['error_check_point'] = 'canvas_pixel necesita x e y de 0 o más.';
$string['error_check_resource'] = 'api_state necesita el nombre de un recurso de la API, por ejemplo todos.';
$string['error_check_rule'] = 'regla de accesibilidad desconocida.';
$string['error_check_selector'] = 'falta el selector CSS o no es compatible.';
$string['error_check_status'] = 'status debe ser un número de 100 a 599.';
$string['error_check_type'] = 'tipo de comprobación desconocido.';
$string['error_check_viewport'] = 'viewport debe ser desktop, tablet o mobile.';
$string['error_check_weight'] = 'el peso debe ser un número de 0 o más.';
$string['error_config'] = 'Esta no es una configuración weblab-v1.';
$string['error_file'] = 'El archivo {$a} no es texto o supera los 256 KB.';
$string['error_linkmode'] = 'linkmode debe ser auto o manual.';
$string['error_media'] = 'Los archivos multimedia no son válidos: como máximo 12 imágenes, audios o vídeos (png, jpg, gif, webp, mp3, ogg, wav, mp4, webm), 200 KB cada uno y 700 KB en total.';
$string['error_rubric'] = 'La rúbrica debe ser una lista de como máximo 12 criterios.';
$string['error_rubric_points'] = 'Los puntos de un criterio deben ser un número mayor que 0 y como máximo 100.';
$string['error_rubric_text'] = 'Cada criterio necesita un texto de como máximo 200 caracteres.';
$string['error_site'] = 'Los archivos del sitio no son válidos: index.html y como máximo 30 archivos .html, .css y .js, 256 KB cada uno y 1 MB en total.';
$string['error_solution'] = 'La solución en la configuración debe contener los archivos html, css y js como texto.';
$string['error_solution_site'] = 'La solución en la configuración no es un sitio válido: index.html y archivos dentro de los límites de un sitio.';
$string['field_absent'] = 'El elemento no debe existir';
$string['field_actions'] = 'Acciones, una por línea: click selector, o input selector = valor';
$string['field_allow'] = 'Reglas no contadas (opcional), por ejemplo doctype, lang';
$string['field_area'] = 'Almacenamiento';
$string['field_args'] = 'Argumentos (valores JSON separados por comas)';
$string['field_atrule'] = 'Regla @ (opcional), por ejemplo @media (min-width: 768px)';
$string['field_attribute'] = 'Atributo';
$string['field_calls'] = 'Número exacto de llamadas';
$string['field_checkcount'] = 'Número esperado de elementos (vacío: al menos uno)';
$string['field_checkselector'] = 'Luego contar los elementos';
$string['field_colour'] = 'Color: #rrggbb, rgb(r, g, b) o transparent';
$string['field_compare'] = 'Qué se compara';
$string['field_cookiename'] = 'Nombre de la cookie';
$string['field_cookievalue'] = 'Valor de la cookie (vacío: cualquiera)';
$string['field_count'] = 'Número exacto';
$string['field_expected'] = 'Valor esperado';
$string['field_expectedtracks'] = 'Número de pistas (tracks)';
$string['field_file'] = 'Archivo (vacío: index.html; para regla CSS: todas las hojas de estilo)';
$string['field_formaction'] = 'Acción del formulario (vacío: cualquiera)';
$string['field_formfields'] = 'Campos enviados (objeto JSON, por ejemplo {"name": "Ana"})';
$string['field_formmethod'] = 'Método del formulario (vacío: cualquiera)';
$string['field_has'] = 'Hay un elemento con estos campos (objeto JSON)';
$string['field_httpmethod'] = 'Método HTTP (vacío: cualquiera)';
$string['field_ignorecase'] = 'Ignorar mayúsculas y minúsculas';
$string['field_items'] = 'Número exacto de elementos';
$string['field_lacks'] = 'No hay ningún elemento con estos campos (objeto JSON)';
$string['field_linkselector'] = 'Enlaces a revisar (vacío: a[href])';
$string['field_match'] = 'Comparación';
$string['field_max'] = 'Como máximo';
$string['field_message'] = 'Mensaje en lugar de la descripción (opcional)';
$string['field_method'] = 'Método de canvas, por ejemplo fillRect o arc';
$string['field_min'] = 'Como mínimo';
$string['field_name'] = 'Nombre de la función';
$string['field_optactions'] = 'Acciones previas (opcional), una por línea: click selector, o input selector = valor';
$string['field_pages'] = 'Páginas, separadas por comas (vacío: todas las páginas)';
$string['field_path'] = 'Ruta, por ejemplo /api/todos/:id';
$string['field_property'] = 'Propiedad CSS';
$string['field_resource'] = 'Recurso de la API, por ejemplo todos';
$string['field_result'] = 'Resultado esperado (valor JSON o texto)';
$string['field_rule'] = 'Regla';
$string['field_selector'] = 'Selector CSS';
$string['field_status'] = 'Estado de la respuesta (vacío: cualquiera)';
$string['field_storagekey'] = 'Clave';
$string['field_storagevalue'] = 'Valor (vacío: cualquiera)';
$string['field_tolerance'] = 'Diferencia permitida por canal de color (vacío: 16)';
$string['field_value'] = 'Valor';
$string['field_viewport'] = 'Ancho';
$string['field_weight'] = 'Peso';
$string['field_x'] = 'x en píxeles de canvas';
$string['field_y'] = 'y en píxeles de canvas';
$string['found'] = 'Encontrado: {$a}';
$string['match_contains'] = 'Contiene';
$string['match_equals'] = 'Es igual a';
$string['match_regex'] = 'Expresión regular';
$string['measuring'] = 'Comprobando su solución...';
$string['method_any'] = 'cualquier método';
$string['nofile'] = 'sin archivo {$a}';
$string['noresponse'] = 'No se escribió código.';
$string['pleasewritecode'] = 'Por favor, escriba algo de código.';
$string['pluginname'] = 'WebLab';
$string['pluginname_help'] = 'El estudiante escribe HTML, CSS y JavaScript y ve la página en directo en una vista previa segura, con consola y selector de ancho. Las comprobaciones de estructura, CSS y accesibilidad califican automáticamente; sin comprobaciones, califica el profesor.';
$string['pluginname_link'] = 'question/type/weblab';
$string['pluginnameadding'] = 'Añadir una pregunta WebLab';
$string['pluginnameediting'] = 'Editar una pregunta WebLab';
$string['pluginnamesummary'] = 'Programación web: el estudiante escribe HTML, CSS y JavaScript con vista previa segura en directo.';
$string['privacy:metadata:runner'] = 'Cuando el administrador configura un runner headless (servidor CodeLab Runner) o permite la clave de conexión de CodeLab, los archivos de la respuesta se envían allí para medir las comprobaciones de navegador que cuentan para la nota. No se envían ni el nombre ni el id del estudiante. Las respuestas las guarda el motor de preguntas.';
$string['privacy:metadata:runner:files'] = 'El HTML, CSS y JavaScript escritos por el estudiante';
$string['privacy:metadata:runner:site'] = 'Un identificador corto del sitio Moodle, creado a partir de su dirección o indicado en la clave de conexión';
$string['range_between'] = '{$a->min} a {$a->max}';
$string['range_max'] = 'como máximo {$a}';
$string['range_min'] = 'al menos {$a}';
$string['result_failed'] = 'No superada';
$string['result_notmeasured'] = 'No medida';
$string['result_passed'] = 'Superada';
$string['results'] = 'Comprobaciones superadas: {$a->passed} de {$a->total}';
$string['rubric_add'] = 'Añadir criterio';
$string['rubric_edit'] = 'Rúbrica para calificación manual';
$string['rubric_edit_desc'] = 'Opcional. El estudiante ve los criterios; el profesor los marca al calificar y la nota se calcula en proporción a los puntos.';
$string['rubric_grade'] = 'Rúbrica';
$string['rubric_points'] = '{$a} puntos';
$string['rubric_pointsfield'] = 'Puntos';
$string['rubric_remove'] = 'Eliminar criterio {$a}';
$string['rubric_suggested'] = 'Nota según los criterios marcados: {$a->mark} de {$a->max}';
$string['rubric_text'] = 'Criterio {$a}';
$string['rubric_title'] = 'Cómo se calificará';
$string['rubric_total'] = 'En total {$a} puntos.';
$string['runnersecret'] = 'Secreto del runner headless';
$string['runnersecret_desc'] = 'Secreto HMAC compartido igual a CODELAB_SECRET en el servidor CodeLab Runner.';
$string['runnertimeout'] = 'Tiempo límite del runner headless (segundos)';
$string['runnertimeout_desc'] = 'Tiempo máximo de espera para la verificación en navegador en servidor (de 3 a 60 segundos).';
$string['runnerurl'] = 'URL del runner headless';
$string['runnerurl_desc'] = 'Opcional. Dirección de su propio CodeLab Runner (gratuito, código abierto: github.com/blagojevicboban/codelab-runner) con Playwright y Chromium instalados. Si se configura, el HTML, CSS y JavaScript de la respuesta se envían a ese servidor para medir las comprobaciones de navegador que cuentan para la nota. Mide estilos calculados, pistas de cuadrícula, funciones e interacciones en ejercicios de tres archivos sin bibliotecas, multimedia ni API simulada; el resto de comprobaciones, o si el runner no responde, usa el valor medido en el navegador del estudiante. Déjelo vacío para no enviar nada.';
$string['source_browser'] = 'Navegador';
$string['state_count'] = 'exactamente {$a} elementos';
$string['state_has'] = 'un elemento con {$a}';
$string['state_lacks'] = 'ningún elemento con {$a}';
$string['state_max'] = 'como máximo {$a} elementos';
$string['state_min'] = 'al menos {$a} elementos';
$string['summary'] = 'HTML {$a->html} caracteres, CSS {$a->css} caracteres, JavaScript {$a->js} caracteres.';
$string['summary_site'] = 'Sitio de {$a->files} archivos, {$a->characters} caracteres.';
$string['type_a11y_check'] = 'Accesibilidad';
$string['type_api_requests'] = 'Peticiones a la API';
$string['type_api_state'] = 'Estado de la API';
$string['type_canvas_calls'] = 'Llamadas a métodos de canvas';
$string['type_canvas_pixel'] = 'Color de píxel de canvas';
$string['type_cookie_set'] = 'Cookie';
$string['type_css_computed'] = 'Estilo calculado';
$string['type_css_computed_count'] = 'Número de pistas de cuadrícula';
$string['type_css_rule_exists'] = 'Regla CSS';
$string['type_dom_attr'] = 'Atributo de elementos';
$string['type_dom_count'] = 'Número de elementos';
$string['type_dom_exists'] = 'El elemento existe';
$string['type_dom_text'] = 'Texto de un elemento';
$string['type_form_request'] = 'Formulario enviado';
$string['type_html_valid'] = 'HTML válido';
$string['type_js_function'] = 'Resultado de función';
$string['type_js_interaction'] = 'Clics y entradas';
$string['type_link_resolves'] = 'Los enlaces llevan a algún sitio';
$string['type_same_element_on_pages'] = 'Mismo elemento en las páginas';
$string['type_storage_item'] = 'localStorage y sessionStorage';
$string['usecodelabkey'] = 'Usar la clave de conexión de CodeLab';
$string['usecodelabkey_desc'] = 'Cuando la URL o el secreto del runner están vacíos, usa el runner alojado cuya clave de conexión está configurada en la extensión CodeLab para TinyMCE (tiny_codelab). El HTML, CSS y JavaScript de las respuestas se envían a ese servicio y las comprobaciones cuentan para sus límites. Si ese servicio no tiene navegador headless, cuenta el valor medido en el navegador del estudiante.';
$string['weblabheader'] = 'WebLab';
