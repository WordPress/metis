<?php
/**
 * Title: Hero, illustration
 * Slug: metis/hero-illustration
 * Categories: banner
 * Description: A one-sentence introduction and a short paragraph beside an illustration.
 *
 * @package metis
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Hero Block Wrapper', 'Name of a Group block', 'metis' ); ?>"},"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"0"}}},"layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:0"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":""} -->
<div class="wp-block-column"><!-- wp:heading {"level":1,"className":"is-style-default","style":{"typography":{"textIndent":"33.33%"}},"fontSize":"3-x-large","anchor":"for-creators-in-an-unmapped-moment"} -->
<h1 id="for-creators-in-an-unmapped-moment" class="wp-block-heading is-style-default has-3-x-large-font-size" style="text-indent:33.33%"><?php esc_html_e( 'Iris Calder writes about landscape, attention, and how individuals navigate their environments.', 'metis' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Her writings explore the gap between drawing and walking, and how people navigate it regardless. She writes simply and at her own rhythm, from a house at the edge of an incomplete survey.', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":""} -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","metadata":{"name":"<?php echo esc_html_x( 'Author Portrait', 'Name of an Image block', 'metis' ); ?>"},"style":{"border":{"radius":"var:preset|border-radius|small"}}} -->
<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/metis-artifact--writer-illustration.webp" alt="<?php esc_attr_e( 'Illustration of a writer at a desk, chin in hand, a map on the monitor, amid coral flowers and orange hills', 'metis' ); ?>" style="border-radius:var(--wp--preset--border-radius--small)"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
