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
 * The rubric editor of the WebLab editing form: a list of criteria with points, kept in the "rubric" key of the
 * configuration field.
 *
 * @module     qtype_weblab/rubric_edit
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Templates from 'core/templates';
import Notification from 'core/notification';
import {criteriaOf} from './rubric_model';

const MAX = 12;
const MAX_TEXT = 200;
const MAX_POINTS = 100;

/**
 * Read the configuration field.
 *
 * @param {HTMLTextAreaElement} field
 * @returns {Object|null} null when it is not a JSON object
 */
const read = (field) => {
    try {
        const config = JSON.parse(field.value);
        return config && typeof config === 'object' && !Array.isArray(config) ? config : null;
    } catch (e) {
        return null;
    }
};

/**
 * Render the editor from the configuration field.
 *
 * @param {HTMLElement} region
 * @param {HTMLTextAreaElement} field
 * @param {string} uid
 */
const render = async(region, field, uid) => {
    const config = read(field);
    if (!config) {
        region.replaceChildren();
        return;
    }
    const criteria = criteriaOf(config);
    const {html, js} = await Templates.renderForPromise('qtype_weblab/rubric_edit', {
        uid,
        criteria: criteria.map((c, index) => Object.assign({index, number: index + 1}, c)),
        hascriteria: criteria.length > 0,
        canadd: criteria.length < MAX,
    });
    Templates.replaceNodeContents(region, html, js);
};

/**
 * Store a rubric in the configuration field.
 *
 * @param {HTMLTextAreaElement} field
 * @param {Array<{text: string, points: number}>} criteria
 */
const write = (field, criteria) => {
    const config = read(field);
    if (!config) {
        return;
    }
    if (criteria.length) {
        config.rubric = criteria;
    } else {
        delete config.rubric;
    }
    field.value = JSON.stringify(config, null, 2);
    field.dispatchEvent(new Event('input', {bubbles: true}));
};

/**
 * Start the editor.
 */
export const init = async() => {
    const region = document.querySelector('[data-region="qtype-weblab-rubric"]');
    const field = document.getElementById('id_config');
    if (!region || !field) {
        return;
    }
    const uid = `wlr-${Math.random().toString(36).slice(2, 8)}`;
    const current = () => {
        const config = read(field);
        return config ? criteriaOf(config) : [];
    };
    region.addEventListener('change', (e) => {
        const row = e.target.closest('[data-region="criterion"]');
        if (!row) {
            return;
        }
        const list = current();
        const index = Number(row.dataset.index);
        list[index] = {
            text: row.querySelector('[data-field="text"]').value.slice(0, MAX_TEXT),
            points: Math.min(Math.max(Number(row.querySelector('[data-field="points"]').value) || 1, 0.5), MAX_POINTS),
        };
        write(field, list);
    });
    region.addEventListener('click', (e) => {
        const button = e.target.closest('button[data-action]');
        if (!button) {
            return;
        }
        const list = current();
        if (button.dataset.action === 'add' && list.length < MAX) {
            list.push({text: '', points: 1});
        } else if (button.dataset.action === 'remove') {
            list.splice(Number(button.closest('[data-region="criterion"]').dataset.index), 1);
        }
        write(field, list);
        render(region, field, uid).then(() => region.querySelector('[data-region="criterion"]:last-of-type input')
            ?.focus()).catch(Notification.exception);
    });
    await render(region, field, uid).catch(Notification.exception);
};
