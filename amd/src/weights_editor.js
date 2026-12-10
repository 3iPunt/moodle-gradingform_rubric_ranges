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
 * IED extension: searchable weight selectors and live weight percentages in the ranged rubric editor.
 *
 * Works next to the upstream YUI editor (js/rubricrangeseditor.js) without modifying it:
 * criteria added, duplicated or deleted by YUI are detected with a MutationObserver.
 *
 * @module     gradingform_rubric_ranges/weights_editor
 * @copyright  2026 Tresipunt
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Autocomplete from 'core/form-autocomplete';
import {getString, getStrings} from 'core/str';

const SELECTORS = {
    WEIGHT: 'select.weightselect',
    PERCENT: '.weightpercent',
    CRITERION: 'tr.criterion',
};

/**
 * @type {Number} Weight of a criterion without a selected weight, as weights::DEFAULT.
 *
 * The searchable selector lets the user clear the selection; the server then saves the default weight,
 * so the live percentages count it the same way.
 */
const DEFAULT_WEIGHT = 1;

/** @type {string} Attribute that marks a weight select already turned into a searchable selector. */
const ENHANCED = 'data-weight-enhanced';

/**
 * Turns the weight selects not yet enhanced into searchable selectors (1-100 options are too many to scroll).
 *
 * YUI builds new criteria from a text template, so they arrive as plain selects and are enhanced here too.
 * The native select stays in the page: it keeps the submitted value and works without JavaScript.
 *
 * @param {HTMLElement} root the rubric editor container
 */
const enhanceSelects = (root) => {
    root.querySelectorAll(`${SELECTORS.WEIGHT}:not([${ENHANCED}])`).forEach((select) => {
        // Marked before enhancing: enhancing changes the DOM, which calls the observer again.
        select.setAttribute(ENHANCED, '1');
        Autocomplete.enhance(
            `#${CSS.escape(select.id)}`,
            false,
            '',
            getString('weightsearch', 'gradingform_rubric_ranges'),
            false,
            true,
            getString('weightnoselection', 'gradingform_rubric_ranges'),
            true
        );
    });
};

/** @type {string} Template of the percentage string, with a placeholder for the value. */
let percentTemplate = '{$a} %';

/** @type {string} Decimal separator of the current language. */
let decimalSeparator = '.';

/**
 * Formats a percentage with one decimal, removing trailing zeros.
 *
 * @param {Number} value
 * @returns {String}
 */
const formatPercent = (value) => {
    const formatted = String(Math.round(value * 10) / 10).replace('.', decimalSeparator);
    return percentTemplate.replace('{$a}', formatted);
};

/**
 * Recalculates the percentage of every criterion of the rubric.
 *
 * @param {HTMLElement} root the rubric editor container
 */
const recalculate = (root) => {
    const selects = Array.from(root.querySelectorAll(SELECTORS.WEIGHT));
    const weightOf = (select) => parseInt(select.value, 10) || DEFAULT_WEIGHT;
    const total = selects.reduce((sum, select) => sum + weightOf(select), 0);
    selects.forEach((select) => {
        const percent = select.closest('.weight')?.querySelector(SELECTORS.PERCENT);
        if (percent) {
            const weight = weightOf(select);
            const text = total ? formatPercent(weight / total * 100) : '';
            // Only write when changed: writing always would retrigger the MutationObserver endlessly.
            if (percent.textContent !== text) {
                percent.textContent = text;
            }
        }
    });
};

/**
 * Copies the weight of the duplicated criterion to the new one (YUI creates it with the default weight).
 *
 * The YUI handler is attached to the button itself, so when the click bubbles here the new row already exists.
 *
 * @param {HTMLElement} root the rubric editor container
 * @param {HTMLElement} button the duplicate button
 */
const copyDuplicatedWeight = (root, button) => {
    const source = button.closest(SELECTORS.CRITERION)?.querySelector(SELECTORS.WEIGHT);
    const criteria = root.querySelectorAll(SELECTORS.CRITERION);
    const target = criteria.length ? criteria[criteria.length - 1].querySelector(SELECTORS.WEIGHT) : null;
    if (source && target && source !== target) {
        target.value = source.value;
    }
};

/**
 * Initialises the weights editor.
 *
 * @param {String} name the rubric editor element name
 */
export const init = (name) => {
    const root = document.getElementById(`rubric-${name}`);
    if (!root) {
        return;
    }

    // Listeners are attached at once; the localised strings arrive later and trigger a new calculation.
    getStrings([
        {key: 'weightpercent', component: 'gradingform_rubric_ranges', param: '{$a}'},
        {key: 'decsep', component: 'langconfig'},
    ]).then(([template, separator]) => {
        percentTemplate = template;
        decimalSeparator = separator;
        recalculate(root);
        return null;
    }).catch(() => {
        // Keep the defaults.
    });

    root.addEventListener('change', (e) => {
        if (e.target.matches(SELECTORS.WEIGHT)) {
            recalculate(root);
        }
    });

    // The YUI handlers are attached to the buttons themselves, so the DOM is already updated here.
    root.addEventListener('click', (e) => {
        if (e.target.closest('.weight')) {
            // The weight lives in the description cell: YUI listens to clicks on the body and would switch the
            // description to edit mode, taking the focus away from the weight selector.
            e.stopPropagation();
        } else if (e.target.matches('input[type=submit][id$="-duplicate"]')) {
            copyDuplicatedWeight(root, e.target);
            recalculate(root);
        } else if (e.target.matches('input[type=submit][id$="-addcriterion"]')) {
            recalculate(root);
        }
    });

    // Any other change of the criteria (e.g. deletion, which happens after a confirmation dialog).
    // A timeout is used instead of requestAnimationFrame, which does not run in pages that are not painted.
    let scheduled = false;
    const observer = new MutationObserver(() => {
        if (!scheduled) {
            scheduled = true;
            setTimeout(() => {
                scheduled = false;
                // Runs after the click handlers, so a duplicated criterion is enhanced with the copied weight.
                enhanceSelects(root);
                recalculate(root);
            }, 0);
        }
    });
    observer.observe(root, {childList: true, subtree: true});

    enhanceSelects(root);
    recalculate(root);
};
