<?php
/**
 * Title: Three columns with round images
 * Slug: beflex/design-columns-media
 * Categories: beflex-design, columns
 * Keywords: columns, features, services, images
 * Viewport width: 1400
 * Description: Three columns side by side. Each one has a round image, a title, a short text and a link button.
 *
 * @package Beflex
 * @since 4.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Three columns', 'Name of the three columns group', 'beflex' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50","top":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column"><!-- wp:image {"width":"120px","aspectRatio":"1","scale":"cover","sizeSlug":"medium","linkDestination":"none","align":"center","className":"is-style-rounded"} -->
<figure class="wp-block-image aligncenter size-medium is-resized is-style-rounded"><img src="<?php echo esc_url( get_parent_theme_file_uri( 'assets/images/thumbnail.jpg' ) ); ?>" alt="<?php echo esc_attr_x( 'A small green hummingbird on a branch', 'Alt text of the round image', 'beflex' ); ?>" style="aspect-ratio:1;object-fit:cover;width:120px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"textAlign":"center","level":3} -->
<h3 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Simple', 'beflex' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"accent-4"} -->
<p class="has-text-align-center has-accent-4-color has-text-color"><?php esc_html_e( 'Describe one of your services or one of your strengths in a few words.', 'beflex' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Learn more', 'beflex' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column"><!-- wp:image {"width":"120px","aspectRatio":"1","scale":"cover","sizeSlug":"medium","linkDestination":"none","align":"center","className":"is-style-rounded"} -->
<figure class="wp-block-image aligncenter size-medium is-resized is-style-rounded"><img src="<?php echo esc_url( get_parent_theme_file_uri( 'assets/images/thumbnail.jpg' ) ); ?>" alt="<?php echo esc_attr_x( 'A small green hummingbird on a branch', 'Alt text of the round image', 'beflex' ); ?>" style="aspect-ratio:1;object-fit:cover;width:120px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"textAlign":"center","level":3} -->
<h3 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Flexible', 'beflex' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"accent-4"} -->
<p class="has-text-align-center has-accent-4-color has-text-color"><?php esc_html_e( 'Describe one of your services or one of your strengths in a few words.', 'beflex' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Learn more', 'beflex' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column"><!-- wp:image {"width":"120px","aspectRatio":"1","scale":"cover","sizeSlug":"medium","linkDestination":"none","align":"center","className":"is-style-rounded"} -->
<figure class="wp-block-image aligncenter size-medium is-resized is-style-rounded"><img src="<?php echo esc_url( get_parent_theme_file_uri( 'assets/images/thumbnail.jpg' ) ); ?>" alt="<?php echo esc_attr_x( 'A small green hummingbird on a branch', 'Alt text of the round image', 'beflex' ); ?>" style="aspect-ratio:1;object-fit:cover;width:120px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"textAlign":"center","level":3} -->
<h3 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Reliable', 'beflex' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"accent-4"} -->
<p class="has-text-align-center has-accent-4-color has-text-color"><?php esc_html_e( 'Describe one of your services or one of your strengths in a few words.', 'beflex' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Learn more', 'beflex' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
