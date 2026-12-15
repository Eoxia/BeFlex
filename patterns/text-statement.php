<?php
/**
 * Title: Large statement
 * Slug: beflex/text-statement
 * Categories: text, about
 * Keywords: statement, mission, quote, values, centered
 * Viewport width: 1400
 * Description: A short label and one large centered sentence, to state a mission or a conviction.
 *
 * @package Beflex
 * @since 5.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Statement', 'Name of the statement group', 'beflex' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained","contentSize":"960px"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:paragraph {"align":"center","className":"is-style-eyebrow"} -->
<p class="has-text-align-center is-style-eyebrow"><?php esc_html_e( 'Our mission', 'beflex' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.3","fontWeight":"500","letterSpacing":"-0.02em"}},"fontSize":"xx-large"} -->
<p class="has-text-align-center has-xx-large-font-size" style="font-weight:500;letter-spacing:-0.02em;line-height:1.3"><?php esc_html_e( 'We believe a good website is one you enjoy keeping alive: clear, fast and easy to update.', 'beflex' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
