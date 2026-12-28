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
 * Block events
 *
 * @package    block_page_tracker
 * @author     Valery Fremaux (valery.fremaux@gmail.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL
 * @copyright  2014 valery fremaux (valery.fremaux@gmail.com)
 */

defined('MOODLE_INTERNAL') || die();

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

$observers = [
    [
        'eventname'   => '\\core\\event\\course_deleted',
        'callback'    => 'block_page_tracker\\event_observer::on_course_deleted',
        'internal'    => true,
        'priority'    => 9999,
    ],
    [
        'eventname'   => '\\core\\event\\course_reset_started',
        'callback'    => 'block_page_tracker\\event_observer::on_course_reset_started',
        'internal'    => true,
        'priority'    => 9999,
    ],
    [
        'eventname'   => '\\format_page\\event\\course_page_viewed',
        'callback'    => 'block_page_tracker\\event_observer::on_course_page_viewed',
        'internal'    => true,
        'priority'    => 9999,
    ],
];
