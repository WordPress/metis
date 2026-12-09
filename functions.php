<?php
/**
 * Mētis functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Metis
 * @since Metis 1.0
 */

/*
 * Two stylesheets: style.css for the site and assets/css/editor-style.css for
 * the Editor. They follow the same sections; change a rule in both. The
 * design itself lives in theme.json.
 */
if ( ! function_exists( 'metis_editor_style' ) ) :
	/**
	 * Load the editor stylesheet.
	 */
	function metis_editor_style() {
		add_editor_style( 'assets/css/editor-style.css' );
	}
endif;
add_action( 'after_setup_theme', 'metis_editor_style' );

if ( ! function_exists( 'metis_styles' ) ) :
	/**
	 * Enqueue the theme stylesheet.
	 */
	function metis_styles() {
		$src = SCRIPT_DEBUG ? 'style.css' : 'style.min.css';

		wp_register_style(
			'metis-style',
			get_parent_theme_file_uri( $src ),
			array(),
			wp_get_theme( get_template() )->get( 'Version' )
		);
		// The path lets WordPress print the stylesheet inline.
		wp_style_add_data( 'metis-style', 'path', get_parent_theme_file_path( $src ) );
		wp_enqueue_style( 'metis-style' );
	}
endif;
add_action( 'wp_enqueue_scripts', 'metis_styles' );

/*
 * Block styles, picked in the Editor from a block's Styles panel.
 *
 * - Button, Glossy: a see-through sheen over the colours you choose (CSS in style.css).
 * - Group, Gradient: a breathing fade into the page background (CSS in style.css).
 * - Quote, Hanging: the ❝ sits beside the text, testimonial-style (CSS in theme.json).
 * - Quote, Blank: keeps the bubble without the mark (CSS in theme.json).
 * - Paragraph, Heading and the overlay's Close button, Eyebrow: the small
 *   uppercase line that opens sections. Built from style_data, so the Editor
 *   renders it natively and every property stays editable per block.
 */
if ( ! function_exists( 'metis_block_styles' ) ) :
	/**
	 * Register the theme's block styles.
	 */
	function metis_block_styles() {
		register_block_style(
			'core/button',
			array(
				'name'  => 'glossy',
				'label' => __( 'Glossy', 'metis' ),
			)
		);
		register_block_style(
			'core/group',
			array(
				'name'  => 'gradient-flow',
				'label' => __( 'Gradient', 'metis' ),
			)
		);
		register_block_style(
			'core/quote',
			array(
				'name'  => 'hanging',
				'label' => __( 'Hanging', 'metis' ),
			)
		);
		register_block_style(
			'core/quote',
			array(
				'name'  => 'blank',
				'label' => __( 'Blank', 'metis' ),
			)
		);
		register_block_style(
			array( 'core/paragraph', 'core/heading', 'core/navigation-overlay-close' ),
			array(
				'name'       => 'eyebrow',
				'label'      => __( 'Eyebrow', 'metis' ),
				'style_data' => array(
					'typography' => array(
						'fontFamily'    => 'var:preset|font-family|openrunde',
						'fontSize'      => 'var:preset|font-size|small',
						'fontStyle'     => 'normal',
						'fontWeight'    => '600',
						'lineHeight'    => '1.6',
						'letterSpacing' => '0.01rem',
						'textTransform' => 'uppercase',
					),
				),
			)
		);
	}
endif;
add_action( 'init', 'metis_block_styles' );

/*
 * The SVG filter behind the metis-motion-blur class (see style.css): 12px of
 * blur along x and none along y, so a Cover's image streaks sideways. Printed
 * in the page because CSS filters only reach SVG in the same document; the
 * element is invisible. Core prints duotone filters the same way.
 */
if ( ! function_exists( 'metis_motion_blur_svg' ) ) :
	/**
	 * Print the SVG filter behind the metis-motion-blur class.
	 */
	function metis_motion_blur_svg() {
		echo '<svg xmlns="http://www.w3.org/2000/svg" width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false"><filter id="metis-motion-blur" x="-20%" y="-20%" width="140%" height="140%"><feGaussianBlur stdDeviation="12 0" /></filter></svg>';
	}
endif;
add_action( 'wp_body_open', 'metis_motion_blur_svg' );

/*
 * Register the pattern categories the theme's patterns declare, so every pattern
 * groups under a labelled tab in the inserter instead of scattering or hiding.
 * Slugs match the `Categories:` headers the patterns already use.
 */
if ( ! function_exists( 'metis_pattern_categories' ) ) :
	/**
	 * Register the pattern categories the theme's patterns declare.
	 */
	function metis_pattern_categories() {
		$categories = array(
			'about'          => __( 'About', 'metis' ),
			'pages'          => __( 'Pages', 'metis' ),
			'call-to-action' => __( 'Call to Action', 'metis' ),
			'clients'        => __( 'Clients', 'metis' ),
			'contact'        => __( 'Contact', 'metis' ),
			'portfolio'      => __( 'Portfolio', 'metis' ),
			'posts'          => __( 'Posts', 'metis' ),
			'services'       => __( 'Services', 'metis' ),
			'team'           => __( 'Team', 'metis' ),
			'testimonials'   => __( 'Testimonials', 'metis' ),
			'text'           => __( 'Text', 'metis' ),
		);
		foreach ( $categories as $slug => $label ) {
			register_block_pattern_category( $slug, array( 'label' => $label ) );
		}
	}
