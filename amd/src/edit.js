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
 * The check builder and the solution test of the WebLab editing form.
 *
 * The configuration field (weblab-v1 JSON) stays the single source: the builder reads it, writes the "assertions",
 * "gradebrowser" and "solution" keys back into it and leaves every other key as it is. A hand edit of the field
 * rebuilds the builder.
 *
 * @module     qtype_weblab/edit
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Ajax from 'core/ajax';
import Notification from 'core/notification';
import Templates from 'core/templates';
import {getStrings} from 'core/str';
import {mount} from 'filter_weblab/viewer';
import {runProbes} from 'filter_weblab/engine/probe';
import {selectPacks, loadPacks} from 'filter_weblab/packs';
import {isSite, siteFiles} from 'filter_weblab/engine/site';
import {TYPES, FIELDS, COMMON, typeInfo, fieldsOf, toValues, fromValues, newCheck, move} from 'qtype_weblab/checks';

const FILES = ['html', 'css', 'js'];
const A11Y = FIELDS.rule.options;

/**
 * Load every label the builder needs.
 *
 * @returns {Promise<Object>} key to string
 */
const loadLabels = async() => {
    const keys = [];
    TYPES.forEach(({type}) => keys.push(['type_' + type, 'qtype_weblab']));
    Object.keys(FIELDS).concat(COMMON).forEach((name) => keys.push(['field_' + name, 'qtype_weblab']));
    FIELDS.match.options.forEach((name) => keys.push(['match_' + name, 'qtype_weblab']));
    A11Y.forEach((name) => keys.push(['a11y_' + name, 'qtype_weblab']));
    FIELDS.viewport.options.forEach((name) => keys.push(['viewport_' + name, 'filter_weblab']));
    FIELDS.compare.options.forEach((name) => keys.push(['compare_' + name, 'qtype_weblab']));
    FIELDS.area.options.forEach((name) => keys.push(['area_' + name, 'qtype_weblab']));
    ['method_any', 'builder_checknumber', 'builder_up', 'builder_down', 'builder_remove', 'builder_running', 'builder_mark',
        'builder_nomark'].forEach((key) => keys.push([key, 'qtype_weblab']));
    const values = await getStrings(keys.map(([key, component]) => ({key, component})));
    const labels = {};
    keys.forEach(([key], i) => {
        labels[key] = values[i];
    });
    return labels;
};

/**
 * Label of a select option.
 *
 * @param {Object} labels
 * @param {string} field
 * @param {string} value
 * @returns {string}
 */
const optionLabel = (labels, field, value) => {
    if (field === 'httpmethod' || field === 'formmethod') {
        return value === '' ? labels.method_any : value;
    }
    if (field === 'match' || field === 'compare' || field === 'area') {
        return labels[`${field}_${value}`];
    }
    if (field === 'rule') {
        return labels['a11y_' + value];
    }
    return labels['viewport_' + value];
};

/**
 * Template context of one field.
 *
 * @param {Object} labels
 * @param {string} prefix id prefix of the check
 * @param {string} name field name
 * @param {string|boolean} value
 * @returns {Object}
 */
const fieldContext = (labels, prefix, name, value) => {
    const field = FIELDS[name] || {kind: name === 'weight' ? 'number' : 'text'};
    const context = {
        id: `${prefix}-${name}`,
        name,
        label: labels['field_' + name],
        value: typeof value === 'string' ? value : '',
        required: !!field.required,
    };
    switch (field.kind) {
        case 'number':
            context.number = true;
            break;
        case 'checkbox':
            context.checkbox = true;
            context.checked = !!value;
            break;
        case 'select':
            context.select = true;
            context.options = field.options.map((option) => ({
                value: option,
                label: optionLabel(labels, name, option),
                selected: option === value,
            }));
            break;
        case 'actions':
            context.textarea = true;
            break;
        default:
            context.text = true;
    }
    return context;
};

/**
 * Whether the exercise of a configuration is a site of several files.
 *
 * @param {Object|null} config
 * @returns {boolean}
 */
const hasSite = (config) => !!config && isSite(config.files);

