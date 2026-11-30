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
 * A general Ajax receiver
 * TODO : convert into WS.
 *
 * @package     block_page_tracker
 * @copyright   2008 onwards Valery Fremaux <http://docs.activeprolearn.com/en>
 * @author      Valery Fremaux <valery.fremaux@gmail.com>
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define('AJAX_SCRIPT', true);

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

require('../../../config.php');

$id = required_param('id', PARAM_INT); // Current course id.
$itemid = required_param('itemid', PARAM_INT); // The page id.
$blockid = required_param('blockid', PARAM_INT);
$action = required_param('what', PARAM_ALPHA);

// This script changes the state of the user session : it must be protected against cross site requests.
require_sesskey();

$course = $DB->get_record('course', ['id' => $id], '*', MUST_EXIST);

require_login($course);

if (!in_array($action, ['collapse', 'expand'])) {
    throw new moodle_exception('invalidaction', 'error');
}

// The block instance must be a page_tracker block located in this course.
$blockinstance = $DB->get_record('block_instances', ['id' => $blockid, 'blockname' => 'page_tracker'], '*', MUST_EXIST);
$blockparent = context::instance_by_id($blockinstance->parentcontextid, IGNORE_MISSING);
$coursecontext = context_course::instance($course->id);
if (
    !$blockparent ||
    ($blockparent->id != $coursecontext->id &&
    (!($blockcoursecontext = $blockparent->get_course_context(false))
    || $blockcoursecontext->id != $coursecontext->id))
) {
    throw new moodle_exception('invalidcourse', 'error');
}

// The page must belong to the course. Avoids inflating the session with arbitrary ids.
if (!$DB->record_exists('format_page', ['id' => $itemid, 'courseid' => $course->id])) {
    throw new moodle_exception('invalidcoursemodule', 'error');
}

if (!isset($SESSION->pagetracker)) {
    $SESSION->pagetracker = new StdClass();
}

$trackid = $blockid.'_'.$itemid;

if ($action == 'collapse') {
    $SESSION->pagetracker->$trackid = 0;
    echo "collapse recorded";
} else {
    $SESSION->pagetracker->$trackid = 1;
    echo "expand recorded";
}
