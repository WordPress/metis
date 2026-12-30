<?php
/**
 * Title: Business, content
 * Slug: metis/hidden-business-content
 * Inserter: no
 * Description: The sections of the Business template and page.
 *
 * @package metis
 */

?>
<!-- wp:pattern {"slug":"metis/services-3-col"} /-->

<!-- wp:pattern {"slug":"metis/clients-logos"} /-->

<!-- wp:pattern {"slug":"metis/features-alternating"} /-->

<!-- wp:pattern {"slug":"metis/team-3-col"} /-->

<!-- wp:pattern {"slug":"metis/testimonials-large"} /-->

<!-- wp:pattern {"slug":"metis/pricing-3-col"} /-->

<!-- wp:pattern {"slug":"metis/text-faqs"} /-->

<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_html_x( 'Posts with title, staggered cards', 'Name of a Group block', 'metis' ); ?>","description":"<?php echo esc_html_x( 'A three-column grid of post cards — cover, meta, title, excerpt — under a small heading and an inline link; the middle card steps down on desktop.', 'Description of a Group block', 'metis' ); ?>"},"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"},"anchor":"notes"} -->
<section class="wp-block-group alignwide" id="notes" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Section title and read more', 'Name of a Group block', 'metis' ); ?>"},"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Eyebrow', 'Name of a Paragraph block', 'metis' ); ?>"},"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php esc_html_e( 'Notes from the studio', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Link', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"typography":{"fontStyle":"normal","fontWeight":"600"},"elements":{"link":{"color":{"text":"var:preset|color|accent-4"},":hover":{"color":{"text":"var:preset|color|contrast"},"typography":{"textDecoration":"underline"}},"typography":{"textDecoration":"none"}}}},"textColor":"accent-4","fontSize":"small","fontFamily":"openrunde"} -->
<p class="has-accent-4-color has-text-color has-link-color has-openrunde-font-family has-small-font-size" style="font-style:normal;font-weight:600"><a href="#"><?php esc_html_e( '+ Read all', 'metis' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"metis/hidden-posts-staggered"} /--></section>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"metis/business-newsletter"} /-->
