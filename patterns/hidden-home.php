<?php
/**
 * Title: Blog home
 * Slug: beflex/hidden-home
 * Inserter: no
 * Template Types: home
 * Description: The content of the blog home template. It shows the title of the posts page, then the latest posts in a grid of cards.
 *
 * @package Beflex
 * @since 5.0.0
 */

// The posts page title when one is set in Settings > Reading, a generic title otherwise.
$beflex_posts_page = (int) get_option( 'page_for_posts' );
$beflex_blog_title = $beflex_posts_page ? get_the_title( $beflex_posts_page ) : __( 'Latest posts', 'beflex' );
?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"},"margin":{"top":"0"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:heading {"level":1,"align":"wide"} -->
<h1 class="wp-block-heading alignwide"><?php echo esc_html( $beflex_blog_title ); ?></h1>
<!-- /wp:heading -->

<!-- wp:pattern {"slug":"beflex/hidden-posts-grid"} /--></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
