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
 * The WebLab widget in a quiz attempt: keeps the hidden inputs in step with the editors and, before the form is
 * sent, measures the browser checks of the question (the server compares the measurements with the expected values).
 *
 * @module     qtype_weblab/attempt
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Notification from 'core/notification';
import {mount} from 'filter_weblab/viewer';
import {runProbes} from 'filter_weblab/engine/probe';
import {selectPacks, loadPacks} from 'filter_weblab/packs';

/** Forms that already wait for the measurements of their questions. */
const pending = new WeakMap();

/**
 * Measure the browser checks of one question when its files changed since the last measurement.
 *
 * @param {Object} question {inputs, probes, libs, measuredFor}
 * @returns {Promise<void>}
 */
const measure = async(question) => {
    const files = {};
    ['html', 'css', 'js'].forEach((name) => {
        files[name] = question.inputs[name] ? question.inputs[name].value : '';
    });
    const key = JSON.stringify(files);
    if (question.measuredFor === key) {
        return;
    }
    let libs = {};
    try {
        libs = await loadPacks(question.libs);
    } catch (e) {
        libs = {};
    }
    const results = await runProbes(files, question.probes, libs);
    question.inputs.observations.value = JSON.stringify(results);
    question.measuredFor = key;
};

/**
 * Hold the submission of a form until every question on it has measured its browser checks.
 *
 * @param {HTMLFormElement} form
 * @param {Object} question
 */
const watchForm = (form, question) => {
    if (pending.has(form)) {
        pending.get(form).push(question);
        return;
    }
    const questions = [question];
    pending.set(form, questions);
    let busy = false;
    form.addEventListener('submit', (e) => {
        const stale = questions.filter((q) => q.measuredFor !== q.currentKey());
        if (!stale.length || busy) {
            return;
        }
        e.preventDefault();
        busy = true;
        const submitter = e.submitter || null;
        // Moodle disables a submit button once it is clicked, so a disabled button would no longer send its name:
        // the button that was pressed (Check, Submit and finish, Next page) goes with the form as a hidden field.
        if (submitter && submitter.name) {
            let carry = form.querySelector('input[type="hidden"][data-weblab-submitter]');
            if (!carry) {
                carry = document.createElement('input');
                carry.type = 'hidden';
                carry.setAttribute('data-weblab-submitter', '1');
                form.appendChild(carry);
            }
            carry.name = submitter.name;
            carry.value = submitter.value;
        }
        Promise.all(stale.map((q) => measure(q).catch(() => null))).then(() => {
            busy = false;
            form.submit();
            return true;
        }).catch(Notification.exception);
    });
};

/**
 * Mount the widget for one question.
 *
 * @param {Object} params
 * @param {string} params.containerId element that receives the widget
 * @param {Object} params.inputIds ids of the hidden inputs by name (html, css, js, observations)
 * @param {Object} params.config weblab-v1 configuration of the question, without its checks
 * @param {Object} params.probes what to measure for the browser checks, by check index
 * @param {boolean} params.readOnly review mode
 * @param {string[]} params.allowedLibs library packs the site allows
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
        if (name !== 'observations') {
            files[name] = inputs[name] ? inputs[name].value : '';
        }
    });
    // The editors start from the saved response; Reset goes back to the starting files of the question.
    const config = Object.assign({}, params.config);
    const start = Object.assign({}, config.files || {});
    mount(container, Object.assign(config, {files}), {
        readOnly: params.readOnly,
        startFiles: start,
        allowedLibs: params.allowedLibs,
        onChange: (changed) => {
            Object.keys(inputs).forEach((name) => {
                if (inputs[name] && typeof changed[name] === 'string') {
                    inputs[name].value = changed[name];
                }
            });
        },
    }).catch(Notification.exception);

    const probes = params.probes || {};
    const form = container.closest('form');
    if (params.readOnly || !form || !inputs.observations || !Object.keys(probes).length) {
        return;
    }
    const question = {
        inputs,
        probes,
        libs: selectPacks(config.libs, params.allowedLibs).allowed,
        measuredFor: null,
        currentKey: () => JSON.stringify({html: inputs.html.value, css: inputs.css.value, js: inputs.js.value}),
    };
    // A saved response that already has measurements does not need new ones until it changes.
    if (inputs.observations.value) {
        question.measuredFor = question.currentKey();
    }
    watchForm(form, question);
};
