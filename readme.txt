=== PlacePress ===
Contributors: cphdh,ebellempire
Tags: placepress, history, public, digital humanities, map, curatescape, blocks, gutenburg, location, tour, post types, walking, leaflet
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 8.2
Stable tag: 1.5.3
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

An elegant mapping solution for public historians, urbanists, and other humanities researchers.

== Description ==

= PlacePress =

PlacePress adds Location and Tour post types, structured map blocks (for single and global locations), structured tour stop blocks, and custom taxonomies.

[View Demos](https://wpplacepress.org/about/showcase/) at wpplacepress.org.

[Read the User Guide](https://wpplacepress.org/about/getting-started/) at wpplacepress.org.

== Installation ==

The quickest method for installing PlacePress is:

1. Install PlacePress either via the WordPress.org plugin repository or by uploading the files to the plugins directory on your server.
2. Activate PlacePress.
3. Navigate to the PlacePress options page at Settings > PlacePress and update the default options.

== Frequently Asked Questions ==

[View the FAQ](https://wpplacepress.org/about/faq/) at wpplacepress.org.

== Changelog ==
= 1.5.3 =
- Fixes an editor crash (attributes is not defined) when users without the unfiltered_html capability, such as Authors, save a tour
- Requires WordPress 6.6+ and PHP 8.2+
- Updated for WordPress version 7.2
- Updates dev dependencies and env requirements

= 1.5.2 =
- Support for adding map API keys (Carto and Stadia/Stamen)

= 1.5.1 =
- Updated for WordPress version 7.1

= 1.5 =
- Migrate to blocks API version 3 (iframe editor)
- Minor bug fixes and code quality improvements
- Updated for WordPress version 7.0

= 1.4.96 =
- Updated for WordPress version 6.9

= 1.4.95 =
- Minor UI improvements
- Fixes issue where map marker becomes unresponsive in editor
- Fixes deprecation warnings
- Updated for WordPress version 6.8

= 1.4.9 =
- Minor UI improvements
- Updated for WordPress version 6.7

= 1.4.8 =
- Updated for WordPress version 6.6

= 1.4.7 =
- Archive maps are now hooked into the archive template title (rather than the description), increasing out-of-the-box feature compatibility.
- Bug fixes and minor improvements

= 1.4.6 =
- Map markers on the front end are now SVG instead of static PNG file (and thus can be styled using CSS)
- New option to disable click-to-zoom on marker cluster groups (removed in 1.4.7)

= 1.4.5 =
- Enables Location Type selection inside the map on Locations post type archive.
- Fixes a bug in the JSON output feed that resulted in invalid nodes.

= 1.4.4 =
- Fixes a bug affecting desktop Safari users, in which selecting a Location Type from the dropdown menu on the Global Map By Type block caused unintentional dragging of the map.

= 1.4.3 =
- Updated for WordPress version 6.4

= 1.4.2 =
- Updates Stamen Terrain provider URL to use [new Stadia Maps endpoint](https://maps.stamen.com/stadia-partnership/)

= 1.4.1 =
- Updated for WordPress version 6.3

= 1.4.0 =
- Leaflet scripts are now served locally rather than via CDN
- Updated for WordPress version 6.2

= 1.3.9 =
- Updated for WordPress version 6.1

= 1.3.8 =
- Fixes issue where changes to individual location map coordinates were not reflected in global location maps.

= 1.3.7 =
- Patch for map rendering issue in recent Safari versions ([WebKit #238589](https://bugs.webkit.org/show_bug.cgi?id=238589))

= 1.3.6 =
- Fixes misaligned editor controls in tour stop block
- Settings page help links now open specific menu tab
- Updated for WordPress version 6.0

= 1.3.5 =
- Updated for WordPress version 5.9

= 1.3.4 =
- Adds fix for iOS Safari bug that prevented Location Type selection on Global Map by Type block
- Adds support for Tours and Locations on Author archives
- Adds support for Tours and Locations on Tag archives
- Manage scroll wheel zoom on all map blocks to minimize accidental interactions
- Minor CSS changes

= 1.3.3 =
- Fixes bug that broke Location Type selection on Global Map by Type block unless clustering is enabled
- Now bypasses remote lookup when user enters valid coordinates for address query in Location Map block
- Minor UX enhancements for map blocks
- Very minor CSS changes

= 1.3.2 =
- Updated WordPress version compatibility

= 1.3.0 / 1.3.1 =
- Adds customizable text for map info windows (e.g. for street addresses)
- Adds Help panels to all block settings inspectors
- Bug fixes and minor improvements

= 1.2.3 =
- Updated WordPress version compatibility

= 1.2.2 =
- Improved accessibility/keyboard controls
- Bug fixes and minor improvements

= 1.2.1 =
- Compatibility fix for subdirectory installations

= 1.2 =
- Transform between Global Map and Global Map by Type blocks
- Bug fixes and minor improvements

= 1.1.4 =
- Adds Global Map by Type block
- Enables block transforms in Tours (Heading => Tour Stop)
- Marker popups open automatically when viewing map for a specific Tour Stop
- Bug fixes and minor improvements

= 1.1.3 =
- Preemptively addresses bug/change in WP 5.6-RC1 re: Dashicon component

= 1.1.2 =
- Adds a compatibility option for themes that display pages as component sections within a front page template

= 1.1.1 =
- Bug fixes for Safari users (inaccessible geocode input fields, in-map user controls)

= 1.1 =
- Adds Tours
- Adds optional Location Maps to archive pages
- Enhanced user interface for settings page, including Help menus
- Improved documentation in README file
- Bug fixes and performance improvements

= 1.0 =
- Initial release.

== Upgrade Notice ==
= 1.5.3 =
New minimum requirements: WordPress 6.6+ and PHP 8.2+