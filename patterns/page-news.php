<?php
/**
 * Title: Page, news
 * Slug: metis/page-news
 * Categories: metis_page
 * Post Types: page, wp_template
 * Block Types: core/post-content
 * Viewport Width: 1400
 * Description: Parallel's front page: a featured story, the latest news, the archive and a newsletter sign-up.
 *
 * @package metis
 */

?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_html_x( 'Masthead with Gradient', 'Name of a Group block', 'metis' ); ?>"},"align":"full","className":"clip-overflow","style":{"border":{"top":{"color":"var:preset|color|base","width":"10px"},"right":{"color":"var:preset|color|base","width":"10px"},"left":{"color":"var:preset|color|base","width":"10px"},"bottom":{"width":"1px","style":"dotted"}},"@mobile":{"border":{"width":"0px","style":"none"}},"@tablet":{"border":{"width":"0px","style":"none"}},"spacing":{"blockGap":"0"}},"backgroundColor":"accent-1","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull clip-overflow has-accent-1-background-color has-background" style="border-top-color:var(--wp--preset--color--base);border-top-width:10px;border-right-color:var(--wp--preset--color--base);border-right-width:10px;border-bottom-style:dotted;border-bottom-width:1px;border-left-color:var(--wp--preset--color--base);border-left-width:10px"><!-- wp:pattern {"slug":"metis/hidden-news-hero"} /--></section>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Content', 'Name of a Group block', 'metis' ); ?>"},"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":"0","padding":{"bottom":"var:preset|spacing|70","top":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:0;padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:pattern {"slug":"metis/hidden-news-content"} /--></div>
<!-- /wp:group -->
