<?php
/**
 * Title: Contact page
 * Slug: beflex/page-contact
 * Categories: beflex-pages
 * Keywords: contact, address, phone, email, map, hours
 * Block Types: core/post-content
 * Post Types: page, wp_template
 * Viewport width: 1400
 * Description: A contact page: an introduction, the contact details with the opening hours, and frequently asked questions. Add a form from your form plugin where you need it. Use it with the "Page without title" template.
 *
 * @package Beflex
 * @since 5.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Page introduction', 'Name of the page introduction group', 'beflex' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|40"}},"backgroundColor":"accent-5","layout":{"type":"constrained","contentSize":"820px"}} -->
<div class="wp-block-group alignfull has-accent-5-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:paragraph {"align":"center","className":"is-style-eyebrow"} -->
<p class="has-text-align-center is-style-eyebrow"><?php esc_html_e( 'Contact', 'beflex' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"xxx-large"} -->
<h1 class="wp-block-heading has-text-align-center has-xxx-large-font-size"><?php esc_html_e( 'Let’s get in touch', 'beflex' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"accent-4","fontSize":"large"} -->
<p class="has-text-align-center has-accent-4-color has-text-color has-large-font-size"><?php esc_html_e( 'A question, a project, a quote? Write to us or call us: we answer every message within two working days.', 'beflex' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"beflex/contact-split"} /-->

<!-- wp:pattern {"slug":"beflex/contact-details"} /-->

<!-- wp:pattern {"slug":"beflex/faq-list"} /-->
