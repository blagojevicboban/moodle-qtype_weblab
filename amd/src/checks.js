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
 * The checks of a WebLab question as form fields and back (no DOM, no Moodle modules: tested in Node).
 *
 * Every field of the builder is a string (or a boolean for a checkbox); fromValues() turns the strings into the
 * weblab-v1 check, keeping keys the builder does not know.
 *
 * @module     qtype_weblab/checks
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Fields of the builder. Kinds: text, number, select, checkbox, args (JSON list without brackets), json (any JSON
 * value), actions (one action per line), list (words separated by commas).
 */
export const FIELDS = {
    selector: {kind: 'text', required: true},
    expected: {kind: 'text'},
    count: {kind: 'number', key: 'expected'},
    min: {kind: 'number'},
    max: {kind: 'number'},
    match: {kind: 'select', options: ['equals', 'contains', 'regex']},
    ignorecase: {kind: 'checkbox'},
    attribute: {kind: 'text', required: true},
    rule: {kind: 'select', options: ['img_alt', 'input_label', 'heading_order', 'button_name', 'link_name', 'table_headers']},
    atrule: {kind: 'text'},
    property: {kind: 'text'},
    value: {kind: 'text'},
    expectedtracks: {kind: 'number', key: 'expectedTracks', required: true},
    name: {kind: 'text', required: true},
    args: {kind: 'args'},
    result: {kind: 'json', key: 'expected', required: true},
    actions: {kind: 'actions', required: true},
    checkselector: {kind: 'text', required: true},
    checkcount: {kind: 'number'},
    viewport: {kind: 'select', options: ['desktop', 'tablet', 'mobile']},
    method: {kind: 'text', required: true},
    calls: {kind: 'number', key: 'count'},
    x: {kind: 'number', required: true},
    y: {kind: 'number', required: true},
    colour: {kind: 'text', key: 'expected', required: true},
    tolerance: {kind: 'number'},
    allow: {kind: 'list'},
    file: {kind: 'text'},
    linkselector: {kind: 'text', key: 'selector'},
    pages: {kind: 'list'},
    compare: {kind: 'select', options: ['markup', 'text']},
    optactions: {kind: 'actions', key: 'actions'},
    resource: {kind: 'text', required: true},
    items: {kind: 'number', key: 'count'},
    has: {kind: 'json'},
    lacks: {kind: 'json'},
    httpmethod: {kind: 'select', key: 'method', options: ['', 'GET', 'POST', 'PUT', 'PATCH', 'DELETE']},
    path: {kind: 'text', required: true},
    status: {kind: 'number'},
    cookiename: {kind: 'text', key: 'name', required: true},
    cookievalue: {kind: 'text', key: 'value'},
    absent: {kind: 'checkbox'},
    area: {kind: 'select', options: ['local', 'session']},
    storagekey: {kind: 'text', key: 'key', required: true},
    storagevalue: {kind: 'text', key: 'value'},
    formmethod: {kind: 'select', key: 'method', options: ['', 'GET', 'POST']},
    formaction: {kind: 'text', key: 'action'},
    formfields: {kind: 'json', key: 'fields'},
};

/**
 * Check types in the order of the builder, with their fields. A type with "site" and the field "file" belong to a site
 * of several files (see fieldsOf).
 */
export const TYPES = [
    {type: 'dom_exists', source: 'server', fields: ['file', 'selector']},
    {type: 'dom_count', source: 'server', fields: ['file', 'selector', 'count', 'min', 'max']},
    {type: 'dom_text', source: 'server', fields: ['file', 'selector', 'expected', 'match', 'ignorecase']},
    {type: 'dom_attr', source: 'server', fields: ['file', 'selector', 'attribute', 'expected']},
    {type: 'a11y_check', source: 'server', fields: ['file', 'rule']},
    {type: 'css_rule_exists', source: 'server', fields: ['file', 'atrule', 'selector', 'property', 'value']},
    {type: 'html_valid', source: 'server', fields: ['file', 'allow']},
    {type: 'link_resolves', source: 'server', site: true, fields: ['file', 'linkselector']},
    {type: 'same_element_on_pages', source: 'server', site: true, fields: ['selector', 'pages', 'compare']},
    {type: 'css_computed', source: 'browser', fields: ['file', 'selector', 'property', 'expected', 'viewport']},
    {type: 'css_computed_count', source: 'browser', fields: ['file', 'selector', 'property', 'expectedtracks', 'viewport']},
    {type: 'js_function', source: 'browser', fields: ['file', 'name', 'args', 'result']},
    {type: 'js_interaction', source: 'browser', fields: ['file', 'actions', 'checkselector', 'checkcount', 'viewport']},
    {type: 'canvas_calls', source: 'browser', fields: ['file', 'method', 'calls', 'min']},
    {type: 'canvas_pixel', source: 'browser', fields: ['file', 'selector', 'x', 'y', 'colour', 'tolerance']},
    {type: 'api_state', source: 'browser', fields: ['file', 'optactions', 'resource', 'items', 'min', 'max', 'has', 'lacks']},
    {type: 'api_requests', source: 'browser', fields: ['file', 'optactions', 'httpmethod', 'path', 'status', 'calls', 'min']},
    {type: 'cookie_set', source: 'browser', fields: ['file', 'optactions', 'cookiename', 'cookievalue', 'absent']},
    {type: 'storage_item', source: 'browser', fields: ['file', 'optactions', 'area', 'storagekey', 'storagevalue', 'absent']},
    {type: 'form_request', source: 'browser', fields: ['file', 'actions', 'formmethod', 'formaction', 'formfields']},
];

