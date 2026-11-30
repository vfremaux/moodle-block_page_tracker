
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

// jshint unused: true, undef:true

define(['jquery', 'core/log', 'core/config'], function($, log, cfg) {

    var pagetracker = {

        init: function(params) {
            // Do init by instance to avoid togggle event overriding when multiple instances are used.
            $('#inst' + params[0] + ' .pagetracker-toggle-handle').on('click keydown', this.toggle);

            log.debug("AMD Page Tracker Initialized");
        },

        toggle: function(e) {

            // The toggle is a role="button" link : Enter and Space must activate it as a click.
            if (e.type === 'keydown' && e.key !== 'Enter' && e.key !== ' ') {
                return;
            }

            e.stopPropagation();
            e.preventDefault();

            var that = $(this);
            var url = cfg.wwwroot + '/blocks/page_tracker/ajax/service.php';
            var itemid = that.attr('id').replace('toggle-page-', '');
            var blockid = that.attr('data-blockid');
            var courseid = that.attr('data-courseid');
            url += '?id=' + courseid;
            url += '&blockid=' + blockid;
            url += '&itemid=' + itemid;
            url += '&sesskey=' + cfg.sesskey;

            log.debug("AMD Page Tracker : Got for " + that.attr('id'));
            // Scoped to the block instance, as several page trackers may be displayed in the same page.
            var subnodes = $('#inst' + blockid + ' ul[data-parent="' + that.attr('id') + '"]');
            if (subnodes.hasClass('collapsed')) {
                that.find('i').removeClass('fa-plus').addClass('fa-minus');
                subnodes.removeClass('collapsed');
                that.attr('aria-expanded', 'true');
                url += '&what=expand';
            } else {
                subnodes.addClass('collapsed');
                that.find('i').removeClass('fa-minus').addClass('fa-plus');
                that.attr('aria-expanded', 'false');
                url += '&what=collapse';
            }

            // Send session change.
            $.get(url);
        }

    };

    return pagetracker;
});
