<?php
/**
 * Title: Hero, selected work
 * Slug: metis/hero-work
 * Categories: banner
 * Description: An introduction in large type over a grid of work covers.
 *
 * @package metis
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Hero Block Wrapper', 'Name of a Group block', 'metis' ); ?>"},"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Intro', 'Name of a Group block', 'metis' ); ?>"},"align":"wide","style":{"spacing":{"blockGap":"0","padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Eyebrown', 'Name of a Paragraph block', 'metis' ); ?>"},"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php esc_html_e( 'Profile', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"align":"wide","style":{"typography":{"textIndent":"33.33%"},"spacing":{"margin":{"top":"-1.5rem"}}},"fontSize":"3-x-large"} -->
<h1 class="wp-block-heading alignwide has-3-x-large-font-size" style="margin-top:-1.5rem;text-indent:33.33%"><?php esc_html_e( 'Cora Vale is a designer working in Editorial and Information Design. She has spent twenty years making complex things accessible. Partner at Landmark Studio and the creative force behind the covers of Iris Calder’s books.', 'metis' ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_html_x( 'Selected work, minimal', 'Name of a Group block', 'metis' ); ?>"},"align":"wide","layout":{"type":"constrained"},"anchor":"work-grid-minimal"} -->
<section class="wp-block-group alignwide" id="work-grid-minimal"><!-- wp:pattern {"slug":"metis/hidden-work-covers"} /--></section>
<!-- /wp:group --></div>
<!-- /wp:group -->
