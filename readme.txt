=== Beflex ===
Contributors: eoxia
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 5.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A simple, modern block theme with ready-made pages, a library of patterns and style variations.

== Description ==

Beflex is a block theme built for the WordPress Site Editor. Every part of the site (templates, headers, footers, colors, fonts) can be edited from Appearance > Editor.

It stays simple and neutral, so it fits any project and works well with plugins such as online shops. It comes with:

* ready-made pages (home, about, services, contact) to pick when you create a page,
* more than 30 patterns built with core blocks: heroes, calls to action, services, pricing, testimonials, team, FAQ, contact, galleries and post lists,
* several headers and footers, and a "Page without title" template for pages built from full-width sections,
* a sticky header and a full-screen mobile menu,
* a dark style, nine color palettes (Forest, Ocean, Terracotta, Sand, and the colorful Lavender, Mint, Coral, Berry and Midnight) and two font sets.

The theme is lightweight: no jQuery, no page builder and no request to external services.

== Installation ==

1. In your admin panel, go to Appearance > Themes and click the Add New Theme button.
2. Search for Beflex, then click Install and Activate.
3. Customize it from Appearance > Editor.

== Frequently Asked Questions ==

= How do I start a page from a ready-made layout? =

Create a new page: WordPress offers the Beflex pages (home, about, services, contact). Pick one, then choose the "Page without title" template in the page settings, and replace the texts and images with your own. You can also insert any section from the Patterns tab of the block inserter.

= Which fonts does the theme use? =

Beflex comes with Figtree, served from your own site. You can install other fonts from Appearance > Editor > Styles > Typography > Manage fonts: WordPress copies the files to your site, so visitors never connect to a third-party service.

= Does the theme collect any data? =

No. Beflex does not track users, does not store any data and does not load any remote resource.

== Changelog ==

= 5.0.0 =
* Design: new base design, simple and modern: a neutral palette with one accent color, the Figtree font bundled with the theme, fluid font sizes and spacing.
* Styles: a Dark style, nine color palettes (Forest, Ocean, Terracotta, Sand, Lavender, Mint, Coral, Berry, Midnight) and two font sets (System, Editorial).
* Patterns: 28 new patterns built with core blocks: heroes, calls to action, text sections, services, features, key figures, pricing, testimonials, team, FAQ, contact, galleries, post lists, a header with a button and a centered footer.
* Pages: home, about, services and contact page patterns, offered when a page is created, and a "Page without title" template.
* Block styles: Eyebrow and Initials for paragraphs, Card for groups, Pills for post terms.
* Templates: every template and template part is now built from a pattern of the patterns/ folder, so all their texts are translatable.
* Templates: the blog and archives show posts in a grid of cards (a single post is centered), the blog page shows the title of the posts page, single posts show their category, author, tags and links to the previous and next posts.
* Header: the header stays at the top of the screen while the page scrolls and gets the is-sticky class once scrolled, and the menu shows the current page in the accent color.
* Footer: no space between the last section of a page and the footer, so a full-width section at the end of a page touches it.
* Mobile menu: a full-screen menu built from the new Mobile menu template part (WordPress 7.0+), with large items and the site title. Logged in, it opens below the admin bar.
* WPshop: the shop templates of WPshop get the same spacing as the theme templates.
* Compatibility: content made with Beflex 4.x keeps its colors, font sizes and fonts, and the sticky header still works.
* Fixed: theme fonts hidden by the copy that the Font Library saves in Global Styles.
* Removed: the front-page and author templates. The page and archive templates are used instead; templates customized in the Site Editor are kept.
* Removed: the `beflex_block_patterns` filter. Patterns are now files in the patterns/ folder.
* Removed: the block generator (`inc/generateBlock.js`) and the empty `acf-json/` folder, development leftovers that were not part of the theme.
* Developers: every PHP function is prefixed `beflex_`. `beflextheme_support()` becomes `beflex_setup()` (a child theme that declares `beflextheme_support()` still replaces it) and `beflextheme_scripts()` becomes `beflex_enqueue_assets()`.
* Developers: the stylesheets have one file per block, and everything kept for Beflex 4.x is in `assets/scss/site/legacy/`. Line endings are LF everywhere.
* Documentation: DESIGN.md describes the presets, templates, stylesheets and how to write patterns.
* Images: the pattern photos are replaced with a consistent set of nature and wildlife photos (CC0, WordPress Photo Directory).
* Screenshot: new screenshot of the home page.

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

* Figtree font, Copyright 2022 The Figtree Project Authors, SIL Open Font License 1.1, https://github.com/erikdkennedy/figtree
* assets/images/banner.jpg, Rashed Hossain, CC0, https://wordpress.org/photos/photo/1946a128f6/
* assets/images/thumbnail.jpg, Antonio López Chacón, CC0, https://wordpress.org/photos/photo/6696b0c1ae/
* assets/images/paysage.jpg, shirishpoudel07, CC0, https://wordpress.org/photos/photo/3446a25857/
* assets/images/misty-lakes.jpg, annezazu, CC0, https://wordpress.org/photos/photo/4446a9f62a/
* assets/images/sea-of-clouds.jpg, Krutika Solanki, CC0, https://wordpress.org/photos/photo/97369fed52/
* assets/images/fawn.jpg, Elio Rivero, CC0, https://wordpress.org/photos/photo/54966f1c2c/
* assets/images/heron.jpg, Nilesh Shiragave, CC0, https://wordpress.org/photos/photo/368a707bf5/
* assets/images/butterfly.jpg, ChrisEdwardsCE, CC0, https://wordpress.org/photos/photo/9162c647e5/
* screenshot.jpg, Eoxia, GPLv2 or later, own work showing the theme with the butterfly.jpg photo listed above
