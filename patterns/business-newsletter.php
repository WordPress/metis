<?php
/**
 * Title: Business, newsletter
 * Slug: metis/business-newsletter
 * Inserter: no
 * Description: The closing newsletter section of the Business template. Shows only when Jetpack's form block is available.
 *
 * @package metis
 */

if ( ! metis_has_block( 'jetpack/contact-form' ) ) {
	return;
}
?>
<!-- wp:pattern {"slug":"metis/cta-newsletter"} /-->
