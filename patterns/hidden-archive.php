<?php
/**
 * Title: Archive
 * Slug: beflex/hidden-archive
 * Inserter: no
 * Template Types: archive, category, tag, author, date, taxonomy
 * Description: The content of the archive template. It shows the archive title and description above a grid of posts.
 *
 * @package Beflex
 * @since 5.0.0
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"},"margin":{"top":"0"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:query-title {"type":"archive"} /-->

<!-- wp:term-description {"textColor":"accent-4"} /--></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"beflex/hidden-posts-grid"} /--></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