/** Fields every check has. */
export const COMMON = ['weight', 'message'];

/** Keys of the check that the builder writes (the rest of a check is kept as it is). */
const OWNED = ['type', 'selector', 'expected', 'min', 'max', 'match', 'ignorecase', 'attribute', 'rule', 'atrule',
    'property', 'value', 'expectedTracks', 'name', 'args', 'actions', 'check', 'viewport', 'method', 'count', 'x', 'y',
    'tolerance', 'allow', 'file', 'pages', 'compare', 'resource', 'has', 'lacks', 'path', 'status', 'key', 'action', 'fields',
    'area', 'absent', 'weight', 'message'];

/**
 * The type entry of a check type.
 *
 * @param {string} type
 * @returns {Object|null}
 */
export const typeInfo = (type) => TYPES.find((t) => t.type === type) || null;

/**
 * The fields the builder shows for a type: the name of a file only in a site.
 *
 * @param {Object} info entry of TYPES
 * @param {boolean} site whether the exercise is a site of several files
 * @returns {string[]}
 */
export const fieldsOf = (info, site) => info.fields.filter((name) => site || name !== 'file');

/**
 * Show a JSON value in a text field: strings as they are (unless they would read as another value), the rest as JSON.
 *
 * @param {*} value
 * @returns {string}
 */
export const formatJson = (value) => {
    if (value === undefined) {
        return '';
    }
    if (typeof value === 'string') {
        try {
            JSON.parse(value);
            return JSON.stringify(value);
        } catch (e) {
            return value;
        }
    }
    return JSON.stringify(value);
};

/**
 * Read a text field as a JSON value; text that is not JSON is a string.
 *
 * @param {string} text
 * @returns {*}
 */
export const parseJson = (text) => {
    try {
        return JSON.parse(text);
    } catch (e) {
        return text;
    }
};

/**
 * Format function arguments: 1200, "RSD".
 *
 * @param {Array} args
 * @returns {string}
 */
export const formatArgs = (args) => (Array.isArray(args) ? args : []).map((a) => JSON.stringify(a)).join(', ');

/**
 * Read function arguments; null when they are not a valid JSON list.
 *
 * @param {string} text
 * @returns {Array|null}
 */
export const parseArgs = (text) => {
    if (text.trim() === '') {
        return [];
    }
    try {
        const list = JSON.parse(`[${text}]`);
        return Array.isArray(list) ? list : null;
    } catch (e) {
        return null;
    }
};

/**
 * Format actions, one per line: "click #add" or "input #name = Ana".
 *
 * @param {Array} actions
 * @returns {string}
 */
export const formatActions = (actions) => (Array.isArray(actions) ? actions : []).map((a) => {
    if (!a || typeof a !== 'object') {
        return '';
    }
    return a.type === 'input' ? `input ${a.selector || ''} = ${a.value ?? ''}` : `click ${a.selector || ''}`;
}).join('\n');

/**
 * Read actions; a line that is not "click selector" or "input selector = value" is kept as an invalid action, so the
 * server reports the problem.
 *
 * @param {string} text
 * @returns {Array<Object>}
 */
export const parseActions = (text) => text.split('\n').map((line) => line.trim()).filter((line) => line !== '').map((line) => {
    const m = /^(click|input)\s+(.+)$/.exec(line);
    if (!m) {
        return {type: line, selector: ''};
    }
    if (m[1] === 'click') {
        return {type: 'click', selector: m[2].trim()};
    }
    const at = m[2].indexOf(' = ');
    return at < 0 ? {type: 'input', selector: m[2].trim(), value: ''} :
        {type: 'input', selector: m[2].slice(0, at).trim(), value: m[2].slice(at + 3)};
});

/**
 * Read a list of words separated by commas or spaces; undefined when there is none.
 *
 * @param {string} text
 * @returns {string[]|undefined}
 */
const parseList = (text) => {
    const list = text.split(/[\s,]+/).filter((word) => word !== '');
    return list.length ? list : undefined;
};

/**
 * The values of the builder fields of a check.
 *
 * @param {Object} check
 * @returns {Object} field name to string (boolean for checkboxes)
 */
