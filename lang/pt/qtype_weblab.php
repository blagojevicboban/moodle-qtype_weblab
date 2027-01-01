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
 * Strings for component 'qtype_weblab', language 'pt'.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['a11y_button_name'] = 'todo botão tem um nome (texto ou aria-label)';
$string['a11y_heading_order'] = 'os títulos não pulam níveis';
$string['a11y_img_alt'] = 'toda imagem tem texto alternativo (alt)';
$string['a11y_input_label'] = 'todo campo de formulário tem um rótulo (label)';
$string['a11y_link_name'] = 'todo link tem um nome (texto, aria-label ou texto alt da imagem)';
$string['a11y_table_headers'] = 'toda tabela tem células de cabeçalho (th)';
$string['aihints'] = 'Dicas do Lab Tutor';
$string['aihints_desc'] = 'Permitir que os estudantes peçam dicas progressivas ao Lab Tutor nesta questão';
$string['aihints_help'] = 'Quando ativado e o plugin opcional Lab Tutor (local_labtutor) estiver ativo no site, os estudantes podem pedir dicas progressivas sem ver a solução.';
$string['allpages'] = 'todas as páginas';
$string['area_local'] = 'localStorage';
$string['area_session'] = 'sessionStorage';
$string['attributemissing'] = 'sem atributo {$a}';
$string['browsernote'] = 'Verificações marcadas como "Navegador" são medidas no seu navegador e não contam para a nota.';
$string['builder_add'] = 'Adicionar verificação';
$string['builder_addtype'] = 'Tipo da nova verificação';
$string['builder_badjson'] = 'A configuração abaixo não é um JSON válido. Corrija-a para usar o construtor de verificações.';
$string['builder_browser'] = 'Medido no navegador';
$string['builder_checknumber'] = 'Verificação {$a}';
$string['builder_checks'] = 'Verificações';
$string['builder_down'] = 'Descer verificação {$a}';
$string['builder_gradebrowser'] = 'Verificações do navegador contam para a nota';
$string['builder_gradebrowser_desc'] = 'Um estudante que conheça as ferramentas do navegador pode alterar uma medição local; deixe desativado para provas.';
$string['builder_mark'] = 'Nota: {$a}%';
$string['builder_nochecks'] = 'Nenhuma verificação ainda: a questão é avaliada pelo professor.';
$string['builder_nomark'] = 'Nenhuma verificação conta para a nota.';
$string['builder_remove'] = 'Remover verificação {$a}';
$string['builder_reset'] = 'Começar dos arquivos iniciais';
$string['builder_run'] = 'Executar verificações';
$string['builder_running'] = 'Executando verificações...';
$string['builder_server'] = 'Verificado no servidor';
$string['builder_solution'] = 'Testar com uma solução';
$string['builder_solution_desc'] = 'Escreva uma solução como um estudante faria e execute as verificações nela. A solução é salva com a questão e nunca é exibida aos estudantes.';
$string['builder_up'] = 'Subir verificação {$a}';
$string['cachedef_observations'] = 'Medições do runner headless';
$string['check_a11y_check'] = 'Acessibilidade: {$a}.';
$string['check_api_requests'] = 'A página enviou {$a->method} {$a->path}{$a->status}: {$a->count} vezes.';
$string['check_api_state'] = 'Após as ações, o recurso {$a->resource} tem: {$a->rules}.';
$string['check_canvas_calls'] = 'Chamadas do método canvas {$a->method}: {$a->count}.';
$string['check_canvas_pixel'] = 'O pixel ({$a->x}, {$a->y}) de {$a->selector} tem a cor {$a->expected}.';
$string['check_cookie_absent'] = 'Após as ações, a página não tem o cookie {$a->name}.';
$string['check_cookie_set'] = 'A página definiu o cookie {$a->name}{$a->value}.';
$string['check_css_computed'] = 'Na largura {$a->viewport}, {$a->property} de {$a->selector} é {$a->expected}.';
$string['check_css_computed_count'] = 'Na largura {$a->viewport}, {$a->selector} tem {$a->expected} faixas em {$a->property}.';
$string['check_css_rule_exists'] = 'O CSS contém a regra {$a}.';
$string['check_dom_attr'] = 'Todo elemento {$a->selector} tem o atributo {$a->attribute}.';
$string['check_dom_attr_value'] = 'O atributo {$a->attribute} de {$a->selector} é "{$a->expected}".';
$string['check_dom_count'] = 'Número de elementos {$a->selector}: {$a->range}.';
$string['check_dom_exists'] = 'A página contém {$a->selector}.';
$string['check_dom_text'] = 'O texto de {$a->selector} é "{$a->expected}".';
$string['check_dom_text_contains'] = 'O texto de {$a->selector} contém "{$a->expected}".';
$string['check_dom_text_regex'] = 'O texto de {$a->selector} corresponde ao padrão {$a->expected}.';
$string['check_form_request'] = 'Um formulário foi enviado com método {$a->method}, ação {$a->action} e campos {$a->fields}.';
$string['check_html_valid'] = 'O HTML não tem erros como elementos não fechados ou mal aninhados.';
$string['check_infile'] = '{$a->file}: {$a->check}';
$string['check_js_function'] = '{$a->name}({$a->args}) retorna {$a->expected}.';
$string['check_js_interaction'] = 'Após as ações, a página tem {$a->count} elementos {$a->selector}.';
$string['check_link_resolves'] = 'Os links ({$a->selector}) de {$a->file} levam a arquivos e âncoras do site.';
$string['check_same_element'] = '{$a->selector} é igual nestas páginas: {$a->pages}.';
$string['check_same_text'] = 'O texto de {$a->selector} é igual nestas páginas: {$a->pages}.';
$string['check_storage_absent'] = 'Após as ações, {$a->area}Storage não tem o item {$a->key}.';
$string['check_storage_item'] = 'A página salvou {$a->key}{$a->value} em {$a->area}Storage.';
$string['compare_markup'] = 'Elementos, atributos e texto';
$string['compare_text'] = 'Apenas texto';
$string['config'] = 'Configuração do exercício (weblab-v1 JSON)';
$string['config_help'] = 'Os arquivos iniciais (html, css, js), quais abas o estudante pode editar (editable, readonly, hidden), largura inicial (desktop, tablet, mobile), bibliotecas e verificações (assertions). Verificações dom_exists, dom_count, dom_text, dom_attr, a11y_check, css_rule_exists, html_valid, link_resolves e same_element_on_pages são verificadas no servidor e geram a nota. Verificações de navegador (css_computed, css_computed_count, js_interaction, js_function, canvas_calls, canvas_pixel, api_state, api_requests) são medidas no navegador do estudante e só contam com "gradebrowser": true. Sem verificações, o professor avalia a resposta. O construtor e o teste de solução acima deste campo editam assertions, gradebrowser e solution; a solução é salva com a questão e nunca enviada aos estudantes. Quando files é um mapa de caminhos ("index.html", "css/style.css"), o exercício é um site com vários arquivos e uma verificação pode indicar o seu arquivo.';
$string['error_api'] = 'A API não é válida: até 10 recursos com no máximo 200 objetos cada, até 100 KB e até 10 usuários.';
$string['error_assertions'] = 'As verificações (assertions) devem ser uma lista.';
$string['error_check'] = 'Verificação {$a->number}: {$a->problem}';
$string['error_check_actions'] = 'js_interaction precisa de actions (click ou input, cada uma com seletor) e check.selector.';
$string['error_check_allow'] = 'allow deve listar regras HTML conhecidas: unclosed, misnested, stray_end, void_end, self_closing, p_block, comment, duplicate_id, duplicate_attr, doctype, charset, lang.';
$string['error_check_area'] = 'area deve ser local ou session.';
$string['error_check_attribute'] = 'dom_attr precisa de um atributo.';
$string['error_check_colour'] = 'a cor deve ser #rgb, #rrggbb, rgb(r, g, b) ou transparent.';
$string['error_check_compare'] = 'compare deve ser markup ou text.';
$string['error_check_cookie'] = 'cookie_set precisa do nome de um cookie (sem espaços, "=", ";" ou ",").';
$string['error_check_expected'] = 'o valor esperado está ausente.';
$string['error_check_fields'] = 'fields deve ser um objeto com nomes e valores dos campos do formulário, por exemplo {"name": "Ana"}.';
$string['error_check_file'] = 'file deve ser o caminho de um arquivo .html do site (ou .css para css_rule_exists).';
$string['error_check_formmethod'] = 'method deve ser GET ou POST.';
$string['error_check_function'] = 'js_function precisa do nome de uma função.';
$string['error_check_httpmethod'] = 'method deve ser GET, POST, PUT, PATCH ou DELETE.';
$string['error_check_item'] = 'has e lacks devem ser um objeto com os campos de um item, por exemplo {"done": true}.';
$string['error_check_key'] = 'storage_item precisa da chave de um item (até 100 caracteres).';
$string['error_check_method'] = 'canvas_calls precisa do nome de um método canvas, por exemplo fillRect.';
$string['error_check_pages'] = 'pages deve listar pelo menos dois arquivos .html.';
$string['error_check_path'] = 'api_requests precisa de um caminho iniciado por /api/, por exemplo /api/todos/:id.';
$string['error_check_point'] = 'canvas_pixel precisa de x e y iguais ou maiores que 0.';
$string['error_check_resource'] = 'api_state precisa do nome de um recurso da API, por exemplo todos.';
$string['error_check_rule'] = 'regra de acessibilidade desconhecida.';
$string['error_check_selector'] = 'o seletor CSS está ausente ou não é suportado.';
$string['error_check_status'] = 'status deve ser um número de 100 a 599.';
$string['error_check_type'] = 'tipo de verificação desconhecido.';
$string['error_check_viewport'] = 'viewport deve ser desktop, tablet ou mobile.';
$string['error_check_weight'] = 'o peso deve ser um número de 0 ou mais.';
$string['error_config'] = 'Esta não é uma configuração weblab-v1.';
$string['error_file'] = 'O arquivo {$a} não é texto ou é maior que 256 KB.';
$string['error_linkmode'] = 'linkmode deve ser auto ou manual.';
$string['error_media'] = 'Os arquivos de mídia não são válidos: no máximo 12 imagens, áudios ou vídeos (png, jpg, gif, webp, mp3, ogg, wav, mp4, webm), 200 KB cada e 700 KB no total.';
$string['error_rubric'] = 'A rubrica deve ser uma lista de no máximo 12 critérios.';
$string['error_rubric_points'] = 'Os pontos de um critério devem ser um número acima de 0 e no máximo 100.';
$string['error_rubric_text'] = 'Cada critério precisa de um texto de no máximo 200 caracteres.';
$string['error_site'] = 'Os arquivos do site não são válidos: index.html e no máximo 30 arquivos .html, .css e .js, 256 KB cada e 1 MB no total.';
$string['error_solution'] = 'A solução na configuração deve conter os arquivos html, css e js como texto.';
$string['error_solution_site'] = 'A solução na configuração não é um site válido: index.html e arquivos dentro dos limites de um site.';
$string['field_absent'] = 'O item não deve existir';
$string['field_actions'] = 'Ações, uma por linha: click seletor, ou input seletor = valor';
$string['field_allow'] = 'Regras não contadas (opcional), por exemplo doctype, lang';
$string['field_area'] = 'Armazenamento';
$string['field_args'] = 'Argumentos (valores JSON separados por vírgulas)';
$string['field_atrule'] = 'Regra @ (opcional), por exemplo @media (min-width: 768px)';
$string['field_attribute'] = 'Atributo';
$string['field_calls'] = 'Número exato de chamadas';
$string['field_checkcount'] = 'Número esperado de elementos (vazio: pelo menos um)';
$string['field_checkselector'] = 'Depois contar os elementos';
$string['field_colour'] = 'Cor: #rrggbb, rgb(r, g, b) ou transparent';
$string['field_compare'] = 'O que é comparado';
$string['field_cookiename'] = 'Nome do cookie';
$string['field_cookievalue'] = 'Valor do cookie (vazio: qualquer)';
$string['field_count'] = 'Número exato';
$string['field_expected'] = 'Valor esperado';
$string['field_expectedtracks'] = 'Número de faixas (tracks)';
$string['field_file'] = 'Arquivo (vazio: index.html; para regra CSS: todas as folhas de estilo)';
$string['field_formaction'] = 'Action do formulário (vazio: qualquer)';
$string['field_formfields'] = 'Campos enviados (objeto JSON, por exemplo {"name": "Ana"})';
$string['field_formmethod'] = 'Método do formulário (vazio: qualquer)';
$string['field_has'] = 'Há um item com estes campos (objeto JSON)';
$string['field_httpmethod'] = 'Método HTTP (vazio: qualquer)';
$string['field_ignorecase'] = 'Ignorar maiúsculas e minúsculas';
$string['field_items'] = 'Número exato de itens';
$string['field_lacks'] = 'Não há item com estes campos (objeto JSON)';
$string['field_linkselector'] = 'Links a verificar (vazio: a[href])';
$string['field_match'] = 'Comparação';
$string['field_max'] = 'No máximo';
$string['field_message'] = 'Mensagem no lugar da descrição (opcional)';
$string['field_method'] = 'Método canvas, por exemplo fillRect ou arc';
$string['field_min'] = 'No mínimo';
$string['field_name'] = 'Nome da função';
$string['field_optactions'] = 'Ações antes (opcional), uma por linha: click seletor, ou input seletor = valor';
$string['field_pages'] = 'Páginas, separadas por vírgulas (vazio: todas as páginas)';
$string['field_path'] = 'Caminho, por exemplo /api/todos/:id';
$string['field_property'] = 'Propriedade CSS';
$string['field_resource'] = 'Recurso da API, por exemplo todos';
$string['field_result'] = 'Resultado esperado (valor JSON ou texto)';
$string['field_rule'] = 'Regra';
$string['field_selector'] = 'Seletor CSS';
$string['field_status'] = 'Status da resposta (vazio: qualquer)';
$string['field_storagekey'] = 'Chave';
$string['field_storagevalue'] = 'Valor (vazio: qualquer)';
$string['field_tolerance'] = 'Diferença permitida por canal de cor (vazio: 16)';
$string['field_value'] = 'Valor';
$string['field_viewport'] = 'Largura';
$string['field_weight'] = 'Peso';
$string['field_x'] = 'x em pixels do canvas';
$string['field_y'] = 'y em pixels do canvas';
$string['found'] = 'Encontrado: {$a}';
$string['match_contains'] = 'Contém';
$string['match_equals'] = 'Igual a';
$string['match_regex'] = 'Expressão regular';
$string['measuring'] = 'Verificando sua solução...';
$string['method_any'] = 'qualquer método';
$string['nofile'] = 'sem arquivo {$a}';
$string['noresponse'] = 'Nenhum código escrito.';
$string['pleasewritecode'] = 'Por favor, escreva algum código.';
$string['pluginname'] = 'WebLab';
$string['pluginname_help'] = 'O estudante escreve HTML, CSS e JavaScript e vê a página ao vivo em uma pré-visualização segura, com console e seletor de largura. Verificações de estrutura, CSS e acessibilidade avaliam automaticamente; sem verificações, o professor avalia.';
$string['pluginname_link'] = 'question/type/weblab';
$string['pluginnameadding'] = 'Adicionando uma questão WebLab';
$string['pluginnameediting'] = 'Editando uma questão WebLab';
$string['pluginnamesummary'] = 'Programação web: o estudante escreve HTML, CSS e JavaScript com pré-visualização segura ao vivo.';
$string['privacy:metadata:runner'] = 'Quando o administrador configura um runner headless (servidor CodeLab Runner) ou permite a chave de conexão do CodeLab, os arquivos de uma resposta são enviados para lá para medir as verificações de navegador que contam para a nota. O nome e o id do estudante não são enviados. As respostas são mantidas pelo mecanismo de questões.';
$string['privacy:metadata:runner:files'] = 'O HTML, CSS e JavaScript escritos pelo estudante';
$string['privacy:metadata:runner:site'] = 'Um identificador curto do site Moodle, criado a partir de seu endereço ou informado na chave de conexão';
$string['range_between'] = '{$a->min} a {$a->max}';
$string['range_max'] = 'no máximo {$a}';
$string['range_min'] = 'pelo menos {$a}';
$string['result_failed'] = 'Reprovado';
$string['result_notmeasured'] = 'Não medido';
$string['result_passed'] = 'Aprovado';
$string['results'] = 'Verificações aprovadas: {$a->passed} de {$a->total}';
$string['rubric_add'] = 'Adicionar critério';
$string['rubric_edit'] = 'Rubrica para avaliação manual';
$string['rubric_edit_desc'] = 'Opcional. O estudante vê os critérios; o professor os marca durante a avaliação e a nota é calculada proporcionalmente aos pontos.';
$string['rubric_grade'] = 'Rubrica';
$string['rubric_points'] = '{$a} pontos';
$string['rubric_pointsfield'] = 'Pontos';
$string['rubric_remove'] = 'Remover critério {$a}';
$string['rubric_suggested'] = 'Nota pelos critérios marcados: {$a->mark} de {$a->max}';
$string['rubric_text'] = 'Critério {$a}';
$string['rubric_title'] = 'Como será avaliado';
$string['rubric_total'] = 'Total de {$a} pontos.';
$string['runnersecret'] = 'Segredo do runner headless';
$string['runnersecret_desc'] = 'Segredo HMAC compartilhado correspondente a CODELAB_SECRET no servidor CodeLab Runner.';
$string['runnertimeout'] = 'Tempo limite do runner headless (segundos)';
$string['runnertimeout_desc'] = 'Tempo máximo de espera pela verificação de navegador no servidor (3 a 60 segundos).';
$string['runnerurl'] = 'URL do runner headless';
$string['runnerurl_desc'] = 'Opcional. Endereço do seu próprio CodeLab Runner (gratuito, código aberto: github.com/blagojevicboban/codelab-runner) com Playwright e Chromium instalados. Quando definido, o HTML, CSS e JavaScript de uma resposta são enviados a esse servidor para medir as verificações de navegador que contam para a nota. Ele mede estilos computados, faixas de grade, funções e interações em exercícios de três arquivos sem bibliotecas, mídia ou API simulada; qualquer outra verificação, ou quando o runner não está disponível, usa o valor medido no navegador do estudante. Deixe vazio para não enviar nada.';
$string['source_browser'] = 'Navegador';
$string['state_count'] = 'exatamente {$a} itens';
$string['state_has'] = 'um item com {$a}';
$string['state_lacks'] = 'nenhum item com {$a}';
$string['state_max'] = 'no máximo {$a} itens';
$string['state_min'] = 'pelo menos {$a} itens';
$string['summary'] = 'HTML {$a->html} caracteres, CSS {$a->css} caracteres, JavaScript {$a->js} caracteres.';
$string['summary_site'] = 'Site de {$a->files} arquivos, {$a->characters} caracteres.';
$string['type_a11y_check'] = 'Acessibilidade';
$string['type_api_requests'] = 'Requisições à API';
$string['type_api_state'] = 'Estado da API';
$string['type_canvas_calls'] = 'Chamadas de métodos canvas';
$string['type_canvas_pixel'] = 'Cor de pixel do canvas';
$string['type_cookie_set'] = 'Cookie';
$string['type_css_computed'] = 'Estilo computado';
$string['type_css_computed_count'] = 'Número de faixas da grade';
$string['type_css_rule_exists'] = 'Regra CSS';
$string['type_dom_attr'] = 'Atributo de elementos';
$string['type_dom_count'] = 'Número de elementos';
$string['type_dom_exists'] = 'Elemento existe';
$string['type_dom_text'] = 'Texto de um elemento';
$string['type_form_request'] = 'Formulário enviado';
$string['type_html_valid'] = 'HTML válido';
$string['type_js_function'] = 'Resultado de função';
$string['type_js_interaction'] = 'Cliques e entradas';
$string['type_link_resolves'] = 'Links levam a algum destino';
$string['type_same_element_on_pages'] = 'Mesmo elemento nas páginas';
$string['type_storage_item'] = 'localStorage e sessionStorage';
$string['usecodelabkey'] = 'Usar a chave de conexão do CodeLab';
$string['usecodelabkey_desc'] = 'Quando a URL ou o segredo do runner acima está vazio, usa o runner hospedado cuja chave de conexão está definida no plugin CodeLab para TinyMCE (tiny_codelab). O HTML, CSS e JavaScript das respostas são então enviados a esse serviço e as verificações contam para seus limites. Se esse serviço não tiver navegador headless, vale o valor medido no navegador do estudante.';
$string['weblabheader'] = 'WebLab';
