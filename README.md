moodle-block_page_tracker
=========================

Page tracker tracks page visits and provid smart monitoring and page backlinks

Version 2016030701

changes the defaults when adding a new instance.


Version 2013040100 adds :

Smarter management of page depth
Complete/Uncomplete level marker

Version 2016101105 (X.X.1)

Completely redefines the page tracking model adding a dedicating tracking 
table rather then scanning logs as new logstore log table has become too
heavy to deal with.

New page tracking now uses events to catch the page view event and add a track
mark to the tracking table.

Version X.X.0006 (2026-10-13)

Robustness against corrupted page trees and missing guards :
- The block no more loops on circular parent references (visited sets and depth limit in the page tree scans, the
  upward ancestors scan, the sub stations rendering). A corrupted tree gives a footer message instead of exhausting memory.
- Missing current page / missing start page handled (no more fatal errors), start page message is now displayed,
  the "upper branch" mode no more fails when the flat page list only holds root pages, tracks are checked by page id
  when a start page is used, a failing page tree can no more break the whole course page.
- "Show anyway" now displays published pages that are not available (locked) as unlinked entries, as documented.
- Guests views are not tracked anymore, and concurrent first views no more raise a duplicate key error.
- ajax/service.php requires sesskey, checks block and page belong to the course, and is declared AJAX_SCRIPT
  (amd module sends the sesskey ; rebuild amd with grunt to refresh the source map).
- Backup : tracks are exported once per course and only with user data. Restore : missing page / user mappings are skipped,
  relative start page modes (-1, -2, -3) are kept, unserialize_object is used.
- cli/change_config.php no more wipes the instance configs (undefined variable), options now map to the real config keys
  and the default values of the options (host, courses) no more arm a wrong vmoodle host or restrict to course 1.

Version X.X.0007 (2026-10-13)
- The page tree is now displayed at the first display of a newly added block : the default config was lazily built in
  get_content(), after specialization(), leaving the relative depth undefined (no sub level rendered) until a first save
  of the block settings.
- Default instance config is now built from the admin settings (default depth, start page, links, labels, bullets...)
  in a single place (block_page_tracker::get_default_config()), shared by instance creation (instance_create()) and
  the edit form, so a new block displays exactly as after an unchanged save of its settings. The edit form now really
  uses the admin defaults for links and "mask above" (wrong setting key).

Version X.X.0008 (2026-10-15)
- Unpublished pages and low power roles : the completion of a page (check_childs_access) only considers the sub pages the
  user can see. A sub page that is unpublished (or protected) for him can never be visited and was making every ancestor
  incomplete, and was scanned down for nothing. Calls the format_page memory guard in the tree scans.

Version X.X.0009 (2026-10-15)
- Fix the endless recursion of the tree rendering (memory exhausted in Mustache\Context). A page node flagged with sub pages
  but holding no 'pages' list (all its children filtered, unpublished or locked for the user) made the recursive template
  resolve 'pages' in the PARENT context, so it rendered its own ancestors again forever. Every node now always has a
  'pages' list, and 'hassubs' only is true when that list is not empty.

Version X.X.0011 (2026-11-30)
- Template review (mustache lint) : the pagelist template gets its documentation block and an example context, the
  access mark image gets an empty alt and is not printed without image, the sub pages toggle gets aria-controls and
  is keyboard focusable. The toggle now also opens and closes with Enter or Space, updates aria-expanded (which was
  empty, an invalid value, when collapsed) and only acts on its own block instance when several page trackers are
  shown in the same page. Fixed the toggle icon css selector. Missing docblock of catch_tracks() in db/upgrade.php.
- phpmd pass (clean) : unused variables removed (restore task, restore step, edit form, export_page_template(), which
  also ran a needless activity lock check already done by is_link()), complexity and imposed names tagged. Edit form :
  the obsolete $files parameter of set_data() removed, $linkoptions initialized, format_string() given an options array
  instead of a bare context.
- Stylesheet lint (stylelint) : obsolete vendor prefixed properties and old IE filters removed (box-shadow, border-radius,
  gradients, transitions, opacity), border shorthand set before border-bottom-color, missing semicolons and spaces fixed. The
  '.btn:active' selector leaking to every button of the site removed, !important replaced by more specific selectors.

Version X.X.0012 (2026-12-27)
Coding style: the PSR12 operator spacing rules are now disabled at the top of the PHP files, as string concatenations are
written without spaces. No functional change.
