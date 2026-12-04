<?php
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
 * Page configuration form
 *
 * @package     mod_listgrades
 * @copyright   2023 Juan Pablo de Castro <juanpablo.decastro@uva.es>
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

require_once($CFG->dirroot . '/course/moodleform_mod.php');
require_once($CFG->dirroot . '/mod/listgrades/locallib.php');
require_once($CFG->dirroot . '/grade/lib.php');
require_once($CFG->libdir . '/filelib.php');

use mod_listgrades\form\tree_checkbox_selector;

/**
 * Activity configuration form.
 */
class mod_listgrades_mod_form extends moodleform_mod {
    /** @var int[] Grade item ids in gradebook order. */
    private array $gradeitemids = [];

    /**
     * Convert Moodle's grade tree into the generic tree selector data structure.
     *
     * @param array $node Node from grade_tree.
     * @param array $alloweditems Grade items that can be selected.
     * @param string[] $ancestors Parent branch ids.
     * @return array|null Normalized node, or null when it has no selectable descendants.
     */
    private function normalize_grade_tree_node(array $node, array $alloweditems, array $ancestors = []): ?array {
        if (($node['type'] ?? '') !== 'category') {
            return null;
        }

        $category = $node['object'];
        $categoryid = (int) $category->id;
        $categoryname = format_string($category->get_name(), true, ['context' => $this->context]);
        $totalitem = null;
        foreach ($node['children'] ?? [] as $child) {
            if (
                isset($child['object']->id) && isset($alloweditems[(int) $child['object']->id]) &&
                    in_array($child['object']->itemtype, ['category', 'course'], true)
            ) {
                $totalitem = $child['object'];
                break;
            }
        }

        $children = [];
        $itemancestors = [...$ancestors, 'category_' . $categoryid];
        foreach ($node['children'] ?? [] as $child) {
            if (($child['type'] ?? '') === 'category') {
                $normalized = $this->normalize_grade_tree_node($child, $alloweditems, $itemancestors);
                if ($normalized !== null) {
                    $children[] = $normalized;
                }
                continue;
            }
            if (!isset($child['object']->id)) {
                continue;
            }
            $item = $child['object'];
            $itemid = (int) $item->id;
            if (!isset($alloweditems[$itemid]) || ($totalitem && $itemid === (int) $totalitem->id)) {
                continue;
            }
            $itemname = format_string($item->get_name(), true, ['context' => $this->context]);
            $children[] = [
                'id' => 'item_' . $itemid,
                'itemid' => $itemid,
                'itemname' => strip_tags($itemname),
                'itemtype' => $item->itemtype,
                'label' => $itemname,
                'path' => $itemancestors,
            ];
        }

        if (!$children && !$totalitem) {
            return null;
        }
        $itemname = $totalitem ? strip_tags($categoryname) . ' (' . get_string('total') . ')' : '';
        $label = $totalitem ? $categoryname . ' ' . html_writer::span('(' . get_string('total') . ')') : $categoryname;
        $plaincategoryname = strip_tags($categoryname);
        return [
            'id' => 'category_' . $categoryid,
            'branch' => true,
            'label' => $label,
            'itemid' => $totalitem ? (int) $totalitem->id : null,
            'itemname' => $itemname,
            'itemtype' => $totalitem ? $totalitem->itemtype : '',
            'expandlabel' => get_string('expandgradecategory', 'listgrades', $plaincategoryname),
            'collapselabel' => get_string('collapsegradecategory', 'listgrades', $plaincategoryname),
            'path' => $ancestors,
            'children' => $children,
        ];
    }

