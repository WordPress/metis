<?php
/**
 * Title: Magazine, about
 * Slug: metis/hidden-magazine-about
 * Inserter: no
 * Description: The content of the About, magazine pattern, and of the sidebar of the Magazine template and page.
 *
 * @package metis
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'About the Magazine', 'Name of a Group block', 'metis' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Section title and heading', 'Name of a Group block', 'metis' ); ?>"},"align":"wide","style":{"layout":{"selfStretch":"fill","flexSize":null},"spacing":{"margin":{"bottom":"var:preset|spacing|60"}}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Eyebrow', 'Name of a Paragraph block', 'metis' ); ?>"},"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php esc_html_e( 'About the Magazine', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"style":{"typography":{"lineHeight":"1.6"}},"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size" style="line-height:1.6"><?php esc_html_e( 'A seasonal printed magazine exploring one question at a time. Each issue features essays, notes, and drawings from the studio’s collaborators, held at a slower pace than the web allows. It’s not news, but what we find worth keeping between seasons.', 'metis' ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Team Members', 'Name of a Group block', 'metis' ); ?>"},"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group alignwide"><!-- wp:accordion {"style":{"spacing":{"blockGap":"0"}}} -->
<div role="group" class="wp-block-accordion"><!-- wp:accordion-item {"style":{"spacing":{"blockGap":"var:preset|spacing|20","margin":{"top":"0","bottom":"0"}},"border":{"top":{"width":"1px","style":"dotted"}}}} -->
<div class="wp-block-accordion-item" style="border-top-style:dotted;border-top-width:1px;margin-top:0;margin-bottom:0"><!-- wp:accordion-heading {"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}},"fontSize":"large"} -->
<h3 class="wp-block-accordion-heading has-icon has-icon-right has-large-font-size"><button type="button" class="wp-block-accordion-heading__toggle" style="padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)"><span class="wp-block-accordion-heading__toggle-title"><?php esc_html_e( 'Iris Calder', 'metis' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|40"}}}} -->
<div role="region" class="wp-block-accordion-panel" style="padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|base-3"}}}},"textColor":"base-3"} -->
<p class="has-base-3-color has-text-color has-link-color"><?php esc_html_e( 'Columnist. One page in Almanac each month: whatever that month\'s walking shook loose, written down plainly and let go.', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item -->

<!-- wp:accordion-item {"style":{"spacing":{"blockGap":"var:preset|spacing|20","margin":{"top":"0","bottom":"0"}},"border":{"top":{"width":"1px","style":"dotted"}}}} -->
<div class="wp-block-accordion-item" style="border-top-style:dotted;border-top-width:1px;margin-top:0;margin-bottom:0"><!-- wp:accordion-heading {"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}},"fontSize":"large"} -->
<h3 class="wp-block-accordion-heading has-icon has-icon-right has-large-font-size"><button type="button" class="wp-block-accordion-heading__toggle" style="padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)"><span class="wp-block-accordion-heading__toggle-title"><?php esc_html_e( 'Cora Vale', 'metis' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|40"}}}} -->
<div role="region" class="wp-block-accordion-panel" style="padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|base-3"}}}},"textColor":"base-3"} -->
<p class="has-base-3-color has-text-color has-link-color"><?php esc_html_e( 'Secretary. A small society with one rule—walk far enough that the writing has to happen where you stop. The minutes slowly became essays.', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item -->

<!-- wp:accordion-item {"style":{"spacing":{"blockGap":"var:preset|spacing|20","margin":{"top":"0","bottom":"0"}},"border":{"top":{"width":"1px","style":"dotted"}}}} -->
<div class="wp-block-accordion-item" style="border-top-style:dotted;border-top-width:1px;margin-top:0;margin-bottom:0"><!-- wp:accordion-heading {"style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}}},"fontSize":"large"} -->
<h3 class="wp-block-accordion-heading has-icon has-icon-right has-large-font-size"><button type="button" class="wp-block-accordion-heading__toggle" style="padding-top:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20)"><span class="wp-block-accordion-heading__toggle-title"><?php esc_html_e( 'Ada Fenn', 'metis' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|40"}}}} -->
<div role="region" class="wp-block-accordion-panel" style="padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|base-3"}}}},"textColor":"base-3"} -->
<p class="has-base-3-color has-text-color has-link-color"><?php esc_html_e( 'Field writer. Twenty years on the national shoreline survey. The lines went to the cartographers; the sentences stayed with me.', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item --></div>
<!-- /wp:accordion --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
