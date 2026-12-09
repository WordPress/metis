<?php
/**
 * Title: 404
 * Slug: metis/404
 * Inserter: no
 *
 * @package metis
 */

?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_html_x( 'Masthead with Gradient', 'Name of a Group block', 'metis' ); ?>"},"align":"full","className":"is-style-gradient-flow","style":{"spacing":{"blockGap":"0"},"border":{"top":{"color":"var:preset|color|theme-1","width":"10px"},"right":{"color":"var:preset|color|theme-1","width":"10px"},"left":{"color":"var:preset|color|theme-1","width":"10px"}},"@mobile":{"border":{"width":"0px","style":"none"}},"@tablet":{"border":{"width":"0px","style":"none"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull is-style-gradient-flow" style="border-top-color:var(--wp--preset--color--theme-1);border-top-width:10px;border-right-color:var(--wp--preset--color--theme-1);border-right-width:10px;border-left-color:var(--wp--preset--color--theme-1);border-left-width:10px"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Header Wrapper', 'Name of a Group block', 'metis' ); ?>"},"align":"wide","className":"on-top","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide on-top" style="padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:template-part {"slug":"header-a"} /--></div>
<!-- /wp:group -->

<!-- wp:heading {"align":"wide","style":{"elements":{"link":{"color":{"text":"var:preset|color|theme-1"}}},"typography":{"lineHeight":"0.65"}},"textColor":"theme-1","fitText":true} -->
<h2 class="wp-block-heading alignwide has-fit-text has-theme-1-color has-text-color has-link-color" style="line-height:0.65">404</h2>
<!-- /wp:heading --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"main","metadata":{"name":"<?php echo esc_html_x( 'Content', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"margin":{"top":"-25rem","bottom":"10rem"},"blockGap":"0"},"border":{"left":{"color":"var:preset|color|theme-1","width":"10px"},"right":{"color":"var:preset|color|theme-1","width":"10px"}},"@mobile":{"spacing":{"margin":{"top":"-10rem","bottom":"5rem"}}},"@tablet":{"border":{"width":"0px","style":"none"},"spacing":{"margin":{"top":"-15rem","bottom":"5rem"}}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="border-right-color:var(--wp--preset--color--theme-1);border-right-width:10px;border-left-color:var(--wp--preset--color--theme-1);border-left-width:10px;margin-top:-25rem;margin-bottom:10rem"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"></div>
<!-- /wp:column -->

<!-- wp:column {"width":"66.66%","style":{"@tablet":{"spacing":{"padding":{"right":"0","left":"0"}}},"@mobile":{"spacing":{"padding":{"right":"0","left":"0"}}}}} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( '404 Copy Wrapper', 'Name of a Group block', 'metis' ); ?>"},"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"style":{"typography":{"lineHeight":"1.4"},"@mobile":{"typography":{"fontSize":"var:preset|font-size|4-x-large"}}},"fontSize":"4-x-large"} -->
<h2 class="wp-block-heading has-4-x-large-font-size" style="line-height:1.4"><?php esc_html_e( 'Page Not Found', 'metis' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"letterSpacing":"-0.02rem","fontStyle":"normal","fontWeight":"600"}},"fontSize":"large","fontFamily":"openrunde"} -->
<p class="has-openrunde-font-family has-large-font-size" style="font-style:normal;font-weight:600;letter-spacing:-0.02rem"><?php esc_html_e( 'The page you are looking for does not exist, or it has been moved.', 'metis' ); ?><br><?php esc_html_e( 'Please try a new search.', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer-c"} /-->
