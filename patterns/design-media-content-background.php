<?php
/**
 * Title: Image and text on a surface
 * Slug: beflex/design-media-content-background
 * Categories: beflex-design, media
 * Keywords: media, image, text, about, presentation
 * Viewport width: 1400
 * Description: An image beside a title, a short text and a button, on a light surface with rounded corners.
 *
 * @package Beflex
 * @since 4.0.0
 */

?>
<!-- wp:media-text {"metadata":{"name":"<?php echo esc_attr_x( 'Image and text', 'Name of the image and text group', 'beflex' ); ?>"},"align":"wide","mediaType":"image","mediaWidth":55,"verticalAlignment":"center","style":{"border":{"radius":"var(--wp--custom--radius--large)"},"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}}},"backgroundColor":"accent-5"} -->
<div class="wp-block-media-text alignwide is-stacked-on-mobile is-vertically-aligned-center has-accent-5-background-color has-background" style="border-radius:var(--wp--custom--radius--large);padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40);grid-template-columns:55% auto"><figure class="wp-block-media-text__media"><img src="<?php echo esc_url( get_parent_theme_file_uri( 'assets/images/paysage.jpg' ) ); ?>" alt="<?php echo esc_attr_x( 'Snowy mountains at sunrise, mirrored in a still lake', 'Alt text of the landscape image', 'beflex' ); ?>"/></figure><div class="wp-block-media-text__content"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'A clear title for your section', 'beflex' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"accent-4"} -->
<p class="has-accent-4-color has-text-color"><?php esc_html_e( 'Introduce your company, a product or a project. Keep it short: two or three sentences are enough to make people want to know more.', 'beflex' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Learn more', 'beflex' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:media-text -->
