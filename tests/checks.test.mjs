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
 * Tests of the check model of the builder (amd/src/checks.js). Run: node --test tests/*.test.mjs
 *
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import {
    TYPES, FIELDS, typeInfo, fieldsOf, toValues, fromValues, newCheck, parseActions, formatActions, parseArgs, formatJson, parseJson, move,
} from '../amd/src/checks.js';

const roundTrip = (check) => fromValues(check.type, toValues(check), check);

test('every check of the README survives the builder unchanged', () => {
    const checks = [
        {type: 'dom_exists', selector: 'nav a'},
        {type: 'dom_count', selector: '.grid > article', expected: 3},
        {type: 'dom_count', selector: 'li', min: 1, max: 3},
        {type: 'dom_text', selector: 'h1', expected: 'Shop', match: 'contains', ignorecase: true},
        {type: 'dom_attr', selector: 'img', attribute: 'alt'},
        {type: 'dom_attr', selector: 'a', attribute: 'target', expected: '_blank'},
        {type: 'a11y_check', rule: 'heading_order'},
        {type: 'css_rule_exists', atrule: '@media (min-width: 768px)', selector: '.grid', property: 'display', value: 'grid',
            weight: 2},
        {type: 'css_computed', selector: '.grid', property: 'column-gap', expected: '16px', viewport: 'mobile'},
        {type: 'css_computed_count', selector: '.grid', property: 'grid-template-columns', expectedTracks: 3},
        {type: 'js_function', name: 'formatPrice', args: [1200, 'RSD'], expected: '1.200 RSD', message: 'Price format'},
        {type: 'js_function', name: 'sum', args: [], expected: 0},
        {type: 'js_interaction', actions: [{type: 'input', selector: '#name', value: 'Ana = B'}, {type: 'click', selector: '#add'}],
            check: {selector: 'li', count: 1}, viewport: 'tablet'},
        {type: 'js_interaction', actions: [{type: 'click', selector: 'button[data-x="1"]'}], check: {selector: '.open', min: 1}},
        {type: 'html_valid'},
        {type: 'html_valid', allow: ['doctype', 'lang']},
        {type: 'canvas_calls', method: 'arc', min: 3},
        {type: 'canvas_calls', method: 'fillRect', count: 2},
        {type: 'canvas_pixel', selector: 'canvas', x: 0, y: 25, expected: '#ff0000', tolerance: 5},
    ];
    checks.forEach((check) => assert.deepEqual(roundTrip(check), check, check.type));
});

test('keys the builder does not know are kept', () => {
    const check = {type: 'dom_text', selector: 'p', expected: 'x', all: true, note: 'teacher'};
    assert.deepEqual(roundTrip(check), check);
});

test('every type has known fields and a new check of it is valid', () => {
    TYPES.forEach(({type, fields}) => {
        fields.forEach((name) => assert.ok(FIELDS[name], `${type}.${name}`));
        const check = newCheck(type);
        assert.equal(check.type, type);
    });
    assert.deepEqual(newCheck('a11y_check'), {type: 'a11y_check', rule: 'img_alt'});
    assert.deepEqual(newCheck('dom_count', {weight: 3, message: 'm'}), {type: 'dom_count', selector: '', weight: 3,
        message: 'm'});
});

test('empty number fields are left out; weight 1 is the default', () => {
    const check = fromValues('dom_count', {selector: ' li ', count: '', min: '2', max: 'x', weight: '1', message: ' '});
    assert.deepEqual(check, {type: 'dom_count', selector: 'li', min: 2});
});

test('actions: one per line, input with " = "', () => {
    assert.deepEqual(parseActions('click #a\n\n  input #n = 5 = 5\ninput #m\nhover #x'), [
        {type: 'click', selector: '#a'},
        {type: 'input', selector: '#n', value: '5 = 5'},
        {type: 'input', selector: '#m', value: ''},
        {type: 'hover #x', selector: ''},
    ]);
    assert.equal(formatActions([{type: 'click', selector: '#a'}, {type: 'input', selector: '#n', value: 'x'}]),
        'click #a\ninput #n = x');
});

test('arguments and JSON values', () => {
    assert.deepEqual(parseArgs('1200, "RSD", [1]'), [1200, 'RSD', [1]]);
    assert.deepEqual(parseArgs(''), []);
    assert.equal(parseArgs('1200, RSD'), null);
    assert.equal(fromValues('js_function', {name: 'f', args: '1, x', result: '2'}).args, '1, x');
    assert.equal(formatJson('abc'), 'abc');
    assert.equal(formatJson('5'), '"5"');
    assert.equal(formatJson(5), '5');
    assert.equal(parseJson('"5"'), '5');
    assert.equal(parseJson('abc'), 'abc');
    assert.deepEqual(parseJson('[1,2]'), [1, 2]);
});

test('move', () => {
    assert.deepEqual(move([1, 2, 3], 0, 1), [2, 1, 3]);
    assert.deepEqual(move([1, 2, 3], 2, 1), [1, 3, 2]);
    assert.deepEqual(move([1, 2, 3], 2, 3), [1, 2, 3]);
});

test('every type and field has a language string', () => {
    const lang = fs.readFileSync(new URL('../lang/en/qtype_weblab.php', import.meta.url), 'utf8');
    const has = (key) => lang.includes(`$string['${key}']`);
    TYPES.forEach(({type, fields}) => {
        assert.ok(has(`type_${type}`), `type_${type}`);
        fields.forEach((name) => assert.ok(has(`field_${name}`), `field_${name}`));
    });
    ['weight', 'message'].forEach((name) => assert.ok(has(`field_${name}`), name));
    ['equals', 'contains', 'regex'].forEach((name) => assert.ok(has(`match_${name}`), name));
});

test('the checks of a site survive the builder; only a site has the field file', () => {
    const checks = [
        {type: 'dom_exists', file: 'html/a.html', selector: 'nav'},
        {type: 'link_resolves'},
        {type: 'link_resolves', file: 'html/a.html', selector: 'nav a'},
        {type: 'same_element_on_pages', selector: 'nav'},
        {type: 'same_element_on_pages', selector: 'nav', pages: ['index.html', 'html/a.html'], compare: 'text'},
    ];
    checks.forEach((check) => assert.deepEqual(roundTrip(check), check));
    assert.ok(fieldsOf(typeInfo('dom_exists'), true).includes('file'));
    assert.ok(!fieldsOf(typeInfo('dom_exists'), false).includes('file'));
    assert.deepEqual(TYPES.filter((t) => t.site).map((t) => t.type), ['link_resolves', 'same_element_on_pages']);
});

test('the API checks survive the builder; actions are optional', () => {
    const checks = [
        {type: 'api_state', resource: 'todos', count: 1, lacks: {id: 1}, actions: [{type: 'click', selector: '#del'}]},
        {type: 'api_state', resource: 'todos', min: 1, has: {id: 2}},
        {type: 'api_requests', method: 'DELETE', path: '/api/todos/:id', status: 204, min: 1},
    ];
    checks.forEach((check) => {
        assert.deepEqual(roundTrip(check), check);
        assert.equal(typeInfo(check.type).source, 'browser');
    });
});

test('the cookie, storage and form checks survive the builder', () => {
    const checks = [
        {type: 'cookie_set', name: 'theme', value: 'dark', actions: [{type: 'click', selector: '#b'}]},
        {type: 'cookie_set', name: 'theme', absent: true},
        {type: 'storage_item', area: 'session', key: 'name', value: 'Ana'},
        {type: 'storage_item', key: 'n'},
        {type: 'form_request', method: 'POST', action: '/send', fields: {email: 'a@b.rs'}, actions: [{type: 'click', selector: '#go'}]},
    ];
    checks.forEach((check) => {
        assert.deepEqual(roundTrip(check), check);
        assert.equal(typeInfo(check.type).source, 'browser');
    });
});
