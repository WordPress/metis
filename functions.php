<?php
/**
 * Mētis functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Metis
 * @since Metis 1.0
 */

// The design guide ability, for agents working on a live site.
require_once get_parent_theme_file_path( 'inc/abilities.php' );

if ( ! function_exists( 'metis_editor_style' ) ) :
	/**
	 * Load the theme stylesheet and editor-style.css in the Editor.
	 */
	function metis_editor_style() {
		// In a child theme, the Editor would load the child's style.css instead.
		$src = SCRIPT_DEBUG && ! is_child_theme() ? 'style.css' : 'style.min.css';

		add_editor_style( array( $src, 'assets/css/editor-style.css' ) );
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
			'core/cover',
			array(
				'name'  => 'motion-blur',
				'label' => __( 'Motion blur', 'metis' ),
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
			'core/accordion',
			array(
				'name'  => 'overlap',
				'label' => __( 'Overlap', 'metis' ),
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
			'core/post-author-name',
			array(
				'name'  => 'plain',
				'label' => __( 'Plain', 'metis' ),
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

if ( ! function_exists( 'metis_pattern_categories' ) ) :
	/**
	 * Register the theme's own pattern categories.
	 */
	function metis_pattern_categories() {
		register_block_pattern_category(
			'metis_page',
			array(
				'label'       => _x( 'Pages', 'Block pattern category', 'metis' ),
				'description' => __( 'Full page layouts, ready to be applied to a page.', 'metis' ),
			)
		);
		register_block_pattern_category(
			'metis_clients',
			array(
				'label'       => _x( 'Clients', 'Block pattern category', 'metis' ),
				'description' => __( 'Logos of the clients and partners you work with.', 'metis' ),
			)
		);
		// Core already has two categories labelled "Posts".
		register_block_pattern_category(
			'metis_posts',
			array(
				'label'       => _x( 'Post layouts', 'Block pattern category', 'metis' ),
				'description' => __( 'Lists, grids and columns of your latest posts.', 'metis' ),
			)
		);
	}
endif;
add_action( 'init', 'metis_pattern_categories' );

if ( ! function_exists( 'metis_has_block' ) ) :
	/**
	 * Whether a block type is registered, such as a Jetpack block.
	 *
	 * @param string $block_name Block name, including its namespace.
	 * @return bool
	 */
	function metis_has_block( $block_name ) {
		return WP_Block_Type_Registry::get_instance()->is_registered( $block_name );
	}
endif;

if ( ! function_exists( 'metis_unregister_jetpack_form_patterns' ) ) :
	/**
	 * Unregister the patterns that need Jetpack's form block when it isn't available.
	 */
	function metis_unregister_jetpack_form_patterns() {
		if ( metis_has_block( 'jetpack/contact-form' ) ) {
			return;
		}
		$registry = WP_Block_Patterns_Registry::get_instance();
		$patterns = array(
			'cta-newsletter',
			'cta-newsletter-card',
			'form-contact',
			'form-lead',
			'form-rsvp',
			'form-registration',
			'form-appointment',
			'form-feedback',
			'form-salesforce',
		);
		foreach ( $patterns as $pattern ) {
			if ( $registry->is_registered( 'metis/' . $pattern ) ) {
				unregister_block_pattern( 'metis/' . $pattern );
			}
		}
	}
endif;
// Jetpack registers its blocks on `init` at priority 9.
add_action( 'init', 'metis_unregister_jetpack_form_patterns', 20 );

if ( ! function_exists( 'metis_mode_toggle_render' ) ) :
	/**
	 * Make a Group with the metis-mode-toggle class work as the Dark Mode button.
	 *
	 * @param string $block_content The block content.
	 * @param array  $block         The block.
	 * @return string The block content, with the toggle attributes added.
	 */
	function metis_mode_toggle_render( $block_content, $block ) {
		if ( ! str_contains( $block['attrs']['className'] ?? '', 'metis-mode-toggle' ) ) {
			return $block_content;
		}
		$tags = new WP_HTML_Tag_Processor( $block_content );
		if ( $tags->next_tag() ) {
			$tags->set_attribute( 'role', 'button' );
			$tags->set_attribute( 'tabindex', '0' );
			$tags->set_attribute( 'aria-pressed', 'false' );
			// Keep a label the owner gave the Group; otherwise name the switch.
			if ( null === $tags->get_attribute( 'aria-label' ) ) {
				$tags->set_attribute( 'aria-label', metis_mode_toggle_is_cimmeria() ? __( 'Light mode', 'metis' ) : __( 'Dark mode', 'metis' ) );
			}
		}
		return $tags->get_updated_html();
	}
endif;
add_filter( 'render_block_core/group', 'metis_mode_toggle_render', 10, 2 );

if ( ! function_exists( 'metis_mode_toggle_variation' ) ) :
	/**
	 * Offer the Dark Mode switch in the inserter, as a Group variation with the
	 * same Icon and styles as the switch in "Header, minimal with menu button".
	 *
	 * @param array         $variations The block's variations.
	 * @param WP_Block_Type $block_type The block type.
	 * @return array The variations, with the switch added to the Group.
	 */
	function metis_mode_toggle_variation( $variations, $block_type ) {
		if ( 'core/group' !== $block_type->name ) {
			return $variations;
		}
		$variations[] = array(
			'name'        => 'metis-mode-toggle',
			'title'       => __( 'Dark Mode switch', 'metis' ),
			'description' => __( 'A button that lets each visitor switch the site to dark colours, and back.', 'metis' ),
			'scope'       => array( 'inserter' ),
			'keywords'    => array( __( 'dark', 'metis' ), __( 'light', 'metis' ), __( 'mode', 'metis' ), __( 'toggle', 'metis' ) ),
			// Match more attributes than core's Stack, which shares the vertical flex layout.
			'isActive'    => array( 'className', 'layout.type', 'layout.orientation' ),
			'attributes'  => array(
				'metadata'        => array( 'name' => _x( 'Dark Mode Button', 'Name of a Group block', 'metis' ) ),
				'className'       => 'metis-mode-toggle',
				'backgroundColor' => 'accent-3',
				'style'           => array(
					'spacing' => array(
						'padding' => array(
							'top'    => 'var:preset|spacing|20',
							'bottom' => 'var:preset|spacing|20',
							'left'   => 'var:preset|spacing|20',
							'right'  => 'var:preset|spacing|20',
						),
					),
					'border'  => array(
						'radius' => array(
							'topLeft'     => '15px',
							'topRight'    => '15px',
							'bottomLeft'  => '15px',
							'bottomRight' => '15px',
						),
					),
				),
				'layout'          => array(
					'type'              => 'flex',
					'orientation'       => 'vertical',
					'justifyContent'    => 'center',
					'verticalAlignment' => 'center',
				),
			),
			'innerBlocks' => array(
				array(
					'core/icon',
					array(
						'icon'      => 'core/shadow',
						'textColor' => 'base',
						'style'     => array( 'elements' => array( 'link' => array( 'color' => array( 'text' => 'var:preset|color|base' ) ) ) ),
					),
				),
			),
		);
		return $variations;
	}
endif;
add_filter( 'get_block_type_variations', 'metis_mode_toggle_variation', 10, 2 );

if ( ! function_exists( 'metis_mode_toggle_is_cimmeria' ) ) :
	/**
	 * Whether the site's palette is Cimmeria's, so Dark Mode has nothing to add.
	 *
	 * @return bool
	 */
	function metis_mode_toggle_is_cimmeria() {
		static $is_cimmeria = null;
		if ( null === $is_cimmeria ) {
			$colors      = static function ( $palette ) {
				return array_map( 'strtolower', array_column( (array) $palette, 'color', 'slug' ) );
			};
			$style       = wp_json_file_decode( get_theme_file_path( 'styles/cimmeria.json' ), array( 'associative' => true ) );
			$cimmeria    = $colors( $style['settings']['color']['palette'] ?? array() );
			$site        = $colors( wp_get_global_settings( array( 'color', 'palette', 'theme' ) ) );
			$is_cimmeria = ! empty( $cimmeria ) && array_intersect_assoc( $cimmeria, $site ) === $cimmeria;
		}
		return $is_cimmeria;
	}
endif;

if ( ! function_exists( 'metis_mode_toggle_colors' ) ) :
	/**
	 * Get the colours the switch turns on: Cimmeria's from styles/cimmeria.json,
	 * or the default ones from theme.json when the site already uses Cimmeria.
	 *
	 * @return array The colour settings, or an empty array.
	 */
	function metis_mode_toggle_colors() {
		// Called twice per page (wp_enqueue_scripts and wp_body_open), so read the file once.
		static $colors = null;
		if ( null === $colors ) {
			$file   = metis_mode_toggle_is_cimmeria() ? 'theme.json' : 'styles/cimmeria.json';
			$style  = wp_json_file_decode( get_theme_file_path( $file ), array( 'associative' => true ) );
			$colors = $style['settings']['color'] ?? array();
		}
		return $colors;
	}
endif;

if ( ! function_exists( 'metis_mode_toggle_styles' ) ) :
	/**
	 * Add the colours the switch turns on, as an inline stylesheet.
	 */
	function metis_mode_toggle_styles() {
		$colors = metis_mode_toggle_colors();
		$scheme = metis_mode_toggle_is_cimmeria() ? 'light' : 'dark';
		$css    = 'color-scheme:' . $scheme . ';--wp--preset--duotone--duotone-2:url(#metis-mode-artwork);';
		foreach ( $colors['palette'] ?? array() as $color ) {
			$css .= '--wp--preset--color--' . esc_attr( $color['slug'] ) . ':' . esc_attr( $color['color'] ) . ';';
		}
		wp_register_style( 'metis-mode-toggle', false, array(), wp_get_theme( get_template() )->get( 'Version' ) );
		wp_add_inline_style( 'metis-mode-toggle', 'html[data-metis-mode="dark"]{' . $css . '}' );
		wp_enqueue_style( 'metis-mode-toggle' );
	}
endif;
add_action( 'wp_enqueue_scripts', 'metis_mode_toggle_styles' );

if ( ! function_exists( 'metis_mode_toggle_head' ) ) :
	/**
	 * Print the Dark Mode toggle script in the page head.
	 */
	function metis_mode_toggle_head() {
		wp_print_inline_script_tag(
			"(function(){var k='metis-mode',h=document.documentElement,s='.metis-mode-toggle';" .
			"function sync(){document.querySelectorAll(s).forEach(function(b){b.setAttribute('aria-pressed',h.dataset.metisMode?'true':'false')})}" .
			"function toggle(){if(h.dataset.metisMode){delete h.dataset.metisMode}else{h.dataset.metisMode='dark'}sync();" .
			"try{if(h.dataset.metisMode){localStorage.setItem(k,'dark')}else{localStorage.removeItem(k)}}catch(e){}}" .
			"try{if(localStorage.getItem(k)==='dark'){h.dataset.metisMode='dark'}}catch(e){}" .
			"document.addEventListener('DOMContentLoaded',sync);" .
			"document.addEventListener('click',function(e){if(e.target.closest(s)){toggle()}});" .
			"document.addEventListener('keydown',function(e){if((e.key==='Enter'||e.key===' ')&&!e.repeat&&e.target.matches(s)){e.preventDefault();toggle()}})})();"
		);
	}
endif;
add_action( 'wp_head', 'metis_mode_toggle_head' );

if ( ! function_exists( 'metis_mode_toggle_svg' ) ) :
	/**
	 * Print the SVG filter that keeps Artwork duotone logos and icons visible in Dark Mode.
	 */
	function metis_mode_toggle_svg() {
		// Dark Mode paints the artwork in the duotone's light end; the light colours, its dark end.
		$duotone           = wp_list_filter( metis_mode_toggle_colors()['duotone'] ?? array(), array( 'slug' => 'duotone-2' ) );
		$hex               = reset( $duotone )['colors'][ metis_mode_toggle_is_cimmeria() ? 0 : 1 ] ?? '#FFFFFF';
		list( $r, $g, $b ) = array_map(
			static function ( $channel ) {
				return round( $channel / 255, 3 );
			},
			sscanf( $hex, '#%02x%02x%02x' )
		);
		printf(
			'<svg xmlns="http://www.w3.org/2000/svg" width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false"><filter id="metis-mode-artwork" color-interpolation-filters="sRGB"><feColorMatrix type="matrix" values="0 0 0 0 %1$s 0 0 0 0 %2$s 0 0 0 0 %3$s 0 0 0 1 0" /></filter></svg>',
			esc_attr( $r ),
			esc_attr( $g ),
			esc_attr( $b )
		);
	}
endif;
add_action( 'wp_body_open', 'metis_mode_toggle_svg' );
