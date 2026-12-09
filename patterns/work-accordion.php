<?php
/**
 * Title: Accordions, bleeding list
 * Slug: metis/work-accordion
 * Categories: portfolio
 * Description: An expandable accordion list — each item opens to a short line and two screens. The items bleed into one another until one is opened.
 *
 * @package metis
 */

?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_html_x( 'Accordions, bleeding list', 'Name of a Group block', 'metis' ); ?>","description":"<?php echo esc_html_x( 'An expandable accordion list — each item opens to a short line and two screens. The items bleed into one another until one is opened.', 'Description of a Group block', 'metis' ); ?>"},"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|70"}},"backgroundColor":"base","layout":{"type":"constrained"},"anchor":"builds"} -->
<section class="wp-block-group alignwide has-base-background-color has-background" id="builds" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Section title and read more', 'Name of a Group block', 'metis' ); ?>"},"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Eyebrow', 'Name of a Paragraph block', 'metis' ); ?>"},"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php esc_html_e( 'Selected builds', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:accordion {"align":"wide","backgroundColor":"base"} -->
<div role="group" class="wp-block-accordion alignwide has-base-background-color has-background"><!-- wp:accordion-item {"style":{"spacing":{"margin":{"top":"-40px","bottom":"0"}},"@tablet":{"spacing":{"margin":{"top":"-15px"}}},"@mobile":{"spacing":{"margin":{"top":"-15px"}}}},"backgroundColor":"base"} -->
<div class="wp-block-accordion-item has-base-background-color has-background" style="margin-top:-40px;margin-bottom:0"><!-- wp:accordion-heading -->
<h3 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php esc_html_e( 'The Almanac Press', 'metis' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|70"}}},"backgroundColor":"base"} -->
<div role="region" class="wp-block-accordion-panel has-base-background-color has-background" style="padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"width":"66.66%","layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Accordion Copy', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"padding":{"top":"0","bottom":"var:preset|spacing|50"},"blockGap":{"top":"var:preset|spacing|30"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group" style="padding-top:0;padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Every issue runs on a single text size, so a long essay never earns importance just by getting bigger. I built a baseline grid deep enough to carry both full-bleed photography and a footnoted column without either one re-flowing the other. The stock shifts with the season — heavier in the winter issue, thinner and brighter in summer. It’s the studio’s quarterly, long-form, printed magazine, set season by season, with words by Iris Calder.', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="#"><?php esc_html_e( 'Read the issue', 'metis' ); ?></a> →</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Accordion Detail Rows', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|20"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Detail Row Line 1', 'Name of a Group block', 'metis' ); ?>"},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Detail', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow has-accent-4-color has-text-color has-link-color"><?php esc_html_e( 'Role', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Detail', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow has-accent-4-color has-text-color has-link-color"><?php esc_html_e( 'Design', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Detail Row Line 2', 'Name of a Group block', 'metis' ); ?>"},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Detail', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow has-accent-4-color has-text-color has-link-color"><?php esc_html_e( 'Year', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Detail', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow has-accent-4-color has-text-color has-link-color"><?php esc_html_e( '2022—ongoing', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Detail Row Line 3', 'Name of a Group block', 'metis' ); ?>"},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Detail', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow has-accent-4-color has-text-color has-link-color"><?php esc_html_e( 'Format', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Detail', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow has-accent-4-color has-text-color has-link-color"><?php esc_html_e( 'Print, quarterly', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:cover {"customOverlayColor":"#c37e3e","isUserOverlayColor":true,"contentPosition":"bottom center","isDark":false,"style":{"spacing":{"padding":{"bottom":"0","top":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover is-light has-custom-content-position is-position-bottom-center" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:0;padding-left:var(--wp--preset--spacing--60)"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim" style="background-color:#c37e3e"></span><div class="wp-block-cover__inner-container"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","align":"wide"} -->
<figure class="wp-block-image alignwide size-full"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/metis-artifact--tap-system-ui.webp" alt="<?php esc_attr_e( 'Dark editing screen for an Almanac essay by Iris Calder, with issue, author and tag fields beside the draft', 'metis' ); ?>"/></figure>
<!-- /wp:image --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item -->

<!-- wp:accordion-item {"style":{"spacing":{"margin":{"top":"-40px","bottom":"0"}},"border":{"top":{"width":"1px","style":"dotted"},"right":[],"bottom":[],"left":[]},"@tablet":{"spacing":{"margin":{"top":"-15px"}}},"@mobile":{"spacing":{"margin":{"top":"-15px"}}}},"backgroundColor":"base"} -->
<div class="wp-block-accordion-item has-base-background-color has-background" style="border-top-style:dotted;border-top-width:1px;margin-top:-40px;margin-bottom:0"><!-- wp:accordion-heading -->
<h3 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php esc_html_e( 'Parallel', 'metis' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|70"}}},"backgroundColor":"base"} -->
<div role="region" class="wp-block-accordion-panel has-base-background-color has-background" style="padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"width":"66.66%","layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Accordion Copy', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"padding":{"top":"0","bottom":"var:preset|spacing|50"},"blockGap":{"top":"var:preset|spacing|30"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group" style="padding-top:0;padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:paragraph -->
<p><?php esc_html_e( 'A front page that assembles itself. Parallel reads the newsroom\'s morning list and lays the day out in columns nobody has to babysit—I keep the templates honest and the ink black.', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="#"><?php esc_html_e( 'Read the issue', 'metis' ); ?></a> →</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Accordion Detail Rows', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|20"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Detail Row Line 1', 'Name of a Group block', 'metis' ); ?>"},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Detail', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow has-accent-4-color has-text-color has-link-color"><?php esc_html_e( 'Role', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Detail', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow has-accent-4-color has-text-color has-link-color"><?php esc_html_e( 'Design', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Detail Row Line 2', 'Name of a Group block', 'metis' ); ?>"},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Detail', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow has-accent-4-color has-text-color has-link-color"><?php esc_html_e( 'Year', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Detail', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow has-accent-4-color has-text-color has-link-color"><?php esc_html_e( '2023—ongoing', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Detail Row Line 3', 'Name of a Group block', 'metis' ); ?>"},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Detail', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow has-accent-4-color has-text-color has-link-color"><?php esc_html_e( 'Format', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Detail', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow has-accent-4-color has-text-color has-link-color"><?php esc_html_e( 'Newsprint, daily', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:cover {"customOverlayColor":"#c37e3e","isUserOverlayColor":true,"contentPosition":"bottom center","isDark":false,"style":{"spacing":{"padding":{"bottom":"0","top":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover is-light has-custom-content-position is-position-bottom-center" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:0;padding-left:var(--wp--preset--spacing--60)"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim" style="background-color:#c37e3e"></span><div class="wp-block-cover__inner-container"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","align":"wide"} -->
<figure class="wp-block-image alignwide size-full"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/metis-artifact--tap-system-ui.webp" alt="<?php esc_attr_e( 'Dark editing screen for an Almanac essay by Iris Calder, with issue, author and tag fields beside the draft', 'metis' ); ?>"/></figure>
<!-- /wp:image --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item -->

<!-- wp:accordion-item {"style":{"spacing":{"margin":{"top":"-40px","bottom":"0"}},"border":{"top":{"width":"1px","style":"dotted"},"right":[],"bottom":[],"left":[]},"@tablet":{"spacing":{"margin":{"top":"-15px"}}},"@mobile":{"spacing":{"margin":{"top":"-15px"}}}},"backgroundColor":"base"} -->
<div class="wp-block-accordion-item has-base-background-color has-background" style="border-top-style:dotted;border-top-width:1px;margin-top:-40px;margin-bottom:0"><!-- wp:accordion-heading -->
<h3 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php esc_html_e( 'The Coast Atlas', 'metis' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|70"}}},"backgroundColor":"base"} -->
<div role="region" class="wp-block-accordion-panel has-base-background-color has-background" style="padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"width":"66.66%","layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Accordion Copy', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"padding":{"top":"0","bottom":"var:preset|spacing|50"},"blockGap":{"top":"var:preset|spacing|30"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group" style="padding-top:0;padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Twenty years of coastal survey sheets, rescanned and pinned to one slippy map. The Atlas is less a website than a drawer that finally closes.', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="#"><?php esc_html_e( 'Read the issue', 'metis' ); ?></a> →</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Accordion Detail Rows', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|20"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Detail Row Line 1', 'Name of a Group block', 'metis' ); ?>"},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Detail', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow has-accent-4-color has-text-color has-link-color"><?php esc_html_e( 'Role', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Detail', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow has-accent-4-color has-text-color has-link-color"><?php esc_html_e( 'Design', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Detail Row Line 2', 'Name of a Group block', 'metis' ); ?>"},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Detail', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow has-accent-4-color has-text-color has-link-color"><?php esc_html_e( 'Year', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Detail', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow has-accent-4-color has-text-color has-link-color">2024</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Detail Row Line 3', 'Name of a Group block', 'metis' ); ?>"},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Detail', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow has-accent-4-color has-text-color has-link-color"><?php esc_html_e( 'Format', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Detail', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow has-accent-4-color has-text-color has-link-color"><?php esc_html_e( 'Archive, web', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:cover {"customOverlayColor":"#c37e3e","isUserOverlayColor":true,"contentPosition":"bottom center","isDark":false,"style":{"spacing":{"padding":{"bottom":"0","top":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover is-light has-custom-content-position is-position-bottom-center" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:0;padding-left:var(--wp--preset--spacing--60)"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim" style="background-color:#c37e3e"></span><div class="wp-block-cover__inner-container"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","align":"wide"} -->
<figure class="wp-block-image alignwide size-full"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/metis-artifact--tap-system-ui.webp" alt="<?php esc_attr_e( 'Dark editing screen for an Almanac essay by Iris Calder, with issue, author and tag fields beside the draft', 'metis' ); ?>"/></figure>
<!-- /wp:image --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item -->

<!-- wp:accordion-item {"style":{"spacing":{"margin":{"top":"-40px","bottom":"0"}},"border":{"top":{"width":"1px","style":"dotted"},"right":[],"bottom":[],"left":[]},"@tablet":{"spacing":{"margin":{"top":"-15px"}}},"@mobile":{"spacing":{"margin":{"top":"-15px"}}}},"backgroundColor":"base"} -->
<div class="wp-block-accordion-item has-base-background-color has-background" style="border-top-style:dotted;border-top-width:1px;margin-top:-40px;margin-bottom:0"><!-- wp:accordion-heading -->
<h3 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php esc_html_e( 'Field Kit', 'metis' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|70"}}},"backgroundColor":"base"} -->
<div role="region" class="wp-block-accordion-panel has-base-background-color has-background" style="padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"width":"66.66%","layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Accordion Copy', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"padding":{"top":"0","bottom":"var:preset|spacing|50"},"blockGap":{"top":"var:preset|spacing|30"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group" style="padding-top:0;padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:paragraph -->
<p><?php esc_html_e( 'A pocket companion for people who work outdoors—tides, light, and a place to write down what the day did. Built offline-first: the signal comes and goes, the notes stay.', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="#"><?php esc_html_e( 'Read the issue', 'metis' ); ?></a> →</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Accordion Detail Rows', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|20"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Detail Row Line 1', 'Name of a Group block', 'metis' ); ?>"},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Detail', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow has-accent-4-color has-text-color has-link-color"><?php esc_html_e( 'Role', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Detail', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow has-accent-4-color has-text-color has-link-color"><?php esc_html_e( 'Design', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Detail Row Line 2', 'Name of a Group block', 'metis' ); ?>"},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Detail', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow has-accent-4-color has-text-color has-link-color"><?php esc_html_e( 'Year', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Detail', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow has-accent-4-color has-text-color has-link-color"><?php esc_html_e( '2025—ongoing', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Detail Row Line 3', 'Name of a Group block', 'metis' ); ?>"},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Detail', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow has-accent-4-color has-text-color has-link-color"><?php esc_html_e( 'Format', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Detail', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow has-accent-4-color has-text-color has-link-color"><?php esc_html_e( 'App, iOS and web', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:cover {"customOverlayColor":"#c37e3e","isUserOverlayColor":true,"contentPosition":"bottom center","isDark":false,"style":{"spacing":{"padding":{"bottom":"0","top":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover is-light has-custom-content-position is-position-bottom-center" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:0;padding-left:var(--wp--preset--spacing--60)"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim" style="background-color:#c37e3e"></span><div class="wp-block-cover__inner-container"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","align":"wide"} -->
<figure class="wp-block-image alignwide size-full"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/metis-artifact--tap-system-ui.webp" alt="<?php esc_attr_e( 'Dark editing screen for an Almanac essay by Iris Calder, with issue, author and tag fields beside the draft', 'metis' ); ?>"/></figure>
<!-- /wp:image --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item --></div>
<!-- /wp:accordion --></section>
<!-- /wp:group -->
