# AGENTS.md

How coding agents should work on the Mētis theme. This file covers what is specific to the theme and easy to get wrong. [DESIGN.md](DESIGN.md) says how to design with it.

## Key directories

Templates, parts, patterns, `theme.json` and `style.css` are served as they are in the tree. The only generated files are `style.min.css` and the six starter-site page patterns.

-   `templates/*.html` - Block templates. Each is a one-line delegate to a pattern.
-   `parts/*.html` - Template parts. Each is a one-line delegate to a pattern.
-   `patterns/*.php` - The markup of every template, part and nested section, plus the insertable library. One flat directory, named like the default themes.
-   `styles/*.json` - The six style variations. Each sets a palette, a text and heading font, and its own font-size scale. `cimmeria.json` is colors only, and is also what the Dark Mode switch reads.
-   `assets/fonts/` - Self-hosted fonts, one directory per family, credited under `== Fonts ==` in `readme.txt`.
-   `assets/images/` - Theme artwork, `metis-artifact--<subject>.webp`, credited under `== Images ==` in `readme.txt`.
-   `assets/audio/` - The three sample Playlist tracks.
-   `assets/css/editor-style.css` - Editor-only overrides. The Editor loads the theme stylesheet first, so this file holds only what the Editor needs on top of it, which is currently one rule.
-   `inc/abilities.php` - The `metis/get-design-guide` ability, which serves this design model to an agent working on a live site through the Abilities API. Read-only, needs `edit_theme_options`.
-   `functions.php` - Theme PHP: the stylesheets, block styles, the two pattern categories, the motion-blur SVG filter, the Dark Mode switch, and the pattern unregistering for Jetpack and for core's Posts patterns.
-   `theme.json` - Global settings and styles, fonts, `customTemplates`, `templateParts`, per-block styles.
-   `style.css` - The theme header, a few site-wide refinements, the CSS behind two block styles, and the utility classes.
-   `style.min.css` - `style.css` minified by `npm run build`. Loaded by the site and the Editor unless `SCRIPT_DEBUG` is on. Generated: rebuild it, never edit it.
-   `tools/build-page-patterns.py` - Generates the six `patterns/page-*.php` from their starter-site template patterns. `--check` only reports drift.
-   `tools/validate-theme.mjs` - Checks pattern headers, block markup and untranslated text, and validates `theme.json` and the style variations against the schema.
-   `tools/run-checks.mjs` - Runs every `verify:*` script in `package.json`. `npm run check` is the entry point.
-   `readme.txt` - The WordPress.org readme: description, FAQ, changelog, copyright, image and font credits.

## Progressive discovery

Read only what your task needs, when it needs it:

