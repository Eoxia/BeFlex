# DESIGN.md

How Beflex is designed and how to extend it: what each preset is for, how templates and parts are built, and what a new pattern needs.

## Principles

-   **Discreet.** Beflex is a base for building sites: a neutral palette, one accent color, one font, generous spacing. It should never fight the content or the brand of the site built on it.
-   **Native first.** Everything that `theme.json` or core blocks can do is done there. `assets/scss` only holds what they cannot express yet, each rule with a comment saying why.
-   **Presets, never literal values.** Patterns use the color, font size and spacing presets, so a style variation or Global Styles changes the whole site in one place.

## Color

Six palette colors. The slugs follow Twenty Twenty-Five (`base`, `contrast`, `accent-*`) so patterns written for default themes find matching colors, plus `primary`, which plugins such as WPshop read.

| Slug | Name | Light | Dark | Role |
| --- | --- | --- | --- | --- |
| `base` | Base | `#FFFFFF` | `#121318` | Page background, text on Primary and Contrast grounds |
| `contrast` | Contrast | `#16171D` | `#ECECF1` | Body text, headings, hover state of buttons |
| `primary` | Primary | `#5558D9` | `#A5A8FF` | The accent: links, buttons, focus rings, the category above post titles |
| `accent-4` | Muted | `#62646F` | `#9EA0AE` | Secondary text: dates, excerpts, captions, tagline |
| `accent-5` | Surface | `#F5F5F8` | `#1C1D24` | Light grounds: footer, cards, code, tag pills |
| `accent-6` | Border | `#E4E4EA` | `#2E3039` | Lines: separators, table borders, card borders |

-   Primary on Base and Base on Primary are both above 5:1 (WCAG AA). Muted on Base is above 6:1.
-   `accent-1`, `accent-2` and `accent-3` are not defined.
-   Core's default palette, gradients and duotones are off.
-   The Dark style variation (`styles/dark.json`) redefines the six colors; it changes nothing else.

## Typography

One variable font, **Figtree** (weights 300 to 900, normal and italic), bundled in `assets/fonts/figtree/` and served from the site. A system monospace stack is used for code.

| Slug | Name | Size | Used for |
| --- | --- | --- | --- |
| `small` | Small | 0.875rem | Meta (dates, terms, author), captions, h6 |
| `medium` | Medium | 1.0625rem | Body text, h4, h5, navigation, buttons |
| `large` | Large | 1.125 → 1.25rem | h3, post titles in lists, intro paragraphs |
| `x-large` | X-Large | 1.5 → 2rem | h2, pullquotes |
| `xx-large` | 2X-Large | 2 → 3rem | h1, archive titles |
| `xxx-large` | 3X-Large | 2.5 → 4.5rem | Hero headings, the 404 heading |

Sizes with an arrow are fluid: smaller on narrow screens.

-   **Weights:** text 400, headings 650, buttons and meta labels 600, navigation 500, site title 700.
-   **Line height:** body 1.6, headings 1.2 (h1 1.1, h2 1.15).
-   **Letter spacing:** h1 -0.025em, h2 -0.02em, h3 -0.01em; h6 is uppercase with 0.06em.

## Spacing and layout

| Slug | Name | Size | Typical use |
| --- | --- | --- | --- |
| `20` | 2X-Small | 0.5rem | Gaps inside a card or a meta row |
| `30` | X-Small | 1rem | Gaps between small items, header padding |
| `40` | Small | 1.25 → 2rem | Side padding of the site (root padding), card padding |
| `50` | Regular | 2 → 3rem | Gaps between cards, between the title and the content |
| `60` | Large | 2.5 → 4.5rem | Top padding of templates, section padding |
| `70` | X-Large | 3.5 → 7rem | Bottom padding of templates, large sections |
| `80` | 2X-Large | 5 → 10rem | Hero sections |

