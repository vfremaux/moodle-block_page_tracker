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
 * Form for editing Page tracker block instances.
 *
 * @package     block_page_tracker
 * @author      Valery Fremaux (valery.fremaux@gmail.com)
 * @copyright   2012 onwards Valery Fremaux (valery.fremaux@gmail.com)
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

use format_page\course_page;

/**
 * block standard edition form.
 */
class block_page_tracker_edit_form extends block_edit_form {
    /**
     * Block specific definition
     * @param object $mform
     */
    protected function specific_definition($mform) {
        global $COURSE;

        // Shared defaults (admin settings), @see block_page_tracker::get_default_config().
        $defaults = block_page_tracker::get_default_config();

        // Fields for editing HTML block title and contents.

        $mform->addElement('header', 'configheader', get_string('blocksettings', 'block'));

        $mform->addElement('text', 'config_title', get_string('configtitle', 'block_page_tracker'));
        $mform->setType('config_title', PARAM_MULTILANG);

        $linkoptions = [];
        $linkoptions[PAGE_TRACKER_NOLINKS] = get_string('no');
        $linkoptions[PAGE_TRACKER_LINKSVISITED] = get_string('yesonvisited', 'block_page_tracker');
        $linkoptions[PAGE_TRACKER_LINKS] = get_string('yes');
        $label = get_string('allowlinks', 'block_page_tracker');
        $mform->addElement('select', 'config_allowlinks', $label, $linkoptions);
        $mform->setDefault('config_allowlinks', $defaults->allowlinks);
        $mform->addHelpButton('config_allowlinks', 'allowlinks', 'block_page_tracker');

        $mform->addElement('advcheckbox', 'config_hidedisabledlinks', get_string('hidedisabledlinks', 'block_page_tracker'));
        $mform->setDefault('config_hidedisabledlinks', $defaults->hidedisabledlinks);
        $mform->setAdvanced('config_hidedisabledlinks');

        $pageoptions = [];
        $pageoptions['0'] = get_string('root', 'block_page_tracker');
        $pageoptions['-1'] = get_string('self', 'block_page_tracker');
        $pageoptions['-2'] = get_string('parent', 'block_page_tracker');
        $pageoptions['-3'] = get_string('selfupper', 'block_page_tracker');
        $pages = course_page::get_all_pages($COURSE->id, 'flat');
        foreach ($pages as $p) {
            $pageoptions[$p->id] = format_string($p->nametwo);
        }
        $mform->addElement('select', 'config_startpage', get_string('startpage', 'block_page_tracker'), $pageoptions);
        $mform->setDefault('config_startpage', $defaults->startpage);

        $leveloptions = [];
        $leveloptions['100'] = get_string('alllevels', 'block_page_tracker');
        for ($i = 1; $i <= 3; $i++) {
            $leveloptions[$i] = $i;
        }
        $mform->addElement('select', 'config_depth', get_string('depth', 'block_page_tracker'), $leveloptions);
        $mform->setDefault('config_depth', $defaults->depth);

        $mform->addElement('select', 'config_maskabove', get_string('maskabove', 'block_page_tracker'), $leveloptions);
        $mform->setDefault('config_maskabove', $defaults->maskabove);

        $mform->addElement('advcheckbox', 'config_usemenulabels', get_string('usemenulabels', 'block_page_tracker'), '');
        $mform->setDefault('config_usemenulabels', $defaults->usemenulabels);
        $mform->addHelpButton('config_usemenulabels', 'usemenulabels', 'block_page_tracker');
        $mform->setAdvanced('config_usemenulabels');

        $mform->addElement('advcheckbox', 'config_hideaccessbullets', get_string('hideaccessbullets', 'block_page_tracker'), '');
        $mform->setDefault('config_hideaccessbullets', $defaults->hideaccessbullets);
        $mform->setAdvanced('config_hideaccessbullets');

        $mform->addElement('advcheckbox', 'config_showanyway', get_string('showanyway', 'block_page_tracker'), '');
        $mform->setDefault('config_showanyway', $defaults->showanyway);
        $mform->addHelpButton('config_showanyway', 'showanyway', 'block_page_tracker');
        $mform->setAdvanced('config_showanyway');

        $mform->addElement('advcheckbox', 'config_initialexpanded', get_string('initiallyexpanded', 'block_page_tracker'), '');
        $mform->setDefault('config_initialexpanded', $defaults->initialexpanded);
        $mform->setAdvanced('config_initialexpanded');
    }

    /**
     * Moodle form set data
     * @param object $defaults
     */
    public function set_data($defaults) {

        if (!$this->block->user_can_edit() && !empty($this->block->config->title)) {
            // If a title has been set but the user cannot edit it format it nicely.
            $title = $this->block->config->title;
            $defaults->config_title = format_string($title, true, ['context' => $this->page->context]);
            // Remove the title from the config so that parent::set_data doesn't set it.
            unset($this->block->config->title);
        }

        parent::set_data($defaults);
        if (isset($title)) {
            // Reset the preserved title.
            $this->block->config->title = $title;
        }
    }
}
