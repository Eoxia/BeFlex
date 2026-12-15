<?php
/**
 * Title: Latest posts
 * Slug: beflex/query-standard
 * Categories: query, posts
 * Keywords: posts, blog, news, latest
 * Block Types: core/query
 * Viewport width: 1400
 * Description: The three latest posts in a row of cards. Each card has the featured image, the date, the title and the excerpt.
 *
 * @package Beflex
 * @since 4.0.0
 */

?>
<!-- wp:query {"metadata":{"name":"<?php echo esc_attr_x( 'Latest posts', 'Name of the latest posts group', 'beflex' ); ?>"},"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Post card', 'Name of the group holding a post in a list', 'beflex' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}}} /-->

<!-- wp:post-date /-->

<!-- wp:post-title {"isLink":true,"fontSize":"large"} /-->

<!-- wp:post-excerpt {"excerptLength":20} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->
