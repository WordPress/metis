<?php
/**
 * Title: Posts, magazine list
 * Slug: metis/posts-magazine
 * Categories: metis_posts
 * Block Types: core/query
 * Description: The four latest posts as a list on a dark background, each with its image beside the title, categories, date, excerpt and a read-more link.
 *
 * @package metis
 */

?>
<!-- wp:group {"tagName":"section","align":"full","metadata":{"name":"<?php echo esc_html_x( 'Posts, magazine list', 'Name of a Group block', 'metis' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}},"elements":{"link":{"color":{"text":"var:preset|color|base"},":hover":{"color":{"text":"var:preset|color|base-3"}}}}},"backgroundColor":"accent-3","textColor":"base","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-base-color has-accent-3-background-color has-text-color has-background has-link-color" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:pattern {"slug":"metis/hidden-posts-magazine"} /--></section>
<!-- /wp:group -->
