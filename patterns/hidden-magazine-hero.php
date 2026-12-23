<?php
/**
 * Title: Magazine, hero
 * Slug: metis/hidden-magazine-hero
 * Inserter: no
 * Description: The hero of the Magazine template and page.
 *
 * @package metis
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Hero Block Wrapper', 'Name of a Group block', 'metis' ); ?>"},"align":"full","style":{"spacing":{"margin":{"top":"-3.5rem"}},"@tablet":{"spacing":{"margin":{"top":"-2rem"}}},"@mobile":{"spacing":{"margin":{"top":"-2rem"}}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:-3.5rem"><!-- wp:heading {"level":1,"align":"full","style":{"typography":{"lineHeight":"0.8","letterSpacing":"-1rem","textAlign":"center"},"@mobile":{"typography":{"letterSpacing":"-0.05rem","textAlign":"center"}}},"fitText":true} -->
<h1 class="wp-block-heading has-text-align-center alignfull has-fit-text" style="letter-spacing:-1rem;line-height:0.8"><?php esc_html_e( 'Almanac', 'metis' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Issue Detail Wrapper', 'Name of a Group block', 'metis' ); ?>"},"align":"wide","style":{"spacing":{"padding":{"top":"0","bottom":"0"},"margin":{"top":"-2.5rem","bottom":"0"}},"@tablet":{"spacing":{"margin":{"top":"-2rem"}}},"@mobile":{"spacing":{"margin":{"top":"-2rem"}}}},"layout":{"type":"constrained","justifyContent":"right"}} -->
<div class="wp-block-group alignwide" style="margin-top:-2.5rem;margin-bottom:0;padding-top:0;padding-bottom:0"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Issue Detail', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|20"},"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|20","right":"var:preset|spacing|20"},"margin":{"top":"0","bottom":"0"}},"@tablet":{"spacing":{"padding":{"right":"var:preset|spacing|30","left":"var:preset|spacing|30"}}},"@mobile":{"spacing":{"blockGap":{"left":"var:preset|spacing|20"},"padding":{"right":"var:preset|spacing|30","left":"var:preset|spacing|30"}}}},"backgroundColor":"accent-3","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group has-accent-3-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--20)"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Issue Info', 'Name of a Paragraph block', 'metis' ); ?>"},"className":"is-style-eyebrow","style":{"@mobile":{"typography":{"fontSize":"var:preset|font-size|x-small"}}}} -->
<p class="is-style-eyebrow"><?php esc_html_e( 'Issue No. 12 · Winter', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Line Row', 'Name of a Group block', 'metis' ); ?>"},"style":{"layout":{"selfStretch":"fill","flexSize":null},"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"},"margin":{"top":"0","bottom":"0"}},"dimensions":{"minHeight":"10px"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
<div class="wp-block-group" style="min-height:10px;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)"><!-- wp:separator {"style":{"layout":{"selfStretch":"fill","flexSize":null}},"backgroundColor":"base"} -->
<hr class="wp-block-separator has-text-color has-base-color has-alpha-channel-opacity has-base-background-color has-background"/>
<!-- /wp:separator --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Issue Info', 'Name of a Paragraph block', 'metis' ); ?>"},"className":"is-style-eyebrow","style":{"@mobile":{"typography":{"fontSize":"var:preset|font-size|x-small"}}}} -->
<p class="is-style-eyebrow"><?php esc_html_e( 'A quarterly from Landmark', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Categories', 'Name of a Group block', 'metis' ); ?>","blockVisibility":{"viewport":{"tablet":false,"mobile":false}}},"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"},"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Link', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"typography":{"fontStyle":"normal","fontWeight":"600"}},"fontSize":"small","fontFamily":"openrunde"} -->
<p class="has-openrunde-font-family has-small-font-size" style="font-style:normal;font-weight:600"><a href="#"><?php esc_html_e( 'All', 'metis' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:categories {"align":"wide"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
