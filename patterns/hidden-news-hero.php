<?php
/**
 * Title: News, hero
 * Slug: metis/hidden-news-hero
 * Inserter: no
 * Description: The hero of the News template and page.
 *
 * @package metis
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Hero Block Wrapper', 'Name of a Group block', 'metis' ); ?>","blockVisibility":{"viewport":{"tablet":false,"mobile":false}}},"align":"full","style":{"@tablet":{"spacing":{"margin":{"top":"-2rem"}}},"@mobile":{"spacing":{"margin":{"top":"-2rem"}}},"spacing":{"margin":{"bottom":"-4rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-bottom:-4rem"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"verticalAlignment":"bottom"} -->
<div class="wp-block-column is-vertically-aligned-bottom"><!-- wp:heading {"level":1,"metadata":{"name":"<?php echo esc_html_x( 'News', 'Name of a Heading block', 'metis' ); ?>"},"style":{"typography":{"textAlign":"left","fontStyle":"normal","fontWeight":"600","letterSpacing":"-0.5rem","lineHeight":"1"}},"fitText":true} -->
<h1 class="wp-block-heading has-text-align-left has-fit-text" style="font-style:normal;font-weight:600;letter-spacing:-0.5rem;line-height:1"><?php esc_html_e( 'News', 'metis' ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"top"} -->
<div class="wp-block-column is-vertically-aligned-top"><!-- wp:columns {"metadata":{"blockVisibility":{"viewport":{"tablet":false,"mobile":false}}},"style":{"spacing":{"blockGap":{"top":"0","left":"0"},"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:column -->
<div class="wp-block-column"></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"metadata":{"name":"<?php echo esc_html_x( 'Statement', 'Name of a Paragraph block', 'metis' ); ?>"},"style":{"typography":{"fontStyle":"normal","fontWeight":"600"}},"fontSize":"medium","fontFamily":"openrunde"} -->
<p class="has-openrunde-font-family has-medium-font-size" style="font-style:normal;font-weight:600"><?php esc_html_e( 'The news, gathered each morning—what happened, what it changed, and what is still moving.', 'metis' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Hero Block Wrapper Mobile', 'Name of a Group block', 'metis' ); ?>","blockVisibility":{"viewport":{"desktop":false}}},"align":"wide","style":{"@tablet":{"spacing":{"margin":{"top":"-2rem"}}},"@mobile":{"spacing":{"margin":{"top":"-2rem"}}},"border":{"bottom":{"width":"1px","style":"dotted"}},"spacing":{"padding":{"top":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide" style="border-bottom-style:dotted;border-bottom-width:1px;padding-top:var(--wp--preset--spacing--80)"><!-- wp:heading {"level":1,"metadata":{"name":"<?php echo esc_html_x( 'News', 'Name of a Heading block', 'metis' ); ?>"},"style":{"typography":{"textAlign":"center","fontStyle":"normal","fontWeight":"600","letterSpacing":"-0.61rem","lineHeight":"0.5"}},"fitText":true} -->
<h1 class="wp-block-heading has-text-align-center has-fit-text" style="font-style:normal;font-weight:600;letter-spacing:-0.61rem;line-height:0.5"><?php esc_html_e( 'News', 'metis' ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group -->