/**
 * The files of a solution reduced to what a response holds.
 *
 * @param {boolean} site
 * @param {Object} files
 * @returns {Object} {html, css, js} or the map of paths of a site
 */
const solutionOf = (site, files) => {
    if (site) {
        return siteFiles(files);
    }
    const out = {};
    FILES.forEach((name) => {
        out[name] = typeof files[name] === 'string' ? files[name] : '';
    });
    return out;
};

/**
 * Template context of one check.
 *
 * @param {Object} labels
 * @param {string} uid
 * @param {Object} check
 * @param {number} index
 * @param {number} count number of checks
 * @param {boolean} site whether the exercise is a site of several files
 * @returns {Object}
 */
const checkContext = (labels, uid, check, index, count, site) => {
    const info = typeInfo(check.type);
    const values = toValues(check);
    const prefix = `${uid}-${index}`;
    const number = String(index + 1);
    const fill = (key) => labels[key].replace('{$a}', number);
    return {
        index,
        heading: fill('builder_checknumber'),
        typelabel: info ? labels['type_' + info.type] : String(check.type),
        browser: !!info && info.source === 'browser',
        first: index === 0,
        last: index === count - 1,
        uplabel: fill('builder_up'),
        downlabel: fill('builder_down'),
        removelabel: fill('builder_remove'),
        fields: (info ? fieldsOf(info, site) : []).map((name) => fieldContext(labels, prefix, name, values[name])),
        weight: fieldContext(labels, prefix, 'weight', values.weight),
        message: fieldContext(labels, prefix, 'message', values.message),
    };
};

/**
 * The builder of one editing form.
 */
class Builder {
    /**
     * @param {HTMLElement} region where the builder goes
     * @param {HTMLTextAreaElement} field the configuration field
     * @param {Object} params {contextid, allowedLibs}
     * @param {Object} labels
     */
    constructor(region, field, params, labels) {
        this.region = region;
        this.field = field;
        this.params = params;
        this.labels = labels;
        this.uid = `wlb-${Math.random().toString(36).slice(2, 8)}`;
        this.viewer = null;
        this.config = null;
        this.timer = null;
        field.addEventListener('input', () => {
            clearTimeout(this.timer);
            this.timer = setTimeout(() => this.render().catch(Notification.exception), 600);
        });
    }

    /**
     * Read the configuration field.
     *
     * @returns {Object|null} the configuration, null when it is not valid
     */
    read() {
        try {
            const config = JSON.parse(this.field.value);
            return config && typeof config === 'object' && !Array.isArray(config) ? config : null;
        } catch (e) {
            return null;
        }
    }

    /**
     * Write the configuration back into the field.
     */
    write() {
        const config = this.config;
        if (!config.assertions || !config.assertions.length) {
            config.assertions = [];
        }
        if (!config.gradebrowser) {
            delete config.gradebrowser;
        }
        this.field.value = JSON.stringify(config, null, 2);
    }

    /**
     * The checks of the configuration.
     *
     * @returns {Array<Object>}
     */
    get checks() {
        return Array.isArray(this.config.assertions) ? this.config.assertions : [];
    }

    /**
     * Render the whole builder from the configuration field.
     */
    async render() {
        if (this.viewer) {
            this.viewer.destroy();
            this.viewer = null;
        }
        this.config = this.read();
        const checks = this.config ? this.checks : [];
        const site = hasSite(this.config);
        const types = TYPES.filter((t) => site || !t.site);
        const label = (type) => ({value: type.type, label: this.labels['type_' + type.type]});
        const context = {
            uid: this.uid,
            badjson: !this.config,
            gradebrowser: !!(this.config && this.config.gradebrowser),
            checks: checks.map((check, i) => checkContext(this.labels, this.uid, check, i, checks.length, site)),
            haschecks: checks.length > 0,
            servertypes: types.filter((t) => t.source === 'server').map(label),
            browsertypes: types.filter((t) => t.source === 'browser').map(label),
        };
        const {html, js} = await Templates.renderForPromise('qtype_weblab/builder', context);
        Templates.replaceNodeContents(this.region, html, js);
        if (!this.config) {
            return;
        }
        this.root = this.region.querySelector('[data-region="builder"]');
        this.bind();
        await this.mountSolution();
    }

