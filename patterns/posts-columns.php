<?php
/**
 * Title: Posts, media columns
 * Slug: metis/posts-columns
 * Categories: metis_posts
 * Block Types: core/query
 * Description: Post list in columns: featured image beside title, meta and excerpt.
 *
 * @package metis
 */

?>
<!-- wp:group {"tagName":"section","align":"wide","metadata":{"name":"<?php echo esc_html_x( 'Posts, media columns', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:pattern {"slug":"metis/hidden-posts-columns"} /--></section>
<!-- /wp:group -->
