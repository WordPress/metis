<?php
/**
 * Title: Mētis Portfolio
 * Slug: metis/portfolio
 * Inserter: no
 *
 * @package metis
 */

?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_html_x( 'Masthead with Gradient', 'Name of a Group block', 'metis' ); ?>"},"align":"full","style":{"border":{"top":{"color":"var:preset|color|theme-1","width":"10px"},"right":{"color":"var:preset|color|theme-1","width":"10px"},"left":{"color":"var:preset|color|theme-1","width":"10px"}},"@mobile":{"border":{"width":"0px","style":"none"}},"@tablet":{"border":{"width":"0px","style":"none"}},"background":{"gradient":"var:preset|gradient|gradient-4"}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="border-top-color:var(--wp--preset--color--theme-1);border-top-width:10px;border-right-color:var(--wp--preset--color--theme-1);border-right-width:10px;border-left-color:var(--wp--preset--color--theme-1);border-left-width:10px"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Header Wrapper', 'Name of a Group block', 'metis' ); ?>"},"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:template-part {"slug":"header-b","area":"header"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Hero Block Wrapper', 'Name of a Group block', 'metis' ); ?>"},"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Intro', 'Name of a Group block', 'metis' ); ?>"},"align":"wide","style":{"spacing":{"blockGap":"0","padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Eyebrown', 'Name of a Paragraph block', 'metis' ); ?>"},"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php esc_html_e( 'Profile', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"align":"wide","className":"indent-first-line","style":{"spacing":{"margin":{"top":"-1.5rem"}}}} -->
<h2 class="wp-block-heading alignwide indent-first-line" style="margin-top:-1.5rem"><?php esc_html_e( 'Cora Vale is a designer working in Editorial and Information Design. She has spent twenty years making complex things accessible. Partner at Landmark Studio and the creative force behind the covers of Iris Calder’s books.', 'metis' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_html_x( 'Selected work, minimal', 'Name of a Group block', 'metis' ); ?>"},"align":"wide","layout":{"type":"constrained"},"anchor":"work-grid-minimal"} -->
<section class="wp-block-group alignwide" id="work-grid-minimal"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Grid', 'Name of a Group block', 'metis' ); ?>"},"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|30"}},"@mobile":{"layout":{"columnCount":2}}},"layout":{"type":"grid","columnCount":3}} -->
<div class="wp-block-group alignwide"><!-- wp:cover {"customOverlayColor":"#fb6a82","isUserOverlayColor":true,"isDark":false,"sizeSlug":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"0","left":"0","right":"var:preset|spacing|40"}},"border":{"radius":{"topLeft":"10px","topRight":"10px","bottomLeft":"10px","bottomRight":"10px"}},"layout":{"columnSpan":2},"@tablet":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"@mobile":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover is-light" style="border-top-left-radius:10px;border-top-right-radius:10px;border-bottom-left-radius:10px;border-bottom-right-radius:10px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:0;padding-left:0"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim" style="background-color:#fb6a82"></span><div class="wp-block-cover__inner-container"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/metis-artifact--spread-feature-1.webp" alt="<?php esc_attr_e( 'Almanac spread: ‘Half Were Found; the Rest Were Shaped’ in tall red type beside a stack of painted pastel stones', 'metis' ); ?>"/></figure>
<!-- /wp:image --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Stacked Covers 1', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|30"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","verticalAlignment":"space-between"}} -->
<div class="wp-block-group"><!-- wp:cover {"url":"<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/metis-artifact\u002d\u002dbooks.webp","alt":"<?php esc_attr_e( 'Two book covers on a terracotta ground: red satellite terrain and a teal cover titled What the Water Keeps', 'metis' ); ?>","dimRatio":0,"isUserOverlayColor":true,"minHeight":240,"contentPosition":"bottom center","sizeSlug":"full","style":{"border":{"radius":{"topLeft":"10px","topRight":"10px","bottomLeft":"10px","bottomRight":"10px"}},"layout":{"columnSpan":1,"selfStretch":"fill","flexSize":null}},"layout":{"type":"default"}} -->
<div class="wp-block-cover has-custom-content-position is-position-bottom-center" style="border-top-left-radius:10px;border-top-right-radius:10px;border-bottom-left-radius:10px;border-bottom-right-radius:10px;min-height:240px"><img class="wp-block-cover__image-background size-full" alt="<?php esc_attr_e( 'Two book covers on a terracotta ground: red satellite terrain and a teal cover titled What the Water Keeps', 'metis' ); ?>" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/metis-artifact--books.webp" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"fontSize":"small","fontFamily":"openrunde"} -->
<p class="has-text-align-center has-openrunde-font-family has-small-font-size"></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->

<!-- wp:cover {"url":"<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/metis-artifact\u002d\u002dlogo-design.webp","alt":"<?php esc_attr_e( 'Logo mark of six rounded chevrons in a ring, three white and three lime, on deep green', 'metis' ); ?>","dimRatio":0,"isUserOverlayColor":true,"minHeight":240,"contentPosition":"bottom center","sizeSlug":"full","style":{"border":{"radius":{"topLeft":"10px","topRight":"10px","bottomLeft":"10px","bottomRight":"10px"}},"layout":{"columnSpan":1,"selfStretch":"fill","flexSize":null}},"layout":{"type":"default"}} -->
<div class="wp-block-cover has-custom-content-position is-position-bottom-center" style="border-top-left-radius:10px;border-top-right-radius:10px;border-bottom-left-radius:10px;border-bottom-right-radius:10px;min-height:240px"><img class="wp-block-cover__image-background size-full" alt="<?php esc_attr_e( 'Logo mark of six rounded chevrons in a ring, three white and three lime, on deep green', 'metis' ); ?>" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/metis-artifact--logo-design.webp" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"fontSize":"small","fontFamily":"openrunde"} -->
<p class="has-text-align-center has-openrunde-font-family has-small-font-size"></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Stacked Covers 2', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|30"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","verticalAlignment":"space-between"}} -->
<div class="wp-block-group"><!-- wp:cover {"url":"<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/metis-artifact\u002d\u002dapp-design.webp","alt":"<?php esc_attr_e( 'Two phones showing the Wend app: its wordmark over a warm photo, and a project screen with a note to self', 'metis' ); ?>","dimRatio":0,"overlayColor":"theme-12","isUserOverlayColor":true,"focalPoint":{"x":0.5,"y":0},"minHeight":240,"contentPosition":"bottom center","isDark":false,"sizeSlug":"full","style":{"border":{"radius":{"topLeft":"10px","topRight":"10px","bottomLeft":"10px","bottomRight":"10px"}},"layout":{"columnSpan":1,"selfStretch":"fill","flexSize":null}},"layout":{"type":"default"}} -->
<div class="wp-block-cover is-light has-custom-content-position is-position-bottom-center" style="border-top-left-radius:10px;border-top-right-radius:10px;border-bottom-left-radius:10px;border-bottom-right-radius:10px;min-height:240px"><img class="wp-block-cover__image-background size-full" alt="<?php esc_attr_e( 'Two phones showing the Wend app: its wordmark over a warm photo, and a project screen with a note to self', 'metis' ); ?>" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/metis-artifact--app-design.webp" style="object-position:50% 0%" data-object-fit="cover" data-object-position="50% 0%"/><span aria-hidden="true" class="wp-block-cover__background has-theme-12-background-color has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"fontSize":"small","fontFamily":"openrunde"} -->
<p class="has-text-align-center has-openrunde-font-family has-small-font-size"></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->

