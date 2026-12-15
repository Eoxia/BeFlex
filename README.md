# Beflex - WordPress Theme

Beflex is a block based WordPress theme.
All the sections are editable from WordPress Dashboard > Appearance > Editor.

## Requirements

- WordPress 6.6 or later
- PHP 7.4 or later

## Instructions to Get Started

1. Clone this repository or upload a zip of the theme into your site’s themes directory.
2. Activate the theme from within `Appearance` > `Themes`.
3. Customize templates, template parts and styles from `Appearance` > `Editor`.

## Design

The theme uses the Figtree font, bundled in `assets/fonts`. [DESIGN.md](DESIGN.md) describes the palette, the type and spacing scales, how templates are built from patterns and how to write a new pattern.

## Development

Requirements: Node.js 22.13+ and Composer.

```bash
npm install       # Install the CSS build tools
npm run build     # Compile assets/scss into assets/css/style.css and style.min.css
npm start         # Same, then rebuild on every SCSS change

composer install  # Install PHP_CodeSniffer, WordPress Coding Standards and PHPCompatibility
composer lint     # Check the PHP code
composer lint:fix # Fix what can be fixed automatically

npm run zip       # Build beflex.zip (WordPress.org package) from the last commit
```

The zip leaves out the development files listed in `.gitattributes` (`export-ignore`).

Translations live in `languages/` (`beflex.pot` template, `fr_FR` translation).

## License

Beflex is distributed under the GNU General Public License v2 or later. Bundled images are CC0 photos from the WordPress Photo Directory (see `readme.txt`).
