<?php
/**
 * Title: Mobile menu overlay
 * Slug: beflex/navigation-overlay
 * Categories: navigation
 * Keywords: menu, mobile, overlay, navigation
 * Block Types: core/template-part/navigation-overlay
 * Viewport width: 400
 * Description: The menu shown full screen on small screens: the site logo and title with the close button, the menu in large type, then the site tagline and the night mode button.
 *
 * @package Beflex
 * @since 5.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Mobile menu', 'Name of the navigation overlay group', 'beflex' ); ?>"},"className":"beflex-overlay","style":{"dimensions":{"minHeight":"100dvh"},"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|40","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|60"}},"backgroundColor":"base","textColor":"contrast","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","verticalAlignment":"space-between","flexWrap":"nowrap"}} -->
<div class="wp-block-group beflex-overlay has-contrast-color has-base-background-color has-text-color has-background" style="min-height:100dvh;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":36} /-->

<!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->

<!-- wp:navigation-overlay-close /--></div>
<!-- /wp:group -->

<!-- wp:navigation {"overlayMenu":"never","showSubmenuIcon":false,"submenuVisibility":"always","className":"beflex-overlay__menu","style":{"typography":{"fontWeight":"500","letterSpacing":"-0.02em","lineHeight":"1.15"},"spacing":{"blockGap":"var:preset|spacing|30"}},"fontSize":"xx-large","layout":{"type":"flex","orientation":"vertical"}} /-->

<!-- wp:group {"className":"beflex-overlay__footer","style":{"border":{"top":{"color":"var:preset|color|accent-6","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group beflex-overlay__footer" style="border-top-color:var(--wp--preset--color--accent-6);border-top-width:1px;padding-top:var(--wp--preset--spacing--40)"><!-- wp:site-tagline {"textColor":"accent-4","fontSize":"small"} /-->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"tagName":"button","className":"is-style-night-mode"} -->
<div class="wp-block-button is-style-night-mode"><button type="button" class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Night mode', 'beflex' ); ?></button></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
