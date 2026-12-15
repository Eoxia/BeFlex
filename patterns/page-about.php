<?php
/**
 * Title: About page
 * Slug: beflex/page-about
 * Categories: beflex-pages
 * Keywords: about, company, team, story, presentation
 * Block Types: core/post-content
 * Post Types: page, wp_template
 * Viewport width: 1400
 * Description: An about page: an introduction, the company story with an image, a statement, the working method, the team and a call to action. Use it with the "Page without title" template.
 *
 * @package Beflex
 * @since 5.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Page introduction', 'Name of the page introduction group', 'beflex' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|40"}},"backgroundColor":"accent-5","layout":{"type":"constrained","contentSize":"820px"}} -->
<div class="wp-block-group alignfull has-accent-5-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:paragraph {"align":"center","className":"is-style-eyebrow"} -->
<p class="has-text-align-center is-style-eyebrow"><?php esc_html_e( 'About us', 'beflex' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"xxx-large"} -->
<h1 class="wp-block-heading has-text-align-center has-xxx-large-font-size"><?php esc_html_e( 'We are here to make your website simple', 'beflex' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"accent-4","fontSize":"large"} -->
<p class="has-text-align-center has-accent-4-color has-text-color has-large-font-size"><?php esc_html_e( 'A small team of designers and developers who help businesses build sites they enjoy keeping alive.', 'beflex' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"beflex/about-split"} /-->

<!-- wp:pattern {"slug":"beflex/text-statement"} /-->

<!-- wp:pattern {"slug":"beflex/text-steps"} /-->

<!-- wp:pattern {"slug":"beflex/team-grid"} /-->

<!-- wp:pattern {"slug":"beflex/cta-banner"} /-->
