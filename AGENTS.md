# AGENTS.md

How coding agents should work on the Mētis theme. This file covers what is specific to the theme and easy to get wrong. [DESIGN.md](DESIGN.md) says how to design with it.

## Key directories

Templates, parts, patterns, `theme.json` and `style.css` are served as they are in the tree. The only generated file is `style.min.css`.

-   `templates/*.html` - Block templates. Each is a one-line delegate to a pattern.
-   `parts/*.html` - Template parts. Each is a one-line delegate to a pattern.
-   `patterns/*.php` - The markup of every template, part and nested section, plus the insertable patterns.
-   `styles/*.json` - The six style variations. `cimmeria.json` is colors only, and is also what the Dark Mode switch reads.
-   `styles/blocks/*.json` - Block style variations. The `slug` is used in markup as `is-style-<slug>`.
-   `assets/fonts/` - Self-hosted fonts, one directory per family, credited under `== Fonts ==` in `readme.txt`.
-   `assets/images/` - Theme artwork, `metis-artifact--<subject>.webp`, credited under `== Images ==` in `readme.txt`.
-   `assets/css/editor-style.css` - Editor-only overrides, loaded after the theme stylesheet in the Editor.
-   `inc/abilities.php` - The `metis/get-design-guide` ability, which serves the design model to agents on a live site through the Abilities API. Its color roles, utility classes and guidelines are lists to keep in step with [DESIGN.md](DESIGN.md).
-   `functions.php` - Theme PHP: stylesheets, block styles, pattern categories, the Dark Mode switch, and unregistering the Jetpack patterns.
-   `theme.json` - Global settings and styles, fonts, `customTemplates`, `templateParts`, per-block styles.
-   `style.css` - The theme header plus the CSS that `theme.json` cannot express, mostly the utility classes.
-   `style.min.css` - `style.css` minified by `npm run build`. Loaded unless `SCRIPT_DEBUG` is on. Generated: rebuild it, never edit it.
-   `tools/` - The checks behind `npm run check`.
-   `readme.txt` - The WordPress.org readme: description, FAQ, changelog, copyright, image and font credits.

## Progressive discovery

Read only what your task needs, when it needs it:

-   **Styling, or building pages, patterns or templates**: read [DESIGN.md](DESIGN.md) first. It covers the color roles, the type and spacing scales, the style variations, the block styles, the utility classes, and which pattern fills each template and part.
-   **Adding or changing a pattern**: read [Writing patterns](DESIGN.md#writing-patterns) in DESIGN.md first. It covers file names, headers, the i18n functions, images, and cleaning up copied markup.

## Markdown files

Mētis's Markdown files are soft-wrapped: a paragraph, list item or table row is one line, however long. Do not hard-wrap prose, and do not re-flow lines a change does not otherwise touch.

## Architectural decisions

-   **The pattern is the source of truth.** `templates/index.html` is `<!-- wp:pattern {"slug":"metis/index"} /-->` and nothing else, and every part delegates the same way. Editing a delegate file changes nothing at render time; edit the pattern it names. A pattern that only fills a template, a part or a nested section carries ` * Inserter: no`.
-   **A section that appears twice lives in one `hidden-*` pattern.** A starter site's template and its `page-*` pattern are both thin wrappers around the same `hidden-*` content pattern. Change the shared section and both follow.
-   **`style.min.css` is generated.** Edit `style.css`, run `npm run build` and include both files. If `style.min.css` conflicts in a merge, resolve `style.css` and rebuild.
-   **Style with the design tokens, not literals.** Colors come from `var(--wp--preset--color--<slug>)` or `var:preset|color|<slug>`, spacing from `var:preset|spacing|N`. The slugs are Twenty Twenty-Five's: `base` and `contrast` are the page, `accent-3` with `base` is that pair inverted, and `accent-4` and `base-3` are the secondary inks. Every style variation redefines all fourteen colors and the size scale, and the Dark Mode switch swaps the colors again at runtime, so a literal hex freezes one palette's look into all the others.
-   **`theme.json` comes first.** Prefer `theme.json` and Global Styles over custom CSS, and a block's own settings over a utility class. Add CSS only when the block editor or theme APIs cannot express the design yet, and don't add PHP or JavaScript workarounds for what the block editor might reasonably provide.
-   **Responsive design lives in block attributes.** A block's `style` object carries `@mobile` and `@tablet` keys. Reach for those before a utility class or a media query; see [Responsive styles](DESIGN.md#responsive-styles).
-   **Jetpack is optional.** A new pattern built around a Jetpack block needs adding to the list in `metis_unregister_jetpack_form_patterns()`, and a template section that uses one checks `metis_has_block()` first.
-   **Text domain is `metis`.** Every user-visible string goes through an i18n function, including block names and descriptions in `metadata`. The code says `metis`; user-facing text uses the macron spelling, Mētis.
-   **PHP follows the WordPress coding standards**, in tabs. Functions in `functions.php` and `inc/` are wrapped in `if ( ! function_exists( '…' ) ) : … endif;`, each carries a docblock, and the file header carries `@package Metis` and `@since Metis 1.0`.
-   **`Version:` stays at `1.0.0`.** Don't bump it or add a changelog entry unless the task asks for it.

## Checks

`npm run check` runs every check, as pull requests do: `verify:css`, `verify:phpcs`, `verify:style-min` and `verify:theme`. It passes on a clean tree, so anything it reports comes from your change.

## Do not reformat block markup

The delimiters in templates, parts and patterns are Gutenberg's serialization, not hand-written HTML: flush left, one delimiter per line, a blank line between sibling blocks, and a block's wrapper element on the same line as the opening delimiter of its first child:

```html
<!-- wp:group {"metadata":{"name":"Content Wrapper"},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:post-title /-->
```

Reindenting or rewrapping it produces a large diff that the next editor round-trip undoes. Work by the `metadata.name` of the section you are changing, and change only the blocks the task calls for.
