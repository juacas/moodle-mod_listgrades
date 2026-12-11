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
 * Restore structure definitions for the List grades activity.
 *
 * @package   mod_listgrades
 * @category  backup
 * @copyright 2010 onwards Eloy Lafuente (stronk7) {@link http://stronk7.com}
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Define all the restore steps that will be used by the restore_listgrades_activity_task
 */

/**
 * Structure step to restore one listgrades activity
 */
class restore_listgrades_activity_structure_step extends restore_activity_structure_step {
    /** @var int Original course module id of the linked choice. */
    private int $oldchoicecmid = 0;
    /**
     * Defines the paths restored for the activity.
     *
     * @return array
     */
    protected function define_structure() {

        $paths = [];
        $paths[] = new restore_path_element('listgrades', '/activity/listgrades');
        $paths[] = new restore_path_element('reviewaction', '/activity/listgrades/reviewactions/reviewaction');

        // Return the paths wrapped into standard activity structure.
        return $this->prepare_activity_structure($paths);
    }

    /**
     * Restores one List grades activity record.
     *
     * @param array|stdClass $data restored activity data
     */
    protected function process_listgrades($data) {
        global $DB, $CFG;
        // Load grade_tree class.
        require_once($CFG->dirroot . '/grade/lib.php');

        $data = (object)$data;
        $this->oldchoicecmid = (int) ($data->reviewchoicecmid ?? 0);
        $data->reviewchoicecmid = 0;
        $oldid = $data->id;
        $data->course = $this->get_courseid();

        // Check if the gradeitems exist in the course by checking the grade_item table.
        // If they don't exist clear the gradeitems field and show a warning.
        $gradeitems = [];
        $dataitems = (array) unserialize_array($data->items);
        $itemids = array_keys($dataitems);
        $gradetreeroot = new grade_tree($this->get_courseid());
        $candidateitems = $gradetreeroot->get_items();

        foreach ($dataitems as $id => $item) {
             // If the item begins with __FEEDBACK__ then it is a feedback item.
            if (strpos($item, '__FEEDBACK__') === 0) {
                // String comparison without the __FEEDBACK__ prefix.
                $itemname = substr($item, 12);
                $feedbackprefix = '__FEEDBACK__';
            } else {
                $itemname = $item;
                $feedbackprefix = '';
            }
            if ($itemname == '__COURSE__') {
                // Find the item with itemtype course.
                foreach ($candidateitems as $candidateitem) {
                    if ($candidateitem->itemtype == 'course') {
                        if ($feedbackprefix == '__FEEDBACK__') {
                            $candidateitemid = - $candidateitem->id;
                        } else {
                            $candidateitemid = $candidateitem->id;
                        }
                        $gradeitems[$candidateitemid] = $feedbackprefix . '__COURSE__';
                        break;
                    }
                }
            } else {
                    // Find the grade item with the same name as the one in the backup.
                foreach ($candidateitems as $candidateitem) {
                    if ($itemname == $candidateitem->itemname) {
                        if ($feedbackprefix == '__FEEDBACK__') {
                            $candidateitemid = - $candidateitem->id;
                        } else {
                            $candidateitemid = $candidateitem->id;
                        }
                        $gradeitems[$candidateitemid] = $feedbackprefix . $candidateitem->itemname;
                        break;
                    }
                }
            }
        }
        $data->items = serialize($gradeitems);

        // Insert the listgrades record.
        $newitemid = $DB->insert_record('listgrades', $data);
        // Immediately after inserting "activity" record, call this.
        $this->apply_activity_instance($newitemid);
    }

    /**
     * Restores a review process action when user data is included in the backup.
     *
     * @param array|stdClass $data Restored action data.
     * @return void
     */
    protected function process_reviewaction($data): void {
        global $DB;

        $data = (object) $data;
        $userid = $this->get_mappingid('user', $data->userid);
        $actorid = !empty($data->actoranonymous) ? guest_user()->id : $this->get_mappingid('user', $data->actorid);
        if (!$userid) {
            return;
        }
        // Keep the student's evidence even when its author cannot be restored.
        $actorid = $actorid ?: guest_user()->id;
        $newid = $DB->insert_record('listgrades_review', (object) [
            'listgradesid' => $this->get_new_parentid('listgrades'),
            'userid' => $userid,
            'actorid' => $actorid,
            'action' => $data->action,
            'comment' => $data->comment,
            'snapshot' => $data->snapshot,
            'timecreated' => $data->timecreated,
        ]);
        $this->set_mapping('reviewaction', $data->id, $newid);
    }

    /**
     * Restores activity files after the record is created.
     */
    protected function after_execute() {
        // Add listgrades related files, no need to match by itemname (just internally handled context).
        $this->add_related_files('mod_listgrades', 'intro', null);
        $this->add_related_files('mod_listgrades', 'footer', null);
    }

    /**
     * Remap the choice after all course activities have been restored.
     */
    protected function after_restore() {
        global $DB, $CFG;
        require_once($CFG->dirroot . '/mod/listgrades/locallib.php');
        if ($this->oldchoicecmid) {
            $newcmid = (int) $this->get_mappingid('course_module', $this->oldchoicecmid);
            if ($newcmid && get_coursemodule_from_id('choice', $newcmid, $this->get_courseid())) {
                $DB->set_field('listgrades', 'reviewchoicecmid', $newcmid, ['id' => $this->task->get_activityid()]);
            }
        }
        // Source module ids belong to the backup site and must never be treated as local ids.
        $records = $DB->get_records('listgrades_review', ['listgradesid' => $this->task->get_activityid()], 'id ASC');
        foreach ($records as $record) {
            if (!in_array($record->action, ['requested', 'cancelled'], true)) {
                continue;
            }
            $late = listgrades_review_action_is_late($record->comment);
            $comment = $late ? substr($record->comment, strlen('reviewlate:')) : ($record->comment ?? '');
            $source = listgrades_get_choice_review_source($record->comment);
            if ($source) {
                $mappedid = (int) $this->get_mappingid('course_module', $source['cmid']);
                $source['cmid'] = $mappedid && get_coursemodule_from_id('choice', $mappedid, $this->get_courseid())
                    ? $mappedid : 0;
                $comment = 'choice:' . json_encode($source, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
            } else if (preg_match('/^reviewdirect:(\d+)$/', $comment, $matches)) {
                $mappedid = (int) $this->get_mappingid('course_module', (int) $matches[1]);
                $comment = 'reviewdirect:' . $mappedid;
            } else {
                continue;
            }
            $DB->set_field('listgrades_review', 'comment', ($late ? 'reviewlate:' : '') . $comment, ['id' => $record->id]);
        }
    }
}
