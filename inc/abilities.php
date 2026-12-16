<?php
/**
 * The design guide ability, which hands agents that work on the site through
 * the Abilities API what Mētis is built with and how it is meant to be used.
 *
 * DESIGN.md says the same thing to an agent working on the theme's files. This
 * file is for an agent working on a live site, which has no access to them, and
 * it reads the site as it is now, so it follows the active style variation and
 * anything changed in Global Styles or the Site Editor.
 *
 * @package Metis
 * @since Metis 1.0
 */

if ( ! function_exists( 'metis_register_abilities' ) ) :
	/**
	 * Register the design guide ability.
	 *
	 * It needs edit_theme_options, the capability behind the Site Editor and
	 * Global Styles, since the guide is for whoever builds the site's design.
	 */
	function metis_register_abilities() {
		$output_schema = metis_get_design_guide_schema();

		wp_register_ability(
			'metis/get-design-guide',
			array(
				'label'                 => __( 'Get Design Guide', 'metis' ),
				'description'           => __( 'Returns the design guide of the Mētis theme, read from the site as it is now. By default returns the basic design sections: the active theme, whether the palette is light or dark, the color palette and what each color is for, gradients, duotone, shadows, typography, spacing, layout widths, the Dark Mode switch, the patterns to build pages from, and guidelines. Pass patternContent with pattern slugs to get the block markup of those patterns. Pass fields to request specific sections, including larger lists such as style variations, block styles, utility classes, patterns, templates, template parts, and template part areas. Read it before building pages, templates or styles, and read the utilityClasses and blockStyles sections before writing any CSS.', 'metis' ),
				'category'              => 'site',
				'input_schema'          => array(
					'type'                 => 'object',
					'properties'           => array(
						'fields'         => array(
							'type'        => 'array',
							'title'       => __( 'Fields', 'metis' ),
							'description' => __( 'Optional. Sections to return. When omitted or empty, returns the basic design sections (theme, colorScheme, colors, gradients, duotone, shadows, typography, spacing, layout, darkMode, pagePatterns, guidelines). When set, returns only the listed sections. Every section name in the enum is valid, including larger lists such as utility classes, patterns, templates, template parts, template part areas, block styles, and style variations.', 'metis' ),
							'items'       => array(
								'type' => 'string',
								// The patternContent section is requested through its own input.
								'enum' => array_values( array_diff( array_keys( $output_schema['properties'] ), array( 'patternContent' ) ) ),
							),
						),
						'patternContent' => array(
							'type'        => 'array',
							'title'       => __( 'Pattern Content', 'metis' ),
							'description' => __( 'Optional. Slugs of theme patterns, such as the ones in pagePatterns, whose block markup to return. Pass it alone, without fields, to get only the patternContent section. The markup needs no section from fields, and each section listed there is added to the answer.', 'metis' ),
							'items'       => array( 'type' => 'string' ),
						),
					),
					'additionalProperties' => false,
					'default'              => array(),
				),
				'output_schema'         => $output_schema,
				'execute_callback'      => 'metis_get_design_guide',
				'required_capabilities' => array( 'edit_theme_options' ),
				'meta'                  => array(
					'annotations' => array(
						'readonly'    => true,
						'destructive' => false,
						'idempotent'  => true,
						'open_world'  => false,
					),
					'public'      => true,
				),
			)
		);
	}
endif;
add_action( 'wp_abilities_api_init', 'metis_register_abilities' );

if ( ! function_exists( 'metis_get_color_roles' ) ) :
	/**
	 * What each palette color is for, keyed by its slug.
	 *
	 * The slugs are Twenty Twenty-Five's, and every style variation redefines
	 * all fourteen, so the roles hold under whichever variation is active.
	 *
	 * @return array The role descriptions, keyed by palette slug.
	 */
	function metis_get_color_roles() {
		return array(
			'base'      => __( 'The page background, and the ink on Strong Contrast grounds. With Contrast it is the page; the two are reversed inside an inverted section.', 'metis' ),
			'contrast'  => __( 'Body text, headings and links, on Base. The main ink.', 'metis' ),
			'accent-3'  => __( 'The ground of inverted sections, cards and overlays, with Base for the text: dark in a light palette, light in a dark one. It holds the same value as Contrast in every palette, but it is a background, never an ink.', 'metis' ),
			'accent-4'  => __( 'Secondary ink on Base: dates, authors, terms, excerpts, Read more, and the hover state of links and field borders. Translucent, so it only reads as intended over Base, Strong Contrast or the raised surface.', 'metis' ),
			'accent-5'  => __( 'A faint translucent fill: the pressed state of a Button, the Veil gradients, and the Close shadow. Not for text.', 'metis' ),
			'accent-6'  => __( 'Faint translucent lines: field, Date and Read more borders. It holds the same value as the faint fill, but it is a line, never a fill, and never text.', 'metis' ),
			'base-3'    => __( 'Secondary ink inside Strong Contrast sections, where the Base-side secondary ink would disappear. The counterpart of Accent 4 on the inverted ground.', 'metis' ),
			'base-2'    => __( 'The raised surface that sits on either ground: the background of Quotes, Pullquotes and comment bubbles, and the text color of filled Buttons.', 'metis' ),
			'accent-1'  => __( 'An accent for grounds and marks, not for links or buttons. The theme uses it as the top color of the Gradient block style and the Code block border.', 'metis' ),
			'accent-2'  => __( 'An accent for grounds and marks, not for links or buttons. The theme\'s patterns use it only through its gradient, gradient-2.', 'metis' ),
			'accent-7'  => __( 'An accent for grounds and marks, not for links or buttons. The theme\'s patterns use it only through its gradient, gradient-3.', 'metis' ),
			'accent-8'  => __( 'An accent for grounds and marks, not for links or buttons. The theme\'s patterns use it only through its gradient, gradient-4.', 'metis' ),
			'accent-9'  => __( 'An accent for grounds and marks, not for links or buttons. The theme uses it as the Gradient style\'s top color when the visitor\'s device is in dark mode.', 'metis' ),
			'accent-10' => __( 'An accent for grounds and marks, not for links or buttons. The theme uses it for the cover labels in the Portfolio starter site.', 'metis' ),
		);
	}
endif;

