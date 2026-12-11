<?php
/**
 * Title: Hero with a background image
 * Slug: beflex/hero-cover
 * Categories: banner
 * Keywords: hero, banner, cover, introduction, home
 * Viewport width: 1400
 * Description: A full-width image with a dark overlay. A short label, a large title, an introduction and two buttons sit on the left.
 *
 * @package Beflex
 * @since 5.0.0
 */

?>
<!-- wp:cover {"metadata":{"name":"<?php echo esc_attr_x( 'Hero', 'Name of the hero group', 'beflex' ); ?>"},"url":"<?php echo esc_url( get_parent_theme_file_uri( 'assets/images/misty-lakes.jpg' ) ); ?>","alt":"<?php echo esc_attr_x( 'Two small mountain lakes in a forest, under the fog', 'Alt text of the misty lakes image', 'beflex' ); ?>","dimRatio":60,"overlayColor":"contrast","isUserOverlayColor":true,"minHeight":75,"minHeightUnit":"vh","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-cover alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);min-height:75vh"><img class="wp-block-cover__image-background" alt="<?php echo esc_attr_x( 'Two small mountain lakes in a forest, under the fog', 'Alt text of the misty lakes image', 'beflex' ); ?>" src="<?php echo esc_url( get_parent_theme_file_uri( 'assets/images/misty-lakes.jpg' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-contrast-background-color has-background-dim-60 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained","contentSize":"760px","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"base"} -->
<p class="is-style-eyebrow has-base-color has-text-color"><?php esc_html_e( 'Welcome', 'beflex' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"textColor":"base","fontSize":"xxx-large"} -->
<h1 class="wp-block-heading has-base-color has-text-color has-xxx-large-font-size"><?php esc_html_e( 'A clear promise in a few words', 'beflex' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"base","fontSize":"large"} -->
<p class="has-base-color has-text-color has-large-font-size"><?php esc_html_e( 'Say who you are, what you do and for whom. One or two sentences are enough to make visitors want to scroll down.', 'beflex' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Get started', 'beflex' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"textColor":"base","className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-base-color has-text-color wp-element-button"><?php esc_html_e( 'Learn more', 'beflex' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
