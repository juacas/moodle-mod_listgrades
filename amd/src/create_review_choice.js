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
 * Confirm creation of a linked review Choice activity.
 *
 * @module mod_listgrades/create_review_choice
 * @copyright 2026 Juan Pablo de Castro <juanpablo.decastro@uva.es>
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import * as Notification from 'core/notification';

/**
 * Set up the form button and its confirmation dialogue.
 *
 * @param {Object} config Form state and translated labels.
 */
export const init = config => {
    const select = document.querySelector('[name="reviewchoicecmid"]');
    const link = document.getElementById('listgrades-review-choice-link');
    if (select && link) {
        const updateLink = () => {
            const choiceid = select.value;
            link.hidden = !choiceid || choiceid === '0';
            if (!link.hidden) {
                const url = new URL(config.choiceurl, window.location.href);
                url.searchParams.set('id', choiceid);
                link.href = url.href;
            }
        };
        select.addEventListener('change', updateLink);
        updateLink();
    }
    const button = document.querySelector('[name="createreviewchoice"]');
    if (!button) {
        return;
    }
    let confirmed = false;
    button.addEventListener('click', event => {
        if (confirmed) {
            confirmed = false;
            return;
        }
        event.preventDefault();
        if (!config.existing) {
            Notification.alert(config.heading, config.unsaved, config.ok);
            return;
        }
        const name = button.form.elements.namedItem('name').value;
        const title = config.titletemplate.replace('__LISTGRADES_NAME__', name);
        const escaped = document.createElement('span');
        escaped.textContent = title;
        let message = config.confirm.replace('__CHOICE_NAME__', escaped.innerHTML);
        if (config.duplicatenames.includes(title)) {
            message += `<p class="text-danger">${config.duplicatewarning}</p>`;
        }
        Notification.confirm(config.heading, message,
            config.create, config.cancel, () => {
                confirmed = true;
                button.click();
            });
    });
};