if ( ! function_exists( 'metis_get_utility_classes' ) ) :
	/**
	 * The theme's utility classes, for layouts the Editor cannot express.
	 *
	 * Add one under Advanced → Additional CSS class(es) on the block the
	 * appliesTo field names. They are opt-in: a block without one is unaffected.
	 *
	 * @return array The classes, each with a name, what it goes on, and what it does.
	 */
	function metis_get_utility_classes() {
		return array(
			array(
				'name'        => 'fill-cover',
				'appliesTo'   => __( 'A Cover block', 'metis' ),
				'description' => __( 'Its content fills the full height, so an inner Stack can space items from top to bottom.', 'metis' ),
			),
			array(
				'name'        => 'pull-sides',
				'appliesTo'   => __( 'A Group block', 'metis' ),
				'description' => __( 'Pulls the block sideways under its neighbours by one Large spacing step on each side. Give the neighbours on-top, or the pulled block covers them.', 'metis' ),
			),
			array(
				'name'        => 'on-top',
				'appliesTo'   => __( 'Any block', 'metis' ),
				'description' => __( 'Keeps the block above anything that overlaps it.', 'metis' ),
			),
			array(
				'name'        => 'clip-overflow',
				'appliesTo'   => __( 'Any container block', 'metis' ),
				'description' => __( 'Hides whatever sticks out of the block\'s edges.', 'metis' ),
			),
			array(
				'name'        => 'no-stacking',
				'appliesTo'   => __( 'A Row block holding an image and text', 'metis' ),
				'description' => __( 'From 783px up, keeps both side by side, so a long title wraps instead of dropping below the image.', 'metis' ),
			),
			array(
				'name'        => 'alternate-ratios',
				'appliesTo'   => __( 'A Post Template block', 'metis' ),
				'description' => __( 'Featured Images alternate between 3:4 and 1:1, unless the block sets its own aspect ratio.', 'metis' ),
			),
			array(
				'name'        => 'no-orphan',
				'appliesTo'   => __( 'A Post Template block', 'metis' ),
				'description' => __( 'On a four-post grid, hides the fourth post while only three fit in a row, so the last card never sits alone.', 'metis' ),
			),
			array(
				'name'        => 'stagger-middle',
				'appliesTo'   => __( 'A Post Template block', 'metis' ),
				'description' => __( 'On a three-column grid from 783px up, steps the middle card down by one X-Large spacing step.', 'metis' ),
			),
			array(
				'name'        => 'balance-text',
				'appliesTo'   => __( 'A Heading or Paragraph block', 'metis' ),
				'description' => __( 'Evens out the line lengths of a short heading.', 'metis' ),
			),
			array(
				'name'        => 'no-underline',
				'appliesTo'   => __( 'Any block holding links', 'metis' ),
				'description' => __( 'Links inside show no underline until hover or focus. The theme uses it on every meta row.', 'metis' ),
			),
			array(
				'name'        => 'dim-images',
				'appliesTo'   => __( 'Any block holding images', 'metis' ),
				'description' => __( 'Images inside show at half strength and brighten on hover or focus.', 'metis' ),
			),
			array(
				'name'        => 'menu-and-icon',
				'appliesTo'   => __( 'A Navigation block', 'metis' ),
				'description' => __( 'Shows the menu icon and the Menu label together on the open button, which core offers one at a time, and sets the label in capitals.', 'metis' ),
			),
			array(
				'name'        => 'search-inset',
				'appliesTo'   => __( 'A Search block', 'metis' ),
				'description' => __( 'Moves the Search text away from rounded corners.', 'metis' ),
			),
			array(
				'name'        => 'metis-mode-toggle',
				'appliesTo'   => __( 'A Group block', 'metis' ),
				'description' => __( 'Turns the Group into the Dark Mode switch. See the darkMode section.', 'metis' ),
			),
			array(
				'name'        => 'hero-rotate',
				'appliesTo'   => __( 'A Row block holding two to five Cover blocks', 'metis' ),
				'description' => __( 'The Covers take turns opening, one wide while the others wait as slivers, four seconds each, and the Row keeps a 2:1 shape. Pure CSS, and it retimes itself for the number of Covers, so give it only Cover children.', 'metis' ),
			),
			array(
				'name'        => 'tabs-split',
				'appliesTo'   => __( 'A Tabs block', 'metis' ),
				'description' => __( 'Puts the tab list in a left column and the panels on the right, like a Columns block, with each tab a large heading carrying a plus that turns into a minus when open. Returns to tabs above panels at 782px and narrower, and it reads the Tab List block\'s own typography, so keep those headings short.', 'metis' ),
			),
		);
	}
endif;

if ( ! function_exists( 'metis_get_design_guide_default_fields' ) ) :
	/**
	 * The design guide sections included when fields is omitted or empty.
	 *
	 * Larger lists (style variations, block styles, utility classes, patterns,
	 * templates, template parts, and template part areas) are left out of the
	 * default response and must be requested through fields. The markup of a
	 * pattern is requested through the patternContent input instead.
	 *
	 * @return array The section names.
	 */
	function metis_get_design_guide_default_fields() {
		return array(
			'theme',
			'colorScheme',
			'colors',
			'gradients',
			'duotone',
			'shadows',
			'typography',
			'spacing',
			'layout',
			'darkMode',
			'pagePatterns',
			'guidelines',
		);
	}
endif;

