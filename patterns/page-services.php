<?php
/**
 * Title: Services page
 * Slug: beflex/page-services
 * Categories: beflex-pages
 * Keywords: services, offers, pricing, features
 * Block Types: core/post-content
 * Post Types: page, wp_template
 * Viewport width: 1400
 * Description: A services page: an introduction, the list of services, six strengths, three pricing plans, frequently asked questions and a call to action. Use it with the "Page without title" template.
 *
 * @package Beflex
 * @since 5.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Page introduction', 'Name of the page introduction group', 'beflex' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|40"}},"backgroundColor":"accent-5","layout":{"type":"constrained","contentSize":"820px"}} -->
<div class="wp-block-group alignfull has-accent-5-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:paragraph {"align":"center","className":"is-style-eyebrow"} -->
<p class="has-text-align-center is-style-eyebrow"><?php esc_html_e( 'Services', 'beflex' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"xxx-large"} -->
<h1 class="wp-block-heading has-text-align-center has-xxx-large-font-size"><?php esc_html_e( 'Everything you need to be online', 'beflex' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"accent-4","fontSize":"large"} -->
<p class="has-text-align-center has-accent-4-color has-text-color has-large-font-size"><?php esc_html_e( 'From the first sketch to daily support, we take care of your site so you can focus on your business.', 'beflex' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"beflex/services-list"} /-->

<!-- wp:pattern {"slug":"beflex/features-grid"} /-->

<!-- wp:pattern {"slug":"beflex/pricing-columns"} /-->

<!-- wp:pattern {"slug":"beflex/faq-split"} /-->

<!-- wp:pattern {"slug":"beflex/cta-image"} /-->