endif;
add_action( 'init', 'metis_pattern_categories' );

/*
 * Comments call-to-action binding source. Bind a paragraph's content to
 * "metis/comments-cta" and it renders "Comment first" when the post has no
 * comments, "Join in" once it has some - meant
 * to sit beside the Comments Link block, which keeps showing the count.
 */
if ( ! function_exists( 'metis_comments_cta_binding' ) ) :
	/**
	 * Register the comments call-to-action binding source.
	 */
	function metis_comments_cta_binding() {
		register_block_bindings_source(
			'metis/comments-cta',
			array(
				'label'              => __( 'Comments CTA', 'metis' ),
				'uses_context'       => array( 'postId' ),
				'get_value_callback' => function ( $args, $block ) {
					$post_id = isset( $block->context['postId'] ) ? $block->context['postId'] : get_the_ID();
					if ( ! $post_id ) {
						return '';
					}
					$label = ( 0 === (int) get_comments_number( $post_id ) )
						? __( 'Comment first', 'metis' )
						: __( 'Join in', 'metis' );
					return '<a href="' . esc_url( get_comments_link( $post_id ) ) . '">' . esc_html( $label ) . '</a>';
				},
			)
		);
	}
endif;
add_action( 'init', 'metis_comments_cta_binding' );

/*
 * Site name binding source. Bind a paragraph's content to "metis/site-title"
 * and it shows the site's own name. The Fit Text watermarks in the `footer`
 * and `footer-links` parts use it, since the Site Title block has no Fit
 * Text. The Editor script shows the same name in the canvas.
 */
if ( ! function_exists( 'metis_site_title_binding' ) ) :
	/**
	 * Register the site name binding source.
	 */
	function metis_site_title_binding() {
		register_block_bindings_source(
			'metis/site-title',
			array(
				'label'              => __( 'Site Title', 'metis' ),
				'get_value_callback' => function () {
					return esc_html( get_bloginfo( 'name' ) );
				},
			)
		);
	}
endif;
add_action( 'init', 'metis_site_title_binding' );

if ( ! function_exists( 'metis_site_title_binding_editor' ) ) :
	/**
	 * Register the site title binding source in the editor.
	 */
	function metis_site_title_binding_editor() {
		wp_add_inline_script(
			'wp-blocks',
			"wp.blocks.registerBlockBindingsSource && wp.blocks.registerBlockBindingsSource({name:'metis/site-title',getValues:function(o){var b=o.select('core').getEntityRecord('root','__unstableBase');return {content:(b&&b.name)||''};}});"
		);
	}
endif;
add_action( 'enqueue_block_editor_assets', 'metis_site_title_binding_editor' );

if ( ! function_exists( 'metis_playlist_track_placeholder_id' ) ) :
	/**
	 * Let file-based Playlist tracks render on the front end.
	 *
	 * The Playlist block's render callback skips any track without an
	 * attachment id and returns nothing when no tracks survive — but a
	 * theme pattern can only ship file URLs, never media-library ids.
	 * Give id-less tracks with a source a placeholder id; the callback
	 * only checks that it is non-empty, and every rendered value comes
	 * from the track's own attributes. Remove once fixed upstream:
	 * https://github.com/WordPress/gutenberg/issues/83857
	 *
	 * @param array $parsed_block The parsed block.
	 * @return array The parsed block, with placeholder ids added.
	 */
	function metis_playlist_track_placeholder_id( $parsed_block ) {
		if ( ! empty( $parsed_block['innerBlocks'] ) ) {
			foreach ( $parsed_block['innerBlocks'] as $i => $inner_block ) {
				$parsed_block['innerBlocks'][ $i ] = metis_playlist_track_placeholder_id( $inner_block );
			}
		}
		if (
			'core/playlist-track' === $parsed_block['blockName'] &&
			empty( $parsed_block['attrs']['id'] ) &&
			! empty( $parsed_block['attrs']['src'] )
		) {
			$parsed_block['attrs']['id'] = -1;
		}
		return $parsed_block;
	}
endif;
add_filter( 'render_block_data', 'metis_playlist_track_placeholder_id' );

/*
 * Core bundles its generic Query Loop patterns under a category that is
 * also labelled "Posts", so the inserter shows two Posts groups beside
 * the theme's own. The theme's Posts collection covers that ground, so
 * core's are dropped and the heading collapses back to one.
 */
if ( ! function_exists( 'metis_collapse_posts_patterns' ) ) :
	/**
	 * Unregister core's generic Query Loop patterns.
	 */
	function metis_collapse_posts_patterns() {
		foreach ( WP_Block_Patterns_Registry::get_instance()->get_all_registered() as $pattern ) {
			$categories = (array) ( $pattern['categories'] ?? array() );
			if ( 0 === strpos( $pattern['name'], 'core/' ) && array_intersect( array( 'query', 'posts' ), $categories ) ) {
				unregister_block_pattern( $pattern['name'] );
			}
		}
	}
endif;
add_action( 'init', 'metis_collapse_posts_patterns', 20 );
