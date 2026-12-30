# DESIGN.md

How to design with Mētis: what each preset is for, how the theme uses it, and what the style variations, templates, parts, block styles and utility classes give you. [Writing patterns](#writing-patterns) covers what a new pattern needs. [AGENTS.md](AGENTS.md) covers working on the theme's files.

On a live site, the `metis/get-design-guide` ability serves the same model through the Abilities API.

## Mētis

Mētis is a block theme for creators in an unmapped moment: people who work in more than one form and keep finding their way as the work changes. Six starter-site templates — Business, News, Magazine, Portfolio, Writer and Personal — share one pattern library, six style variations and a Dark Mode switch.

The design is held in `theme.json`. `style.css` holds only what `theme.json` cannot express, mostly the [utility classes](#utility-classes).

## Color

Fourteen palette colors. The slugs are Twenty Twenty-Five's, and every style variation redefines all fourteen, so a slug names a role rather than a hue. The default values are in `theme.json`; a variation's are in its file in `styles/`.

| Slug | Default name | Role | Where the theme uses it |
| --- | --- | --- | --- |
| `base` | Snow | Page background, and the ink on inverted grounds | The root background; text, links and borders inside `accent-3` sections |
| `contrast` | Black | Text | Body text, headings, links, Separators, button fill, paragraphs inside quotes |
| `accent-3` | Strong Contrast | The inverted ground | Inverted sections and cards: dark in a light palette, light in a dark one. A background, never an ink |
| `accent-4` | Black 75% | Secondary ink | The meta voice: dates, authors, terms, excerpts, Read more. Also link hover |
| `accent-5` | Black 5% | Faint fill | The pressed state of a Button, the `shadow-2` shadow, and the Veil gradients |
| `accent-6` | Border | Faint line | Field, Date and Read more borders, and the `❝` of quotes. A line, never a fill |
| `base-3` | Snow 75% | Secondary ink on inverted grounds | Meta text, navigation and links inside `accent-3` sections, where `accent-4` would disappear |
| `base-2` | White | Raised surface | The ground of Quotes, Pullquotes and comment bubbles; button text |
| `accent-1` | Gold | Accent | The top color of the Gradient block style, and the Code block's border |
| `accent-2` | Coral | Accent | Patterns use it only through its gradient, `gradient-2` |
| `accent-7` | Green | Accent | Patterns use it only through its gradient, `gradient-3` |
| `accent-8` | Blue | Accent | Patterns use it only through its gradient, `gradient-4` |
| `accent-9` | Periwinkle | Accent | The Gradient's top color when the visitor's device is in dark mode |
| `accent-10` | Pink | Accent | The cover labels in the Portfolio starter site |

Four pairs do the work. `base` and `contrast` are the page. `accent-3` and `base` are that pair inverted, which is how Mētis builds every inverted section, card and overlay. `accent-4` and `base-3` are the secondary inks for each ground, and `base-2` is the raised surface that sits on either.

`accent-3` repeats `contrast` and `accent-6` repeats `accent-5` on purpose. Treat them as distinct, since a variation is free to pull them apart.

`accent-4`, `accent-5`, `accent-6` and `base-3` are translucent, so they only read as intended on `base`, `accent-3` or `base-2`. On an accent ground, use `contrast` or `base`.

### Usage rules

-   **Use the slugs, never literal colors.** `var(--wp--preset--color--accent-4)` in CSS, `var:preset|color|accent-4` in block attributes, or `textColor`, `backgroundColor` and `borderColor`. A literal hex freezes one palette's look into all the others and breaks Dark Mode.
-   **Text is `contrast`, secondary text is `accent-4`.** Inside an `accent-3` section the pair becomes `base` and `base-3`.
-   **Links** carry `contrast` with an underline and go `accent-4` on hover. Navigation, Site Title and Post Title links do the reverse: no underline until hover. The `no-underline` utility class gives any other group the same behaviour.
-   **Buttons** fill with `contrast`, with `base-2` text and 20px corners. Hover and focus drop the fill to `contrast` at 85%, and pressing turns it `accent-5`.
-   **Form fields** in Search, the comment form and Jetpack forms fill with `contrast` at 3.14%, with a 1px `accent-6` border that turns `accent-4` on hover and focus.
-   **The accents are not link or button colors.** `accent-1`, `accent-2`, `accent-7` to `accent-10` exist for grounds, gradients and small marks.
-   **Lines** are 1px. Separators use `currentColor` with `contrast` as the text color; the dotted rules in the Tabs rail use `currentColor`; everything faint uses `accent-6`.
-   **Light or dark is not recorded.** Mētis sets no `settings.custom.controlScheme`. Ismarus, Ogygia and Cimmeria are dark; compare a palette's `base` and `contrast` to tell.
-   **Three literals:** the Button Outline border is `#d8d8d8`, and the `shadow-1` and `shadow-3` presets carry their own ink values. Don't add a fourth.

### Dark Mode

Dark Mode is a per-visitor switch, not a style variation. Add the class `metis-mode-toggle` to a Group and `functions.php` gives it a button's role, focus and label. A click sets `data-metis-mode="dark"` on `<html>`, which swaps in the fourteen colors from `styles/cimmeria.json`, and the choice follows the visitor across pages. Gradients follow, since they are built from palette colors.

The Header, minimal with menu button part and the Navigation Overlay already carry the switch. Because the swap redefines the same fourteen presets, anything styled with slugs follows it; anything styled with a literal color does not.

### Gradients

Twelve presets, all vertical and all built from palette colors, so each variation gets its own rendering of the same twelve. Core's defaults are off.

| Slugs | Name | What it is |
| --- | --- | --- |
| `gradient-1` … `gradient-6` | Accent fade 1 … 6 | The matching accent fading into a transparent page background |
| `gradient-7`, `gradient-8` | Veil fade, Veil rise | `accent-5` fading down, or rising from nothing to `accent-5`. A barely-there wash on cards and sections |
| `gradient-9`, `gradient-10` | Haze fade, Haze rise | The page background at 60% fading down, or rising. For scrims over images |
| `gradient-11`, `gradient-12` | Surface fade, Surface rise | `base-2` fading down from 40%, or rising to 60%. For scrims on light artwork |

### Duotone

Two presets. Core's defaults are off.

-   **`duotone-1`, "Black and white"** goes on photographs, so portraits and covers read as one set whatever the palette.
-   **`duotone-2`, "Artwork"** goes on logos, icons and flat artwork. Cimmeria, Ismarus and Ogygia redefine it to a flat light color so dark artwork stays visible, and Dark Mode does the same with an SVG filter.

### Shadow

| Slug | Name | Shadow | Where |
| --- | --- | --- | --- |
| `shadow-1` | Soft | `0 8px 24px 0 #1a1a1a14` | Cards in patterns |
| `shadow-2` | Close | `0 2px 8px 0` `accent-5` | Quotes, Pullquotes and comment bubbles, from `theme.json`. The only shadow built from a palette color |
| `shadow-3` | Far | `12px 12px 50px rgba(26, 26, 26, 0.2)` | The featured book cover in the Writer starter site |

## Typography

Eight self-hosted families in `assets/fonts/`, credited under `== Fonts ==` in `readme.txt`. Open Runde and Faculty Glyphic are static; the other six are variable, each with a true italic.

| Slug | Family | Role |
| --- | --- | --- |
| `recursive-linear` | Recursive Linear | The text font: body and post content |
| `openrunde` | Open Runde | Headings, and the meta voice (below): buttons, navigation, site title and tagline, dates, authors, terms, excerpts, forms, tabs, pagination |
| `recursive-mono` | Recursive Mono | The text font in Ogygia |
| `google-sans` | Google Sans | The text font in Aeaea; headings in Ogygia |
| `bitter` | Bitter | The text font in Ithaca; headings in Ismarus |
| `faculty-glyphic` | Faculty Glyphic | Headings in Ithaca |
| `zalando-sans-semiexpanded` | Zalando SE | The text font in Ismarus; headings in Aeolia |
| `texturina` | Texturina | The text font in Aeolia; headings in Aeaea |

The Code block asks for `monospace` rather than a preset, so code falls to the reader's own monospace font.

### The meta voice

Everything that annotates content shares one treatment: **Open Runde, Small, weight 500 or 600, letter-spacing 0**. `theme.json` sets it on each block that carries it, such as dates, authors, terms, excerpts, Read more, comment meta and forms.

For meta text you write yourself, use the **Eyebrow** block style (`is-style-eyebrow`) on a Paragraph or Heading: the small uppercase line that opens a section. Its properties stay editable on the block.

A style variation that changes the text font leaves the meta voice alone, since those blocks name Open Runde directly.

### Size scale

Eight steps. Core's default sizes are off, and `fluid` is on.

| Slug | Name | Size | Used for |
| --- | --- | --- | --- |
| `x-small` | X-Small | 0.75rem | Fine print |
| `small` | Small | 0.875rem | The meta voice, h6, buttons |
| `medium` | Medium | 1.125rem | Body text, post content, h5, Tabs, Query Title |
| `large` | Large | 1.25rem | The Post Title in lists and cards, Comments pagination |
| `x-large` | X-Large | 1.75rem | h4, Post Title |
| `xx-large` | 2X-Large | 2.1875rem | h3, Query Pagination, the `❝` of quotes |
| `3-x-large` | 3X-Large | 2.75rem | h2 |
| `4-x-large` | 4X-Large | 4.25rem | h1, Accordion headings, the hanging `❝` |

X-Small through Large are fixed; X-Large and up are fluid. Every style variation but Cimmeria redefines the whole scale, so a size preset is a step in the scale, not a measurement.

### Conventions

-   **Headings** are Open Runde at weight 600, with line-height 1.2 at h1 and h2, 1.3 from h3 to h5, and 1.6 at h6. h6 is uppercase.
-   **Letter spacing** tightens as type grows: -0.04em at h1, -0.03em at h2, -0.02em from h3 to h5, -0.01rem on body text, and back to 0.01em at h6 and on buttons. The Site Title sets -0.04156em. The meta voice sets 0.
-   **Line height** is 1.6 on body text and post content.
-   **Weight** is 400 for text, 500 for the lighter meta blocks, 600 for headings, buttons and the Eyebrow, and 700 for Query Pagination.
-   **Writing mode** is on.
-   **`text-wrap: pretty`** is set in `style.css` on every heading, paragraph, blockquote and caption, so lines break more evenly. The `balance-text` class switches a short heading to `text-wrap: balance`.
-   **Headings are for structure, not for size.** Small labels use a Paragraph with the Eyebrow style, not an `h5` or `h6`. Each template carries one `h1`, except `page-no-title`, which leaves it to the page's content. Several hero patterns carry an `h1` too, so on the default page template, which already prints the title as one, change the pattern's to an `h2`.

## Spacing and layout

Seven steps. Core's default sizes are off.

| Slug | Name | Size | Typical use |
| --- | --- | --- | --- |
| `20` | 2X-Small | 8px | Gaps inside a meta row, pill padding, the inset beside a Date's rule |
| `30` | X-Small | 16px | Gaps between small items, padding inside cards, code and comment bubbles, button top and bottom |
| `40` | Small | 24–32px | The root block gap and side padding, quote padding, Post Content block gap |
| `50` | Regular | 32–48px | Button side padding, section padding on small screens |
| `60` | Large | 48–64px | Between sections, around Post Content, the `pull-sides` offset |
| `70` | X-Large | 64–96px | Section padding in most patterns, the `stagger-middle` step |
| `80` | 2X-Large | 96–128px | The tallest hero and statement sections |

`20` and `30` are fixed; `40` and up are `clamp()` values that scale with the viewport.

### Layout

-   **Widths:** content 742px, wide 1320px.
-   **Root padding:** spacing `40` left and right, nothing top or bottom, with root-padding-aware alignments, so full-width blocks reach the screen edges.
-   **Root block gap** is spacing `40`; Post Content and the Post Template both set `40` as well.
-   **The masthead frame.** Every template opens with a full-width group named "Masthead with Gradient", with a 10px border in the page background color that frames the header and hero on desktop.
-   **No gap above the footer:** `style.css` zeroes the footer part's top margin.

### Responsive styles

Mētis does its responsive work in block attributes, not in media queries. A block's `style` object can carry `@mobile` and `@tablet` keys holding the same properties as the block's own styles, which WordPress applies at its default breakpoints:

```json
"style":{"spacing":{"padding":{"top":"var:preset|spacing|80"}},"@tablet":{"spacing":{"padding":{"top":"var:preset|spacing|50"}}}}
```

Patterns use them for padding, block gap, font size, borders, minimum heights and flex sizes. Reach for these before a [utility class](#utility-classes) or custom CSS: they are editable in the Editor and travel with the block.

Mētis sets no `settings.breakpoints`, so the breakpoints are WordPress's defaults.

## Corners and lines

Six radius presets, set in `settings.border.radiusSizes` and referenced as `var:preset|border-radius|<slug>`:

| Slug | Size | Where |
| --- | --- | --- |
| `x-small` | 2px | The images in the vertical Tabs pattern |
| `small` | 5px | Featured Images, Avatars, form fields, images in patterns, the fourth corner of a comment bubble |
| `medium` | 10px | Quotes, Pullquotes, the Playlist, the Navigation Overlay's Close button, cards in patterns |
| `large` | 15px | The newsletter and pricing cards, the alternating features rows, the minimal header's pill |
| `x-large` | 20px | Buttons, and three corners of a comment bubble |
| `full` | 9999px | The Categories block, whose terms become outlined pills |

Use the slugs rather than the pixel values, so a radius follows a change to the scale.

Lines are 1px throughout.

## Style variations

Six variations in `styles/`, beside the default in `theme.json`. Each is a palette, a text font, a heading font and its own size scale.

| Title | Ground (`base`) | Ink (`contrast`) | Text font | Heading font |
| --- | --- | --- | --- | --- |
| Default (`theme.json`) | Snow `#FAFAFA` | Black | Recursive Linear | Open Runde |
| Aeaea | Cream `#FFF4E6` | Espresso | Google Sans | Texturina |
| Aeolia | Mist `#E6EAFF` | Wine | Texturina | Zalando SE |
| Ismarus | Mulberry `#6F063C` | Off White | Zalando SE | Bitter |
| Ithaca | Snow `#FAFAFA` | Deep Blue | Bitter | Faculty Glyphic |
| Ogygia | Forest `#255228` | Off White | Recursive Mono | Google Sans |
| Cimmeria | Black `#000000` | White | — | — |

Ismarus, Ogygia and Cimmeria are dark, which flips every inverted section into a light card on a dark page. Ismarus and Ogygia also collapse `accent-2`, `accent-7`, `accent-8` and `accent-10` onto a single hue.

Cimmeria is colors only. It is also the palette the Dark Mode switch reads, so keep it in step with any change to the default palette.

## Block styles

`functions.php` registers eight, and `styles/blocks/card.json` adds Card. The class is `is-style-` plus the name.

| Style | Class | Blocks | What it does |
| --- | --- | --- | --- |
| Eyebrow | `is-style-eyebrow` | Paragraph, Heading, Navigation Overlay Close | The small uppercase Open Runde line that opens a section. See [The meta voice](#the-meta-voice) |
| Glossy | `is-style-glossy` | Button | A see-through sheen and a soft inner rim over whatever color and corners the button already has. On hover the sheen settles and the fill turns `contrast`. CSS in `style.css` |
| Gradient | `is-style-gradient-flow` | Group | Fades from `accent-1` at the top into the page background, and the fade slowly breathes. `accent-9` instead when the visitor's device is in dark mode. CSS in `style.css` |
| Motion blur | `is-style-motion-blur` | Cover | Blurs the background image sideways, like movement, while the text stays sharp. An inline SVG filter in `theme.json` |
| Hanging | `is-style-hanging` | Quote | The `❝` moves out beside the text at 4X-Large and the bubble disappears, testimonial-style; the cite goes uppercase. CSS in `theme.json` |
| Blank | `is-style-blank` | Quote | Keeps the bubble, drops the `❝`. CSS in `theme.json` |
| Overlap | `is-style-overlap` | Accordion | Closed items sit 40px over the one above, 15px on tablet and phone, and part as one opens. CSS in `theme.json` |
| Plain | `is-style-plain` | Post Author Name | Drops the small `¬` the theme puts before an author's name. CSS in `theme.json` |
| Card | `is-style-card` | Group | A raised card: the Surface fade over the Veil fade, a hairline gradient rim, 11px corners and spacing `30` padding. Defined in `styles/blocks/card.json` |

**Gradient:** leave the Group's own Background empty. A picked color leaves a hard edge under the fade, and a picked gradient or image replaces it.

Mētis also restyles core's own variations in `theme.json`: Button Outline (light grey border over the Veil rise gradient, filling `base-2` on hover) and Quote Plain (no ground, padding, corners or shadow).

## Templates and parts

### Templates

Every template is a one-line delegate to a pattern of the same name: `templates/index.html` is `<!-- wp:pattern {"slug":"metis/index"} /-->` and nothing else.

| Template | Pattern | Header | Footer | Shows |
| --- | --- | --- | --- | --- |
| `front-page` | `metis/front-page` | `header` | `footer` | The theme's own showcase: a rotating hero, post lists and a tour of the patterns |
| `index` | `metis/index` | `header` | `footer` | The post feed in media columns |
| `archive` | `metis/archive` | `header` | `footer` | The archive title over the same columns |
| `search` | `metis/search` | `header` | `footer` | The search title, then results as a media list |
| `single` | `metis/single` | `header` | `footer` | The post in one column, with the featured image in the masthead, then comments |
| `single-no-image` | `metis/single-no-image` | `header` | `footer` | The post without its featured image, beside a side column |
| `single-with-sidebar` | `metis/single-with-sidebar` | `header-filled` | `footer` | The same body, under a full-width Cover of the featured image with the Motion blur style |
| `page` | `metis/page` | `header` | `footer` | Title and content |
| `page-no-title` | `metis/page-no-title` | `header` | `footer` | Content only |
| `404` | `metis/404` | `header` | `footer` | A heading and a line of text pointing at search |
| `business` | `metis/business` | `header-filled` | `footer` | Landmark, a studio's landing page |
| `news` | `metis/news` | `header-minimal` | `footer-links` | Parallel, a news front page |
| `magazine` | `metis/magazine` | `header-filled` | `footer-links` | Almanac, a magazine issue |
| `portfolio` | `metis/portfolio` | `header-filled` | `footer-contact` | Cora Vale, a designer's portfolio |
| `writer` | `metis/writer` | `header-minimal` | `footer-tagline` | Iris Calder, an author's site |
| `personal` | `metis/personal` | `header-minimal` | `footer` | Ada Fenn, a personal site |

The last six are the starter sites. They are registered in `theme.json` under `customTemplates` for pages, alongside Page without Title (`page-no-title`) and the two single variants, so an editor picks them per page or post.

### Template parts

| Part | Area | Pattern | Used in |
| --- | --- | --- | --- |
| `header` | header | `metis/header` | Front page, blog, archive, search, 404, both pages, Single, Single without Image |
| `header-filled` | header | `metis/header-filled` | Business, Magazine, Portfolio, Single with Sidebar |
| `header-minimal` | header | `metis/header-minimal` | News, Writer, Personal. Carries the Dark Mode switch |
| `navigation-overlay` | navigation-overlay | `metis/navigation-overlay` | The `header` part's menu button. Carries the Dark Mode switch |
| `comments` | uncategorized | `metis/comments` | The three single templates |
| `footer` | footer | `metis/footer` | Everything but Magazine, News, Portfolio and Writer |
| `footer-contact` | footer | `metis/footer-contact` | Portfolio |
| `footer-links` | footer | `metis/footer-links` | News, Magazine |
| `footer-tagline` | footer | `metis/footer-tagline` | Writer |

The `header` and `header-filled` parts include a search field and `header-minimal` does not. Neither the `search` nor the `404` template carries a Search block of its own, so a site that standardises on `header-minimal` should add one to both.

### Patterns

`patterns/` holds every template and part's markup plus the insertable library, in one flat directory, named by section and role: `posts-media.php`, `about-ledger.php`, `header-filled.php`.

Insertable patterns use core's pattern categories as they are, with three exceptions `functions.php` registers: `metis_page` (Pages) for the six full page layouts, `metis_posts` (Post layouts) for the theme's own post listings, and `metis_clients` (Clients) for the logo row.

Patterns that only fill a template, a part or a nested section carry `Inserter: no`, in two groups:

-   **Template patterns**, named after the template they fill: `index`, `archive`, `search`, `404`, `front-page`, `page`, `page-no-title`, the three singles, and the six starter sites.
-   **Shared sections**, named `hidden-*`, each nested in more than one place, such as a starter site's template and its page pattern.

The header, footer and Navigation Overlay patterns are insertable, but a `Block Types` header scopes each to its template part.

The six `page-*.php` patterns are the starter sites as a single insertable pattern, each a thin wrapper around the same `hidden-*` content its template uses. Build a page from the section patterns unless one of the six fits whole.

**Jetpack is optional.** The patterns built around Jetpack's form block are unregistered when that block isn't available, and the template sections that use one print nothing without it.

## Utility classes

Opt-in classes in `style.css` for layouts the Editor cannot make on its own. Add one under **Advanced → Additional CSS class(es)**. Prefer the Editor's own settings where they reach, including the `@mobile` and `@tablet` keys in [Responsive styles](#responsive-styles).

### Layout helpers

| Class | On | What it does |
| --- | --- | --- |
| `fill-cover` | A Cover | Its content fills the full height, so an inner Stack can space items top to bottom |
| `pull-sides` | A Group | Pulls the block sideways under its neighbours by spacing `60` on each side. Give the neighbours `on-top` |
| `on-top` | Any block | Keeps it above anything that overlaps it (`z-index: 100`) |
| `clip-overflow` | A container | Hides whatever sticks out of its edges |
| `no-stacking` | A row of image + text | From 783px up, keeps both side by side so a long title wraps instead of dropping below the image |

### Query loops

These three go on the **Post Template**, and all of them count only visible items, since the Editor adds a hidden copy of the selected post.

| Class | What it does |
| --- | --- |
| `alternate-ratios` | Featured Images alternate between 3:4 and 1:1, unless the block sets its own aspect ratio |
| `no-orphan` | On a four-post grid, hides the fourth while only three fit in a row, so the last card never sits alone |
| `stagger-middle` | On a three-column grid from 783px up, steps the middle card down by spacing `70` |

### Text and links

| Class | What it does |
| --- | --- |
| `balance-text` | Evens out the line lengths of a heading |
| `no-underline` | Links inside show no underline until hover or focus. Used on every meta row |

### Image helpers

| Class | What it does |
| --- | --- |
| `dim-images` | Images inside show at half strength and brighten on hover or focus |

### Header and navigation

| Class | What it does |
| --- | --- |
| `menu-and-icon` | Shows the menu icon and the "Menu" label together on the Navigation's open button, and sets the label in capitals |
| `search-inset` | Moves the Search text away from rounded corners |
| `metis-mode-toggle` | Turns a Group into the Dark Mode switch. See [Dark Mode](#dark-mode) |

### Sections

| Class | What it does |
| --- | --- |
| `hero-rotate` | On a Row of two to five Covers and nothing else, they take turns opening, four seconds each, and the Row keeps a 2:1 shape |
| `tabs-split` | On a Tabs block, puts the tab list in a left column and the panels on the right. Returns to tabs above panels at 782px and narrower. Keep the tab headings short |

**Reduced motion.** Every animation in the theme stops for a visitor who asks their device to reduce motion. Anything you add with motion should do the same.

## Writing patterns

What a pattern in Mētis needs, on top of the [block patterns reference](https://developer.wordpress.org/block-editor/reference-guides/block-api/block-patterns/).

### Files and headers

-   **File names** are flat and descriptive, in `patterns/`: a section plus what makes this one different, as in the default themes — `posts-staggered.php`, `about-ledger.php`, `cta-newsletter.php`.
-   **Title** reads "Section, what makes this one different": `Posts, media list`, `About, ledger and portrait`, `Footer, watermark on gradient`. Template and part patterns take the plain name of what they fill.
-   **Slug** is `metis/` plus the file name, and the two must match.
-   **Description** is a full sentence saying what the pattern is, then what is in it. Patterns hidden from the inserter need one too, since agents read them through the REST API at `/wp/v2/block-patterns/patterns`.
-   **Categories** come from core's list, plus `metis_page`, `metis_posts` and `metis_clients`. A pattern with no category does not appear in the inserter under a heading of its own.
-   **`Inserter: no`** goes on any pattern that only fills a template, a part or a section nested in a template.
-   **Block Types** suggests the pattern when someone inserts that block: `core/query` for the Posts patterns, `jetpack/contact-form` for the Form patterns, `core/post-content` for the page patterns.
-   **Post Types** and **Viewport Width** go on the full page patterns: `Post Types: page, wp_template` and `Viewport Width: 1400`.

### Strings

Every user-visible string goes through an [i18n function](https://developer.wordpress.org/apis/internationalization/internationalization-guidelines/) with the `metis` text domain, so it is translatable and escaped. `npm run verify:theme` fails on text that isn't.

-   `esc_html_e()` for text shown in HTML, and `esc_html_x()` when translators need the context.
-   `esc_attr_e()` and `esc_attr_x()` for text in an attribute, such as alt text.

**Block names and descriptions in `metadata` are user-visible too** — editors read them in List View — so they are translated as well, with a context that says what the block is:

```php
<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Image Wrapper', 'Name of a Group block', 'metis' ); ?>"}} -->
```

Put a translator comment above any string with a placeholder.

### Images

-   Build image URLs with `esc_url( get_template_directory_uri() )` and the path, as every pattern does:

```php
<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/metis-artifact--books.webp" alt="<?php esc_attr_e( 'Two book covers on a terracotta ground: red satellite terrain and a teal cover titled What the Water Keeps', 'metis' ); ?>"/>
```

-   Theme images are `.webp`, named `metis-artifact--<subject>.webp`. The three Playlist tracks are in `assets/audio/`.
-   Mētis writes alt text long and specific, describing the composition rather than labelling the subject, as the example above shows. Match that.
-   Credit every image's license under `== Images ==` in `readme.txt`.

### Cleaning up copied markup

Markup built in the Editor carries attributes that mean nothing on another site. Remove them; the Editor adds back what it needs when the pattern is inserted.

-   **Attachment and post IDs**, both the `id` attribute and the `wp-image-<id>` class.
-   **`theme` on template part blocks.** The area comes from `templateParts` in `theme.json`, so the slug is enough.
-   **`patternName` and `categories` in block metadata**, which the Editor writes into blocks inserted from a pattern. Keep the rest, such as `name`.
-   **`queryId` on Query blocks** — unless the page carries more than one custom query with pagination, where each needs its own.
-   **Absolute URLs to uploads**, in place of a theme URI for a bundled asset.

### Presets and classes

-   Use the spacing, size and color presets, never fixed values, so a variation, Global Styles or the Dark Mode switch can change the design in one place.
-   Reach for the block's own settings first, then a [utility class](#utility-classes), then CSS.
-   If you keep setting the same property on the same block, move it to `theme.json`.

### Block names

`metadata.name` shows in the List View, and it is what an agent reads to tell blocks apart. Name a block by what it does, not what it prints, name every wrapper you add, and translate the name as [Strings](#strings) describes.
