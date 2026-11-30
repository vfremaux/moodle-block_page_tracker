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
 * Form for editing page_tracker block instances.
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
// phpcs:disable moodle.Commenting.ValidTags.Invalid

require_once($CFG->dirroot.'/blocks/page_tracker/locallib.php');
require_once($CFG->dirroot.'/course/format/page/lib.php');

use format_page\course_page;

/**
 * Main block class.
 * Generates a menu list of child pages ("stations") for a paged format course
 * @SuppressWarnings(PHPMD.ExcessiveClassComplexity)
 */
class block_page_tracker extends block_base {
    /** @var Errors should be always traced when trace is on. */
    const TRACE_ERRORS = 1;

    /** @var Notices are important notices in normal execution. */
    const TRACE_NOTICE = 3;

    /** @var Debug are debug time notices that should be burried in debug_fine level when debug is ok. */
    const TRACE_DEBUG = 5;

    /** @var Data level is when requiring to see data structures content. */
    const TRACE_DATE = 8;

    /** @var Debug fine are control points we want to keep when code is refactored and debug needs to be reactivated. */
    const TRACE_DEBUG_FINE = 8;

    /** @var int Maximal admitted depth of the pages tree. Protects against circular parent references. */
    const MAX_TREE_DEPTH = 200;

    /** @var array trace of visited pages. */
    protected $tracks = [];

    /** @var string A message to display in the block footer (configuration or data problem). */
    protected $footer = '';

    /** @var array tick images. */
    public static $ticks;

    /**
     * @var int The relative curent tree depth. Loaded with the block instance initial config value,
     * will be decremented by one for each child level until reaches 0.
     */
    protected $reldepth;

    /**
     * @var the current loaded page in screen.
     */
    protected $current;

    /**
     * Block standard init.
     */
    public function init() {
        $this->title = '';
        self::ensure_ticks();
    }

    /**
     * Makes sure the tick images are known. The image urls need a theme initialisation, and are not
     * available in AJAX scripts, so the load is retried until it succeeds.
     */
    public static function ensure_ticks() {
        global $OUTPUT;

        if (is_null(self::$ticks)) {
            self::$ticks = new StdClass();
        }

        if (isset(self::$ticks->image) || (defined('AJAX_SCRIPT') && AJAX_SCRIPT) || empty($OUTPUT)) {
            return;
        }

        try {
            self::$ticks->image = $OUTPUT->image_url('bullet_visited', 'block_page_tracker');
            self::$ticks->imagepartial = $OUTPUT->image_url('bullet_half-visited', 'block_page_tracker');
            self::$ticks->imageempty = $OUTPUT->image_url('bullet', 'block_page_tracker');
        } catch (Throwable $t) {
            // Theme not ready yet. Will retry later.
            unset(self::$ticks->image);
        }
    }

    /**
     * Standard specialization.
     */
    public function specialization() {
        if (!empty($this->config)) {
            if (!empty($this->config->title)) {
                $this->title = format_string($this->config->title);
            }

            if (!isset($this->config->allowlinks)) {
                $this->config->allowlinks = PAGE_TRACKER_LINKS;
            }

            if (!isset($this->config->depth)) {
                $this->config->depth = 100;
            }

            $this->reldepth = $this->config->depth;
        }
    }

    /**
     * Does the block have global config ?
     */
    public function has_config() {
        return true;
    }

    /**
     * Does the block have instance config ?
     */
    public function instance_allow_config() {
        return true;
    }

    /**
     * Does the block allow multiples instances in course ?
     */
    public function instance_allow_multiple() {
        return true;
    }

    /**
     * Wich format and page layouts allowed ?
     */
    public function applicable_formats() {
        return ['all' => false, 'course' => true, 'mod-*' => true];
    }

    /**
     * Main block content
     */
    public function get_content() {
        global $COURSE, $OUTPUT;

        if (empty($this->config)) {
            $this->initialize_config();
        }

        if ($this->content !== null) {
            return $this->content;
        }

        $this->content = new stdClass();
        $this->content->text = '';
        $this->content->footer = '';

        if ($COURSE->format != 'page') {
            return $this->content;
        }

        // A faulty page tree must never break the whole course page.
        try {
            $template = $this->get_summary();
            $template->level = 0;
            $template->blockid = $this->instance->id;
            $template->courseid = $COURSE->id;
            $template->showmarks = empty($this->config->hideaccessbullets);

            $this->content->text = $OUTPUT->render_from_template('block_page_tracker/pagelist', $template);
            $this->content->footer = $this->footer;
        } catch (Throwable $t) {
            debugging('block_page_tracker : '.$t->getMessage().' in '.$t->getFile().':'.$t->getLine(), DEBUG_DEVELOPER);
            $this->content->text = '';
            $this->content->footer = '';
        }

        return $this->content;
    }

