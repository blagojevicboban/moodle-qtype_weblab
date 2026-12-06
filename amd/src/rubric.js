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
 * The rubric in the grading form of the teacher: ticking a criterion fills in the mark field. The teacher can still
 * change the mark by hand.
 *
 * @module     qtype_weblab/rubric
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {get_string as getString} from 'core/str';
import Notification from 'core/notification';
import {suggestMark} from './rubric_model';

/**
 * Wire the tick boxes of one question to its mark field.
 *
 * @param {Object} params
 * @param {string} params.containerId the fieldset of the rubric
 * @param {string} params.markName name of the mark input
 * @param {number} params.maxMark the mark of the question
 */
export const init = async(params) => {
    const box = document.getElementById(params.containerId);
    const mark = document.getElementsByName(params.markName)[0];
    if (!box || !mark) {
        return;
    }
    const boxes = [...box.querySelectorAll('input[data-criterion]')];
    const out = box.querySelector('[data-region="suggested"]');
    const update = async() => {
        const value = suggestMark(boxes.map((b) => Number(b.dataset.points)), boxes.map((b) => b.checked), params.maxMark);
        mark.value = String(value);
        mark.dispatchEvent(new Event('change', {bubbles: true}));
        out.textContent = await getString('rubric_suggested', 'qtype_weblab', {mark: String(value), max: String(params.maxMark)});
    };
    box.addEventListener('change', () => update().catch(Notification.exception));
};
