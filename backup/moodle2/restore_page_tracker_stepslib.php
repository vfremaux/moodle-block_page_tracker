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
 * Restore steps definition
 *
 * @package    block_page_tracker
 * @author     Valery Fremaux (valery.fremaux@gmail.com)
 * @copyright  2016 onwards Valery Fremaux (valery.fremaux@gmail.com)
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

// phpcs:disable moodle.Commenting.ValidTags.Invalid

/**
 * Define the complete page_tracker tracks structure for restore
 * @SuppressWarnings(PHPMD.LongClassName) the name is imposed by the restore API.
 */
class restore_page_tracker_block_structure_step extends restore_structure_step {
    /**
     * Defines XML Structure to read
     */
    protected function define_structure() {

        $paths = [];

        // TODO : Check how to use userinfo.
        $paths[] = new restore_path_element('block', '/block', true);
        $paths[] = new restore_path_element('track', '/block/tracks/track');

        return $paths;
    }

    /**
     * Process main block record
     * @param object $data
     * @SuppressWarnings(PHPMD.UnusedFormalParameter) signature imposed by restore_structure_step.
     */
    public function process_block($data) {
        // Nothing to do yet here.
        assert(true);
    }

    /**
     * Process track record
     * @param object $data
     */
    public function process_track($data) {
        global $DB;

        $data  = (object) $data;

        $pageid = $this->get_mappingid('format_page', $data->pageid);
        $userid = $this->get_mappingid('user', $data->userid);
        if (empty($pageid) || empty($userid)) {
            // The page or the user has not been restored. A track pointing nowhere is worthless.
            return;
        }

        $data->courseid = $this->task->get_courseid();
        $data->pageid = $pageid;
        $data->userid = $userid;

        $params = ['courseid' => $data->courseid, 'pageid' => $data->pageid, 'userid' => $data->userid];
        if ($DB->record_exists('block_page_tracker', $params)) {
            // Already there (unique index).
            return;
        }

        unset($data->id);
        $DB->insert_record('block_page_tracker', $data);
    }
}
