<?php
/**
 * Title: Footer, tagline and pill bar
 * Slug: metis/footer-tagline
 * Categories: footer
 * Block Types: core/template-part/footer
 *
 * @package metis
 */

?>
<!-- wp:group {"tagName":"footer","metadata":{"name":"<?php echo esc_html_x( 'Footer, tagline and pill bar', 'Name of a Group block', 'metis' ); ?>"},"style":{"border":{"right":{"color":"var:preset|color|base","width":"10px"},"bottom":{"color":"var:preset|color|base","width":"10px"},"left":{"color":"var:preset|color|base","width":"10px"}},"spacing":{"blockGap":"var:preset|spacing|80","padding":{"bottom":"var:preset|spacing|50"}},"@tablet":{"border":{"width":"0px","style":"none"}},"@mobile":{"border":{"width":"0px","style":"none"}},"background":{"gradient":"var:preset|gradient|gradient-8"}},"layout":{"type":"constrained"}} -->
<footer class="wp-block-group" style="border-right-color:var(--wp--preset--color--base);border-right-width:10px;border-bottom-color:var(--wp--preset--color--base);border-bottom-width:10px;border-left-color:var(--wp--preset--color--base);border-left-width:10px;padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--70);margin-bottom:var(--wp--preset--spacing--70)"><!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"></div>
<!-- /wp:column -->

<!-- wp:column {"width":"66.66%"} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Title Wrapper', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0,"fontSize":"large"} /-->

<!-- wp:paragraph {"className":"text-balance","style":{"typography":{"fontWeight":"600","lineHeight":"1.3","letterSpacing":"-0.02em"},"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","fontSize":"large","fontFamily":"openrunde"} -->
<p class="text-balance has-accent-4-color has-text-color has-link-color has-openrunde-font-family has-large-font-size" style="font-weight:600;line-height:1.3;letter-spacing:-0.02em"><?php esc_html_e( 'A place of your own, for work that keeps changing shape. You find your way without a complete map—reading the moment, making something from what’s at hand, and keeping a record you can return to.', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Pill Bar', 'Name of a Group block', 'metis' ); ?>"},"align":"wide","style":{"border":{"radius":{"topLeft":"20px","topRight":"20px","bottomLeft":"20px","bottomRight":"20px"}},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40","margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}},"elements":{"link":{"color":{"text":"var:preset|color|accent-4"},":hover":{"color":{"text":"var:preset|color|contrast"}}}},"shadow":"var:preset|shadow|shadow-1"},"backgroundColor":"base-2","textColor":"accent-4","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide has-accent-4-color has-base-2-background-color has-text-color has-background has-link-color" style="border-top-left-radius:20px;border-top-right-radius:20px;border-bottom-left-radius:20px;border-bottom-right-radius:20px;margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--60);padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40);box-shadow:var(--wp--preset--shadow--shadow-1)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Logo and nav', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":48,"shouldSyncIcon":true} /-->

<!-- wp:navigation {"ariaLabel":"<?php echo esc_attr_x( 'Footer', 'Name of the navigation displayed in the footer', 'metis' ); ?>","overlayMenu":"never","style":{"typography":{"textTransform":"uppercase","fontStyle":"normal","fontWeight":"600"}},"fontSize":"x-small","layout":{"type":"flex","flexWrap":"wrap"}} -->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'About', 'metis' ); ?>","url":"#"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Patterns', 'metis' ); ?>","url":"#"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Templates', 'metis' ); ?>","url":"#"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Variations', 'metis' ); ?>","url":"#"} /-->
<!-- /wp:navigation --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Last line', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|20"}}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Top', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|20"}}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase"}},"fontSize":"x-small"} -->
<p class="has-x-small-font-size" style="text-transform:uppercase">▲</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase"}},"fontSize":"x-small"} -->
<p class="has-x-small-font-size" style="text-transform:uppercase"><a href="#top"><?php esc_html_e( 'Back to top', 'metis' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Credits', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|20"}}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase"}},"fontSize":"x-small"} -->
<p class="has-x-small-font-size" style="text-transform:uppercase">·</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase"}},"fontSize":"x-small"} -->
<p class="has-x-small-font-size" style="text-transform:uppercase"><?php printf( /* translators: Designed with WordPress. %s: WordPress link. */ esc_html__( 'Designed with %s', 'metis' ), '<a href="' . esc_url( __( 'https://wordpress.org', 'metis' ) ) . '" rel="nofollow">WordPress</a>' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></footer>
<!-- /wp:group -->
