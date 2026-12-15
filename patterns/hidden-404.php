<?php
/**
 * Title: Page not found
 * Slug: beflex/hidden-404
 * Inserter: no
 * Template Types: 404
 * Description: The content of the 404 template. It shows a large heading, a short message, a search field and a link back to the home page.
 *
 * @package Beflex
 * @since 5.0.0
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|80"},"margin":{"top":"0"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained","contentSize":"560px"}} -->
<main class="wp-block-group" style="margin-top:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"textColor":"primary","fontSize":"small"} -->
<p class="has-primary-color has-text-color has-small-font-size" style="font-weight:600"><?php esc_html_e( 'Error 404', 'beflex' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"fontSize":"xxx-large"} -->
<h1 class="wp-block-heading has-xxx-large-font-size"><?php esc_html_e( 'Page not found', 'beflex' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"accent-4","fontSize":"large"} -->
<p class="has-accent-4-color has-text-color has-large-font-size"><?php esc_html_e( 'The page you are looking for does not exist or has moved. Try a search, or go back to the home page.', 'beflex' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'Search form label', 'beflex' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr_x( 'Search…', 'Search field placeholder', 'beflex' ); ?>","buttonText":"<?php echo esc_attr_x( 'Search', 'Search button text', 'beflex' ); ?>"} /-->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the home page', 'beflex' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
