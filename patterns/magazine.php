<?php
/**
 * Title: Mētis Magazine
 * Slug: metis/magazine
 * Template Types: front-page
 * Inserter: no
 *
 * @package metis
 */

?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_html_x( 'Masthead with Gradient', 'Name of a Group block', 'metis' ); ?>"},"align":"full","style":{"border":{"top":{"color":"var:preset|color|contrast","width":"10px"},"right":{"color":"var:preset|color|contrast","width":"10px"},"left":{"color":"var:preset|color|contrast","width":"10px"}},"@mobile":{"border":{"width":"0px","style":"none"}},"@tablet":{"border":{"width":"0px","style":"none"}},"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"spacing":{"blockGap":"0"}},"backgroundColor":"accent-3","textColor":"base","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-base-color has-accent-3-background-color has-text-color has-background has-link-color" style="border-top-color:var(--wp--preset--color--contrast);border-top-width:10px;border-right-color:var(--wp--preset--color--contrast);border-right-width:10px;border-left-color:var(--wp--preset--color--contrast);border-left-width:10px"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Header Wrapper', 'Name of a Group block', 'metis' ); ?>"},"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:template-part {"slug":"header-filled","area":"header"} /--></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"metis/hidden-magazine-hero"} /--></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"main","metadata":{"name":"<?php echo esc_html_x( 'Content', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|40","padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}},"elements":{"link":{"color":{"text":"var:preset|color|base"},":hover":{"color":{"text":"var:preset|color|base-3"}}}}},"backgroundColor":"accent-3","textColor":"base","layout":{"type":"constrained"}} -->
<main class="wp-block-group has-base-color has-accent-3-background-color has-text-color has-background has-link-color" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:pattern {"slug":"metis/hidden-magazine-content"} /--></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer-links"} /-->