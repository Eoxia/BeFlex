<?php
/**
 * Title: Centered footer
 * Slug: beflex/footer-centered
 * Categories: footer
 * Keywords: footer, centered, navigation, simple, minimal
 * Block Types: core/template-part/footer
 * Viewport width: 1400
 * Description: A simple footer with the site title, the navigation menu and the credit, all centered.
 *
 * @package Beflex
 * @since 5.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Footer', 'Name of the footer group', 'beflex' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"},"border":{"top":{"color":"var:preset|color|accent-6","width":"1px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="border-top-color:var(--wp--preset--color--accent-6);border-top-width:1px;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:site-title {"level":0,"textAlign":"center"} /-->

<!-- wp:navigation {"overlayMenu":"never","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"fontSize":"small","layout":{"type":"flex","justifyContent":"center"}} /-->

<!-- wp:paragraph {"align":"center","textColor":"accent-4","fontSize":"small"} -->
<p class="has-text-align-center has-accent-4-color has-text-color has-small-font-size"><?php /* translators: %s: WordPress link. */ printf( esc_html__( 'Designed with %s', 'beflex' ), '<a href="' . esc_url( __( 'https://wordpress.org', 'beflex' ) ) . '" rel="nofollow">WordPress</a>' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