-   **Styling, or building pages, patterns or templates**: read [DESIGN.md](DESIGN.md) first. It covers the fourteen color slugs and what each is for, the type and spacing scales, the style variations, the block styles, the utility classes, and which pattern fills each template and part.
-   **Adding or changing a pattern**: read [Writing patterns](DESIGN.md#writing-patterns) in DESIGN.md first. It covers file names, titles, headers, the i18n functions the patterns use, images, cleaning up copied markup, presets and block names.
-   **A layout the Editor cannot express**: read [Utility classes](DESIGN.md#utility-classes) before writing CSS. The class you want may already exist, or the block's own settings may now reach it.
-   **Anything touching color**: read [Color](DESIGN.md#color). The slugs are Twenty Twenty-Five's, every variation redefines all fourteen, and the Dark Mode switch swaps them again at runtime.

## Markdown files

`AGENTS.md`, `DESIGN.md` and `README.md` are soft-wrapped: a paragraph, list item or table row is one line, however long. `CONTRIBUTING.md` is hard-wrapped. Match the file you are editing, and do not re-flow lines a change does not otherwise touch.

## Architectural decisions

-   **The pattern is the source of truth.** `templates/index.html` is `<!-- wp:pattern {"slug":"metis/index"} /-->` and nothing else, and every part delegates the same way. Editing a delegate file changes nothing at render time; edit the pattern it names. A pattern that only fills a template, a part or a nested section carries ` * Inserter: no`.
-   **The six page patterns are generated.** `patterns/page-business.php`, `page-news.php`, `page-magazine.php`, `page-portfolio.php`, `page-writer.php` and `page-personal.php` are built from the matching starter-site template pattern by `python3 tools/build-page-patterns.py`. After any change to `patterns/business.php`, `news.php`, `magazine.php`, `portfolio.php`, `writer.php` or `personal.php`, run it and include both files in the change. Never hand-edit a `page-*.php`; `npm run verify:page-patterns` fails on drift.
-   **`style.min.css` is generated.** Edit `style.css`, then run `npm run build` and include both files. `npm run verify:style-min` fails if they don't match. If `style.min.css` conflicts in a merge or rebase, resolve `style.css` and rebuild rather than editing the minified file.
-   **Style with the design tokens, not literals.** Colors come from `var(--wp--preset--color--<slug>)` or `var:preset|color|<slug>`, spacing from `var:preset|spacing|N`, sizes from the eight named steps. All fourteen colors and the whole size scale are redefined by every style variation, and the Dark Mode switch swaps the same fourteen at runtime, so a literal hex freezes one palette's look into all the others and breaks Dark Mode. `base` and `contrast` are the page; `accent-3` with `base` is that pair inverted; `accent-4` and `base-3` are the secondary inks. Three literals in `theme.json` are deliberate and predate this rule: the Button Outline variation's `#d8d8d8` border, and the colors inside the `shadow-1` and `shadow-3` presets. Leave them alone, and don't add a fourth.
-   **`theme.json` comes first.** Prefer `theme.json` and Global Styles over custom CSS, and a block's own settings over a utility class. Add CSS only when the block editor or theme APIs cannot express the design yet, and don't add PHP or JavaScript workarounds for what the block editor might reasonably provide. Each piece of PHP in `functions.php` says in a comment why it has to exist; two earlier workarounds (a Playlist track filter and two block bindings) were removed once core caught up, and the next one should go the same way.
-   **Responsive design lives in block attributes.** A block's `style` object carries `@mobile` and `@tablet` keys, applied at WordPress's default breakpoints, and 47 of the 86 patterns use them for padding, gap, font size, borders and flex sizes. Reach for those before a utility class or a media query — see [Responsive styles](DESIGN.md#responsive-styles). The few hard breakpoints left in `style.css` are for layouts that change structure, not values.
-   **The design guide is served twice, from one model.** An agent working on these files reads [DESIGN.md](DESIGN.md); one working on a live site reads the `metis/get-design-guide` ability, which has no access to the repository and so builds the same picture from `wp_get_global_settings()`, `wp_get_global_styles()` and the block, pattern and template registries. Anything that is true of the design in one belongs in both, and the parts the site cannot report — the color roles, the utility classes, the Dark Mode switch, the guidelines — are the lists in `inc/abilities.php` to keep in step.
-   **CSS explains why, in prose.** Rules in `style.css` carry a comment when the reason isn't obvious from the selector — why the rule exists, or which pattern it serves. `css` strings in `theme.json` cannot hold comments, so anything subtle belongs in `style.css` instead.
-   **Motion is opt-out.** Every animation stops under `prefers-reduced-motion: reduce`. Anything you add with motion does the same.
-   **Jetpack is optional.** Patterns built around Jetpack's form block are unregistered when the block isn't available, and the template sections that use one check `metis_has_block()` first and print nothing without it. A new Jetpack-dependent pattern needs adding to the list in `metis_unregister_jetpack_form_patterns()`.
-   **Text domain is `metis`.** Every user-visible string goes through an i18n function, in WordPress spacing: `esc_html_e( 'About', 'metis' )`. Block names and descriptions in `metadata` count as user-visible and are translated with `esc_html_x()` plus a context, which makes it the theme's most-used i18n function.
-   **PHP follows the WordPress coding standards**, in tabs, checked by `npm run verify:phpcs` and fixable with `composer run format`. Functions in `functions.php` are wrapped in `if ( ! function_exists( '…' ) ) : … endif;`, each carries a docblock, and the file header carries `@package Metis` and `@since Metis 1.0`.
-   **"Metis" in code, "Mētis" in prose.** The theme name, text domain, function prefix, slugs and classes are all `metis`. User-facing text — descriptions, pattern titles, the readme — uses the macron spelling, Mētis.
-   **Headings are for structure.** Small labels and taglines use a Paragraph with the Eyebrow style, not a low-level heading, and a template carries one `h1` — see [Conventions](DESIGN.md#conventions) for the two exceptions.
-   **`Version:` stays at `1.0.0`.** Don't bump it or add a changelog entry unless the task asks for it. Tell copies apart by the git commit, not the version.

## Checks

`npm run check` runs every check, as pull requests do, and it passes on a clean tree — so anything it reports after your change comes from your change. The individual checks are `verify:css` (Stylelint), `verify:page-patterns`, `verify:phpcs`, `verify:style-min` and `verify:theme`. None can be skipped for one file. If a check is wrong about your change, fix the check, separately from the change it was wrong about.

## Do not reformat block markup

The delimiters in templates, parts and patterns are Gutenberg's serialization, not hand-written HTML: flush left, one delimiter per line, a blank line between sibling blocks, and a block's wrapper element on the same line as the opening delimiter of its first child:

```html
<!-- wp:group {"metadata":{"name":"Content Wrapper"},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:post-title /-->
```

Reindenting or rewrapping it produces a large diff that the next editor round-trip undoes. The same goes for attribute order inside a delimiter: leave it as the editor wrote it. Prefer markup the editor produced over markup written by hand.

Patterns in Mētis are long — the Business starter site is close to a thousand lines of markup — so work by the `metadata.name` of the section you are changing rather than by line number, and change only the blocks the task calls for.