if ( ! function_exists( 'metis_get_design_guide_schema' ) ) :
	/**
	 * The JSON Schema of the design guide, with one property per section.
	 *
	 * Top-level sections stay optional so callers can request a subset. Nested
	 * objects with a fixed set of fields mark guaranteed properties as required
	 * and set additionalProperties to false.
	 *
	 * @return array The output schema of the design guide ability.
	 */
	function metis_get_design_guide_schema() {
		$string   = array( 'type' => 'string' );
		$nullable = array(
			'type'        => array( 'string', 'null' ),
			'description' => __( 'A font family preset slug, a literal font-family value, or null when unset.', 'metis' ),
		);
		$strings  = array(
			'type'  => 'array',
			'items' => $string,
		);
		$scheme   = array(
			'type'        => 'string',
			'title'       => __( 'Color Scheme', 'metis' ),
			'description' => __( 'Whether the palette is light or dark, worked out by comparing the lightness of base and contrast. Mētis sets no control scheme of its own.', 'metis' ),
			'enum'        => array( 'light', 'dark' ),
		);

		$object_list = static function ( $title, $description, $properties, $required = array() ) {
			$items = array(
				'type'                 => 'object',
				'properties'           => $properties,
				'additionalProperties' => false,
			);
			if ( ! empty( $required ) ) {
				$items['required'] = $required;
			}
			return array(
				'type'        => 'array',
				'title'       => $title,
				'description' => $description,
				'items'       => $items,
			);
		};

		$preset_list = static function ( $title, $description, $value_key, $value_schema, $required, $extra_properties = array() ) use ( $object_list ) {
			$name_description = in_array( 'name', $required, true )
				? __( 'The human-readable preset name.', 'metis' )
				: __( 'The human-readable preset name. Omitted when the preset does not set one.', 'metis' );
			$properties       = array_merge(
				array(
					'slug'     => array(
						'type'        => 'string',
						'title'       => __( 'Slug', 'metis' ),
						'description' => __( 'The preset slug.', 'metis' ),
					),
					'name'     => array(
						'type'        => 'string',
						'title'       => __( 'Name', 'metis' ),
						'description' => $name_description,
					),
					$value_key => $value_schema,
				),
				$extra_properties
			);
			return $object_list( $title, $description, $properties, $required );
		};

		$colors = $preset_list(
			__( 'Colors', 'metis' ),
			__( 'The color palette from the theme and any colors added on the site, with what each theme color is for. Every style variation redefines the same fourteen slugs, and the Dark Mode switch swaps them again for the visitor, so style by slug and never by value. The role field is omitted for colors that have no known role.', 'metis' ),
			'color',
			array(
				'type'        => 'string',
				'title'       => __( 'Color', 'metis' ),
				'description' => __( 'The CSS color value.', 'metis' ),
			),
			array( 'slug', 'name', 'color' ),
			array(
				'role' => array(
					'type'        => 'string',
					'title'       => __( 'Role', 'metis' ),
					'description' => __( 'What the color is for. Present only for theme palette colors with a known role.', 'metis' ),
				),
			)
		);

		$font_value = array(
			'type'        => array( 'string', 'null' ),
			'description' => __( 'A font family preset slug, a literal font-family value, or null when unset. headingFont falls back to bodyFont when headings do not set their own family.', 'metis' ),
		);

		return array(
			'type'                 => 'object',
			'additionalProperties' => false,
			'properties'           => array(
				'theme'             => array(
					'type'                 => 'object',
					'title'                => __( 'Theme', 'metis' ),
					'description'          => __( 'The active theme. Its stylesheet is the one to use in REST routes such as /wp/v2/global-styles/themes/{stylesheet}.', 'metis' ),
					'properties'           => array(
						'name'       => array(
							'type'        => 'string',
							'title'       => __( 'Name', 'metis' ),
							'description' => __( 'The active theme name.', 'metis' ),
						),
						'stylesheet' => array(
							'type'        => 'string',
							'title'       => __( 'Stylesheet', 'metis' ),
							'description' => __( 'The theme stylesheet slug.', 'metis' ),
						),
					),
					'required'             => array( 'name', 'stylesheet' ),
					'additionalProperties' => false,
				),
				'colorScheme'       => $scheme,
				'colors'            => $colors,
				'gradients'         => $preset_list(
					__( 'Gradients', 'metis' ),
					__( 'The gradient presets from the theme and any added on the site. All of the theme\'s are vertical, and all are built from palette slugs, so they follow the active variation and the Dark Mode switch.', 'metis' ),
					'gradient',
					array(
						'type'        => 'string',
						'title'       => __( 'Gradient', 'metis' ),
						'description' => __( 'The CSS gradient value.', 'metis' ),
					),
					array( 'slug', 'name', 'gradient' )
				),
				'duotone'           => $preset_list(
					__( 'Duotone', 'metis' ),
					__( 'The duotone filters from the theme and any added on the site. The theme uses one for photographs and one for flat artwork, so images read as one set under every palette.', 'metis' ),
					'colors',
					array_merge(
						$strings,
						array(
							'title'       => __( 'Colors', 'metis' ),
							'description' => __( 'The two colors in the duotone filter.', 'metis' ),
						)
					),
					array( 'slug', 'name', 'colors' )
				),
				'shadows'           => $preset_list(
					__( 'Shadows', 'metis' ),
					__( 'The shadow presets from the theme and any added on the site.', 'metis' ),
					'shadow',
					array(
						'type'        => 'string',
						'title'       => __( 'Shadow', 'metis' ),
						'description' => __( 'The CSS box-shadow value.', 'metis' ),
					),
					array( 'slug', 'name', 'shadow' )
				),
				'typography'        => array(
					'type'                 => 'object',
					'title'                => __( 'Typography', 'metis' ),
					'description'          => __( 'The font families of body text and headings, the blocks that use another family, and the font family and font size presets. Font values are preset slugs, literal font-family values, or null. headingFont falls back to bodyFont when headings do not set their own family. Font size presets list theme sizes first, then any custom sizes; they are not sorted by size, and every style variation but the Dark Mode palette redefines the whole scale, so a size preset is a step rather than a measurement.', 'metis' ),
					'properties'           => array(
						'bodyFont'     => array_merge(
							$font_value,
							array( 'title' => __( 'Body Font', 'metis' ) )
						),
						'headingFont'  => array_merge(
							$font_value,
							array( 'title' => __( 'Heading Font', 'metis' ) )
						),
						'blockFonts'   => array(
							'type'                 => 'object',
							'title'                => __( 'Block Fonts', 'metis' ),
							'description'          => __( 'The blocks set in another font than body text, grouped by font family slug or literal value. In Mētis these are the meta voice: buttons, navigation, post meta, forms, tabs and pagination, which name their font directly so a style variation leaves them alone.', 'metis' ),
							'additionalProperties' => $strings,
						),
						'fontFamilies' => $preset_list(
							__( 'Font Families', 'metis' ),
							__( 'The font family presets from the theme and any added on the site. The name is omitted when a preset does not set one.', 'metis' ),
							'fontFamily',
							array(
								'type'        => 'string',
								'title'       => __( 'Font Family', 'metis' ),
								'description' => __( 'The CSS font-family value.', 'metis' ),
							),
							array( 'slug', 'fontFamily' )
						),
						'fontSizes'    => $preset_list(
							__( 'Font Sizes', 'metis' ),
							__( 'The font size presets from the theme, then any custom sizes. Not sorted by size. The name is omitted when a preset does not set one.', 'metis' ),
							'size',
							array(
								'type'        => 'string',
								'title'       => __( 'Size', 'metis' ),
								'description' => __( 'The CSS font-size value.', 'metis' ),
							),
							array( 'slug', 'size' )
						),
					),
					'required'             => array( 'bodyFont', 'headingFont', 'blockFonts', 'fontFamilies', 'fontSizes' ),
					'additionalProperties' => false,
				),
				'spacing'           => $preset_list(
					__( 'Spacing', 'metis' ),
					__( 'The spacing scale from the theme, then any custom sizes. Not sorted by size. The name is omitted when a preset does not set one.', 'metis' ),
					'size',
					array(
						'type'        => 'string',
						'title'       => __( 'Size', 'metis' ),
						'description' => __( 'The CSS spacing size value.', 'metis' ),
					),
					array( 'slug', 'size' )
				),
				'layout'            => array(
					'type'                 => 'object',
					'title'                => __( 'Layout', 'metis' ),
					'description'          => __( 'The width of the content, and of wide-aligned blocks.', 'metis' ),
					'properties'           => array(
						'contentSize' => array(
							'type'        => array( 'string', 'null' ),
							'title'       => __( 'Content Size', 'metis' ),
							'description' => __( 'The default content width, or null when unset.', 'metis' ),
						),
						'wideSize'    => array(
							'type'        => array( 'string', 'null' ),
							'title'       => __( 'Wide Size', 'metis' ),
							'description' => __( 'The wide-aligned content width, or null when unset.', 'metis' ),
						),
					),
					'required'             => array( 'contentSize', 'wideSize' ),
					'additionalProperties' => false,
				),
				'darkMode'          => array(
					'type'                 => 'object',
					'title'                => __( 'Dark Mode', 'metis' ),
					'description'          => __( 'The Dark Mode switch, which is a choice each visitor makes rather than a style variation the site owner picks. It redefines the same palette slugs at runtime, so anything styled by slug follows it and anything styled with a literal color does not.', 'metis' ),
					'properties'           => array(
						'className'   => array(
							'type'        => 'string',
							'title'       => __( 'Class Name', 'metis' ),
							'description' => __( 'The CSS class that turns a Group block into the switch.', 'metis' ),
						),
						'variation'   => array(
							'type'        => array( 'string', 'null' ),
							'title'       => __( 'Variation', 'metis' ),
							'description' => __( 'The title of the style variation the switch reads its colors from, or null when that variation is missing.', 'metis' ),
						),
						'selector'    => array(
							'type'        => 'string',
							'title'       => __( 'Selector', 'metis' ),
							'description' => __( 'The attribute set on the html element while Dark Mode is on.', 'metis' ),
						),
						'storageKey'  => array(
							'type'        => 'string',
							'title'       => __( 'Storage Key', 'metis' ),
							'description' => __( 'The localStorage key that remembers the visitor\'s choice across pages.', 'metis' ),
						),
						'description' => array(
							'type'        => 'string',
							'title'       => __( 'Description', 'metis' ),
							'description' => __( 'How to add the switch to a page.', 'metis' ),
						),
					),
					'required'             => array( 'className', 'variation', 'selector', 'storageKey', 'description' ),
					'additionalProperties' => false,
				),
				'styleVariations'   => $object_list(
					__( 'Style Variations', 'metis' ),
					__( 'The style variations available for this theme. Each item lists only what that variation changes: colorScheme and colors for the palette, bodyFont and headingFont for the fonts, fontSizes for the size scale it redefines, and blocks for the style properties it sets on each block. Optional fields are omitted when the variation does not change them. Their full data is at /wp/v2/global-styles/themes/{stylesheet}/variations.', 'metis' ),
					array(
						'title'       => array(
							'type'        => 'string',
							'title'       => __( 'Title', 'metis' ),
							'description' => __( 'The style variation title.', 'metis' ),
						),
						'colorScheme' => $scheme,
						'colors'      => array(
							'type'                 => 'object',
							'title'                => __( 'Colors', 'metis' ),
							'description'          => __( 'Palette colors the variation sets, keyed by slug.', 'metis' ),
							'additionalProperties' => $string,
						),
						'bodyFont'    => array_merge(
							$nullable,
							array( 'title' => __( 'Body Font', 'metis' ) )
						),
						'headingFont' => array_merge(
							$nullable,
							array( 'title' => __( 'Heading Font', 'metis' ) )
						),
						'fontSizes'   => array(
							'type'                 => 'object',
							'title'                => __( 'Font Sizes', 'metis' ),
							'description'          => __( 'Font size presets the variation redefines, keyed by slug.', 'metis' ),
							'additionalProperties' => $string,
						),
						'blocks'      => array(
							'type'                 => 'object',
							'title'                => __( 'Blocks', 'metis' ),
							'description'          => __( 'Style property names the variation sets on each block, keyed by block name.', 'metis' ),
							'additionalProperties' => $strings,
						),
					),
					array( 'title' )
				),
				'blockStyles'       => $object_list(
					__( 'Block Styles', 'metis' ),
					__( 'The block styles registered on this site, beyond the ones blocks define themselves. Add className to a block of one of the blockTypes to apply it. In Mētis the Eyebrow style is how a small uppercase label is made; use it on a Paragraph rather than a low-level heading.', 'metis' ),
					array(
						'name'       => array(
							'type'        => 'string',
							'title'       => __( 'Name', 'metis' ),
							'description' => __( 'The block style slug.', 'metis' ),
						),
						'label'      => array(
							'type'        => 'string',
							'title'       => __( 'Label', 'metis' ),
							'description' => __( 'The human-readable block style label.', 'metis' ),
						),
						'className'  => array(
							'type'        => 'string',
							'title'       => __( 'Class Name', 'metis' ),
							'description' => __( 'The CSS class to add to the block, such as is-style-eyebrow.', 'metis' ),
						),
						'blockTypes' => array_merge(
							$strings,
							array(
								'title'       => __( 'Block Types', 'metis' ),
								'description' => __( 'The block names this style can be applied to.', 'metis' ),
							)
						),
					),
					array( 'name', 'label', 'className', 'blockTypes' )
				),
				'utilityClasses'    => $object_list(
					__( 'Utility Classes', 'metis' ),
					__( 'The theme\'s opt-in CSS classes, for layouts the Editor cannot express on its own. Add one under Advanced → Additional CSS class(es) on the block appliesTo names, separating several with spaces. Read this section before writing any CSS: the class you want may already be here. Prefer a block\'s own settings, including its @mobile and @tablet responsive styles, over a class.', 'metis' ),
					array(
						'name'        => array(
							'type'        => 'string',
							'title'       => __( 'Name', 'metis' ),
							'description' => __( 'The CSS class name.', 'metis' ),
						),
						'appliesTo'   => array(
							'type'        => 'string',
							'title'       => __( 'Applies To', 'metis' ),
							'description' => __( 'The block the class belongs on.', 'metis' ),
						),
						'description' => array(
							'type'        => 'string',
							'title'       => __( 'Description', 'metis' ),
							'description' => __( 'What the class does, and anything it needs to work.', 'metis' ),
						),
					),
					array( 'name', 'appliesTo', 'description' )
				),
				'patterns'          => $object_list(
					__( 'Patterns', 'metis' ),
					__( 'The patterns registered by the active theme, without their markup. Pass slugs in patternContent to get it, or read /wp/v2/block-patterns/patterns. Includes both insertable patterns and hidden ones that fill templates, template parts and nested sections. Optional fields (blockTypes, templateTypes, postTypes) are omitted when empty.', 'metis' ),
					array(
						'slug'          => array(
							'type'        => 'string',
							'title'       => __( 'Slug', 'metis' ),
							'description' => __( 'The pattern slug.', 'metis' ),
						),
						'title'         => array(
							'type'        => 'string',
							'title'       => __( 'Title', 'metis' ),
							'description' => __( 'The pattern title.', 'metis' ),
						),
						'description'   => array(
							'type'        => 'string',
							'title'       => __( 'Description', 'metis' ),
							'description' => __( 'The pattern description.', 'metis' ),
						),
						'categories'    => array_merge(
							$strings,
							array(
								'title'       => __( 'Categories', 'metis' ),
								'description' => __( 'Pattern categories for the inserter.', 'metis' ),
							)
						),
						'blockTypes'    => array_merge(
							$strings,
							array(
								'title'       => __( 'Block Types', 'metis' ),
								'description' => __( 'Block types this pattern is associated with, such as for the block transformer. Omitted when empty.', 'metis' ),
							)
						),
						'templateTypes' => array_merge(
							$strings,
							array(
								'title'       => __( 'Template Types', 'metis' ),
								'description' => __( 'Template types this pattern is meant to fill. Omitted when empty.', 'metis' ),
							)
						),
						'postTypes'     => array_merge(
							$strings,
							array(
								'title'       => __( 'Post Types', 'metis' ),
								'description' => __( 'Limits which post types the pattern is available for. Omitted when empty.', 'metis' ),
							)
						),
						'hidden'        => array(
							'type'        => 'boolean',
							'title'       => __( 'Hidden', 'metis' ),
							'description' => __( 'Whether the pattern is excluded from the inserter. Hidden does not mean private; these patterns fill templates, template parts and sections nested in them.', 'metis' ),
						),
					),
					array( 'slug', 'title', 'description', 'categories', 'hidden' )
				),
				'pagePatterns'      => $object_list(
					__( 'Page Patterns', 'metis' ),
					__( 'The theme patterns to build pages from: sections, post listings, and the six whole-page layouts named page-*, which are the starter sites as a single pattern. Build a page from section patterns unless one of the six fits the whole page, since a whole page is a great deal of markup. Pass their slugs in patternContent to get their block markup. The patterns for headers, footers, navigation overlays and the sections nested in templates are in patterns.', 'metis' ),
					array(
						'slug'        => array(
							'type'        => 'string',
							'title'       => __( 'Slug', 'metis' ),
							'description' => __( 'The pattern slug.', 'metis' ),
						),
						'description' => array(
							'type'        => 'string',
							'title'       => __( 'Description', 'metis' ),
							'description' => __( 'What the pattern is and what is in it.', 'metis' ),
						),
					),
					array( 'slug', 'description' )
				),
				'patternContent'    => $object_list(
					__( 'Pattern Content', 'metis' ),
					__( 'The block markup of the patterns named in the patternContent input, with the theme\'s sample text, links and images. A theme pattern nested in another is given as its own markup, so nothing is left to look up. Present only when that input is set. Slugs that are not patterns of the theme are left out.', 'metis' ),
					array(
						'slug'    => array(
							'type'        => 'string',
							'title'       => __( 'Slug', 'metis' ),
							'description' => __( 'The pattern slug.', 'metis' ),
						),
						'content' => array(
							'type'        => 'string',
							'title'       => __( 'Content', 'metis' ),
							'description' => __( 'The block markup of the pattern.', 'metis' ),
						),
					),
					array( 'slug', 'content' )
				),
				'templates'         => $object_list(
					__( 'Templates', 'metis' ),
					__( 'The block templates available on the site, including theme templates and any customized copies, with the pattern each delegates to when its markup is a single Pattern block.', 'metis' ),
					array(
						'slug'        => array(
							'type'        => 'string',
							'title'       => __( 'Slug', 'metis' ),
							'description' => __( 'The template slug.', 'metis' ),
						),
						'title'       => array(
							'type'        => 'string',
							'title'       => __( 'Title', 'metis' ),
							'description' => __( 'The template title.', 'metis' ),
						),
						'description' => array(
							'type'        => 'string',
							'title'       => __( 'Description', 'metis' ),
							'description' => __( 'The template description.', 'metis' ),
						),
						'pattern'     => array(
							'type'        => array( 'string', 'null' ),
							'title'       => __( 'Pattern', 'metis' ),
							'description' => __( 'The pattern slug when the template markup is a single Pattern block, otherwise null. A customized template can still reference a pattern.', 'metis' ),
						),
						'customized'  => array(
							'type'        => 'boolean',
							'title'       => __( 'Customized', 'metis' ),
							'description' => __( 'Whether the template has a saved customization on this site.', 'metis' ),
						),
						'postTypes'   => array_merge(
							$strings,
							array(
								'title'       => __( 'Post Types', 'metis' ),
								'description' => __( 'Post types the template applies to. Omitted when empty.', 'metis' ),
							)
						),
					),
					array( 'slug', 'title', 'description', 'pattern', 'customized' )
				),
				'templateParts'     => $object_list(
					__( 'Template Parts', 'metis' ),
					__( 'The template parts available on the site, including theme parts and any customized copies, with their area and the pattern each delegates to when its markup is a single Pattern block.', 'metis' ),
					array(
						'slug'       => array(
							'type'        => 'string',
							'title'       => __( 'Slug', 'metis' ),
							'description' => __( 'The template part slug.', 'metis' ),
						),
						'title'      => array(
							'type'        => 'string',
							'title'       => __( 'Title', 'metis' ),
							'description' => __( 'The template part title.', 'metis' ),
						),
						'area'       => array(
							'type'        => array( 'string', 'null' ),
							'title'       => __( 'Area', 'metis' ),
							'description' => __( 'The template part area, such as header, footer, or uncategorized, or null when the part has no area term.', 'metis' ),
						),
						'pattern'    => array(
							'type'        => array( 'string', 'null' ),
							'title'       => __( 'Pattern', 'metis' ),
							'description' => __( 'The pattern slug when the template part markup is a single Pattern block, otherwise null. A customized template part can still reference a pattern.', 'metis' ),
						),
						'customized' => array(
							'type'        => 'boolean',
							'title'       => __( 'Customized', 'metis' ),
							'description' => __( 'Whether the template part has a saved customization on this site.', 'metis' ),
						),
					),
					array( 'slug', 'title', 'area', 'pattern', 'customized' )
				),
				'templatePartAreas' => $object_list(
					__( 'Template Part Areas', 'metis' ),
					__( 'The areas a template part can belong to on this site.', 'metis' ),
					array(
						'area'        => array(
							'type'        => 'string',
							'title'       => __( 'Area', 'metis' ),
							'description' => __( 'The template part area slug.', 'metis' ),
						),
						'label'       => array(
							'type'        => 'string',
							'title'       => __( 'Label', 'metis' ),
							'description' => __( 'The human-readable area label.', 'metis' ),
						),
						'description' => array(
							'type'        => 'string',
							'title'       => __( 'Description', 'metis' ),
							'description' => __( 'What the area is for.', 'metis' ),
						),
					),
					array( 'area', 'label', 'description' )
				),
				'guidelines'        => array(
					'type'        => 'array',
					'title'       => __( 'Guidelines', 'metis' ),
					'description' => __( 'How the theme is meant to be built with.', 'metis' ),
					'items'       => $string,
				),
			),
		);
	}
