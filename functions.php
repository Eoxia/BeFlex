<?php
/**
 * Functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Beflex
 * @since 4.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Set up the theme: translations, core block styles and editor styles.
 *
 * Block themes automatically get post-thumbnails, responsive-embeds,
 * editor-styles, html5 and automatic-feed-links support.
 *
 * @since 5.0.0 Replaces beflextheme_support().
 *
 * @return void
 */
function beflex_setup() {
	load_theme_textdomain( 'beflex', get_template_directory() . '/languages' );

	add_theme_support( 'wp-block-styles' );

	add_editor_style( 'assets/css/style.min.css' );
}

/*
 * Beflex 4.x child themes could replace the setup function by declaring
 * their own beflextheme_support(): it is still used instead of beflex_setup().
 */
add_action( 'after_setup_theme', function_exists( 'beflextheme_support' ) ? 'beflextheme_support' : 'beflex_setup' );

/**
 * Enqueue the theme stylesheet and register the front-end script.
 *
 * @since 5.0.0 Replaces beflextheme_scripts().
 *
 * @return void
 */
function beflex_enqueue_assets() {
	$version = wp_get_theme( get_template() )->get( 'Version' );

	wp_enqueue_style( 'beflex-style', get_template_directory_uri() . '/assets/css/style.min.css', array(), $version );

	// Only needed by Beflex 4.x sticky headers, see beflex_enqueue_legacy_header_script().
	wp_register_script(
		'beflex-script',
		get_template_directory_uri() . '/assets/js/theme.js',
		array(),
		$version,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'beflex_enqueue_assets' );

/**
 * Register the theme block styles.
 *
 * Their CSS is in assets/scss/site/block/, in the file of each block.
 *
 * @since 5.0.0
 *
 * @return void
 */
function beflex_register_block_styles() {
	$styles = array(
		'core/group'      => array(
			'card' => __( 'Card', 'beflex' ),
		),
		'core/paragraph'  => array(
			'eyebrow'  => __( 'Eyebrow', 'beflex' ),
			'initials' => __( 'Initials', 'beflex' ),
		),
		'core/post-terms' => array(
			'pills' => __( 'Pills', 'beflex' ),
		),
	);

	foreach ( $styles as $block => $block_styles ) {
		foreach ( $block_styles as $name => $label ) {
			register_block_style(
				$block,
				array(
					'name'  => $name,
					'label' => $label,
				)
			);
		}
	}
}
add_action( 'init', 'beflex_register_block_styles' );

/**
 * Register the theme block pattern categories.
 *
 * The patterns themselves live in the patterns/ folder, which WordPress
 * registers on its own.
 *
 * @since 4.0.0
 *
 * @return void
 */
function beflex_register_block_pattern_categories() {
	$block_pattern_categories = array(
		'beflex-design' => array(
			'label'       => __( 'Design', 'beflex' ),
			'description' => __( 'Sections designed for the Beflex theme.', 'beflex' ),
		),
		'beflex-pages'  => array(
			'label'       => __( 'Pages', 'beflex' ),
			'description' => __( 'Complete pages ready to fill in: home, about, services and contact.', 'beflex' ),
		),
	);

	/**
	 * Filters the theme block pattern categories.
	 *
	 * @since 4.0.0
	 *
	 * @param array[] $block_pattern_categories {
	 *     An associative array of block pattern categories, keyed by category name.
	 *
	 *     @type array[] $properties {
	 *         An array of block category properties.
	 *
	 *         @type string $label       A human-readable label for the pattern category.
	 *         @type string $description A description of the pattern category.
	 *     }
	 * }
	 */
	$block_pattern_categories = apply_filters( 'beflex_block_pattern_categories', $block_pattern_categories );

	foreach ( $block_pattern_categories as $name => $properties ) {
		if ( ! WP_Block_Pattern_Categories_Registry::get_instance()->is_registered( $name ) ) {
			register_block_pattern_category( $name, $properties );
		}
	}
}
add_action( 'init', 'beflex_register_block_pattern_categories', 9 );

/*
 * Beflex 4.x compatibility.
 *
 * Sites and child themes made with Beflex 4.x keep working: see the
 * "Beflex 4.x compatibility" section of DESIGN.md.
 */

/**
 * Load the front-end script only where a legacy sticky header is displayed.
 *
 * Beflex 4.x headers carry the `header-sticky` class, fixed to the top of the
 * screen by assets/js/theme.js. Headers from Beflex 5 do not need any script.
 *
 * @since 5.0.0
 *
 * @param string $block_content The block content.
 * @return string The block content, unchanged.
 */
function beflex_enqueue_legacy_header_script( $block_content ) {
	if ( false !== strpos( $block_content, 'header-sticky' ) ) {
		wp_enqueue_script( 'beflex-script' );
	}
	return $block_content;
}
add_filter( 'render_block_core/group', 'beflex_enqueue_legacy_header_script' );
add_filter( 'render_block_core/columns', 'beflex_enqueue_legacy_header_script' );

/**
 * Add the `frontend` class to the body.
 *
 * Beflex 4.x sticky headers are fixed to the top of the screen only when the
 * body carries it, so that they stay in place in the Site Editor.
 *
 * @since 4.0.0
 *
 * @param string[] $classes Body classes.
 * @return string[] Body classes.
 */
function beflex_add_custom_classes_to_body( $classes ) {
	$classes[] = 'frontend';
	return $classes;
}
add_filter( 'body_class', 'beflex_add_custom_classes_to_body' );

/**
 * Bring back the theme fonts hidden by an old copy saved in Global Styles.
 *
 * When fonts are installed with the Font Library, WordPress saves a copy of
 * the theme fonts of that time in the site's Global Styles. That copy then
 * hides the fonts of later theme versions: sites that installed Lato and Open
 * Sans with Beflex 4.2 would lose Figtree. The fonts of the site are kept;
 * the theme fonts missing from them are added back.
 *
 * @since 5.0.0
 *
 * @param WP_Theme_JSON_Data $theme_json The site's Global Styles data.
 * @return WP_Theme_JSON_Data The data, with the missing theme fonts.
 */
function beflex_restore_theme_font_families( $theme_json ) {
	$data       = $theme_json->get_data();
	$site_fonts = $data['settings']['typography']['fontFamilies'] ?? array();

	if ( empty( $site_fonts ) ) {
		return $theme_json;
	}

	// The fonts may be grouped by origin (theme, custom): flatten them.
	if ( ! wp_is_numeric_array( $site_fonts ) ) {
		$site_fonts = array_merge( ...array_values( array_filter( $site_fonts, 'is_array' ) ) );
	}

	$theme_settings = WP_Theme_JSON_Resolver::get_theme_data()->get_settings();
	$theme_fonts    = $theme_settings['typography']['fontFamilies']['theme'] ?? array();
	$site_slugs     = wp_list_pluck( $site_fonts, 'slug' );
	$missing_fonts  = array();

	foreach ( $theme_fonts as $font ) {
		if ( ! in_array( $font['slug'], $site_slugs, true ) ) {
			$missing_fonts[] = $font;
		}
	}

	if ( empty( $missing_fonts ) ) {
		return $theme_json;
	}

	$data['settings']['typography']['fontFamilies'] = array_merge( $missing_fonts, $site_fonts );

	return new WP_Theme_JSON_Data( $data, 'custom' );
}
add_filter( 'wp_theme_json_data_user', 'beflex_restore_theme_font_families' );
