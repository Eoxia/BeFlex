<?php
/**
 * Title: Questions beside a title
 * Slug: beflex/faq-split
 * Categories: text, contact
 * Keywords: faq, questions, answers, help, contact, columns
 * Viewport width: 1400
 * Description: A title, a text and a contact button on the left, and four questions that open on click on the right.
 *
 * @package Beflex
 * @since 5.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'FAQ', 'Name of the frequently asked questions group', 'beflex' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"40%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:heading {"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'Any questions?', 'beflex' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"accent-4"} -->
<p class="has-accent-4-color has-text-color"><?php esc_html_e( 'Here are the questions we hear most often. Can’t find your answer? Write to us.', 'beflex' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Contact us', 'beflex' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"60%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column" style="flex-basis:60%"><!-- wp:details -->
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
<!-- /wp:details --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