endif;

if ( ! function_exists( 'metis_get_design_guide_presets' ) ) :
	/**
	 * List the theme's presets of one kind, followed by any the site adds.
	 *
	 * A preset the site redefines, as an active style variation does, takes
	 * the place of the theme's.
	 *
	 * @param mixed $presets The presets from the global settings, keyed by origin.
	 *                       Anything other than an array gives an empty list.
	 * @param array $keys    The preset properties to keep.
	 * @return array The presets, with only the given properties. Empty when $presets isn't an array.
	 */
	function metis_get_design_guide_presets( $presets, $keys ) {
		$items = array();
		if ( ! is_array( $presets ) ) {
			return $items;
		}
		foreach ( array( 'theme', 'custom' ) as $origin ) {
			if ( ! isset( $presets[ $origin ] ) || ! is_array( $presets[ $origin ] ) ) {
				continue;
			}
			foreach ( $presets[ $origin ] as $preset ) {
				if ( ! is_array( $preset ) ) {
					continue;
				}
				$item = array();
				foreach ( $keys as $key ) {
					if ( isset( $preset[ $key ] ) ) {
						$item[ $key ] = $preset[ $key ];
					}
				}
				if ( isset( $item['slug'] ) && is_string( $item['slug'] ) ) {
					$items[ 'slug:' . $item['slug'] ] = $item;
				} else {
					$items[] = $item;
				}
			}
		}
		return array_values( $items );
	}