    /**
     * Render only the list of checks (after add, remove, move or a type change).
     *
     * @param {number} [focusIndex] check whose first field gets the focus
     */
    async renderChecks(focusIndex) {
        const checks = this.checks;
        const parts = await Promise.all(checks.map((check, i) => Templates.renderForPromise('qtype_weblab/builder_check',
            checkContext(this.labels, this.uid, check, i, checks.length, hasSite(this.config)))));
        const list = this.root.querySelector('[data-region="checks"]');
        Templates.replaceNodeContents(list, parts.map((p) => p.html).join(''), parts.map((p) => p.js).join(';'));
        this.root.querySelector('[data-region="nochecks"]').hidden = checks.length > 0;
        if (focusIndex !== undefined) {
            const item = list.querySelector(`[data-index="${focusIndex}"]`);
            const target = item && item.querySelector('[data-field]');
            if (target) {
                target.focus();
            }
        }
    }

    /**
     * Event handlers of the builder.
     */
    bind() {
        const root = this.root;
        const onField = (e) => {
            const input = e.target.closest('[data-field]');
            const item = input && input.closest('[data-region="check"]');
            if (!item) {
                return;
            }
            const index = Number(item.dataset.index);
            const check = this.checks[index];
            const values = {};
            item.querySelectorAll('[data-field]').forEach((el) => {
                values[el.dataset.field] = el.type === 'checkbox' ? el.checked : el.value;
            });
            this.config.assertions[index] = fromValues(check.type, values, check);
            this.write();
        };
        root.addEventListener('input', onField);
        root.addEventListener('change', (e) => {
            if (e.target.matches('[data-action="gradebrowser"]')) {
                this.config.gradebrowser = e.target.checked;
                this.write();
            } else {
                onField(e);
            }
        });
        root.addEventListener('click', (e) => {
            const button = e.target.closest('button[data-action]');
            if (!button) {
                return;
            }
            const action = button.dataset.action;
            // A field that still has the focus sends its change event now, before the list changes: later it would
            // be written into the check that has taken its place.
            const active = document.activeElement;
            if (active && active !== button && active.matches('[data-field]') && root.contains(active)) {
                active.blur();
            }
            const item = button.closest('[data-region="check"]');
            const index = item ? Number(item.dataset.index) : -1;
            if (action === 'add') {
                const type = root.querySelector('[data-region="addtype"]').value;
                this.config.assertions = this.checks.concat([newCheck(type)]);
                this.write();
                this.renderChecks(this.checks.length - 1).catch(Notification.exception);
            } else if (action === 'remove' || action === 'up' || action === 'down') {
                const target = action === 'up' ? index - 1 : index + 1;
                if (action === 'remove') {
                    this.config.assertions = this.checks.filter((c, i) => i !== index);
                } else {
                    this.config.assertions = move(this.checks, index, target);
                }
                this.write();
                this.renderChecks(action === 'remove' ? undefined : target).catch(Notification.exception);
            } else if (action === 'runchecks') {
                this.runChecks().catch(Notification.exception);
            } else if (action === 'resetsolution') {
                delete this.config.solution;
                this.write();
                this.mountSolution().catch(Notification.exception);
            }
        });
    }

    /**
     * The editors of the solution: every file editable, starting from the saved solution or the starting files.
     */
    async mountSolution() {
        if (this.viewer) {
            this.viewer.destroy();
            this.viewer = null;
        }
        const config = this.config;
        const solution = config.solution && typeof config.solution === 'object' ? config.solution : null;
        const site = hasSite(config);
        // Without modes every file of a site is editable.
        const client = Object.assign({}, config, {tabs: site ? {} : {html: 'editable', css: 'editable', js: 'editable'}});
        delete client.assertions;
        delete client.gradebrowser;
        delete client.solution;
        if (solution && (!site || isSite(solution))) {
            // A solution of a site is the whole site: a file the author deleted does not come back.
            client.files = site ? solution : Object.assign({}, config.files || {}, solution);
        }
        this.files = null;
        const region = this.root.querySelector('[data-region="solution"]');
        this.viewer = await mount(region, client, {
            allowedLibs: this.params.allowedLibs,
            allowedHosts: this.params.allowedHosts,
            startFiles: config.files || {},
            manageMedia: true,
            manageApi: true,
            onChange: (files) => {
                this.files = files;
                this.config.solution = solutionOf(site, files);
                this.keepExtras();
                this.write();
            },
        });
    }

