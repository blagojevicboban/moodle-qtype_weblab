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
 * The WebLab widget in a quiz attempt: keeps the hidden inputs in step with the editors.
 *
 * @module     qtype_weblab/attempt
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Notification from 'core/notification';
import {mount} from 'filter_weblab/viewer';

/**
 * Mount the widget for one question.
 *
 * @param {Object} params
 * @param {string} params.containerId element that receives the widget
 * @param {Object} params.inputIds ids of the hidden inputs by file name (html, css, js)
 * @param {Object} params.config weblab-v1 configuration of the question
 * @param {boolean} params.readOnly review mode
 */
export const init = (params) => {
    const container = document.getElementById(params.containerId);
    if (!container) {
        return;
    }
    const inputs = {};
    const files = {};
    Object.keys(params.inputIds).forEach((name) => {
        inputs[name] = document.getElementById(params.inputIds[name]);
        files[name] = inputs[name] ? inputs[name].value : '';
    });
    // The editors start from the saved response; Reset goes back to the starting files of the question.
    const config = Object.assign({}, params.config);
    const start = Object.assign({}, config.files || {});
    mount(container, Object.assign(config, {files}), {
        readOnly: params.readOnly,
        startFiles: start,
        onChange: (changed) => {
            Object.keys(inputs).forEach((name) => {
                if (inputs[name] && typeof changed[name] === 'string') {
                    inputs[name].value = changed[name];
                }
            });
        },
    }).catch(Notification.exception);
};