    /**
     * Default instance configuration, built from the block admin settings.
     * This is the single source of defaults, shared by the instance initialisation and the
     * instance edit form, so that a new block displays exactly as it will after a first
     * (unchanged) save of its settings.
     * @return object
     */
    public static function get_default_config() {
        $config = get_config('block_page_tracker');

        $defaults = new StdClass();
        $defaults->title = '';
        $defaults->allowlinks = $config->defaultallowlinks ?? PAGE_TRACKER_LINKS;
        $defaults->hidedisabledlinks = $config->defaulthidedisabledlinks ?? 1;
        $defaults->startpage = $config->defaultstartpage ?? 0;
        $defaults->depth = $config->defaultdepth ?? 100;
        $defaults->maskabove = $config->defaultmaskabove ?? 0;
        $defaults->usemenulabels = $config->defaultusemenulabels ?? 1;
        $defaults->hideaccessbullets = $config->defaulthideaccessbullets ?? 0;
        $defaults->showanyway = 0;
        $defaults->initialexpanded = 0;

        return $defaults;
    }

    /**
     * Configure the instance with defaults as soon as it is created, so the first display
     * does not depend on a lazy initialisation.
     * @return bool
     */
    public function instance_create() {
        if (empty($this->config)) {
            $this->initialize_config();
        }
        return true;
    }

    /**
     * Makes a default config
     */
    protected function initialize_config() {
        $this->config = self::get_default_config();

        if (!empty($this->instance->id)) {
            $this->instance_config_save($this->config);
        }

        /*
         * specialization() has already run with an empty config : apply the new config now
         * (title, depth...), or the tree would be rendered with no depth on first display.
         */
        $this->specialization();
    }

    /**
     * Tells if the parent chain of a page loops on itself (or is abnormally deep).
     * @param object $page a course_page
     * @return bool
     */
    protected static function has_parent_cycle($page) {
        $visited = [(int)$page->id => true];
        $tmp = $page;
        while ($tmp = $tmp->get_parent()) {
            if (isset($visited[(int)$tmp->id])) {
                return true;
            }
            $visited[(int)$tmp->id] = true;
            if (count($visited) > self::MAX_TREE_DEPTH) {
                return true;
            }
        }
        return false;
    }