    /**
     * Copy the media files and the fake API the author edited in the solution viewer into the configuration.
     */
    keepExtras() {
        if (!this.viewer) {
            return;
        }
        const media = this.viewer.getMedia();
        const api = this.viewer.getApi();
        [['media', media], ['api', api]].forEach(([key, value]) => {
            if (value && Object.keys(value).length) {
                this.config[key] = value;
            } else {
                delete this.config[key];
            }
        });
    }

    /**
     * The files of the solution as the editors hold them.
     *
     * @returns {Object}
     */
    solutionFiles() {
        const files = this.viewer ? this.viewer.getFiles() : (this.config.solution || this.config.files || {});
        return solutionOf(hasSite(this.config), files);
    }

    /**
     * Run the checks on the solution: the server checks, then the browser measurements, then the server compares them.
     */
    async runChecks() {
        const results = this.root.querySelector('[data-region="results"]');
        const button = this.root.querySelector('[data-action="runchecks"]');
        button.disabled = true;
        results.textContent = this.labels.builder_running;
        try {
            const files = this.solutionFiles();
            const site = hasSite(this.config);
            const args = Object.assign({
                contextid: this.params.contextid,
                assertions: JSON.stringify(this.checks),
                gradebrowser: !!this.config.gradebrowser,
                observations: '',
            }, site ? {html: '', css: '', js: '', sitefiles: JSON.stringify(files)} : files);
            let response = await Ajax.call([{methodname: 'qtype_weblab_run_checks', args}])[0];
            if (!response.error && !response.measured) {
                let libs = {};
                try {
                    libs = await loadPacks(selectPacks(this.config.libs, this.params.allowedLibs).allowed);
                } catch (e) {
                    libs = {};
                }
                const observations = await runProbes(files, JSON.parse(response.probes),
                    Object.assign({}, libs, {linkmode: this.config.linkmode}));
                args.observations = JSON.stringify(observations);
                response = await Ajax.call([{methodname: 'qtype_weblab_run_checks', args}])[0];
            }
            await this.showResults(results, response);
        } finally {
            button.disabled = false;
        }
    }

    /**
     * Show the result of the checks.
     *
     * @param {HTMLElement} results
     * @param {Object} response of qtype_weblab_run_checks
     */
    async showResults(results, response) {
        results.textContent = '';
        if (response.error) {
            const alert = document.createElement('div');
            alert.className = 'alert alert-danger';
            alert.textContent = response.error;
            results.appendChild(alert);
            return;
        }
        const mark = document.createElement('p');
        mark.className = 'font-weight-bold fw-bold mb-1';
        mark.dataset.region = 'mark';
        mark.textContent = typeof response.fraction === 'number' ?
            this.labels.builder_mark.replace('{$a}', String(Math.round(response.fraction * 1000) / 10)) :
            this.labels.builder_nomark;
        results.appendChild(mark);
        if (!response.checks.length) {
            return;
        }
        const {html, js} = await Templates.renderForPromise('qtype_weblab/feedback', response);
        Templates.appendNodeContents(results, html, js);
    }
}

/**
 * Start the builder on the editing form.
 *
 * @param {Object} params
 * @param {number} params.contextid context of the question category
 * @param {string[]} params.allowedLibs library packs the site allows
 */
export const init = async(params) => {
    const region = document.querySelector('[data-region="qtype-weblab-builder"]');
    const field = document.getElementById('id_config');
    if (!region || !field) {
        return;
    }
    try {
        const labels = await loadLabels();
        const builder = new Builder(region, field, params, labels);
        await builder.render();
    } catch (e) {
        Notification.exception(e);
    }
};