    /**
     * Defines the activity form.
     */
    public function definition() {
        global $CFG, $DB, $PAGE;

        $mform = $this->_form;

        $config = get_config('listgrades');
        $course = $DB->get_record('course', ['id' => $this->current->course], '*', MUST_EXIST);

        $mform->addElement('header', 'general', get_string('general', 'form'));
        $mform->addElement('text', 'name', get_string('name'), ['size' => '48']);
        if (!empty($CFG->formatstringstriptags)) {
            $mform->setType('name', PARAM_TEXT);
        } else {
            $mform->setType('name', PARAM_CLEANHTML);
        }
        $mform->addRule('name', null, 'required', null, 'client');
        $mform->addRule('name', get_string('maximumchars', '', 255), 'maxlength', 255, 'client');

        $this->standard_intro_elements();
        $defaultintro = listgrades_expand_course_template($config->defaultintro ?? '', $course);
        $mform->setDefault('introeditor', ['text' => $defaultintro, 'format' => FORMAT_HTML]);

        $mform->addElement('header', 'signaturesection', get_string('footerheader', 'listgrades'));
        $mform->addElement(
            'editor',
            'signature',
            get_string('footer', 'listgrades'),
            null,
            listgrades_get_editor_options($this->context)
        );
        $defaultfooter = listgrades_expand_course_template($config->defaultfooter ?? '', $course);
        $mform->setDefault('signature', ['text' => $defaultfooter, 'format' => FORMAT_HTML]);
        $mform->addRule('signature', get_string('required'), 'required', null, 'client');

        // Get grade items from the course and create one grade/feedback checkbox pair per item.
        // Use grader report as base to get the grades of the students.
        $grader = new grade_report_listing($this->current->course, "0", $this->context);
        $items = $grader->get_item_names();
        $alloweditems = array_fill_keys(array_map('intval', array_keys($items)), true);

        $mform->addElement('header', 'gradeitemssection', get_string('gradeitems', 'listgrades'));
        $mform->addHelpButton('gradeitemssection', 'gradeitems', 'listgrades');
        $mform->setExpanded('gradeitemssection', true);
        $formgradetree = new grade_tree($this->current->course, false, false);
        $gradetree = $this->normalize_grade_tree_node($formgradetree->top_element, $alloweditems);
        $columns = [
            'gradeitems' => [
                'label' => get_string('grade', 'listgrades'),
                'togglelabel' => get_string('toggleallgrades', 'listgrades'),
            ],
            'feedbackitems' => [
                'label' => get_string('feedback', 'listgrades'),
                'togglelabel' => get_string('toggleallfeedback', 'listgrades'),
            ],
        ];
        $selector = new tree_checkbox_selector($mform, $columns);
        $selector->add_to_form(
            $gradetree ? [$gradetree] : [],
            get_string('selectedgradeitems', 'listgrades'),
            get_string('nogradeitemsselected', 'listgrades'),
            'id_gradeitemssection'
        );
        $this->gradeitemids = $selector->get_item_ids();

        $allowedmodes = $config->alloweddisplaymodes ?? LISTGRADES_ALLOWED_BOTH;
        if ($allowedmodes === LISTGRADES_DISPLAY_LIST) {
            $displaymodes = [LISTGRADES_DISPLAY_LIST => get_string('displaymodelist', 'listgrades')];
        } else if ($allowedmodes === LISTGRADES_DISPLAY_INDIVIDUAL) {
            $displaymodes = [LISTGRADES_DISPLAY_INDIVIDUAL => get_string('displaymodeindividual', 'listgrades')];
        } else {
            $displaymodes = [
                LISTGRADES_DISPLAY_LIST => get_string('displaymodelist', 'listgrades'),
                LISTGRADES_DISPLAY_INDIVIDUAL => get_string('displaymodeindividual', 'listgrades'),
            ];
        }
        $mform->addElement('select', 'displaymode', get_string('displaymode', 'listgrades'), $displaymodes);
        $mform->addHelpButton('displaymode', 'displaymode', 'listgrades');
        $defaultmode = $allowedmodes === LISTGRADES_ALLOWED_BOTH
            ? ($config->defaultdisplaymode ?? LISTGRADES_DISPLAY_INDIVIDUAL)
            : $allowedmodes;
        $mform->setDefault('displaymode', listgrades_resolve_display_mode(null, $allowedmodes, $defaultmode));

        $mform->addElement('advcheckbox', 'showstatistics', get_string('showstatistics', 'listgrades'));
        $mform->addHelpButton('showstatistics', 'showstatistics', 'listgrades');
        $mform->setDefault('showstatistics', 1);

        // Date window for grade items.
        $mform->addElement('date_time_selector', 'opendate', get_string('opendate', 'listgrades'), ['optional' => true]);
        $mform->addHelpButton('opendate', 'opendate', 'listgrades');

        $mform->addElement('date_time_selector', 'closedate', get_string('closedate', 'listgrades'), ['optional' => true]);
        $mform->addHelpButton('closedate', 'closedate', 'listgrades');

        $mform->addElement(
            'date_time_selector',
            'reviewdate',
            get_string('reviewdate', 'listgrades'),
            ['optional' => true]
        );
        $mform->addHelpButton('reviewdate', 'reviewdate', 'listgrades');
        $mform->setDefault('reviewdate', 0);

        if (($config->reviewprocess ?? '0') === '1' || ($config->reviewprocess ?? 0) === 1) {
            $mform->addElement('header', 'reviewsection', get_string('reviewsection', 'listgrades'));
            $mform->addElement('advcheckbox', 'reviewenabled', get_string('reviewenabled', 'listgrades'));
            $mform->addHelpButton('reviewenabled', 'reviewenabled', 'listgrades');
            $mform->setDefault('reviewenabled', 0);
            $mform->addElement('editor', 'reviewinstructionseditor', get_string('reviewinstructions', 'listgrades'), null, [
                'maxfiles' => 0, 'context' => $this->context, 'changeformat' => 0,
            ]);
            $mform->setType('reviewinstructionseditor', PARAM_RAW);
            $mform->setDefault('reviewinstructionseditor', [
                'text' => $config->defaultreviewinstructions ?? '', 'format' => FORMAT_HTML,
            ]);
            $mform->hideIf('reviewinstructionseditor', 'reviewenabled', 'notchecked');
            $choices = listgrades_get_course_review_choices((int) $course->id);
            $options = [0 => get_string('choose')];
            foreach ($choices as $choice) {
                $options[$choice->id] = format_string($choice->name, true, ['context' => $choice->context]);
            }
            $mform->addElement('advcheckbox', 'reviewusechoice', get_string('reviewusechoice', 'listgrades'));
            $mform->addHelpButton('reviewusechoice', 'reviewusechoice', 'listgrades');
            $mform->hideIf('reviewusechoice', 'reviewenabled', 'notchecked');
            $mform->addElement('select', 'reviewchoicecmid', get_string('reviewchoice', 'listgrades'), $options);
            $mform->addElement('hidden', 'renamereviewchoice', 0);
            $mform->setType('renamereviewchoice', PARAM_INT);
            $mform->addElement('hidden', 'reschedulereviewchoice', 0);
            $mform->setType('reschedulereviewchoice', PARAM_INT);
            $mform->hideIf('reviewchoicecmid', 'reviewenabled', 'notchecked');
            $mform->hideIf('reviewchoicecmid', 'reviewusechoice', 'notchecked');
            $selectedchoiceid = (int) ($this->current->reviewchoicecmid ?? 0);
            $linkattributes = [
                'id' => 'listgrades-review-choice-link',
                'class' => 'btn btn-secondary',
                'target' => '_blank',
                'rel' => 'noopener noreferrer',
            ];
            if (!isset($options[$selectedchoiceid]) || !$selectedchoiceid) {
                $linkattributes['hidden'] = 'hidden';
            }
            $choicelink = html_writer::link(
                new moodle_url('/mod/choice/view.php', ['id' => $selectedchoiceid]),
                get_string('reviewchoiceopen', 'listgrades'),
                $linkattributes
            );
            $mform->addElement('static', 'reviewchoicelink', '', $choicelink);
            $mform->hideIf('reviewchoicelink', 'reviewenabled', 'notchecked');
            $mform->hideIf('reviewchoicelink', 'reviewusechoice', 'notchecked');
            $mform->hideIf('reviewchoicelink', 'reviewchoicecmid', 'eq', 0);
            $coursecontext = context_course::instance($course->id);
            if (
                has_capability('mod/choice:addinstance', $coursecontext) &&
                    has_capability('moodle/course:manageactivities', $coursecontext)
            ) {
                $mform->addElement('hidden', 'createreviewchoice', 0);
                $mform->setType('createreviewchoice', PARAM_INT);
                $mform->addElement('button', 'createreviewchoicebutton', get_string('reviewcreatechoice', 'listgrades'), [
                    'class' => 'btn btn-secondary',
                ]);
                $mform->hideIf('createreviewchoicebutton', 'reviewenabled', 'notchecked');
                $mform->hideIf('createreviewchoicebutton', 'reviewusechoice', 'notchecked');
                $mform->hideIf('createreviewchoicebutton', 'reviewchoicecmid', 'neq', 0);
            }
            $answeredchoices = array_flip($DB->get_fieldset_sql(
                'SELECT DISTINCT a.choiceid FROM {choice_answers} a JOIN {choice} c ON c.id = a.choiceid WHERE c.course = ?',
                [$course->id]
            ));
            $editablechoices = array_filter($choices, static fn($choice) =>
                has_capability('moodle/course:manageactivities', $choice->context));
            $choiceconfig = [
                    'existing' => !empty($this->current->instance),
                    'originalname' => $this->current->name ?? '',
                    'renameablechoices' => array_values(array_map(
                        static fn($choice) => (int) $choice->id,
                        $editablechoices
                    )),
                    'reschedulechoices' => array_values(array_map(
                        static fn($choice) => (int) $choice->id,
                        array_filter($editablechoices, static fn($choice) => !isset($answeredchoices[$choice->instance]))
                    )),
                    'answeredchoices' => array_values(array_map(
                        static fn($choice) => (int) $choice->id,
                        array_filter($editablechoices, static fn($choice) => isset($answeredchoices[$choice->instance]))
                    )),
                    'hasanswers' => get_string('reviewchoicehasanswers', 'listgrades'),
                    'rescheduleheading' => get_string('reviewchoicerescheduleheading', 'listgrades'),
                    'rescheduleconfirm' => get_string('reviewchoicerescheduleconfirm', 'listgrades'),
                    'renameheading' => get_string('reviewchoicerenameheading', 'listgrades'),
                    'renameconfirm' => get_string('reviewchoicerenameconfirm', 'listgrades', '__CHOICE_NAME__'),
                    'yes' => get_string('yes'),
                    'no' => get_string('no'),
                    'choiceurl' => (new moodle_url('/mod/choice/view.php'))->out(false),
                    'titletemplate' => get_string('reviewchoicename', 'listgrades', '__LISTGRADES_NAME__'),
                    'confirm' => get_string('reviewchoiceconfirm', 'listgrades', '__CHOICE_NAME__'),
                    'duplicatenames' => array_values(array_map(
                        static fn($choice) => format_string(
                            $choice->name,
                            true,
                            ['context' => $choice->context, 'escape' => false]
                        ),
                        $choices
                    )),
                    'duplicatewarning' => get_string('reviewchoiceduplicate', 'listgrades'),
                    'unsaved' => get_string('reviewchoicesavefirst', 'listgrades'),
                    'heading' => get_string('reviewcreatechoice', 'listgrades'),
                    'create' => get_string('create'),
                    'cancel' => get_string('cancel'),
                    'ok' => get_string('ok'),
            ];
            $mform->addElement('html', html_writer::tag('div', '', [
                'id' => 'listgrades-review-choice-config',
                'data-config' => json_encode($choiceconfig, JSON_THROW_ON_ERROR),
                'hidden' => 'hidden',
            ]));
            $PAGE->requires->js_call_amd('mod_listgrades/create_review_choice', 'init');
        }

        $this->standard_coursemodule_elements();

        $this->add_action_buttons();

        $mform->addElement('hidden', 'revision');
        $mform->setType('revision', PARAM_INT);
        $mform->setDefault('revision', 1);
    }