    /**
     * Generates the bloc's full page summary as a template. Initiates first hierarchy level.
     * @return stdClass
     * @SuppressWarnings(PHPMD.CyclomaticComplexity)
     * @SuppressWarnings(PHPMD.NPathComplexity)
     * @SuppressWarnings(PHPMD.ExcessiveMethodLength)
     */
    public function get_summary() {
        global $COURSE;

        $template = new StdClass();
        $this->footer = '';

        $this->context = context_block::instance($this->instance->id);

        $courseid = $COURSE->id;

        if (!isset($this->config)) {
            $this->initialize_config();
        }

        if (!isset($this->config->startpage)) {
            $this->config->startpage = 0;
        }

        if (is_null($this->reldepth)) {
            // Never render with an undefined depth : no sub levels would be displayed.
            $this->reldepth = $this->config->depth ?? 100;
        }

        self::ensure_ticks();

        $this->current = course_page::get_current_page($courseid);
        if (empty($this->current)) {
            // No page can be displayed in this course.
            return $template;
        }

        $startmode = (int)$this->config->startpage;
        $reldepth = 0;
        $startpage = null;
        $parent = null;
        $pages = null;

        if ($startmode > 0) {
            // An explicit page has been designated as tree root.
            $startpage = course_page::get($startmode, $COURSE->id);
            if (empty($startpage) || ($startpage->courseid != $COURSE->id)) {
                $this->footer = get_string('errormissingpage', 'block_page_tracker');
                return $template;
            }
            if (self::has_parent_cycle($startpage)) {
                $this->footer = get_string('errorcorruptedtree', 'block_page_tracker');
                return $template;
            }
            $pages = $startpage->get_children();
        } else if ($startmode == -1) {
            // Current page has been designated as tree root.
            $startpage = $this->current;
            if (self::has_parent_cycle($startpage)) {
                $this->footer = get_string('errorcorruptedtree', 'block_page_tracker');
                return $template;
            }
            $pages = $startpage->get_children();
        } else if ($startmode == -2) {
            // Parent page has been designated as tree root.
            $startpage = $this->current;
            if (self::has_parent_cycle($startpage)) {
                $this->footer = get_string('errorcorruptedtree', 'block_page_tracker');
                return $template;
            }
            $parent = $startpage->get_parent();
            if (!empty($parent)) {
                $pages = $parent->get_children();
                $startpage = $parent;
            } else {
                $pages = course_page::get_all_pages($courseid, 'nested');
            }
        } else if ($startmode == -3) {
            // Top branch page has been designated as tree root.
            // Get all upper nav.
            if (self::has_parent_cycle($this->current)) {
                $this->footer = get_string('errorcorruptedtree', 'block_page_tracker');
                return $template;
            }
            $reldepth = $this->current->get_page_depth();
            $pages = course_page::get_all_pages($courseid, 'nested', true, 0, $reldepth);
            $flat = course_page::get_all_pages($courseid, 'flat'); // No cost.

            // Find current's parent and plug current into tree. The flat list may only hold root pages.
            if (!empty($this->current->parent) && is_array($flat) && isset($flat[$this->current->parent])) {
                $flat[$this->current->parent]->childs = [$this->current->id => $this->current];
            }
        } else {
            // Take all pages from absolute root.
            $pages = course_page::get_all_pages($courseid, 'nested', false, 0, $this->config->depth);
        }

        if (!empty($startpage)) {
            // Add upper pages in front of the list. Page ids must be kept as keys.
            $tmp = $startpage;
            $prefix = [];
            if (!empty($parent)) {
                // Remove childs to only have this page.
                $tmp->childs = null;
                $prefix[$tmp->id] = $tmp;
            }
            $visited = [(int)$tmp->id => true];
            $depth = 1; // Count of visited pages.
            while (($tmp = $tmp->get_parent()) && ($depth <= self::MAX_TREE_DEPTH)) {
                if (isset($visited[(int)$tmp->id])) {
                    break;
                }
                $visited[(int)$tmp->id] = true;
                $depth++;
                $tmp->childs = null;
                if (!empty($pages)) {
                    $prefix[$tmp->id] = $tmp;
                }
            }
            if (!empty($prefix)) {
                $pages = array_reverse($prefix, true) + (is_array($pages) ? $pages : []);
            }
        }

        if (empty($pages)) {
            // Return empty template.
            return $template;
        }

        // TODO : if in my learning paths check completion for tick display.

        $this->get_tracks();

        // Pre scans page for completion compilation.
        foreach ($pages as $page) {
            if (in_array($page->id, $this->tracks) || ($page->id == $this->current->id)) {
                $page->accessed = 1;
            } else {
                $page->accessed = 0;
            }

            if ($page->has_children()) {
                $page->complete = ($page->accessed && $this->check_childs_access($page));
            } else {
                $page->complete = $page->accessed;
            }
        }

        // Make a top fake page to add firstlevel children.
        $toppage = new course_page(null);
        $toppage->childs = $pages;

        $template = $this->get_sub_stations($toppage);
        $template->initialtoggleclass = ''; // Top level must be never collapsed.

        return $template;
    }