-   **Widths:** content 720px, wide 1200px.
-   **Root padding:** spacing `40` on each side, with root-padding-aware alignments, so full-width blocks reach the edges of the screen.
-   **Corners:** `--wp--custom--radius--small` (4px), `--medium` (8px: buttons, fields, featured images, cards), `--large` (16px: large surfaces).
-   **Shadow:** one preset, `soft`, used by navigation submenus.

## Elements and blocks

-   **Links** are Primary, underlined with a thin line set below the text; on hover they turn Contrast. Navigation, site title, post titles and pagination links have no underline. In menus, links turn Primary on hover and the current page is Primary.
-   **Buttons** fill with Primary and Base text, and turn Contrast on hover. The Outline style has a 1px border in the text color and fills with Contrast on hover.
-   **Focus** is a 2px Primary ring with a 2px offset on every interactive element.
-   **Form fields** have a Muted border (above 3:1 against Base), 8px corners and turn Primary on focus.
-   **Pills** (`is-style-pills`) is a block style for Post Terms, registered in `functions.php`: each term in a rounded Surface pill. The single post template uses it for tags.
-   **Eyebrow** (`is-style-eyebrow`) is a Paragraph style: a small uppercase Primary line above a section title.
-   **Initials** (`is-style-initials`) is a Paragraph style: two letters in a round Surface badge. Team and testimonial patterns use it instead of portraits, because the WordPress Photo Directory does not accept photos of people.
-   **Card** (`is-style-card`) is a Group style: a Base box with a 1px Border line, large corners and inner padding. Spacing or colors set in the editor take over.
-   Two full-width sections that follow each other touch: the block gap between them is removed, since each one has its own padding. The footer part also follows the page with no gap, so a full-width section at the end of a page touches it; templates keep their space with the bottom padding of `main` (`assets/scss/site/parts/_footer.scss`).

## Templates and parts

The pattern is the source of truth. Each template and part file is a one-line delegate to a pattern in `patterns/`; edit the pattern, not the delegate. This keeps every text of the templates translatable.

| Template | Pattern | Shows |
| --- | --- | --- |
| `index` | `beflex/hidden-index` | The latest posts in a grid of cards |
| `home` | `beflex/hidden-home` | The title of the posts page (or "Latest posts"), then the grid |
| `archive` | `beflex/hidden-archive` | The archive title and description above the grid |
| `search` | `beflex/hidden-search` | The search title and field, then a list of results |
| `single` | `beflex/hidden-single` | Category, title, meta, featured image, content, tags, post navigation, comments |
| `page` | `beflex/hidden-page` | Title, featured image, content |
| `page-no-title` | `beflex/hidden-page-no-title` | "Page without title": the content right below the header, with no title and no space, for pages built from full-width sections |
| `404` | `beflex/hidden-404` | A large heading, a message, search and a link home |

-   Every template pattern starts with the Header part and ends with the Footer part, and wraps its content in a `main` group with a constrained layout, so WordPress adds the skip link.
-   `beflex/hidden-posts-grid` is the shared post grid of `index`, `home` and `archive`; `beflex/hidden-comments` is inserted by `single`.

| Part | Area | Pattern |
| --- | --- | --- |
| `header` | header | `beflex/header`: logo and title on the left, menu on the right |
| `header-centered` | header | `beflex/header-centered`: logo, title and menu centered |
| `header-photo` | header | `beflex/header-photo`: a cover photo with the menu and the page title |
| `footer` | footer | `beflex/footer`: title, tagline, menu, contact details and credits on a Surface ground |
| `navigation-overlay` | navigation-overlay | `beflex/navigation-overlay`: the full-screen mobile menu (WordPress 7.0+), with the site title, the close button, the menu in large type and the tagline |
| `single-header` | uncategorized | Kept as it is for Beflex 4.x sites that use it |

-   The header part sticks to the top of the screen (`assets/scss/site/parts/_header.scss`), with a line and a shadow once the page is scrolled: `assets/js/theme.js` adds the `is-sticky` class to the header part while the page is scrolled. The header with a photo keeps its place.
-   The Navigation blocks of the headers point to the `navigation-overlay` part with their `overlay` attribute. Before WordPress 7.0 the attribute is ignored and the default overlay is used, restyled with large items. Logged in, the overlay starts below the admin bar; up to 600px, where the bar scrolls away, only while the header does not have the `is-sticky` class.
-   When a posts grid holds a single post, the card is centered at the content width and the title above lines up with it (`assets/scss/site/block/_post-template.scss`).

