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
 * Backup structure definitions for the List grades activity.
 *
 * @package   mod_listgrades
 * @category  backup
 * @copyright 2010 onwards Eloy Lafuente (stronk7) {@link http://stronk7.com}
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Define all the backup steps that will be used by the backup_listgrades_activity_task.
 */

/**
 * Define the complete listgrades structure for backup, with file and id annotations.
 */
class backup_listgrades_activity_structure_step extends backup_activity_structure_step {
    /**
     * Defines the activity backup structure.
     *
     * @return backup_nested_element
     */
    protected function define_structure() {

        // To know if we are including userinfo.
        $userinfo = $this->get_setting_value('userinfo');

        // Define each element separated.
        $listgrades = new backup_nested_element(
            'listgrades',
            ['id'],
            ['name', 'intro', 'introformat', 'footer', 'footerformat',
            'items',
            'displaymode',
            'showstatistics',
            'opendate',
            'closedate',
            'reviewenabled',
            'reviewinstructions',
            'reviewdate',
            'reviewchoicecmid',
            'timemodified']
        );

        if ($userinfo) {
            $reviewactions = new backup_nested_element('reviewactions');
            $reviewaction = new backup_nested_element('reviewaction', ['id'], [
                'userid', 'actorid', 'actoranonymous', 'action', 'comment', 'snapshot', 'timecreated',
            ]);
            $listgrades->add_child($reviewactions);
            $reviewactions->add_child($reviewaction);
            $reviewaction->set_source_sql(
                'SELECT r.*, CASE WHEN r.actorid = :anonymousid THEN 1 ELSE 0 END AS actoranonymous
                   FROM {listgrades_review} r WHERE r.listgradesid = :listgradesid ORDER BY r.id ASC',
                ['anonymousid' => ['sqlparam' => guest_user()->id], 'listgradesid' => backup::VAR_PARENTID]
            );
            $reviewaction->annotate_ids('user', 'userid');
            $reviewaction->annotate_ids('user', 'actorid');
        }

        // Build the tree.
        // (love this).

        // Define sources.
        $listgrades->set_source_table('listgrades', ['id' => backup::VAR_ACTIVITYID]);
        // Get grade items and include names in backup.

        // Define id annotations.
        // (none).
        // Define file annotations.
        $listgrades->annotate_files('mod_listgrades', 'intro', null); // This file areas haven't itemid.
        $listgrades->annotate_files('mod_listgrades', 'footer', null); // This file areas haven't itemid.

        // Return the root element (listgrades), wrapped into standard activity structure.
        return $this->prepare_activity_structure($listgrades);
    }
}