    /**
     * Enforce defaults here.
     *
     * @param array $defaultvalues Form defaults
     * @return void
     **/
    public function data_preprocessing(&$defaultvalues) {
        global $DB;

        $choice = listgrades_get_review_choice((object) [
            'course' => $this->current->course,
            'reviewchoicecmid' => $defaultvalues['reviewchoicecmid'] ?? 0,
        ]);
        $defaultvalues['reviewusechoice'] = $choice ? 1 : 0;
        if (!$choice) {
            $defaultvalues['reviewchoicecmid'] = 0;
        }

        if ($this->current->instance) {
            $defaultvalues['reviewinstructionseditor'] = [
                'text' => $defaultvalues['reviewinstructions'] ?? '', 'format' => FORMAT_HTML,
            ];
            $draftitemid = file_get_submitted_draft_itemid('signature');
            $defaultvalues['signature']['format'] = $defaultvalues['footerformat'];

            $defaultvalues['signature']['text']   = file_prepare_draft_area(
                $draftitemid,
                $this->context->id,
                'mod_listgrades',
                'footer',
                0,
                listgrades_get_editor_options($this->context),
                $defaultvalues['footer']
            );
            $defaultvalues['signature']['itemid'] = $draftitemid;
        }
        if (!empty($defaultvalues['items'])) {
            $selecteditems = array_keys((array) unserialize_array($defaultvalues['items']));
            foreach ($selecteditems as $itemid) {
                $itemid = (int) $itemid;
                if ($itemid > 0) {
                    $defaultvalues['gradeitems'][$itemid] = 1;
                } else if ($itemid < 0) {
                    $defaultvalues['feedbackitems'][abs($itemid)] = 1;
                }
            }
        }
        // Populate both editors for a new activity, expanding the course placeholders
        // while leaving the globally configured templates untouched.
        if (!$this->current->instance) {
            $config = get_config('listgrades');
            $course = $DB->get_record('course', ['id' => $this->current->course], '*', MUST_EXIST);
            $defaultvalues['introeditor']['text'] = listgrades_expand_course_template(
                $config->defaultintro ?? '',
                $course
            );
            $defaultvalues['introeditor']['format'] = FORMAT_HTML;
            $defaultvalues['signature']['text'] = listgrades_expand_course_template(
                $config->defaultfooter ?? '',
                $course
            );
            $defaultvalues['signature']['format'] = FORMAT_HTML;
        }
    }

