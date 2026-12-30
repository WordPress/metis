<?php
/**
 * Title: Sidebar, author and related posts
 * Slug: metis/sidebar-author
 * Categories: posts
 * Description: A card with the author of the post above a card with small thumbnail rows of recent posts.
 *
 * @package metis
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Sidebar', 'Name of a Group block', 'metis' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Meet the Author', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30","padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}},"border":{"radius":"var:preset|border-radius|x-large","width":"1px"}},"backgroundColor":"base-2","borderColor":"accent-6","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group has-border-color has-accent-6-border-color has-base-2-background-color has-background" style="border-width:1px;border-radius:var(--wp--preset--border-radius--x-large);padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)"><!-- wp:avatar {"size":88} /-->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Card Wrapper', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":{"top":"0"}}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:heading {"style":{"typography":{"textTransform":"uppercase"},"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}},"fontSize":"small"} -->
<h2 class="wp-block-heading has-small-font-size" style="margin-bottom:var(--wp--preset--spacing--30);text-transform:uppercase"><?php esc_html_e( 'Meet the author', 'metis' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:post-author-name {"isLink":true,"className":"no-underline is-style-plain","fontSize":"medium"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Related Posts', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--60)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Card Wrapper', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|30","padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}},"border":{"radius":"var:preset|border-radius|x-large","width":"1px"}},"backgroundColor":"base-2","borderColor":"accent-6","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group has-border-color has-accent-6-border-color has-base-2-background-color has-background" style="border-width:1px;border-radius:var(--wp--preset--border-radius--x-large);padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)"><!-- wp:heading {"fontSize":"small"} -->
<h2 class="wp-block-heading has-small-font-size"><?php esc_html_e( 'Related posts', 'metis' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:pattern {"slug":"metis/posts-sidebar"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