## Pattern library

Insertable patterns use the core categories, so they show up where users look for them. Each one is a full-width section with vertical padding of spacing 60 (80 for heroes), wide content and, for most, an eyebrow, a title and a short text above the content.

| Category | Patterns |
| --- | --- |
| Banner | `hero-cover`, `hero-centered`, `hero-split` |
| Call to action | `cta-centered`, `cta-banner`, `cta-image` |
| Text, about | `text-intro`, `text-statement`, `text-steps`, `about-split`, `about-numbers` |
| Services | `services-cards`, `services-list`, `features-grid`, `pricing-columns` |
| Testimonials, team | `testimonials-grid`, `testimonial-large`, `team-grid` |
| Text (FAQ) | `faq-list`, `faq-split` |
| Contact | `contact-details`, `contact-split` |
| Gallery, portfolio | `gallery-grid`, `gallery-offset` |
| Posts | `posts-featured`, `posts-list`, `query-standard`, `query-background` |
| Header, footer | `header`, `header-centered`, `header-photo`, `header-button`, `footer`, `footer-centered` |

Contact patterns show contact details only: forms come from a plugin, which you insert where you need it.

### Pages

`page-home`, `page-about`, `page-services` and `page-contact` are complete pages in the `beflex-pages` category. They carry ` * Block Types: core/post-content` and ` * Post Types: page, wp_template`, so WordPress offers them when a page is created. They are made of `wp:pattern` blocks pointing to the section patterns (the editor replaces them with their content on insertion), plus an introduction section written for each page. They are meant for the `page-no-title` template.

## Style variations

| File | Kind | Content |
| --- | --- | --- |
| `styles/dark.json` | Full style | Dark palette, same structure |
| `styles/colors/forest.json`, `ocean.json`, `terracotta.json`, `sand.json` | Color palette | The six colors, with another accent (and warm neutrals for Sand) |
| `styles/colors/lavender.json`, `mint.json`, `coral.json`, `berry.json` | Color palette | Colorful: a tinted Base, Surface and Border around a bright accent |
| `styles/colors/midnight.json` | Color palette | A deep blue ground with an amber accent |
| `styles/typography/system.json` | Font set | The system sans-serif for everything, nothing to download |
| `styles/typography/editorial.json` | Font set | Figtree for text, the system serif (Charter, Cambria, Georgia) for headings |

Every palette keeps the six slugs and names. Primary on Base, Muted on Base and Muted on Surface stay above 4.5:1 in every palette.

## Plugins

-   **WPshop**: in the "New templates" display mode, WPshop registers its own block templates (product, category, cart, checkout, account). They use the `header` and `footer` parts of the theme and read the `base`, `contrast` and `primary` colors. Beflex gives their `main.wps-main` element the spacing of its own templates (`assets/scss/site/plugin/_wpshop.scss`).

## Stylesheets

`assets/scss/style.scss` compiles to `assets/css/style.css` and `style.min.css` (`npm run build`); only the minified file is loaded, on the front end and in the editor.

| Folder | Holds |
| --- | --- |
| `site/element/` | HTML elements (`_markup.scss`) and form fields (`_form.scss`) |
| `site/block/` | One file per core block, named after the block (`_paragraph.scss` holds the Eyebrow and Initials styles, `_group.scss` the Card style) |
| `site/parts/` | One file per template part: the sticky header, the mobile menu overlay |
| `site/plugin/` | One file per supported plugin (WPshop) |
| `site/legacy/` | Everything kept for Beflex 4.x only, see below |
| `variable/` | Sass variables (the mobile breakpoint) |

Each partial starts with the same header comment (`## Name`, then what it is for). A rule lives in one file only: rules shared by a Beflex 5 block style and an old class are written once, with both selectors.

