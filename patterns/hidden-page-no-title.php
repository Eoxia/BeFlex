<?php
/**
 * Title: Page without title
 * Slug: beflex/hidden-page-no-title
 * Inserter: no
 * Template Types: page
 * Description: The content of the "Page without title" template. The page content starts right below the header, with no title and no space, for pages built from full-width sections.
 *
 * @package Beflex
 * @since 5.0.0
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0"}}},"layout":{"type":"default"}} -->
<main class="wp-block-group" style="margin-top:0"><!-- wp:post-content {"align":"full","layout":{"type":"constrained"}} /--></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
