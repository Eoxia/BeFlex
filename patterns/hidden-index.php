<?php
/**
 * Title: Blog
 * Slug: beflex/hidden-index
 * Inserter: no
 * Template Types: index, home
 * Description: The content of the index template. It shows the latest posts in a grid of cards.
 *
 * @package Beflex
 * @since 5.0.0
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"},"margin":{"top":"0"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:pattern {"slug":"beflex/hidden-posts-grid"} /--></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
