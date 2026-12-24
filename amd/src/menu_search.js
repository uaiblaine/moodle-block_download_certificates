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
 * Searches a download form's menu on the server, for core/form-autocomplete, and remembers how many
 * certificates each option it found holds: the enhanced menu keeps an option's value and text only.
 *
 * @module     block_download_certificates/menu_search
 * @copyright  2026 Anderson Blaine
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Ajax from 'core/ajax';
import {getString} from 'core/str';

const COMPONENT = 'block_download_certificates';

/** @type {Map<string, number>} Menu name and option value => certificates. */
const counts = new Map();

/**
 * The certificates an option holds, as the search that returned it said.
 *
 * @param {string|undefined} menu The menu's name.
 * @param {string} value The option's value.
 * @returns {number|undefined}
 */
export const getCount = (menu, value) => counts.get(`${menu}:${value}`);

/**
 * Search the menu.
 *
 * @param {string} selector The selector of the enhanced menu.
 * @param {string} query What the user typed.
 * @param {Function} success Takes the options found.
 * @param {Function} failure Takes the error.
 * @returns {Promise}
 */
export const transport = async(selector, query, success, failure) => {
    const {menu} = document.querySelector(selector).dataset;
    try {
        const [{options}, label] = await Promise.all([
            Ajax.call([{methodname: 'block_download_certificates_search_menu', args: {menu, search: query}}])[0],
            getString('certificates', COMPONENT),
        ]);
        options.forEach(({value, count}) => counts.set(`${menu}:${value}`, count));
        success(options.map(({value, text, count}) => ({value, text: `${text} (${count} ${label})`})));
    } catch (error) {
        failure(error);
    }
};

/**
 * The options as the autocomplete adds them. It appends the label as markup, so the name goes as a text
 * node.
 *
 * @param {string} selector The selector of the enhanced menu.
 * @param {Object[]} results What transport() found.
 * @returns {Object[]}
 */
export const processResults = (selector, results) => results.map(({value, text}) => ({
    value,
    label: document.createTextNode(text),
}));