    /**
     * Recursive printing of children pages.
     * @param object $page the parent station
     * @param array $visited ids of the pages already met on the current branch (circular reference guard).
     * @return stdClass
     * @SuppressWarnings(PHPMD.CyclomaticComplexity)
     * @SuppressWarnings(PHPMD.NPathComplexity)
     */
    public function get_sub_stations($page, array $visited = []) {
        global $COURSE;

        $debug = optional_param('debug', false, PARAM_BOOL) && debugging('', DEBUG_DEVELOPER);
        if ($debug) {
            self::debug_trace("Sub stations for page $page->id ", self::TRACE_DEBUG);
        }

        $visited[(int)$page->id] = true;

        if (class_exists('format_page', false)) {
            \format_page::memory_guard('block_page_tracker::get_sub_stations page '.$page->id);
        }

        $coursecontext = context_course::instance($COURSE->id);

        $template = $this->export_page_template($page);
        $template->hassubs = false;
        /*
         * ALWAYS define the pages list. Mustache resolves a missing key by looking UP the context stack : a node
         * with hassubs but no "pages" key would render the pages list of its parent instead, which contains the
         * node itself, and the recursive partial would never end (memory exhausted in Mustache\Context).
         */
        $template->pages = [];
        $children = $page->get_children();
        if (!empty($children)) {
            foreach ($children as $child) {
                if (isset($visited[(int)$child->id])) {
                    // Circular reference. Never go down twice into the same page of a branch.
                    if ($debug) {
                        self::debug_trace(" => Child $child->id skipped : circular reference", self::TRACE_ERRORS);
                    }
                    continue;
                }

                if ($debug) {
                    self::debug_trace(" => Child $child->id ", self::TRACE_DEBUG_FINE);
                }

                $displaymenu = $child->displaymenu;
                if (empty($displaymenu)) {
                    continue;
                }

                if (empty($this->config->showanyway)) {
                    if (!$child->is_visible(false) || !$child->is_available()) {
                        if (!has_capability('format/page:editpages', $coursecontext)) {
                            self::debug_trace("Hide page as not visible and no override editing cap", self::TRACE_DEBUG_FINE);
                            continue;
                        }
                    }
                }

                $template->hassubs = ($this->reldepth > 0); // At least first visible child must trigger.
                $childtpl = $this->export_page_template($child);

                if ($child->is_visible() && $child->is_available()) {
                    if ($this->reldepth > 0) {
                        $this->reldepth--;
                        try {
                            $template->pages[] = $this->get_sub_stations($child, $visited);
                        } finally {
                            $this->reldepth++;
                        }
                    }
                    $template->hassubs = ($this->reldepth > 0); // At least first visible child must trigger.
                } else {
                    $childtpl->hassubs = false;
                    $childtpl->pages = [];
                    if (!empty($this->config->showanyway) && $child->is_visible()) {
                        // A published page that is not available (locked) is shown, without link, as documented.
                        $childtpl->islink = false;
                        $template->pages[] = $childtpl;
                    }
                }
            }
        }

        // The toggle and the sub list only exist when there is something to list.
        $template->hassubs = !empty($template->pages);

        return $template;
    }

    /**
     * Exports all template data for one page to print in list.
     * @param object $page
     * @return stdClass
     * @SuppressWarnings(PHPMD.CyclomaticComplexity)
     * @SuppressWarnings(PHPMD.NPathComplexity)
     */
    protected function export_page_template($page) {
        global $OUTPUT, $SESSION;

        $pagetpl = new Stdclass();
        $pagetpl->id = $page->id;

        $realvisible = $page->is_visible_page();
        $pagetpl->iscurrentclass = ($realvisible) ? '' : 'is-hidden-page ';
        $pagetpl->iscurrentclass .= ($this->current->id == $page->id) ? 'is-current-page ' : '';

        $pagetpl->parent = $page->get_parent(true);
        $pagetpl->initialexpanded = ($this->config->initialexpanded ?? 1) ? 'true' : 'false';
        $pagetpl->initialtoggleclass = ($this->config->initialexpanded ?? 1) ? '' : 'collapsed ';
        $initialicon = ($this->config->initialexpanded ?? 1) ? 'minus' : 'plus';
        $pagetpl->initialicon = $OUTPUT->pix_icon('t/switch_'.$initialicon, '', 'moodle');

        // Override by session if set.
        $trackid = $this->instance->id.'_'.$page->id;
        if (isset($SESSION->pagetracker->$trackid)) {
            if ($SESSION->pagetracker->$trackid) {
                // Force expanded.
                $pagetpl->initialexpanded = 'true';
                $pagetpl->initialtoggleclass = '';
                $pagetpl->initialicon = $OUTPUT->pix_icon('t/switch_minus', '', 'moodle');
            } else {
                // Force collapsed.
                $pagetpl->initialexpanded = 'false';
                $pagetpl->initialtoggleclass = 'collapsed';
                $pagetpl->initialicon = $OUTPUT->pix_icon('t/switch_plus', '', 'moodle');
            }
        }

        if (empty($this->config->hideaccessbullets)) {
            if ($page->accessed) {
                $pagetpl->hasbeenseenclass = 'has-been-seen ';
                if ($page->complete) {
                    $pagetpl->markurl = self::$ticks->image ?? '';
                    $pagetpl->hasbeenseenclass = 'has-been-seen full ';
                } else {
                    $pagetpl->markurl = self::$ticks->imagepartial ?? '';
                }
            } else {
                $pagetpl->markurl = self::$ticks->imageempty ?? '';
            }
        }

        if (!empty($this->config->usemenulabels)) {
            $pagetpl->pagename = format_string($page->nametwo);
            if (empty($pagetpl->pagename)) {
                $pagetpl->pagename = format_string($page->nameone);
            }
        } else {
            $pagetpl->pagename = format_string($page->nameone);
        }

        // Page url must use course_page::url_build as it resolves CM override.
        $pagetpl->level = $page->get_page_depth() ?? 0;
        $pagetpl->pageurl = $page->url_build('page', $page->id);
        $pagetpl->islink = $this->is_link($page);

        $parentid = $page->get_parent(true);
        $pagetpl->parent = $parentid;

        return $pagetpl;
    }

