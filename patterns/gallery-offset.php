<?php
/**
 * Title: Offset images
 * Slug: beflex/gallery-offset
 * Categories: gallery, media
 * Keywords: gallery, images, photos, offset, columns, mosaic
 * Viewport width: 1400
 * Description: Three tall images with rounded corners in a wide row. The middle one sits lower, for a lighter look.
 *
 * @package Beflex
 * @since 5.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Gallery', 'Name of the gallery group', 'beflex' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"isStackedOnMobile":false,"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}}} -->
<div class="wp-block-columns alignwide is-not-stacked-on-mobile"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"aspectRatio":"3/4","scale":"cover","sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"var(--wp--custom--radius--large)"}}} -->
<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_parent_theme_file_uri( 'assets/images/ceramics.jpg' ) ); ?>" alt="<?php echo esc_attr_x( 'Rows of white ribbed ceramic pots', 'Alt text of the ceramics image', 'beflex' ); ?>" style="border-radius:var(--wp--custom--radius--large);aspect-ratio:3/4;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"padding":{"top":"var:preset|spacing|70"}}}} -->
<div class="wp-block-column" style="padding-top:var(--wp--preset--spacing--70)"><!-- wp:image {"aspectRatio":"3/4","scale":"cover","sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"var(--wp--custom--radius--large)"}}} -->
<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_parent_theme_file_uri( 'assets/images/studio-wall.jpg' ) ); ?>" alt="<?php echo esc_attr_x( 'A creative corner with a lamp, plants and drawings pinned on a white wall', 'Alt text of the studio wall image', 'beflex' ); ?>" style="border-radius:var(--wp--custom--radius--large);aspect-ratio:3/4;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"aspectRatio":"3/4","scale":"cover","sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"var(--wp--custom--radius--large)"}}} -->
<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_parent_theme_file_uri( 'assets/images/plant.jpg' ) ); ?>" alt="<?php echo esc_attr_x( 'A green leafy plant in a pot', 'Alt text of the plant image', 'beflex' ); ?>" style="border-radius:var(--wp--custom--radius--large);aspect-ratio:3/4;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