export const toValues = (check) => {
    const info = typeInfo(check.type);
    const values = {
        weight: check.weight === undefined ? '' : String(check.weight),
        message: typeof check.message === 'string' ? check.message : '',
    };
    (info ? info.fields : []).forEach((name) => {
        const field = FIELDS[name];
        const key = field.key || name;
        let value;
        if (name === 'checkselector') {
            value = check.check && check.check.selector;
        } else if (name === 'checkcount') {
            value = check.check && check.check.count;
        } else {
            value = check[key];
        }
        switch (field.kind) {
            case 'checkbox':
                values[name] = !!value;
                break;
            case 'args':
                values[name] = formatArgs(value);
                break;
            case 'json':
                values[name] = formatJson(value);
                break;
            case 'actions':
                values[name] = formatActions(value);
                break;
            case 'list':
                values[name] = Array.isArray(value) ? value.join(', ') : '';
                break;
            case 'select':
                values[name] = field.options.includes(value) ? value : field.options[0];
                break;
            default:
                values[name] = value === undefined || value === null ? '' : String(value);
        }
    });
    return values;
};

/**
 * A number from a field, undefined when the field is empty or not a number.
 *
 * @param {string} text
 * @returns {number|undefined}
 */
const readNumber = (text) => (text.trim() !== '' && Number.isFinite(Number(text)) ? Number(text) : undefined);

/** Text fields whose value is trimmed. */
const TRIMMED = ['selector', 'linkselector', 'file', 'attribute', 'name', 'method', 'colour', 'resource', 'path', 'cookiename',
    'storagekey', 'formaction'];

/**
 * The actions of a field: an optional field without actions leaves the key out.
 *
 * @param {string} name field name
 * @param {string} text
 * @returns {Array|undefined}
 */
const readActions = (name, text) => {
    const actions = parseActions(text);
    return name === 'optactions' && !actions.length ? undefined : actions;
};

/** Select values that are the default of their key and are left out. */
const DEFAULTS = {match: 'equals', viewport: 'desktop', compare: 'markup', area: 'local'};

/**
 * The value of one field in the check, undefined when the field is left out.
 *
 * @param {string} type check type
 * @param {string} name field name
 * @param {string|boolean} raw the field value
 * @param {string} text the field value as text
 * @returns {*}
 */
const readField = (type, name, raw, text) => {
    const field = FIELDS[name];
    const key = field.key || name;
    switch (field.kind) {
        case 'checkbox':
            return raw ? true : undefined;
        case 'number':
            return readNumber(text);
        case 'args': {
            const args = parseArgs(text);
            return args === null ? text : args;
        }
        case 'json':
            return text.trim() !== '' ? parseJson(text.trim()) : undefined;
        case 'actions':
            return readActions(name, text);
        case 'list':
            return parseList(text);
        case 'select':
            return text !== '' && DEFAULTS[name] !== text ? text : undefined;
        default:
            // An empty required value is kept, so the configuration shows it and the server says what is missing.
            if (text === '' && !field.required && !(key === 'expected' && ['dom_text', 'css_computed'].includes(type))) {
                return undefined;
            }
            return TRIMMED.includes(name) ?
                text.trim() : text;
    }
};

/**
 * Turn the builder values into a check.
 *
 * @param {string} type
 * @param {Object} values field name to string (boolean for checkboxes)
 * @param {Object} [previous] the check before the change: keys the builder does not know are kept
 * @returns {Object} the check
 */
export const fromValues = (type, values, previous = {}) => {
    const check = {type};
    Object.keys(previous).forEach((key) => {
        if (!OWNED.includes(key)) {
            check[key] = previous[key];
        }
    });
    const info = typeInfo(type);
    (info ? info.fields : []).forEach((name) => {
        const raw = values[name];
        const text = typeof raw === 'string' ? raw : '';
        if (name === 'checkselector' || name === 'checkcount') {
            check.check = check.check || {};
            if (name === 'checkselector') {
                check.check.selector = text.trim();
            } else if (readNumber(text) !== undefined) {
                check.check.count = readNumber(text);
            }
            return;
        }
        const value = readField(type, name, raw, text);
        if (value !== undefined) {
            check[FIELDS[name].key || name] = value;
        }
    });
    if (check.check && check.check.count === undefined && type === 'js_interaction') {
        check.check.min = 1;
    }
    const weight = typeof values.weight === 'string' ? values.weight.trim() : '';
    if (weight !== '' && Number.isFinite(Number(weight)) && Number(weight) !== 1) {
        check.weight = Number(weight);
    }
    const message = typeof values.message === 'string' ? values.message.trim() : '';
    if (message !== '') {
        check.message = message;
    }
    return check;
};

/**
 * A new check of a type, with the weight and message of the check it replaces.
 *
 * @param {string} type
 * @param {Object} [previous]
 * @returns {Object}
 */
export const newCheck = (type, previous = {}) => {
    const values = toValues({type});
    values.weight = previous.weight === undefined ? '' : String(previous.weight);
    values.message = typeof previous.message === 'string' ? previous.message : '';
    const check = fromValues(type, values);
    return check;
};

/**
 * Move an item of a list.
 *
 * @param {Array} list
 * @param {number} from
 * @param {number} to
 * @returns {Array} a new list
 */
export const move = (list, from, to) => {
    const copy = list.slice();
    if (from < 0 || from >= copy.length || to < 0 || to >= copy.length) {
        return copy;
    }
    const [item] = copy.splice(from, 1);
    copy.splice(to, 0, item);
    return copy;
};
