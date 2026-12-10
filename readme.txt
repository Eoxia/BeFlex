=== Beflex ===
Contributors: eoxia
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 4.2.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A flexible block theme for the Site Editor, with ready-made patterns and a dark style variation.

== Description ==

Beflex is a block theme built for the WordPress Site Editor. Every part of the site (templates, headers, footers, colors, fonts) can be edited from Appearance > Editor.

It comes with several headers, ready-made block patterns and a dark style variation. The theme is lightweight: no jQuery, no page builder and no request to external services.

== Installation ==

1. In your admin panel, go to Appearance > Themes and click the Add New Theme button.
2. Search for Beflex, then click Install and Activate.
3. Customize it from Appearance > Editor.

== Frequently Asked Questions ==

= Which fonts does the theme use? =

The theme uses a system font stack by default. You can install any font from Appearance > Editor > Styles > Typography > Manage fonts: WordPress copies the files to your site, so visitors never connect to a third-party service.

= Does the theme collect any data? =

No. Beflex does not track users, does not store any data and does not load any remote resource.

== Changelog ==

= 4.2.0 =
* License: the theme is now distributed under the GNU GPL v2 or later (previously AGPLv3).
* Renamed: the theme is now called "Beflex" (was "Beflex FSE").
* Accessibility: every template has a main landmark, so WordPress adds the "Skip to content" link.
* Images: the bundled pictures are replaced with CC0 photos from the WordPress Photo Directory, and the image loaded from a local development URL is removed from the index, archive and search templates.
* Templates: hardcoded French texts are replaced with English source texts.
* Patterns: the "Design" pattern category slug is now prefixed (`beflex-design`).
* Packaging: `npm run zip` builds a WordPress.org ready zip, without the development files.
* Security: replace the outdated build toolchain (gulp, @wordpress/scripts 18) and fix every npm vulnerability reported by Dependabot.
* Fonts: Lato and Open Sans now come from the WordPress Font Library instead of Google Fonts. After updating, install them once from Appearance > Editor > Styles > Typography > Manage fonts > Install fonts (Google Fonts collection). Until then, a system sans-serif font is used.
* Removed: "Hide on" and "Animation in" block attributes, now provided by the EO Blocks plugin. The `hide-on-mobile` / `hide-on-desktop` classes are kept so existing content keeps working.
* Removed: jQuery dependency, the front-end script is now vanilla JavaScript loaded with `defer`.
* Updated: the child theme block generator (`inc/generateBlock.js`) creates vanilla JavaScript block scripts, with no jQuery dependency, loaded in the footer with `defer`.
* Updated: theme.json and style variations to version 3 (WordPress 6.6+).
* Updated: single post template uses the Comments block instead of the deprecated Post Comments block.
* Updated: query patterns use the Post Template grid layout.
* Updated: SCSS uses the Sass module system (`@use`) instead of the deprecated `@import`.
* Fixed: the Cover inner container and the full-width Media & Text block follow the content and wide sizes set in theme.json instead of hardcoded widths (#67).
* i18n: English source strings and French translation.
* Compatibility: tested on PHP 7.4 to 8.3 (PHPCompatibility checked for later versions) and WordPress 7.1, requires WordPress 6.6+.
* Coding standards: PHP code follows the WordPress Coding Standards (PHPCS configuration included).

= 4.0.0-beta =
* Compatibility with Gutenberg v11.3.0
* Theme redesign to work with WP Full site editing

== Copyright ==

Beflex WordPress Theme, Copyright 2026 Eoxia.
Beflex is distributed under the terms of the GNU GPL.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

== Resources ==

* assets/images/banner.jpg, Natcha Boonroj, CC0, https://wordpress.org/photos/photo/512693d15a/
* assets/images/thumbnail.jpg, gerschacon, CC0, https://wordpress.org/photos/photo/9506aed32b/
* assets/images/paysage.jpg, Fabián González, CC0, https://wordpress.org/photos/photo/1816b10ed2/
* screenshot.png, Eoxia, GPLv2 or later, own work showing the theme
