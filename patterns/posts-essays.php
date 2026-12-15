<?php
/**
 * Title: Posts, essay list
 * Slug: metis/posts-essays
 * Categories: metis_posts
 * Block Types: core/query
 * Description: Recent posts as an inline essay list with dates and excerpts.
 *
 * @package metis
 */

?>
<!-- wp:group {"tagName":"section","align":"wide","metadata":{"name":"<?php echo esc_html_x( 'Posts, essay list', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:pattern {"slug":"metis/hidden-posts-essays"} /--></section>
<!-- /wp:group -->