endif;

if ( ! function_exists( 'metis_get_design_guide_font_slug' ) ) :
	/**
	 * The slug of the font family preset a style refers to.
	 *
	 * @param mixed $font_family A fontFamily style value.
	 * @return string|null The preset slug, the value itself when it is not a preset, or null when there is no value.
	 */
	function metis_get_design_guide_font_slug( $font_family ) {
		if ( ! is_string( $font_family ) || '' === $font_family ) {
			return null;
		}
		if ( preg_match( '/^var(?::preset\|font-family\||\(--wp--preset--font-family--)([a-z0-9-]+)\)?$/', $font_family, $matches ) ) {
			return $matches[1];
		}
		return $font_family;
	}
endif;

if ( ! function_exists( 'metis_get_design_guide_theme_pattern_slugs' ) ) :
	/**
	 * The slugs of the patterns in the active theme and its parent.
	 *
	 * The guide looks the theme's patterns up by slug, since the registry drops
	 * a pattern's filePath once its content is loaded.
	 *
	 * @return array The pattern slugs.
	 */
	function metis_get_design_guide_theme_pattern_slugs() {
		$theme = wp_get_theme();
		$slugs = array();
		foreach ( array_filter( array( $theme, $theme->parent() ) ) as $pattern_theme ) {
			foreach ( $pattern_theme->get_block_patterns() as $file_pattern ) {
				if ( isset( $file_pattern['slug'] ) && is_string( $file_pattern['slug'] ) ) {
					$slugs[] = $file_pattern['slug'];
				}
			}
		}
		return array_values( array_unique( $slugs ) );
	}
