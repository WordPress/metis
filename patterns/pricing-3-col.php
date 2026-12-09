<?php
/**
 * Title: Pricing, 3 plans
 * Slug: metis/pricing-3-col
 * Categories: services
 * Description: Three ways to work together, priced plainly, each with its own call to action.
 *
 * @package metis
 */

?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_html_x( 'Pricing, 3 plans', 'Name of a Group block', 'metis' ); ?>"},"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Eyebrow', 'Name of a Paragraph block', 'metis' ); ?>"},"align":"wide","className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow alignwide"><?php esc_html_e( 'What it costs', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Price Table Outer Wrapper', 'Name of a Group block', 'metis' ); ?>"},"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}},"border":{"radius":{"topLeft":"15px","topRight":"15px","bottomLeft":"15px","bottomRight":"15px"}},"background":{"gradient":"var:preset|gradient|gradient-8"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="border-top-left-radius:15px;border-top-right-radius:15px;border-bottom-left-radius:15px;border-bottom-right-radius:15px;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)"><!-- wp:columns {"metadata":{"blockVisibility":{"viewport":{"tablet":false}}},"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"verticalAlignment":"stretch"} -->
<div class="wp-block-column is-vertically-aligned-stretch"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Plan Card', 'Name of a Group block', 'metis' ); ?>"},"style":{"border":{"radius":{"topLeft":"15px","topRight":"15px","bottomLeft":"15px","bottomRight":"15px"}},"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":{"top":"var:preset|spacing|30"}},"dimensions":{"minHeight":"100%"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","verticalAlignment":"space-between"}} -->
<div class="wp-block-group" style="border-top-left-radius:15px;border-top-right-radius:15px;border-bottom-left-radius:15px;border-bottom-right-radius:15px;min-height:100%;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Titles', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"top":"0","left":"0"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Studio Day', 'metis' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontFamily":"openrunde"} -->
<p class="has-openrunde-font-family"><?php esc_html_e( 'One day, all three of us, one problem.', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Copy', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"top":"0","left":"0"},"padding":{"bottom":"var:preset|spacing|40"}},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Price Wrapper', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|20"},"padding":{"bottom":"var:preset|spacing|30"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--30)"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Price Value', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"typography":{"fontStyle":"normal","fontWeight":"600","letterSpacing":"-0.05rem"}},"fontSize":"3-x-large","fontFamily":"openrunde"} -->
<p class="has-openrunde-font-family has-3-x-large-font-size" style="font-style:normal;font-weight:600;letter-spacing:-0.05rem">$1200.00</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Per Month', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}},"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow" style="padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)"><?php esc_html_e( '/month', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","fontFamily":"openrunde"} -->
<p class="has-accent-4-color has-text-color has-link-color has-openrunde-font-family"><?php esc_html_e( 'What\'s included:', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","fontFamily":"openrunde"} -->
<ul class="wp-block-list has-accent-4-color has-text-color has-link-color has-openrunde-font-family"><!-- wp:list-item -->
<li><?php esc_html_e( 'A working session, not a pitch', 'metis' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Notes and next steps in writing', 'metis' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'No deck', 'metis' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:list {"ordered":true,"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","fontFamily":"openrunde"} -->
<ol class="wp-block-list has-accent-4-color has-text-color has-link-color has-openrunde-font-family"><!-- wp:list-item -->
<li><?php esc_html_e( 'A working session, not a pitch', 'metis' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Notes and next steps in writing', 'metis' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'No deck', 'metis' ); ?></li>
<!-- /wp:list-item --></ol>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-glossy","style":{"dimensions":{"width":"var:preset|dimension|100"}}} -->
<div class="wp-block-button is-style-glossy"><a class="wp-block-button__link wp-element-button" href="#begin"><?php esc_html_e( 'Book a day', 'metis' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Plan Card', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30"}},"border":{"radius":{"topLeft":"15px","topRight":"15px","bottomLeft":"15px","bottomRight":"15px"}},"dimensions":{"minHeight":"100%"}},"backgroundColor":"base-2","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","verticalAlignment":"space-between"}} -->
<div class="wp-block-group has-base-2-background-color has-background" style="border-top-left-radius:15px;border-top-right-radius:15px;border-bottom-left-radius:15px;border-bottom-right-radius:15px;min-height:100%;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Titles', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"top":"0","left":"0"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Project', 'metis' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontFamily":"openrunde"} -->
<p class="has-openrunde-font-family"><?php esc_html_e( 'Scoped, with a beginning and an end.', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Copy', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"top":"0","left":"0"},"padding":{"bottom":"var:preset|spacing|40"}},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Price Wrapper', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|20"},"padding":{"bottom":"var:preset|spacing|30"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--30)"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Price Value', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"typography":{"fontStyle":"normal","fontWeight":"600","letterSpacing":"-0.05rem"}},"fontSize":"3-x-large","fontFamily":"openrunde"} -->
<p class="has-openrunde-font-family has-3-x-large-font-size" style="font-style:normal;font-weight:600;letter-spacing:-0.05rem">$800.00</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Per Month', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}},"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow" style="padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)"><?php esc_html_e( '/month', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","fontFamily":"openrunde"} -->
<p class="has-accent-4-color has-text-color has-link-color has-openrunde-font-family"><?php esc_html_e( 'What\'s included:', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","fontFamily":"openrunde"} -->
<ul class="wp-block-list has-accent-4-color has-text-color has-link-color has-openrunde-font-family"><!-- wp:list-item -->
<li><?php esc_html_e( 'Identity, words, or a site', 'metis' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Two revisions, honest ones', 'metis' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'A handover you can keep', 'metis' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-glossy","style":{"dimensions":{"width":"var:preset|dimension|100"}}} -->
<div class="wp-block-button is-style-glossy"><a class="wp-block-button__link wp-element-button" href="#begin"><?php esc_html_e( 'Start a project', 'metis' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"stretch"} -->
<div class="wp-block-column is-vertically-aligned-stretch"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Plan Card', 'Name of a Group block', 'metis' ); ?>"},"style":{"border":{"radius":{"topLeft":"15px","topRight":"15px","bottomLeft":"15px","bottomRight":"15px"}},"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}},"dimensions":{"minHeight":"100%"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","verticalAlignment":"space-between"}} -->
<div class="wp-block-group" style="border-top-left-radius:15px;border-top-right-radius:15px;border-bottom-left-radius:15px;border-bottom-right-radius:15px;min-height:100%;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Titles', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"top":"0","left":"0"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Retainer', 'metis' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontFamily":"openrunde"} -->
<p class="has-openrunde-font-family"><?php esc_html_e( 'Ongoing help, a few days each month.', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Copy', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"top":"0","left":"0"},"padding":{"bottom":"var:preset|spacing|40"}},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Price Wrapper', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|20"},"padding":{"bottom":"var:preset|spacing|30"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--30)"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Price Value', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"typography":{"fontStyle":"normal","fontWeight":"600","letterSpacing":"-0.05rem"}},"fontSize":"3-x-large","fontFamily":"openrunde"} -->
<p class="has-openrunde-font-family has-3-x-large-font-size" style="font-style:normal;font-weight:600;letter-spacing:-0.05rem">$240.00</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Per Month', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}},"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow" style="padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)"><?php esc_html_e( '/month', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","fontFamily":"openrunde"} -->
<p class="has-accent-4-color has-text-color has-link-color has-openrunde-font-family"><?php esc_html_e( 'What\'s included:', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","fontFamily":"openrunde"} -->
<ul class="wp-block-list has-accent-4-color has-text-color has-link-color has-openrunde-font-family"><!-- wp:list-item -->
<li><?php esc_html_e( 'Priority scheduling', 'metis' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Small fixes inside the week', 'metis' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Cancel anytime, no ceremony', 'metis' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-glossy","style":{"dimensions":{"width":"var:preset|dimension|100"}}} -->
<div class="wp-block-button is-style-glossy"><a class="wp-block-button__link wp-element-button" href="#begin"><?php esc_html_e( 'Keep us around', 'metis' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"isStackedOnMobile":false,"metadata":{"name":"<?php echo esc_html_x( 'Columns Tablet', 'Name of a Columns block', 'metis' ); ?>","blockVisibility":{"viewport":{"desktop":false,"mobile":false}}},"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide is-not-stacked-on-mobile"><!-- wp:column {"verticalAlignment":"stretch"} -->
<div class="wp-block-column is-vertically-aligned-stretch"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Plan Card', 'Name of a Group block', 'metis' ); ?>"},"style":{"border":{"radius":{"topLeft":"15px","topRight":"15px","bottomLeft":"15px","bottomRight":"15px"}},"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":{"top":"var:preset|spacing|30"}},"dimensions":{"minHeight":"100%"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","verticalAlignment":"space-between"}} -->
<div class="wp-block-group" style="border-top-left-radius:15px;border-top-right-radius:15px;border-bottom-left-radius:15px;border-bottom-right-radius:15px;min-height:100%;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Titles', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"top":"0","left":"0"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Studio Day', 'metis' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontFamily":"openrunde"} -->
<p class="has-openrunde-font-family"><?php esc_html_e( 'One day, all three of us, one problem.', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Copy', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"top":"0","left":"0"},"padding":{"bottom":"var:preset|spacing|40"}},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Price Wrapper', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|20"},"padding":{"bottom":"var:preset|spacing|30"}},"@tablet":{"layout":{"orientation":"vertical"},"spacing":{"blockGap":{"top":"0"}}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--30)"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Price Value', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"typography":{"fontStyle":"normal","fontWeight":"600","letterSpacing":"-0.05rem"},"@tablet":{"typography":{"fontSize":"var:preset|font-size|x-large","lineHeight":"1"}}},"fontSize":"3-x-large","fontFamily":"openrunde"} -->
<p class="has-openrunde-font-family has-3-x-large-font-size" style="font-style:normal;font-weight:600;letter-spacing:-0.05rem">$1200.00</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Per Month', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}},"@tablet":{"typography":{"lineHeight":"1"}}},"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow" style="padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)"><?php esc_html_e( '/month', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","fontFamily":"openrunde"} -->
<p class="has-accent-4-color has-text-color has-link-color has-openrunde-font-family"><?php esc_html_e( 'What\'s included:', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","fontFamily":"openrunde"} -->
<ul class="wp-block-list has-accent-4-color has-text-color has-link-color has-openrunde-font-family"><!-- wp:list-item -->
<li><?php esc_html_e( 'A working session, not a pitch', 'metis' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Notes and next steps in writing', 'metis' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'No deck', 'metis' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-glossy","style":{"dimensions":{"width":"var:preset|dimension|100"}}} -->
<div class="wp-block-button is-style-glossy"><a class="wp-block-button__link wp-element-button" href="#begin"><?php esc_html_e( 'Book a day', 'metis' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Plan Card', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30"}},"border":{"radius":{"topLeft":"15px","topRight":"15px","bottomLeft":"15px","bottomRight":"15px"}},"dimensions":{"minHeight":"100%"}},"backgroundColor":"base-2","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","verticalAlignment":"space-between"}} -->
<div class="wp-block-group has-base-2-background-color has-background" style="border-top-left-radius:15px;border-top-right-radius:15px;border-bottom-left-radius:15px;border-bottom-right-radius:15px;min-height:100%;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Titles', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"top":"0","left":"0"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Project', 'metis' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontFamily":"openrunde"} -->
<p class="has-openrunde-font-family"><?php esc_html_e( 'Scoped, with a beginning and an end.', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Copy', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"top":"0","left":"0"},"padding":{"bottom":"var:preset|spacing|40"}},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Price Wrapper', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|20"},"padding":{"bottom":"var:preset|spacing|30"}},"@tablet":{"layout":{"orientation":"vertical"},"spacing":{"blockGap":{"top":"0"}}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--30)"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Price Value', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"typography":{"fontStyle":"normal","fontWeight":"600","letterSpacing":"-0.05rem"},"@tablet":{"typography":{"fontSize":"var:preset|font-size|x-large","lineHeight":"1"}}},"fontSize":"3-x-large","fontFamily":"openrunde"} -->
<p class="has-openrunde-font-family has-3-x-large-font-size" style="font-style:normal;font-weight:600;letter-spacing:-0.05rem">$800.00</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Per Month', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}},"@tablet":{"typography":{"lineHeight":"1"}}},"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow" style="padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)"><?php esc_html_e( '/month', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","fontFamily":"openrunde"} -->
<p class="has-accent-4-color has-text-color has-link-color has-openrunde-font-family"><?php esc_html_e( 'What\'s included:', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","fontFamily":"openrunde"} -->
<ul class="wp-block-list has-accent-4-color has-text-color has-link-color has-openrunde-font-family"><!-- wp:list-item -->
<li><?php esc_html_e( 'Identity, words, or a site', 'metis' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Two revisions, honest ones', 'metis' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'A handover you can keep', 'metis' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-glossy","style":{"dimensions":{"width":"var:preset|dimension|100"}}} -->
<div class="wp-block-button is-style-glossy"><a class="wp-block-button__link wp-element-button" href="#begin"><?php esc_html_e( 'Start a project', 'metis' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"stretch"} -->
<div class="wp-block-column is-vertically-aligned-stretch"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Plan Card', 'Name of a Group block', 'metis' ); ?>"},"style":{"border":{"radius":{"topLeft":"15px","topRight":"15px","bottomLeft":"15px","bottomRight":"15px"}},"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}},"dimensions":{"minHeight":"100%"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","verticalAlignment":"space-between"}} -->
<div class="wp-block-group" style="border-top-left-radius:15px;border-top-right-radius:15px;border-bottom-left-radius:15px;border-bottom-right-radius:15px;min-height:100%;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Titles', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"top":"0","left":"0"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Retainer', 'metis' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontFamily":"openrunde"} -->
<p class="has-openrunde-font-family"><?php esc_html_e( 'Ongoing help, a few days each month.', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Copy', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"top":"0","left":"0"},"padding":{"bottom":"var:preset|spacing|40"}},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Price Wrapper', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|20"},"padding":{"bottom":"var:preset|spacing|30"}},"@tablet":{"spacing":{"blockGap":{"top":"0"}},"layout":{"orientation":"vertical"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--30)"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Price Value', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"typography":{"fontStyle":"normal","fontWeight":"600","letterSpacing":"-0.05rem"},"@tablet":{"typography":{"fontSize":"var:preset|font-size|x-large","lineHeight":"1"}}},"fontSize":"3-x-large","fontFamily":"openrunde"} -->
<p class="has-openrunde-font-family has-3-x-large-font-size" style="font-style:normal;font-weight:600;letter-spacing:-0.05rem">$240.00</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Per Month', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}},"@tablet":{"typography":{"lineHeight":"1"}}},"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow" style="padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)"><?php esc_html_e( '/month', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","fontFamily":"openrunde"} -->
<p class="has-accent-4-color has-text-color has-link-color has-openrunde-font-family"><?php esc_html_e( 'What\'s included:', 'metis' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-4"}}}},"textColor":"accent-4","fontFamily":"openrunde"} -->
<ul class="wp-block-list has-accent-4-color has-text-color has-link-color has-openrunde-font-family"><!-- wp:list-item -->
<li><?php esc_html_e( 'Priority scheduling', 'metis' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Small fixes inside the week', 'metis' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Cancel anytime, no ceremony', 'metis' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-glossy","style":{"dimensions":{"width":"var:preset|dimension|100"}}} -->
<div class="wp-block-button is-style-glossy"><a class="wp-block-button__link wp-element-button" href="#begin"><?php esc_html_e( 'Keep us around', 'metis' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
