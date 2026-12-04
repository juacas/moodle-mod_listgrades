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
import ModalEvents from 'core/modal_events';

/**
 * Set up the form button and its confirmation dialogue.
 *
 */
export const init = () => {
    const config = JSON.parse(document.getElementById('listgrades-review-choice-config').dataset.config);
    const select = document.querySelector('[name="reviewchoicecmid"]');
    const link = document.getElementById('listgrades-review-choice-link');
    const form = select?.form;
    const createaction = form?.elements.namedItem('createreviewchoice');
    if (createaction) {
        createaction.value = '0';
    }
    const namefield = form?.elements.namedItem('name');
    namefield?.addEventListener('keydown', event => {
        if (event.key === 'Enter' && !event.isComposing) {
            const displaybutton = form.elements.namedItem('submitbutton');
            if (displaybutton) {
                event.preventDefault();
                form.requestSubmit(displaybutton);
            }
        }
    });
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
    if (select && config.existing) {
        const rename = form.elements.namedItem('renamereviewchoice');
        const reschedule = form.elements.namedItem('reschedulereviewchoice');
        const getReviewDate = () => ['enabled', 'year', 'month', 'day', 'hour', 'minute'].map(part => {
            const field = form.elements.namedItem(`reviewdate[${part}]`);
            return field?.type === 'checkbox' ? field.checked : field?.value;
        });
        const initialdate = JSON.stringify(getReviewDate());
        let answered = false;
        form.addEventListener('submit', event => {
            if (answered) {
                answered = false;
                return;
            }
            const submitter = event.submitter;
            const name = form.elements.namedItem('name').value.trim();
            const enabled = form.querySelector('[name="reviewenabled"][type="checkbox"]');
            const usechoice = form.querySelector('[name="reviewusechoice"][type="checkbox"]');
            rename.value = '0';
            reschedule.value = '0';
            if (submitter?.name === 'cancel' || createaction?.value === '1' || !enabled?.checked || !usechoice?.checked) {
                return;
            }
            const questions = [];
            const choiceid = Number(select.value);
            if (name !== config.originalname && config.renameablechoices.includes(choiceid)) {
                const title = config.titletemplate.replace('__LISTGRADES_NAME__', name);
                const escaped = document.createElement('span');
                escaped.textContent = title;
                questions.push({
                    heading: config.renameheading,
                    message: config.renameconfirm.replace('__CHOICE_NAME__', escaped.innerHTML),
                    field: rename,
                });
            }
            const date = getReviewDate();
            if (date[0] && JSON.stringify(date) !== initialdate && config.reschedulechoices.includes(choiceid)) {
                questions.push({heading: config.rescheduleheading, message: config.rescheduleconfirm, field: reschedule});
            } else if (date[0] && JSON.stringify(date) !== initialdate && config.answeredchoices.includes(choiceid)) {
                questions.push({heading: config.rescheduleheading, message: config.hasanswers, alert: true});
            }
            if (!questions.length) {
                return;
            }
            event.preventDefault();
            const next = () => {
                const question = questions.shift();
                if (question) {
                    if (question.alert) {
                        Notification.alert(question.heading, question.message, config.ok)
                            .then(modal => modal.getRoot().on(ModalEvents.hidden, next))
                            .catch(Notification.exception);
                        return;
                    }
                    const answer = accepted => {
                        question.field.value = accepted ? '1' : '0';
                        next();
                    };
                    Notification.confirm(question.heading, question.message, config.yes, config.no,
                        () => answer(true), () => answer(false))
                        .then(modal => modal.setButtonText('cancel', config.no))
                        .catch(Notification.exception);
                    return;
                }
                answered = true;
                form.requestSubmit(submitter || undefined);
                answered = false;
            };
            next();
        });
    }
    const button = document.querySelector('[name="createreviewchoicebutton"]');
    if (!button) {
        return;
    }
    button.addEventListener('click', event => {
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
                createaction.value = '1';
                form.requestSubmit(form.elements.namedItem('submitbutton2'));
                createaction.value = '0';
            });
    });
};
