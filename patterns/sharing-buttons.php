<?php
/**
 * Title: Sharing buttons
 * Slug: metis/sharing-buttons
 * Inserter: no
 * Description: Sharing buttons for the single post templates. Shows only when Jetpack's sharing buttons block is available.
 *
 * @package metis
 */

if ( ! metis_has_block( 'jetpack/sharing-buttons' ) ) {
	return;
}
?>
<!-- wp:jetpack/sharing-buttons {"styleType":"icon","size":"has-small-icon-size","iconColor":"accent-4","iconColorValue":"#1a1a1abf","iconBackgroundColor":"base","iconBackgroundColorValue":"#FAFAFA","style":{"spacing":{"blockGap":{"top":"0","left":"0"},"margin":{"top":"var:preset|spacing|20","bottom":"0","left":"0","right":"0"}}},"layout":{"type":"flex","justifyContent":"left"}} -->
<ul class="wp-block-jetpack-sharing-buttons has-small-icon-size jetpack-sharing-buttons__services-list" style="margin-top:var(--wp--preset--spacing--20);margin-right:0;margin-bottom:0;margin-left:0" id="jetpack-sharing-serivces-list"><!-- wp:jetpack/sharing-button {"service":"mastodon","label":"<?php esc_attr_e( 'Mastodon', 'metis' ); ?>"} /-->

<!-- wp:jetpack/sharing-button {"service":"bluesky","label":"<?php esc_attr_e( 'Bluesky', 'metis' ); ?>"} /-->

<!-- wp:jetpack/sharing-button {"service":"linkedin","label":"<?php esc_attr_e( 'LinkedIn', 'metis' ); ?>"} /-->

<!-- wp:jetpack/sharing-button {"service":"share","label":"<?php esc_attr_e( 'Share', 'metis' ); ?>"} /--></ul>
<!-- /wp:jetpack/sharing-buttons -->
