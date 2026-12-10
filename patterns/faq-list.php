<?php
/**
 * Title: Frequently asked questions
 * Slug: beflex/faq-list
 * Categories: text
 * Keywords: faq, questions, answers, help, accordion, details
 * Viewport width: 1400
 * Description: A centered title and five questions. Each answer opens when the question is clicked.
 *
 * @package Beflex
 * @since 5.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'FAQ', 'Name of the frequently asked questions group', 'beflex' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"align":"center","className":"is-style-eyebrow"} -->
<p class="has-text-align-center is-style-eyebrow"><?php esc_html_e( 'FAQ', 'beflex' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-text-align-center has-xx-large-font-size"><?php esc_html_e( 'Frequently asked questions', 'beflex' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'How long does it take to build a site?', 'beflex' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Most sites are ready in four to eight weeks, depending on the number of pages and how quickly the content is ready.', 'beflex' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Can I update the site myself?', 'beflex' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Yes. The site is built with blocks, and we show you how to edit your pages, add news and change images.', 'beflex' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Who hosts the site?', 'beflex' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'You choose. We can recommend a host, set everything up, or work with the one you already have.', 'beflex' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'What happens after the launch?', 'beflex' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'We stay available for questions, updates and new features. A maintenance plan is optional.', 'beflex' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'How much does it cost?', 'beflex' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'It depends on what you need. Tell us about your project and we send you a clear quote, free of charge.', 'beflex' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
