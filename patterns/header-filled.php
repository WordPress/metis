<?php
/**
 * Title: Header, dark bar with inline menu
 * Slug: metis/header-filled
 * Categories: header
 * Block Types: core/template-part/header
 *
 * @package metis
 */

?>
<!-- wp:group {"tagName":"header","metadata":{"name":"<?php echo esc_html_x( 'Header, dark bar with inline menu', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<header class="wp-block-group" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Header Filled Container', 'Name of a Group block', 'metis' ); ?>"},"align":"wide","style":{"border":{"radius":{"topLeft":"20px","topRight":"20px","bottomLeft":"20px","bottomRight":"20px"}},"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"0"},"blockGap":{"left":"0"}},"@mobile":{"spacing":{"padding":{"right":"0","left":"var:preset|spacing|40"}}}},"backgroundColor":"accent-3","textColor":"base","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide has-base-color has-accent-3-background-color has-text-color has-background" style="border-top-left-radius:20px;border-top-right-radius:20px;border-bottom-left-radius:20px;border-bottom-right-radius:20px;padding-top:var(--wp--preset--spacing--30);padding-right:0;padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Brand Wrapper', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}},"layout":{"selfStretch":"fill","flexSize":null},"@mobile":{"layout":{"selfStretch":"fit","flexSize":null}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":32,"shouldSyncIcon":true,"style":{"color":{"duotone":["#1A1A1A","#FAFAFA"]}}} /-->

<!-- wp:site-title {"level":0,"style":{"elements":{"link":{":hover":{"color":{"text":"var:preset|color|base-3"}},"color":{"text":"var:preset|color|base"}}}},"fontSize":"small"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Nav Wrapper', 'Name of a Group block', 'metis' ); ?>"},"style":{"layout":{"selfStretch":"fill","flexSize":null},"spacing":{"blockGap":{"left":"0"}},"@tablet":{"layout":{"justifyContent":"right"}},"@mobile":{"layout":{"justifyContent":"right"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
<div class="wp-block-group"><!-- wp:navigation {"ariaLabel":"<?php echo esc_attr_x( 'Primary', 'Name of the main site navigation', 'metis' ); ?>","textColor":"base-3","backgroundColor":"accent-3","icon":"menu","overlayBackgroundColor":"accent-3","overlayTextColor":"base","style":{"spacing":{"blockGap":"0"},"layout":{"selfStretch":"fit","flexSize":null},"typography":{"fontStyle":"normal","fontWeight":"600"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} /-->

<!-- wp:search {"showLabel":false,"buttonPosition":"button-only","buttonUseIcon":true,"metadata":{"blockVisibility":{"viewport":{"desktop":false}}},"fontSize":"small"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Search Wrapper', 'Name of a Group block', 'metis' ); ?>","blockVisibility":{"viewport":{"tablet":false,"mobile":false}}},"style":{"layout":{"selfStretch":"fill","flexSize":null},"spacing":{"blockGap":{"left":"0"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group"><!-- wp:search {"showLabel":false,"buttonPosition":"button-only","buttonUseIcon":true,"fontSize":"small"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></header>
<!-- /wp:group -->
