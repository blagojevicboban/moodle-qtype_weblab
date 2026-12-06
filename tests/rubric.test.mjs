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
 * Tests of the rubric model.
 *
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {test} from 'node:test';
import assert from 'node:assert/strict';
import {suggestMark, criteriaOf} from '../amd/src/rubric_model.js';

test('the mark is in proportion to the ticked points', () => {
    assert.equal(suggestMark([2, 1, 1], [true, false, true], 8), 6);
    assert.equal(suggestMark([2, 1, 1], [false, false, false], 8), 0);
    assert.equal(suggestMark([1, 1, 1], [true, false, false], 10), 3.33);
});

test('no points gives no mark', () => {
    assert.equal(suggestMark([], [], 10), 0);
});

test('the editor keeps a valid list and repairs the rest', () => {
    assert.deepEqual(criteriaOf({}), []);
    assert.deepEqual(criteriaOf({rubric: [{text: 'A', points: 2}, {text: 5, points: -1}, null]}),
        [{text: 'A', points: 2}, {text: '5', points: 1}, {text: '', points: 1}]);
    assert.equal(criteriaOf({rubric: [{text: 'x'.repeat(300), points: 500}]})[0].text.length, 200);
    assert.equal(criteriaOf({rubric: [{text: 'x', points: 500}]})[0].points, 100);
});