endif;

if ( ! function_exists( 'metis_get_design_guide_pattern_content' ) ) :
	/**
	 * The block markup of a theme pattern, with the theme patterns nested in it.
	 *
	 * A Pattern block has no text to replace, so each one that refers to a
	 * theme pattern gives way to that pattern's markup.
	 *
	 * @param string $slug        The pattern slug.
	 * @param array  $theme_slugs The slugs of the theme's patterns.
	 * @param array  $parents     The patterns this one is nested in, to stop a pattern that contains itself.
	 * @return string|null The markup, or null when the pattern isn't registered.
	 */
	function metis_get_design_guide_pattern_content( $slug, $theme_slugs, $parents = array() ) {
		$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( $slug );
		if ( null === $pattern ) {
			return null;
		}
		$content   = is_string( $pattern['content'] ) ? trim( $pattern['content'] ) : '';
		$parents[] = $slug;

		return preg_replace_callback(
			'/<!--\s+wp:pattern\s+(\{.*?\})\s+\/-->/',
			static function ( $matches ) use ( $theme_slugs, $parents ) {
				$attributes = json_decode( $matches[1], true );
				$nested     = is_array( $attributes ) && isset( $attributes['slug'] ) && is_string( $attributes['slug'] ) ? $attributes['slug'] : '';
				if ( ! in_array( $nested, $theme_slugs, true ) || in_array( $nested, $parents, true ) ) {
					return $matches[0];
				}
				return metis_get_design_guide_pattern_content( $nested, $theme_slugs, $parents ) ?? $matches[0];
			},
			$content
		);
	}
endif;

if ( ! function_exists( 'metis_get_design_guide_pattern_slug' ) ) :
	/**
	 * The pattern a template or template part delegates to.
	 *
	 * @param string $content The template or template part markup.
	 * @return string|null The pattern slug, or null when the markup is not a single Pattern block.
	 */
	function metis_get_design_guide_pattern_slug( $content ) {
		$blocks = array_values(
			array_filter(
				parse_blocks( (string) $content ),
				static function ( $block ) {
					return null !== $block['blockName'];
				}
			)
		);
		if ( 1 === count( $blocks ) && 'core/pattern' === $blocks[0]['blockName'] && isset( $blocks[0]['attrs']['slug'] ) && is_string( $blocks[0]['attrs']['slug'] ) && '' !== $blocks[0]['attrs']['slug'] ) {
			return $blocks[0]['attrs']['slug'];
		}
		return null;
	}
endif;

// Mētis sets no settings.custom.controlScheme, so light or dark is read from the palette itself.
if ( ! function_exists( 'metis_get_design_guide_luminance' ) ) :
	/**
	 * The relative luminance of a hex color, ignoring any alpha channel.
	 *
	 * @param mixed $color A CSS color value.
	 * @return float|null The luminance from 0 to 1, or null when the value isn't a hex color.
	 */
	function metis_get_design_guide_luminance( $color ) {
		if ( ! is_string( $color ) || ! preg_match( '/^#([0-9a-f]{3,8})$/i', trim( $color ), $matches ) ) {
			return null;
		}
		$hex    = $matches[1];
		$length = strlen( $hex );
		if ( 3 === $length || 4 === $length ) {
			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		} elseif ( 6 === $length || 8 === $length ) {
			$hex = substr( $hex, 0, 6 );
		} else {
			return null;
		}
		$channels = array();
		foreach ( str_split( $hex, 2 ) as $pair ) {
			$value      = hexdec( $pair ) / 255;
			$channels[] = $value <= 0.04045 ? $value / 12.92 : pow( ( $value + 0.055 ) / 1.055, 2.4 );
		}
		return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
	}
endif;

if ( ! function_exists( 'metis_get_design_guide_color_scheme' ) ) :
	/**
	 * Whether a palette is light or dark.
	 *
	 * A palette is dark when its page background is darker than its ink, which
	 * is what the three dark variations do: they swap base and contrast.
	 *
	 * @param array $colors The palette's colors, keyed by slug.
	 * @return string Either light or dark. Light when either color can't be read.
	 */
	function metis_get_design_guide_color_scheme( $colors ) {
		$base     = metis_get_design_guide_luminance( $colors['base'] ?? '' );
		$contrast = metis_get_design_guide_luminance( $colors['contrast'] ?? '' );
		if ( null === $base || null === $contrast ) {
			return 'light';
		}
		return $base < $contrast ? 'dark' : 'light';
	}
endif;

if ( ! function_exists( 'metis_get_design_guide_mode_variation' ) ) :
	/**
	 * The title of the style variation the Dark Mode switch reads its colors from.
	 *
	 * @return string|null The variation title, or null when the file is missing.
	 */
	function metis_get_design_guide_mode_variation() {
		$style = wp_json_file_decode( get_theme_file_path( 'styles/cimmeria.json' ), array( 'associative' => true ) );

		return isset( $style['title'] ) && is_string( $style['title'] ) ? $style['title'] : null;
	}
