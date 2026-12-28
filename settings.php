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
 * Block global settings
 *
 * @package     block_page_tracker
 * @author      Valery Fremaux <valery.femaux@gmail.com>
 * @copyright   2012 Valery Fremaux (https://www.Activeprolearn.com)
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

$linkoptions = [];
$linkoptions['0'] = get_string('no');
$linkoptions['1'] = get_string('yesonvisited', 'block_page_tracker');
$linkoptions['2'] = get_string('yes');

$key = 'block_page_tracker/defaultallowlinks';
$label = get_string('configdefaultallowlinks', 'block_page_tracker');
$desc = get_string('configdefaultallowlinks_desc', 'block_page_tracker');
$settings->add(new admin_setting_configselect($key, $label, $desc, 2, $linkoptions));

$key = 'block_page_tracker/defaulthidedisabledlinks';
$label = get_string('configdefaulthidedisabledlinks', 'block_page_tracker');
$desc = get_string('configdefaulthidedisabledlinks_desc', 'block_page_tracker');
$settings->add(new admin_setting_configcheckbox($key, $label, $desc, true));

$leveloptions = [];
$leveloptions['100'] = get_string('alllevels', 'block_page_tracker');
for ($i = 1; $i <= 3; $i++) {
    $leveloptions[$i] = $i;
}
$key = 'block_page_tracker/defaultdepth';
$label = get_string('configdefaultdepth', 'block_page_tracker');
$desc = get_string('configdefaultdepth_desc', 'block_page_tracker');
$settings->add(new admin_setting_configselect($key, $label, $desc, 100, $leveloptions));

$pageoptions = [];
$pageoptions['0'] = get_string('root', 'block_page_tracker');
$pageoptions['-1'] = get_string('self', 'block_page_tracker');
$pageoptions['-2'] = get_string('parent', 'block_page_tracker');
$pageoptions['-3'] = get_string('selfupper', 'block_page_tracker');

$key = 'block_page_tracker/defaultstartpage';
$label = get_string('configdefaultstartpage', 'block_page_tracker');
$desc = get_string('configdefaultstartpage_desc', 'block_page_tracker');
$settings->add(new admin_setting_configselect($key, $label, $desc, 0, $pageoptions));

$maskoptions = [];
$maskoptions['0'] = get_string('donotmask', 'block_page_tracker');
$maskoptions['1'] = 1;
$maskoptions['2'] = 2;
$maskoptions['3'] = 3;

$key = 'block_page_tracker/defaultmaskabove';
$label = get_string('configdefaultmaskabove', 'block_page_tracker');
$desc = get_string('configdefaultmaskabove_desc', 'block_page_tracker');
$settings->add(new admin_setting_configselect($key, $label, $desc, 0, $maskoptions));

$key = 'block_page_tracker/defaultusemenulabels';
$label = get_string('configdefaultusemenulabels', 'block_page_tracker');
$desc = get_string('configdefaultusemenulabels_desc', 'block_page_tracker');
$settings->add(new admin_setting_configcheckbox($key, $label, $desc, true));

$key = 'block_page_tracker/defaulthideaccessbullets';
$label = get_string('configdefaulthideaccessbullets', 'block_page_tracker');
$desc = get_string('configdefaulthideaccessbullets_desc', 'block_page_tracker');
$settings->add(new admin_setting_configcheckbox($key, $label, $desc, false));