## Writing patterns

### Files and headers

-   One pattern per file in `patterns/`. WordPress registers them on its own.
-   Patterns that only fill a template take the `hidden-` prefix and ` * Inserter: no`; template patterns also carry ` * Template Types:`.
-   Header and footer patterns carry ` * Block Types: core/template-part/header` (or `footer`), so the Site Editor offers them as replacements.
-   Every pattern has a **Title** and a **Description** written as full sentences: what it is, then what is in it.
-   Categories: the core ones (`header`, `footer`, `query`, `posts`, `columns`, `media`…) plus `beflex-design` and `beflex-pages`, registered in `functions.php`.
-   Header fields come in the same order in every file: Title, Slug, Categories or Inserter, Keywords, Block Types, Post Types, Template Types, Viewport width, Description, then `@package Beflex` and `@since`.
-   Keep the slugs of existing patterns: sites may reference them.

### Strings

Every visible string goes through an i18n function with the `beflex` text domain: `esc_html_e()` / `esc_html__()` for text, `esc_attr__()` / `esc_attr_x()` for attributes such as alt text, labels or block names in `metadata`. Simple HTML inside a string goes through `wp_kses_post( __( … ) )`.

### Images

-   Build URLs with `get_parent_theme_file_uri( 'assets/images/…' )`, so they work from a child theme too.
-   Give every image a translated alt text, and no attachment ID (`id` attribute or `wp-image-*` class).
-   Only images with a GPL-compatible license (CC0 from the WordPress Photo Directory, for example), credited under `== Resources ==` in `readme.txt`.

### Markup

-   Write the markup as the editor saves it: one delimiter per line, a blank line between sibling blocks, the wrapper element on the same line as the opening delimiter of its first child. Do not reindent it.
-   Name the outer block of each section with a translated `metadata.name` (`esc_attr_x( 'Hero', 'Name of the hero group', 'beflex' )`), so the List View shows what it is.
-   Use presets for colors (`backgroundColor`, `textColor` slugs), font sizes and spacing (`var:preset|spacing|60`); only borders, aspect ratios and content widths take literal values.
-   Remove `queryId`, attachment IDs, and `theme` / `area` on template part blocks.
-   Check that the editor accepts the markup (no "unexpected content" warning) before committing: build it in the editor, or parse it with `@wordpress/blocks`.

## Beflex 4.x compatibility

Beflex 5 changes the palette, the font size scale and the font. Sites built with Beflex 4.x keep working:

-   Every compatibility rule is in `assets/scss/site/legacy/`, so it can be dropped in one go some day. `_presets.scss` keeps the old color presets (`secondary`, `tertiary`, `caribbean`, `white`, `light-grey`, `grey`, `anthracite`, `black`), font sizes (`normal`, `extra-large`) and font families (`lato`, `open-sans` now point to Figtree) and the `--wp--custom--spacing--small` variable for the content that uses them. `primary` keeps its slug with the new color. The other files style the old `bf-button` and `bf-grid` modules, the `hide-on-*` classes, the comment bubbles, the `single-header` part and the 4.x query patterns.
-   The part slugs (`header`, `header-centered`, `header-photo`, `footer`, `single-header`) and the pattern slugs (`beflex/header-photo`, `beflex/design-*`, `beflex/query-*`) are unchanged.
-   Headers with the `header-sticky` class still stick to the top: `assets/js/theme.js` fixes them to the top, and the `frontend` body class keeps them in place in the Site Editor.
-   PHP functions are all prefixed `beflex_`. A child theme that declares the 4.x `beflextheme_support()` still has it called instead of `beflex_setup()`; `beflextheme_scripts()` is now `beflex_enqueue_assets()`.
-   When fonts were installed with the Font Library, WordPress saved a copy of the Beflex 4.x theme fonts in Global Styles, which would hide Figtree. `beflex_restore_theme_font_families()` adds the missing theme fonts back.
-   Templates and parts customized in the Site Editor stay as they were saved.