    /**
     * Convert the checkbox matrix to the existing ordered list of positive and negative ids.
     *
     * Positive ids select grades and negative ids select feedback. Keeping this representation
     * avoids a database or backup format change.
     *
     * @param stdClass $data submitted form data
     * @return void
     */
    public function data_postprocessing($data) {
        parent::data_postprocessing($data);

        $grades = (array) ($data->gradeitems ?? []);
        if (isset($data->reviewinstructionseditor)) {
            $editor = $data->reviewinstructionseditor;
            $data->reviewinstructions = (int) $editor['format'] === (int) FORMAT_HTML
                ? $editor['text']
                : format_text($editor['text'], $editor['format'], ['context' => $this->context, 'filter' => false]);
            unset($data->reviewinstructionseditor);
        }
        $feedback = (array) ($data->feedbackitems ?? []);
        $data->items = listgrades_build_item_selection($this->gradeitemids, $grades, $feedback);
        if (($config = get_config('listgrades', 'reviewprocess')) === '1' || $config === 1) {
            if (empty($data->reviewusechoice) || empty($data->reviewenabled)) {
                $data->reviewchoicecmid = 0;
            }
        }
        unset($data->gradeitems, $data->feedbackitems);
    }

    /**
     * Validate that at least one grade or feedback item is selected.
     *
     * @param array $data submitted form data
     * @param array $files submitted files
     * @return array validation errors
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);
        $grades = array_filter((array) ($data['gradeitems'] ?? []));
        $feedback = array_filter((array) ($data['feedbackitems'] ?? []));
        if (!$grades && !$feedback && $this->gradeitemids) {
            $errors['itemselection_' . reset($this->gradeitemids)] = get_string(
                'selectatleastonegradeitem',
                'listgrades'
            );
        }
        $config = get_config('listgrades');
        if (
            (($config->reviewprocess ?? '0') === '1' || ($config->reviewprocess ?? 0) === 1) &&
                !empty($data['reviewenabled']) && empty($data['reviewdate'])
        ) {
            $errors['reviewdate'] = get_string('reviewdaterequired', 'listgrades');
        }
        if (!empty($data['createreviewchoice']) && empty($this->current->instance)) {
            $errors['createreviewchoicebutton'] = get_string('reviewchoicesavefirst', 'listgrades');
        }
        if (!empty($data['reviewenabled']) && !empty($data['reviewusechoice']) && empty($data['createreviewchoice'])) {
            $choice = listgrades_get_review_choice((object) [
                'course' => $this->current->course,
                'reviewchoicecmid' => $data['reviewchoicecmid'] ?? 0,
            ]);
            if (!$choice) {
                $errors['reviewchoicecmid'] = get_string('reviewchoicerequired', 'listgrades');
            }
        }
        return $errors;
    }
}
