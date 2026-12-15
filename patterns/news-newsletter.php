<?php
/**
 * Title: News, newsletter
 * Slug: metis/news-newsletter
 * Inserter: no
 * Description: The branded newsletter section of the News template. Shows only when Jetpack's form block is available.
 *
 * @package metis
 */

if ( ! metis_has_block( 'jetpack/contact-form' ) ) {
	return;
}
?>
<!-- wp:pattern {"slug":"metis/cta-newsletter-card"} /-->