    /**
     * Recursive down scann into children to check if some
     * have been accessed already.
     * @param object $page the parent course page
     * @param array $visited ids of the pages already met on the current branch (circular reference guard).
     * @SuppressWarnings(PHPMD.CyclomaticComplexity)
     */
    public function check_childs_access($page, array $visited = []) {
        $visited[(int)$page->id] = true;

        if (class_exists('format_page', false)) {
            \format_page::memory_guard('block_page_tracker::check_childs_access page '.$page->id);
        }

        $complete = true;
        $children = $page->get_children();
        if (empty($children)) {
            return $complete;
        }

        foreach ($children as $child) {
            if (isset($visited[(int)$child->id]) || (count($visited) > self::MAX_TREE_DEPTH)) {
                // Circular reference or abnormal depth : never go further.
                continue;
            }

            if (!$child->is_visible()) {
                /*
                 * A page the user cannot see (unpublished, protected...) can never be accessed by him : it must
                 * not count in the completion of its parent, nor be scanned down.
                 */
                continue;
            }

            if (!empty($this->tracks) && in_array($child->id, $this->tracks)) {
                $child->accessed = 1;
            } else {
                $child->accessed = 0;
            }

            if ($child->has_children()) {
                $child->complete = $child->accessed && $this->check_childs_access($child, $visited);
            } else {
                $child->complete = $child->accessed;
            }
            $complete = $complete && $child->accessed;
        }

        return $complete;
    }

    /**
     * Checks if the page entry needs a link.
     * @param object $page the course_page object
     */
    protected function is_link($page) {
        global $USER, $COURSE;

        $context = context_course::instance($COURSE->id);
        $isenrolled = is_enrolled($context, $USER);

        switch ($this->config->allowlinks) {
            case PAGE_TRACKER_LINKS:
                return $page->check_activity_lock();

            case PAGE_TRACKER_LINKSVISITED:
                if ($page->accessed && ($isenrolled || has_capability('moodle/course:viewhiddenactivities', $context))) {
                    return $page->check_activity_lock();
                }
                return false;

            case PAGE_TRACKER_NOLINKS:
                return false;
        }

        return false;
    }

    /**
     * Checks if a page node is a visible page
     * @param object $page
     * @return bool
     */
    protected function is_visible($page) {
        return empty($this->config->hidedisabledlinks) ||
            $page->accessed ||
            ($this->current->id == $page->id) ||
            $this->config->allowlinks != PAGE_TRACKER_LINKSVISITED ||
            has_capability('block/page_tracker:accessallpages', $this->context);
    }

    /**
     * Get distinct pages that have been viewed by the current user
     * Loads the tracks in the tracks attribute (empty array if none, or for guests).
     */
    protected function get_tracks() {
        global $DB, $COURSE, $USER;
        static $cache = [];

        $this->tracks = [];

        if (!isloggedin() || isguestuser()) {
            return;
        }

        $key = $COURSE->id.'_'.$USER->id;
        if (!array_key_exists($key, $cache)) {
            $params = ['courseid' => $COURSE->id, 'userid' => $USER->id];
            $tracks = $DB->get_records('block_page_tracker', $params, 'id', 'DISTINCT pageid,pageid');
            $cache[$key] = $tracks ? array_keys($tracks) : [];
        }
        $this->tracks = $cache[$key];
    }

    /**
     * Get the JS required when this block is in page
     */
    public function get_required_javascript() {
        $this->page->requires->js_call_amd('block_page_tracker/pagetracker', 'init', [[$this->instance->id]]);
    }

    /**
     * Wrapper to APL general debug tools
     *
     * @param string $msg
     * @param int $level
     * @param string $label
     * @param int $backtracelevel
     */
    public static function debug_trace($msg, $level = self::TRACE_DEBUG, $label = '', $backtracelevel = 1) {
        if (function_exists('debug_trace')) {
            debug_trace($msg, $level, $label, $backtracelevel);
        }
    }
}
