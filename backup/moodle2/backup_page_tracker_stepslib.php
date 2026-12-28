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
 * Backup steps
 *
 * @package     block_page_tracker
 * @author      Valery Fremaux (valery.fremaux@gmail.com)
 * @copyright   2016 onwards Valery Fremaux (valery.fremaux@gmail.com)
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

/**
 * Define the complete page_tracker backup steps structure.
 */
class backup_page_tracker_block_structure_step extends backup_block_structure_step {
    /**
     * XML structure definition
     */
    protected function define_structure() {
        global $DB;

        // Define each element separated.

        $tracks = new backup_nested_element('tracks');
        $track = new backup_nested_element(
            'track',
            ['id'],
            [
                'courseid',
                'pageid',
                'userid',
                'firsttimeviewed',
                'lasttimeviewed',
                'views',
            ]
        );

        // Build the tree.

        $tracks->add_child($track);

        // Define sources.

        /*
         * The tracks are course level data : they are exported only once, by the first page_tracker instance
         * of the course (otherwise each instance would export the whole table, and the restore
         * would collide on the unique index), and only when user data are included in the backup.
         */
        try {
            $userinfo = (bool) $this->get_setting_value('users');
        } catch (Exception $e) {
            $userinfo = false;
        }

        $exports = false;
        if ($userinfo) {
            $coursecontext = context_course::instance($this->get_courseid());
            $sql = "
                SELECT
                    MIN(id)
                FROM
                    {block_instances}
                WHERE
                    blockname = 'page_tracker' AND
                    parentcontextid = ?
            ";
            $firstinstance = $DB->get_field_sql($sql, [$coursecontext->id]);
            $exports = ($firstinstance == $this->task->get_blockid());
        }

        if ($exports) {
            $track->set_source_sql('SELECT * FROM {block_page_tracker} WHERE courseid = ?', [backup::VAR_COURSEID]);
            // ID Annotations.
            $track->annotate_ids('user', 'userid');
        } else {
            $track->set_source_sql('SELECT * FROM {block_page_tracker} WHERE 1 = 0', []);
        }

        // Return the root element (page_tracker), wrapped into standard block structure.
        return $this->prepare_block_structure($tracks);
    }
}
