<?php
/**
 * Title: Posts, related sidebar
 * Slug: metis/posts-sidebar
 * Categories: metis_posts
 * Block Types: core/query
 * Description: Small thumbnail rows of recent posts, for sidebars.
 *
 * @package metis
 */

?>
<!-- wp:query {"query":{"perPage":4,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false,"taxQuery":null,"parents":[],"excludeCurrent":null},"metadata":{"name":"<?php echo esc_html_x( 'Posts, related sidebar', 'Name of a Query Loop block', 'metis' ); ?>","description":"<?php echo esc_html_x( 'Small thumbnail rows of recent posts, for sidebars.', 'Description of a Query Loop block', 'metis' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-query"><!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<!-- wp:columns {"metadata":{"name":"<?php echo esc_html_x( 'Related Post Columns', 'Name of a Columns block', 'metis' ); ?>"}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"88px"} -->
<div class="wp-block-column" style="flex-basis:88px"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":""} -->
<div class="wp-block-column"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Title and Meta', 'Name of a Group block', 'metis' ); ?>"},"style":{"layout":{"selfStretch":"fill","flexSize":null},"spacing":{"blockGap":{"top":"0"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:post-title {"level":3,"isLink":true,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|20"}},"@tablet":{"typography":{"fontSize":"var:preset|font-size|large"}},"@mobile":{"typography":{"fontSize":"var:preset|font-size|large"}}},"fontSize":"medium"} /-->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Meta: Date and more', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|20","padding":{"top":"0","bottom":"0"}},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group" style="padding-top:0;padding-bottom:0"><!-- wp:post-date {"format":"M j Y","isLink":true,"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"className":"no-underline","style":{"css":"white-space: nowrap;"}} /-->

<!-- wp:read-more {"content":"+"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->
