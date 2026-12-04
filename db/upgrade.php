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
 * Page module upgrade code
 *
 * This file keeps track of upgrades to
 * the resource module
 *
 * Sometimes, changes between versions involve
 * alterations to database structures and other
 * major things that may break installations.
 *
 * The upgrade function in this file will attempt
 * to perform all the necessary actions to upgrade
 * your older installation to the current version.
 *
 * If there's something it cannot do itself, it
 * will tell you what you need to do.
 *
 * The commands in here will all be database-neutral,
 * using the methods of database_manager class
 *
 * Please do not forget to use upgrade_set_timeout()
 * before any action that may take longer time to finish.
 *
 * @package mod_listgrades
 * @copyright  2023 Juan Pablo de Castro <juanpablo.decastro@uva.es>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Upgrades the List grades database structure.
 *
 * @param int $oldversion previously installed plugin version
 * @return bool
 */
function xmldb_listgrades_upgrade($oldversion) {
    global $DB;

    $dbman = $DB->get_manager();

    // Automatically generated Moodle v3.9.0 release upgrade line.
    // Put any upgrade step following this.

    // Automatically generated Moodle v4.0.0 release upgrade line.
    // Put any upgrade step following this.

    // Automatically generated Moodle v4.1.0 release upgrade line.
    // Put any upgrade step following this.

    if ($oldversion < 2026111000) {
        $table = new xmldb_table('listgrades');
        $field = new xmldb_field(
            'displaymode',
            XMLDB_TYPE_CHAR,
            '20',
            null,
            XMLDB_NOTNULL,
            null,
            'individualstats',
            'items'
        );

        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        upgrade_mod_savepoint(true, 2026111000, 'listgrades');
    }

    if ($oldversion < 2026111001) {
        $table = new xmldb_table('listgrades');
        $field = new xmldb_field(
            'showstatistics',
            XMLDB_TYPE_INTEGER,
            '1',
            null,
            XMLDB_NOTNULL,
            null,
            '1',
            'displaymode'
        );

        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Preserve the behaviour of activities created with the former combined mode.
        $DB->set_field('listgrades', 'displaymode', 'individual', ['displaymode' => 'individualstats']);

        upgrade_mod_savepoint(true, 2026111001, 'listgrades');
    }

    if ($oldversion < 2026111201) {
        // Convert legacy template placeholders, including the form encoded by
        // HTML editors, to the simplified {identifier} syntax.
        foreach (['defaultintro', 'defaultfooter'] as $configname) {
            $template = get_config('listgrades', $configname);
            if ($template === false) {
                continue;
            }
            $converted = preg_replace_callback(
                '/\{\$a-(?:>|&gt;|&amp;gt;)([A-Za-z][A-Za-z0-9_]*)\}/',
                static fn(array $matches): string => '{' . $matches[1] . '}',
                $template
            );
            $converted = strtr($converted, [
                '{urllogo}' => '{logourl}',
                '{urlcompactlogo}' => '{logocompacturl}',
                '{CourseIDnumber}' => '{courseidnumber}',
                '{urlCourse}' => '{courseurl}',
                '{image}' => '{courseimage}',
                '{Coursesummary}' => '{coursesummary}',
            ]);
            if ($converted !== $template) {
                set_config($configname, $converted, 'listgrades');
            }
        }

        upgrade_mod_savepoint(true, 2026111201, 'listgrades');
    }

    if ($oldversion < 2026112600) {
        $table = new xmldb_table('listgrades');
        $reviewenabled = new xmldb_field('reviewenabled', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0', 'closedate');
        if (!$dbman->field_exists($table, $reviewenabled)) {
            $dbman->add_field($table, $reviewenabled);
        }
        $reviewdate = new xmldb_field('reviewdate', XMLDB_TYPE_INTEGER, '10', null, null, null, '0', 'reviewenabled');
        if (!$dbman->field_exists($table, $reviewdate)) {
            $dbman->add_field($table, $reviewdate);
        }

        $reviewtable = new xmldb_table('listgrades_review');
        $reviewtable->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE);
        $reviewtable->add_field('listgradesid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL);
        $reviewtable->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL);
        $reviewtable->add_field('action', XMLDB_TYPE_CHAR, '20', null, XMLDB_NOTNULL);
        $reviewtable->add_field('comment', XMLDB_TYPE_TEXT);
        $reviewtable->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $reviewtable->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $reviewtable->add_key('listgradesid', XMLDB_KEY_FOREIGN, ['listgradesid'], 'listgrades', ['id']);
        $reviewtable->add_key('userid', XMLDB_KEY_FOREIGN, ['userid'], 'user', ['id']);
        $reviewtable->add_index('activityuser', XMLDB_INDEX_NOTUNIQUE, ['listgradesid', 'userid']);
        if (!$dbman->table_exists($reviewtable)) {
            $dbman->create_table($reviewtable);
        }

        upgrade_mod_savepoint(true, 2026112600, 'listgrades');
    }

    if ($oldversion < 2026112601) {
        $table = new xmldb_table('listgrades_review');
        $actorid = new xmldb_field('actorid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0', 'userid');
        if (!$dbman->field_exists($table, $actorid)) {
            $dbman->add_field($table, $actorid);
            $DB->execute('UPDATE {listgrades_review} SET actorid = userid WHERE actorid = 0');
        }
        $snapshot = new xmldb_field('snapshot', XMLDB_TYPE_TEXT, null, null, null, null, null, 'comment');
        if (!$dbman->field_exists($table, $snapshot)) {
            $dbman->add_field($table, $snapshot);
        }
        $actoridkey = new xmldb_key('actorid', XMLDB_KEY_FOREIGN, ['actorid'], 'user', ['id']);
        if (!$dbman->find_key_name($table, $actoridkey)) {
            $dbman->add_key($table, $actoridkey);
        }

        upgrade_mod_savepoint(true, 2026112601, 'listgrades');
    }

    if ($oldversion < 2026112800) {
        $table = new xmldb_table('listgrades');
        $field = new xmldb_field('reviewchoicecmid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0', 'reviewdate');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        upgrade_mod_savepoint(true, 2026112800, 'listgrades');
    }

    if ($oldversion < 2026120400) {
        $table = new xmldb_table('listgrades');
        $field = new xmldb_field('reviewinstructions', XMLDB_TYPE_TEXT, null, null, null, null, null, 'reviewenabled');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        upgrade_mod_savepoint(true, 2026120400, 'listgrades');
    }

    return true;
}
