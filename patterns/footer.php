<?php
/**
 * Title: Footer, watermark on gradient
 * Slug: metis/footer
 * Inserter: no
 *
 * @package metis
 */

?>
<!-- wp:group {"tagName":"footer","metadata":{"name":"<?php echo esc_html_x( 'Footer, watermark on gradient', 'Name of a Group block', 'metis' ); ?>"},"className":"clip-overflow","style":{"spacing":{"padding":{"top":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}},"background":{"gradient":"var:preset|gradient|gradient-8"}},"layout":{"type":"constrained"}} -->
<footer class="wp-block-group clip-overflow" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70)"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:navigation {"overlayMenu":"never","style":{"typography":{"fontWeight":"600"},"spacing":{"blockGap":"0"},"@mobile":{"spacing":{"blockGap":"var:preset|spacing|20"},"layout":{"orientation":"horizontal"}}},"fontSize":"small","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'About', 'metis' ); ?>","url":"#"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Patterns', 'metis' ); ?>","url":"#"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Templates', 'metis' ); ?>","url":"#"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Variations', 'metis' ); ?>","url":"#"} /-->
<!-- /wp:navigation --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"66.66%"} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","lineHeight":"1.3","letterSpacing":"-0.02em"}},"fontSize":"large","fontFamily":"openrunde"} -->
<p class="has-openrunde-font-family has-large-font-size" style="font-weight:600;line-height:1.3;letter-spacing:-0.02em"><?php esc_html_e( 'A place of your own, for work that keeps changing shape. You find your way without a complete map—reading the moment, making something from what’s at hand, and keeping the record where you can return to it.', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Last line', 'Name of a Group block', 'metis' ); ?>"},"align":"wide","className":"on-top","style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide on-top" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Top', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|20"}}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase"}},"fontSize":"x-small"} -->
<p class="has-x-small-font-size" style="text-transform:uppercase">▲</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase"}},"fontSize":"x-small"} -->
<p class="has-x-small-font-size" style="text-transform:uppercase"><a href="#top"><?php esc_html_e( 'Back to top', 'metis' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Credits', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|20"}}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase"}},"fontSize":"x-small"} -->
<p class="has-x-small-font-size" style="text-transform:uppercase"><?php printf( /* translators: Designed with WordPress. %s: WordPress link. */ esc_html__( 'Designed with %s', 'metis' ), '<a href="' . esc_url( __( 'https://wordpress.org', 'metis' ) ) . '" rel="nofollow">WordPress</a>' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Site Title + Fit Text', 'Name of a Paragraph block', 'metis' ); ?>","bindings":{"content":{"source":"metis/site-title"}}},"align":"full","style":{"typography":{"fontStyle":"normal","fontWeight":"600","lineHeight":"1"},"spacing":{"margin":{"bottom":"-0.25em"}},"elements":{"link":{"color":{"text":"var:preset|color|accent-6"}}}},"textColor":"accent-6","fontFamily":"openrunde","fitText":true} -->
<p class="alignfull has-fit-text has-accent-6-color has-text-color has-link-color has-openrunde-font-family" style="margin-bottom:-0.25em;font-style:normal;font-weight:600;line-height:1"><?php esc_html_e( 'Mētis', 'metis' ); ?></p>
<!-- /wp:paragraph --></footer>
<!-- /wp:group -->