<!-- wp:cover {"url":"<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/metis-artifact\u002d\u002dtype-design.webp","alt":"<?php esc_attr_e( 'Display typeface specimen: letters, numerals and symbols drawn in white triple-stripe lines on black', 'metis' ); ?>","dimRatio":0,"isUserOverlayColor":true,"minHeight":240,"contentPosition":"bottom center","sizeSlug":"full","style":{"border":{"radius":{"topLeft":"10px","topRight":"10px","bottomLeft":"10px","bottomRight":"10px"}},"layout":{"columnSpan":1,"selfStretch":"fill","flexSize":null}},"layout":{"type":"default"}} -->
<div class="wp-block-cover has-custom-content-position is-position-bottom-center" style="border-top-left-radius:10px;border-top-right-radius:10px;border-bottom-left-radius:10px;border-bottom-right-radius:10px;min-height:240px"><img class="wp-block-cover__image-background size-full" alt="<?php esc_attr_e( 'Display typeface specimen: letters, numerals and symbols drawn in white triple-stripe lines on black', 'metis' ); ?>" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/metis-artifact--type-design.webp" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"fontSize":"small","fontFamily":"openrunde"} -->
<p class="has-text-align-center has-openrunde-font-family has-small-font-size"></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group -->

<!-- wp:cover {"customOverlayColor":"#a4b3c2","isUserOverlayColor":true,"isDark":false,"sizeSlug":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"0","left":"var:preset|spacing|40","right":"0"}},"border":{"radius":{"topLeft":"10px","topRight":"10px","bottomLeft":"10px","bottomRight":"10px"}},"layout":{"columnSpan":2},"@tablet":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"@mobile":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|20","right":"var:preset|spacing|20"}}}},"layout":{"type":"default"}} -->
<div class="wp-block-cover is-light" style="border-top-left-radius:10px;border-top-right-radius:10px;border-bottom-left-radius:10px;border-bottom-right-radius:10px;padding-top:var(--wp--preset--spacing--40);padding-right:0;padding-bottom:0;padding-left:var(--wp--preset--spacing--40)"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim" style="background-color:#a4b3c2"></span><div class="wp-block-cover__inner-container"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/metis-artifact--spread-essay-1.webp" alt="<?php esc_attr_e( 'Almanac essay spread for ‘Of Many Wiles’: two text columns, a pull quote and Winslow Homer’s Northeaster in grey', 'metis' ); ?>"/></figure>
<!-- /wp:image --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"main","metadata":{"name":"<?php echo esc_html_x( 'Content', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":"0","padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_html_x( 'About, ledger and portrait', 'Name of a Group block', 'metis' ); ?>","description":"<?php echo esc_html_x( 'Label-left ledger rows — awards, influences, approach — closed by a portrait and contact block.', 'Description of a Group block', 'metis' ); ?>"},"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"},"anchor":"about"} -->
<section class="wp-block-group alignwide" id="about" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"verticalAlignment":"top","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-top"><!-- wp:column {"verticalAlignment":"top","width":"","style":{"@tablet":{"spacing":{"blockGap":"var:preset|spacing|60"}},"@mobile":{"spacing":{"blockGap":"var:preset|spacing|60"}}}} -->
<div class="wp-block-column is-vertically-aligned-top"><!-- wp:columns {"verticalAlignment":"top","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-top"><!-- wp:column {"verticalAlignment":"top","width":"25%"} -->
<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:25%"><!-- wp:heading {"className":"is-style-eyebrow"} -->
<h2 class="is-style-eyebrow wp-block-heading"><?php esc_html_e( 'Selected awards', 'metis' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"top","style":{"spacing":{"padding":{"right":"var:preset|spacing|60"}}},"layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-column is-vertically-aligned-top" style="padding-right:var(--wp--preset--spacing--60)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Links', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"top":"0"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"600"}},"fontFamily":"openrunde"} -->
<p class="has-openrunde-font-family" style="font-style:normal;font-weight:600"><?php esc_html_e( 'D&amp;AD Pencil', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"600"}},"fontFamily":"openrunde"} -->
<p class="has-openrunde-font-family" style="font-style:normal;font-weight:600"><?php esc_html_e( 'Type Directors Club', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"600"}},"fontFamily":"openrunde"} -->
<p class="has-openrunde-font-family" style="font-style:normal;font-weight:600"><?php esc_html_e( 'Information Is Beautiful Awards', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"600"}},"fontFamily":"openrunde"} -->
<p class="has-openrunde-font-family" style="font-style:normal;font-weight:600"><?php esc_html_e( 'Society of Publication Designers', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"600"}},"fontFamily":"openrunde"} -->
<p class="has-openrunde-font-family" style="font-style:normal;font-weight:600"><?php esc_html_e( 'Webby Awards', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"600"}},"fontFamily":"openrunde"} -->
<p class="has-openrunde-font-family" style="font-style:normal;font-weight:600"><?php esc_html_e( 'Awwwards', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"verticalAlignment":"top","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-top"><!-- wp:column {"verticalAlignment":"top","width":"25%"} -->
<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:25%"><!-- wp:heading {"className":"is-style-eyebrow"} -->
<h2 class="is-style-eyebrow wp-block-heading"><?php esc_html_e( 'About', 'metis' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"top","style":{"spacing":{"padding":{"right":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-column is-vertically-aligned-top" style="padding-right:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"600"}},"fontFamily":"openrunde"} -->
<p class="has-openrunde-font-family" style="font-style:normal;font-weight:600"><?php esc_html_e( 'She starts on paper and stays there as long as she can. The best systems are the ones you stop noticing—the map that gets you home without asking to be admired on the way. She would rather cut a feature than explain it.', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Big Links', 'Name of a Group block', 'metis' ); ?>"},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Big Link', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"typography":{"fontStyle":"normal","fontWeight":"600"}},"fontSize":"x-large","fontFamily":"openrunde"} -->
<p class="has-openrunde-font-family has-x-large-font-size" style="font-style:normal;font-weight:600"><a href="mailto:cora@example.com"><?php esc_html_e( 'Email', 'metis' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Big Link', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"typography":{"fontStyle":"normal","fontWeight":"600"}},"fontSize":"x-large","fontFamily":"openrunde"} -->
<p class="has-openrunde-font-family has-x-large-font-size" style="font-style:normal;font-weight:600"><a href="#"><?php esc_html_e( 'LinkedIn', 'metis' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"top","width":"25%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:25%"><!-- wp:image {"width":"960px","aspectRatio":"0.6666666666666666","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"color":{"duotone":"var:preset|duotone|duotone-1"},"border":{"radius":{"topLeft":"5px","topRight":"5px","bottomLeft":"5px","bottomRight":"5px"}}}} -->
<figure class="wp-block-image size-full is-resized has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/metis-artifact--avatar-cora.webp" alt="<?php esc_attr_e( 'Cora Vale, black-and-white portrait in a dark turtleneck and pinstripe blazer', 'metis' ); ?>" style="border-top-left-radius:5px;border-top-right-radius:5px;border-bottom-left-radius:5px;border-bottom-right-radius:5px;aspect-ratio:0.6666666666666666;object-fit:cover;width:960px;height:auto"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_html_x( 'Experience, dated roles', 'Name of a Group block', 'metis' ); ?>","description":"<?php echo esc_html_x( 'A work history as a dated ledger — year on the left, role and place on the right, one row each.', 'Description of a Group block', 'metis' ); ?>"},"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"},"anchor":"experience"} -->
<section class="wp-block-group alignwide" id="experience" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"verticalAlignment":"top","align":"wide"} -->
<div class="wp-block-columns alignwide are-vertically-aligned-top"><!-- wp:column {"verticalAlignment":"top","width":"20%"} -->
<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:20%"><!-- wp:heading {"align":"wide","className":"is-style-eyebrow"} -->
<h2 class="is-style-eyebrow wp-block-heading alignwide"><?php esc_html_e( 'Experience', 'metis' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"top","style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column is-vertically-aligned-top"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Experience 1', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|20"},"margin":{"bottom":"var:preset|spacing|60"}},"@tablet":{"spacing":{"margin":{"bottom":"var:preset|spacing|70"}}},"@mobile":{"spacing":{"margin":{"bottom":"var:preset|spacing|70"}}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Period', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"typography":{"fontStyle":"normal","fontWeight":"600"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}},"fontSize":"small"} -->
<p class="has-small-font-size" style="margin-bottom:var(--wp--preset--spacing--20);font-style:normal;font-weight:600"><?php esc_html_e( '2016—now', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Design Director, Landmark', 'metis' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Editorial and information design — the studio’s maps, its sites, and the quarterly Almanac.', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Experience 2', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|20"},"margin":{"bottom":"var:preset|spacing|60"}},"@tablet":{"spacing":{"margin":{"bottom":"var:preset|spacing|70"}}},"@mobile":{"spacing":{"margin":{"bottom":"var:preset|spacing|70"}}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Period', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"typography":{"fontStyle":"normal","fontWeight":"600"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}},"fontSize":"small"} -->
<p class="has-small-font-size" style="margin-bottom:var(--wp--preset--spacing--20);font-style:normal;font-weight:600">2011—2016</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Senior Designer, Ordnance House', 'metis' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Atlases and reference books. Learned to make a page hold a great deal without raising its voice.', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Experience 3', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|20"},"margin":{"bottom":"var:preset|spacing|60"}},"@tablet":{"spacing":{"margin":{"bottom":"var:preset|spacing|70"}}},"@mobile":{"spacing":{"margin":{"bottom":"var:preset|spacing|70"}}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Period', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"typography":{"fontStyle":"normal","fontWeight":"600"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}},"fontSize":"small"} -->
<p class="has-small-font-size" style="margin-bottom:var(--wp--preset--spacing--20);font-style:normal;font-weight:600">2008—2011</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Designer, Field Press', 'metis' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Book covers and interiors — where she learned to make a jacket carry a whole argument.', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Experience 4', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|20"},"margin":{"bottom":"var:preset|spacing|60"}},"@tablet":{"spacing":{"margin":{"bottom":"var:preset|spacing|70"}}},"@mobile":{"spacing":{"margin":{"bottom":"var:preset|spacing|70"}}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Period', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"typography":{"fontStyle":"normal","fontWeight":"600"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}},"fontSize":"small"} -->
<p class="has-small-font-size" style="margin-bottom:var(--wp--preset--spacing--20);font-style:normal;font-weight:600">2006—2008</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Junior Designer, Small Ridge', 'metis' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Where she learned, mostly, what not to do.', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_html_x( 'CTA and playlist', 'Name of a Group block', 'metis' ); ?>","description":"<?php echo esc_html_x( 'A static stand-in for the core Playlist block — cover, waveform, now-playing bar, and a numbered tracklist. Swap for the real Playlist block once audio and covers exist.', 'Description of a Group block', 'metis' ); ?>"},"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|70"}},"layout":{"type":"constrained"},"anchor":"sound"} -->
<section class="wp-block-group alignwide" id="sound" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"verticalAlignment":"top","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-top"><!-- wp:column {"verticalAlignment":"top","width":"20%"} -->
<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:20%"><!-- wp:heading {"align":"wide","className":"is-style-eyebrow"} -->
<h2 class="is-style-eyebrow wp-block-heading alignwide"><?php esc_html_e( 'Music', 'metis' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"top","style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column is-vertically-aligned-top"><!-- wp:heading {"fontSize":"3-x-large"} -->
<h2 class="wp-block-heading has-3-x-large-font-size"><?php esc_html_e( 'When the drawing’s done, I make things you listen to instead of look at—voice, field recordings, the odd remix, mostly gathered from the same coasts I spend the day surveying.', 'metis' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:playlist {"showPlayButtonArtwork":true,"showArtists":false,"showNumbers":false,"waveformBackgroundColor":"#0a0a0a40","align":"wide","style":{"elements":{"link":{"color":{"text":"var:preset|color|theme-1"}}}},"textColor":"theme-1"} -->
<figure class="wp-block-playlist alignwide has-theme-1-color has-text-color has-link-color"><ol class="wp-block-playlist__tracklist wp-block-playlist__tracklist-artist-is-hidden"><!-- wp:playlist-track {"src":"<?php echo esc_url( get_template_directory_uri() ); ?>/assets/audio/1-small-things.m4a","album":"<?php echo esc_attr_x( 'Unknown album', 'Album of a sample playlist track', 'metis' ); ?>","artist":"3xBlast","image":"<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/metis-artifact\u002d\u002daudio-track-1.webp","imageAlt":"","length":"1:03","title":"<?php echo esc_attr_x( 'Small Things', 'Title of a sample playlist track', 'metis' ); ?>"} /-->

<!-- wp:playlist-track {"src":"<?php echo esc_url( get_template_directory_uri() ); ?>/assets/audio/2-near-and-far.m4a","album":"<?php echo esc_attr_x( 'Unknown album', 'Album of a sample playlist track', 'metis' ); ?>","artist":"Joth","image":"<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/metis-artifact\u002d\u002daudio-track-2.webp","imageAlt":"","length":"0:54","title":"<?php echo esc_attr_x( 'Near and Far', 'Title of a sample playlist track', 'metis' ); ?>"} /-->

<!-- wp:playlist-track {"src":"<?php echo esc_url( get_template_directory_uri() ); ?>/assets/audio/3-long-journey.m4a","album":"<?php echo esc_attr_x( 'Unknown album', 'Album of a sample playlist track', 'metis' ); ?>","artist":"Sudocolon","image":"<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/metis-artifact\u002d\u002daudio-track-3.webp","imageAlt":"","length":"0:52","title":"<?php echo esc_attr_x( 'Long Journey', 'Title of a sample playlist track', 'metis' ); ?>"} /--></ol></figure>
<!-- /wp:playlist --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer-b"} /-->
