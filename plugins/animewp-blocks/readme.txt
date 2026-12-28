=== AnimeWP Blocks ===
Contributors: nanophate
Tags: blocks, carousel, video, animation, anime
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 8.0
Stable tag: 2.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Carousel, video cards, backdrops, decorations and motion for anime and film sites. Saved content stays readable without the plugin.

== Description ==

Simple blocks that combine into rich sections:

* Carousel: turns any blocks into slides that swipe or cross-fade, with dots, numbers or thumbnails.
* Video Card: a poster and play button that opens YouTube, Vimeo or a video file in a player window. Players load only after the visitor presses play.
* Backdrop: a background layer for a section that follows the current slide or card, or shows an image or looping video.
* Decoration: shapes or images placed anywhere in a section.
* Motion: entrance, hover, loop and parallax effects for supported blocks, applied to a group so inner blocks follow in turn.

Also includes Decorated Panel, Rotated Text, Image & Text and Video Button from 1.x. The interface is translated into Japanese.

== Privacy ==

The plugin does not track visitors. YouTube and Vimeo are contacted only when a visitor presses play, unless a Backdrop is set to play the current video muted. Editors can import a YouTube thumbnail into the Media Library; the server downloads it once from i.ytimg.com.

== Changelog ==

= 2.1.0 =
* Align release metadata with the theme's illustrated landing starter and updated page, post and listing templates.
* Refresh development-only build and test dependencies, including patched CSS tooling and the serialization harness.
* Improve cross-browser toolbar and direct-anchor regression coverage; preserve existing saved block HTML and video links.

= 2.0.6 =
* Coordinate the release version with the theme's flexible character and cast layout editing.
* Preserve all existing custom-block saved HTML, carousel navigation, and video links.
* Update development-only dependency security fixes and editor regression tests; no new runtime dependency is shipped.

= 2.0.5 =
* Show actual slide thumbnails and working previous/next controls in the block editor; keep navigation in sync when slides are added or removed.
* Load front-end thumbnails reliably and show numbered fallbacks for missing images, without changing saved markup.
* Strip literal HTML tags safely when deriving Panel headings and Video Card plain text, while preserving escaped text.
* Keep existing saved block markup, video links and legacy block compatibility unchanged.

= 2.0.4 =
* Add Core font family, weight and letter spacing controls to Video Card.
* Preserve per-card title line height and improve metadata contrast.
* Preserve existing saved HTML and video links; version aligned with animewp theme.

= 2.0.3 =
* Add Japanese Motion controls for hero-aware navigation, scroll distance, and header opacity, blur and height.
* Keep existing Cover/Carousel hero detection for saved templates; add opt-in explicit hero selection and ignore hidden artwork.
* Improve keyboard-friendly header state changes and strengthen cross-browser, saved-markup and real ZIP upgrade regression coverage.

= 2.0.2 =
* Avoid repeating letter-motion text in carousel dot labels and keep titles composed of multiple elements readable.
* Allow compact-on-scroll headers to shrink below the theme's minimum header height.

= 2.0.1 =
* Add native WordPress update checks for GitHub Releases with strict metadata and ZIP SHA-256 verification.
* Fix backdrop updates, carousel focus and keyboard behavior, reduced motion, text motion and video-dialog fallback.
* Preserve saved block markup and existing site content; add browser and installation-update regression coverage.

= 2.0.0 =
* New Carousel, Video Card, Backdrop and Decoration blocks, and Motion for every block.
* Rebuilt on @wordpress/scripts; saved markup of 1.x blocks is unchanged.
