<?php
/**
 * Title: Latest posts on their images
 * Slug: beflex/query-background
 * Categories: query, posts
 * Keywords: posts, blog, news, latest, cover
 * Block Types: core/query
 * Viewport width: 1400
 * Description: The two latest posts side by side, each one written on its featured image.
 *
 * @package Beflex
 * @since 4.0.0
 */

?>
<!-- wp:query {"metadata":{"name":"<?php echo esc_attr_x( 'Latest posts', 'Name of the latest posts group', 'beflex' ); ?>"},"query":{"perPage":2,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"20rem"}} -->
<!-- wp:cover {"useFeaturedImage":true,"dimRatio":60,"overlayColor":"contrast","isUserOverlayColor":true,"minHeight":360,"contentPosition":"bottom left","style":{"border":{"radius":"var(--wp--custom--radius--medium)"},"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}},"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"textColor":"base","layout":{"type":"default"}} -->
<div class="wp-block-cover has-custom-content-position is-position-bottom-left has-base-color has-text-color has-link-color" style="border-radius:var(--wp--custom--radius--medium);padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40);min-height:360px"><span aria-hidden="true" class="wp-block-cover__background has-contrast-background-color has-background-dim-60 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:post-date {"style":{"color":{"text":"var:preset|color|base"}}} /-->

<!-- wp:post-title {"isLink":true,"fontSize":"x-large","style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}}}} /--></div></div>
<!-- /wp:cover -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->
