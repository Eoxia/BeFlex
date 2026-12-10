<?php
/**
 * Title: Three pricing plans
 * Slug: beflex/pricing-columns
 * Categories: services, call-to-action
 * Keywords: pricing, plans, prices, offers, subscription, packages
 * Viewport width: 1400
 * Description: A centered title and three plans side by side. Each plan has a name, a price, a short text, a list of features and a button. The middle plan stands out on a dark background.
 *
 * @package Beflex
 * @since 5.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Pricing', 'Name of the pricing group', 'beflex' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"640px"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"align":"center","className":"is-style-eyebrow"} -->
<p class="has-text-align-center is-style-eyebrow"><?php esc_html_e( 'Pricing', 'beflex' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-text-align-center has-xx-large-font-size"><?php esc_html_e( 'Simple and transparent prices', 'beflex' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"accent-4"} -->
<p class="has-text-align-center has-accent-4-color has-text-color"><?php esc_html_e( 'No hidden fees. Change plan or stop at any time.', 'beflex' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-card","style":{"dimensions":{"minHeight":"100%"},"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group is-style-card" style="min-height:100%"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Starter', 'beflex' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"650","lineHeight":"1"}},"fontSize":"xx-large"} -->
<p class="has-xx-large-font-size" style="font-weight:650;line-height:1"><?php echo esc_html_x( '€19', 'Example of a monthly price', 'beflex' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'per month, for a simple showcase site.', 'beflex' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"style":{"layout":{"selfStretch":"fill","flexSize":null}}} -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php esc_html_e( 'Up to five pages', 'beflex' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Hosting and updates', 'beflex' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Email support', 'beflex' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"width":100,"className":"is-style-outline"} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Choose this plan', 'beflex' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-card","style":{"dimensions":{"minHeight":"100%"},"spacing":{"blockGap":"var:preset|spacing|30"},"border":{"color":"var:preset|color|contrast"}},"backgroundColor":"contrast","textColor":"base","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group is-style-card has-border-color has-base-color has-contrast-background-color has-text-color has-background" style="border-color:var(--wp--preset--color--contrast);min-height:100%"><!-- wp:heading {"level":3,"textColor":"base","fontSize":"large"} -->
<h3 class="wp-block-heading has-base-color has-text-color has-large-font-size"><?php esc_html_e( 'Business', 'beflex' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"650","lineHeight":"1"}},"fontSize":"xx-large"} -->
<p class="has-xx-large-font-size" style="font-weight:650;line-height:1"><?php echo esc_html_x( '€49', 'Example of a monthly price', 'beflex' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"accent-6","fontSize":"small"} -->
<p class="has-accent-6-color has-text-color has-small-font-size"><?php esc_html_e( 'per month, for a site that grows with you.', 'beflex' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"style":{"layout":{"selfStretch":"fill","flexSize":null}}} -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php esc_html_e( 'Unlimited pages and blog', 'beflex' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Hosting, updates and backups', 'beflex' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Phone and email support', 'beflex' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"width":100} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Choose this plan', 'beflex' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-card","style":{"dimensions":{"minHeight":"100%"},"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group is-style-card" style="min-height:100%"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Shop', 'beflex' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"650","lineHeight":"1"}},"fontSize":"xx-large"} -->
<p class="has-xx-large-font-size" style="font-weight:650;line-height:1"><?php echo esc_html_x( '€89', 'Example of a monthly price', 'beflex' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'per month, to sell your products online.', 'beflex' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"style":{"layout":{"selfStretch":"fill","flexSize":null}}} -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php esc_html_e( 'Everything in Business', 'beflex' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Product catalog and cart', 'beflex' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Secure online payment', 'beflex' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"width":100,"className":"is-style-outline"} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Choose this plan', 'beflex' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