endif;

if ( ! function_exists( 'metis_get_design_guide' ) ) :
	/**
	 * Build the design guide from the site as it is, so it follows the active
	 * style variation and any change made in Global Styles or the Site Editor.
	 *
	 * @param array $input {
	 *     The ability input.
	 *
	 *     @type array $fields         Optional. The sections to return. When omitted or
	 *                                 empty, returns the sections from
	 *                                 metis_get_design_guide_default_fields().
	 *     @type array $patternContent Optional. Slugs of theme patterns whose block markup
	 *                                 to return. Without fields, only that markup is returned.
	 * }
	 * @return array The design guide, keyed by section.
	 */
	function metis_get_design_guide( $input = array() ) {
		$all_sections    = array_keys( metis_get_design_guide_schema()['properties'] );
		$pattern_content = array();
		if ( isset( $input['patternContent'] ) && is_array( $input['patternContent'] ) ) {
			$pattern_content = array_unique( array_filter( $input['patternContent'], 'is_string' ) );
		}
		if ( ! empty( $input['fields'] ) ) {
			$sections = array_values( array_intersect( $all_sections, $input['fields'] ) );
		} elseif ( ! empty( $pattern_content ) ) {
			// An agent that asks for markup has read the guide, so it isn't sent again.
			$sections = array();
		} else {
			$sections = metis_get_design_guide_default_fields();
		}
		$sections = array_flip( $sections );

		// Resolving the merged data also registers the block styles in styles/blocks.
		$settings = wp_get_global_settings();
		$styles   = wp_get_global_styles();
		$palette  = metis_get_design_guide_presets( $settings['color']['palette'] ?? array(), array( 'slug', 'name', 'color' ) );
		$guide    = array();

		if ( isset( $sections['theme'] ) ) {
			$guide['theme'] = array(
				'name'       => wp_get_theme()->get( 'Name' ),
				'stylesheet' => get_stylesheet(),
			);
		}

		if ( isset( $sections['colorScheme'] ) ) {
			$guide['colorScheme'] = metis_get_design_guide_color_scheme( array_column( $palette, 'color', 'slug' ) );
		}

		if ( isset( $sections['colors'] ) ) {
			$roles           = metis_get_color_roles();
			$guide['colors'] = array();
			foreach ( $palette as $color ) {
				if ( isset( $color['slug'] ) && is_string( $color['slug'] ) && isset( $roles[ $color['slug'] ] ) ) {
					$color['role'] = $roles[ $color['slug'] ];
				}
				$guide['colors'][] = $color;
			}
		}

		if ( isset( $sections['gradients'] ) ) {
			$guide['gradients'] = metis_get_design_guide_presets( $settings['color']['gradients'] ?? array(), array( 'slug', 'name', 'gradient' ) );
		}

		if ( isset( $sections['duotone'] ) ) {
			$guide['duotone'] = metis_get_design_guide_presets( $settings['color']['duotone'] ?? array(), array( 'slug', 'name', 'colors' ) );
		}

		if ( isset( $sections['shadows'] ) ) {
			$guide['shadows'] = metis_get_design_guide_presets( $settings['shadow']['presets'] ?? array(), array( 'slug', 'name', 'shadow' ) );
		}

		if ( isset( $sections['typography'] ) ) {
			$body_font   = metis_get_design_guide_font_slug( $styles['typography']['fontFamily'] ?? '' );
			$block_fonts = array();
			$blocks      = $styles['blocks'] ?? null;
			foreach ( is_array( $blocks ) ? $blocks : array() as $block_type => $block_styles ) {
				$block_font = metis_get_design_guide_font_slug( $block_styles['typography']['fontFamily'] ?? '' );
				if ( null !== $block_font && 'inherit' !== $block_font && $block_font !== $body_font ) {
					$block_fonts[ $block_font ][] = $block_type;
				}
			}
			$guide['typography'] = array(
				'bodyFont'     => $body_font,
				'headingFont'  => metis_get_design_guide_font_slug( $styles['elements']['heading']['typography']['fontFamily'] ?? '' ) ?? $body_font,
				'blockFonts'   => $block_fonts,
				'fontFamilies' => metis_get_design_guide_presets( $settings['typography']['fontFamilies'] ?? array(), array( 'slug', 'name', 'fontFamily' ) ),
				'fontSizes'    => metis_get_design_guide_presets( $settings['typography']['fontSizes'] ?? array(), array( 'slug', 'name', 'size' ) ),
			);
		}

		if ( isset( $sections['spacing'] ) ) {
			$guide['spacing'] = metis_get_design_guide_presets( $settings['spacing']['spacingSizes'] ?? array(), array( 'slug', 'name', 'size' ) );
		}

		if ( isset( $sections['layout'] ) ) {
			$guide['layout'] = array(
				'contentSize' => $settings['layout']['contentSize'] ?? null,
				'wideSize'    => $settings['layout']['wideSize'] ?? null,
			);
		}

		if ( isset( $sections['darkMode'] ) ) {
			$guide['darkMode'] = array(
				'className'   => 'metis-mode-toggle',
				'variation'   => metis_get_design_guide_mode_variation(),
				'selector'    => 'html[data-metis-mode="dark"]',
				'storageKey'  => 'metis-mode',
				'description' => __( 'Add the class to a Group block, such as one holding an Icon, and the theme gives it a button\'s role, focus and label. A click redefines the palette slugs for that visitor and remembers the choice on every page until they switch back. The Header, minimal with menu button part and the Navigation Overlay already carry one.', 'metis' ),
			);
		}

		if ( isset( $sections['styleVariations'] ) ) {
			$guide['styleVariations'] = array();
			foreach ( WP_Theme_JSON_Resolver::get_style_variations() as $variation ) {
				$variation_settings = $variation['settings'] ?? array();
				$variation_styles   = $variation['styles'] ?? array();
				$item               = array( 'title' => $variation['title'] );

				if ( ! empty( $variation_settings['color']['palette'] ) ) {
					$colors              = array_column( metis_get_design_guide_presets( $variation_settings['color']['palette'], array( 'slug', 'color' ) ), 'color', 'slug' );
					$item['colorScheme'] = metis_get_design_guide_color_scheme( $colors );
					$item['colors']      = $colors;
				}
				if ( ! empty( $variation_styles['typography']['fontFamily'] ) ) {
					$item['bodyFont'] = metis_get_design_guide_font_slug( $variation_styles['typography']['fontFamily'] );
				}
				if ( ! empty( $variation_styles['elements']['heading']['typography']['fontFamily'] ) ) {
					$item['headingFont'] = metis_get_design_guide_font_slug( $variation_styles['elements']['heading']['typography']['fontFamily'] );
				}
				if ( ! empty( $variation_settings['typography']['fontSizes'] ) ) {
					$item['fontSizes'] = array_column( metis_get_design_guide_presets( $variation_settings['typography']['fontSizes'], array( 'slug', 'size' ) ), 'size', 'slug' );
				}
				if ( ! empty( $variation_styles['blocks'] ) && is_array( $variation_styles['blocks'] ) ) {
					$item['blocks'] = array_map(
						static function ( $block_styles ) {
							return is_array( $block_styles ) ? array_keys( $block_styles ) : array();
						},
						$variation_styles['blocks']
					);
				}
				$guide['styleVariations'][] = $item;
			}
		}

		if ( isset( $sections['blockStyles'] ) ) {
			$block_styles = array();
			foreach ( WP_Block_Styles_Registry::get_instance()->get_all_registered() as $block_type => $block_type_styles ) {
				foreach ( $block_type_styles as $name => $style ) {
					if ( ! isset( $block_styles[ $name ] ) ) {
						$block_styles[ $name ] = array(
							'name'       => $name,
							'label'      => $style['label'] ?? $name,
							'className'  => 'is-style-' . $name,
							'blockTypes' => array(),
						);
					}
					$block_styles[ $name ]['blockTypes'][] = $block_type;
				}
			}
			$guide['blockStyles'] = array_values( $block_styles );
		}

		if ( isset( $sections['utilityClasses'] ) ) {
			$guide['utilityClasses'] = metis_get_utility_classes();
		}

		$registry            = WP_Block_Patterns_Registry::get_instance();
		$theme_pattern_slugs = array();
		if ( isset( $sections['patterns'] ) || isset( $sections['pagePatterns'] ) || ! empty( $pattern_content ) ) {
			$theme_pattern_slugs = metis_get_design_guide_theme_pattern_slugs();
		}

		if ( isset( $sections['pagePatterns'] ) ) {
			$guide['pagePatterns'] = array();
			foreach ( $theme_pattern_slugs as $slug ) {
				$pattern = $registry->get_registered( $slug );
				// The sections that fill a template or are nested in one are hidden from the inserter.
				if ( null === $pattern || ( isset( $pattern['inserter'] ) && ! $pattern['inserter'] ) ) {
					continue;
				}

				/*
				 * The header, footer and Navigation Overlay patterns are in the
				 * inserter, but a block type scopes each to its template part, and
				 * a part is not a page. They are listed in patterns instead.
				 */
				$block_types = $pattern['blockTypes'] ?? null;
				if ( is_array( $block_types ) && preg_grep( '#^core/template-part/#', $block_types ) ) {
					continue;
				}
				$guide['pagePatterns'][] = array(
					'slug'        => $pattern['name'],
					'description' => $pattern['description'] ?? '',
				);
			}
		}

		if ( ! empty( $pattern_content ) ) {
			$guide['patternContent'] = array();
			foreach ( array_intersect( $pattern_content, $theme_pattern_slugs ) as $slug ) {
				$content = metis_get_design_guide_pattern_content( $slug, $theme_pattern_slugs );
				if ( null === $content ) {
					continue;
				}
				$guide['patternContent'][] = array(
					'slug'    => $slug,
					'content' => $content,
				);
			}
		}

		if ( isset( $sections['patterns'] ) ) {
			$guide['patterns'] = array();
			foreach ( $theme_pattern_slugs as $slug ) {
				$pattern = $registry->get_registered( $slug );
				if ( null === $pattern ) {
					continue;
				}
				$item = array(
					'slug'        => $pattern['name'],
					'title'       => $pattern['title'],
					'description' => $pattern['description'] ?? '',
					'categories'  => $pattern['categories'] ?? array(),
				);
				foreach ( array( 'blockTypes', 'templateTypes', 'postTypes' ) as $key ) {
					if ( ! empty( $pattern[ $key ] ) ) {
						$item[ $key ] = $pattern[ $key ];
					}
				}
				$item['hidden']      = isset( $pattern['inserter'] ) && ! $pattern['inserter'];
				$guide['patterns'][] = $item;
			}
		}

		foreach ( array(
			'templates'     => 'wp_template',
			'templateParts' => 'wp_template_part',
		) as $section => $template_type ) {
			if ( ! isset( $sections[ $section ] ) ) {
				continue;
			}
			$guide[ $section ] = array();
			foreach ( get_block_templates( array(), $template_type ) as $template ) {
				$item = array(
					'slug'  => $template->slug,
					'title' => $template->title,
				);
				if ( 'wp_template' === $template_type ) {
					$item['description'] = (string) $template->description;
				} else {
					$item['area'] = $template->area;
				}
				$item['pattern']    = metis_get_design_guide_pattern_slug( $template->content );
				$item['customized'] = 'custom' === $template->source;
				if ( ! empty( $template->post_types ) ) {
					$item['postTypes'] = $template->post_types;
				}
				$guide[ $section ][] = $item;
			}
		}

		if ( isset( $sections['templatePartAreas'] ) ) {
			$guide['templatePartAreas'] = array();
			foreach ( get_allowed_block_template_part_areas() as $area ) {
				$guide['templatePartAreas'][] = array(
					'area'        => $area['area'],
					'label'       => $area['label'],
					'description' => $area['description'],
				);
			}
		}

		if ( isset( $sections['guidelines'] ) ) {
			$guide['guidelines'] = array(
				__( 'Build pages from the patterns in pagePatterns before writing blocks by hand. Choose the pattern that fits each section, pass its slug in patternContent to get its block markup, and save that markup with the sample text, links and images replaced by the site\'s own. Keep its blocks, attributes and class names as they are, since they carry the design. Repeat or remove repeated items, such as a card or a row, to fit the content. Write a section by hand only when no pattern fits.', 'metis' ),
				__( 'Style with the presets in this guide, by slug, rather than with literal values. Every style variation redefines all fourteen colors and the whole font size scale, and the Dark Mode switch redefines the colors again for the visitor, so a literal value keeps the look of one palette under all the others.', 'metis' ),
				__( 'The colors come in pairs: base and contrast are the page, accent-3 with base is that pair inverted, and accent-4 and base-3 are the secondary inks on each of those grounds. Read each color\'s role before picking one.', 'metis' ),
				__( 'Reach for a block\'s own settings first, including the @mobile and @tablet responsive styles, then a utility class from the utilityClasses section, and only then CSS.', 'metis' ),
				__( 'Each template and template part holds a single Pattern block, and that pattern holds the markup. To change one on this site, save new markup to the template or template part itself.', 'metis' ),
				__( 'Hidden patterns are there to fill templates, template parts and sections nested in them, not to be inserted on their own.', 'metis' ),
				__( 'Small labels and taglines use a Paragraph with the Eyebrow block style, not a low-level heading, so the document outline stays readable.', 'metis' ),
				__( 'Keep one h1 per page. The Pages template already prints the page title as the h1, so a pattern added to a page that has an h1 of its own, as several hero patterns do, needs it changed to an h2. Keep that h1 only when the page uses the Page without Title template.', 'metis' ),
				__( 'Anything with motion stops for a visitor who asks their device to reduce motion. Keep that true for anything you add.', 'metis' ),
			);
		}

		return $guide;
	}
endif;
