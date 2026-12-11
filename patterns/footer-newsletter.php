<?php
/**
 * Title: Footer, newsletter and columns
 * Slug: metis/footer-newsletter
 * Categories: footer
 * Block Types: core/template-part/footer
 *
 * @package metis
 */

?>
<!-- wp:group {"tagName":"footer","metadata":{"name":"<?php echo esc_html_x( 'Footer, newsletter and columns', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|70"}},"layout":{"type":"constrained"}} -->
<footer class="wp-block-group" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:pattern {"slug":"metis/footer-newsletter-card"} /-->

<!-- wp:columns {"verticalAlignment":"bottom","align":"wide"} -->
<div class="wp-block-columns alignwide are-vertically-aligned-bottom"><!-- wp:column {"verticalAlignment":"bottom","width":""} -->
<div class="wp-block-column is-vertically-aligned-bottom"><!-- wp:site-title {"level":0,"style":{"typography":{"lineHeight":"0.9"}},"fontSize":"4-x-large"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom","width":""} -->
<div class="wp-block-column is-vertically-aligned-bottom"><!-- wp:columns {"verticalAlignment":"bottom","align":"wide","style":{"spacing":{"blockGap":{"left":"0"},"margin":{"bottom":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-bottom" style="margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:column {"width":""} -->
<div class="wp-block-column"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Title and Nav Wrapper', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow","fontSize":"x-small"} -->
<p class="is-style-eyebrow has-x-small-font-size"><?php esc_html_e( 'Menu', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:navigation {"ariaLabel":"<?php echo esc_attr_x( 'Footer', 'Name of the navigation displayed in the footer', 'metis' ); ?>","overlayMenu":"never","style":{"typography":{"fontWeight":"600","lineHeight":"1.2"},"spacing":{"blockGap":"0"}},"fontSize":"x-large","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'About', 'metis' ); ?>","url":"#"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Matches', 'metis' ); ?>","url":"#"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Notes', 'metis' ); ?>","url":"#"} /-->
<!-- /wp:navigation --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":""} -->
<div class="wp-block-column"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Title and Nav Wrapper', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow","fontSize":"x-small"} -->
<p class="is-style-eyebrow has-x-small-font-size"><?php esc_html_e( 'Social', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:navigation {"ariaLabel":"<?php echo esc_attr_x( 'Social', 'Name of the social links navigation displayed in the footer', 'metis' ); ?>","overlayMenu":"never","style":{"typography":{"fontWeight":"600"},"spacing":{"blockGap":"var:preset|spacing|20"}},"fontSize":"medium","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'About', 'metis' ); ?>","url":"#"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Patterns', 'metis' ); ?>","url":"#"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Templates', 'metis' ); ?>","url":"#"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Variations', 'metis' ); ?>","url":"#"} /-->
<!-- /wp:navigation --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"verticalAlignment":"bottom","align":"wide","style":{"spacing":{"blockGap":{"left":"0"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-bottom"><!-- wp:column {"width":""} -->
<div class="wp-block-column"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Credits', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|20"}},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase"}},"fontSize":"x-small"} -->
<p class="has-x-small-font-size" style="text-transform:uppercase"><?php printf( /* translators: Designed with WordPress. %s: WordPress link. */ esc_html__( 'Designed with %s', 'metis' ), '<a href="' . esc_url( __( 'https://wordpress.org', 'metis' ) ) . '" rel="nofollow">WordPress</a>' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":""} -->
<div class="wp-block-column"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Back to Top', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|20"}},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase"}},"fontSize":"x-small"} -->
<p class="has-x-small-font-size" style="text-transform:uppercase">▲</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase"}},"fontSize":"x-small"} -->
<p class="has-x-small-font-size" style="text-transform:uppercase"><a href="#top"><?php esc_html_e( 'Back to top', 'metis' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></footer>
<!-- /wp:group -->
