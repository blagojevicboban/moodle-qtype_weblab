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
 * The rubric as numbers (no DOM, no Moodle modules: tested in Node).
 *
 * @module     qtype_weblab/rubric_model
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

const MAX_TEXT = 200;
const MAX_POINTS = 100;

/**
 * The mark of the ticked criteria.
 *
 * @param {number[]} points points of every criterion
 * @param {boolean[]} ticked which criteria are ticked
 * @param {number} maxMark the mark of the question
 * @returns {number} rounded to two decimals
 */
export const suggestMark = (points, ticked, maxMark) => {
    const total = points.reduce((sum, p) => sum + p, 0);
    if (!(total > 0)) {
        return 0;
    }
    const got = points.reduce((sum, p, i) => sum + (ticked[i] ? p : 0), 0);
    return Math.round(maxMark * got / total * 100) / 100;
};

/**
 * The rubric of a configuration as the editor shows it.
 *
 * @param {Object} config
 * @returns {Array<{text: string, points: number}>}
 */
export const criteriaOf = (config) => (Array.isArray(config.rubric) ? config.rubric.map((c) => ({
    text: String(c && c.text !== undefined ? c.text : '').slice(0, MAX_TEXT),
    points: Number(c && c.points) > 0 ? Math.min(Number(c.points), MAX_POINTS) : 1,
})) : []);

