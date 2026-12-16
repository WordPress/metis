# DESIGN.md

How to design with Mētis: what each preset is for, how the theme uses it, and what the style variations, templates, parts, block styles and utility classes give you. [Writing patterns](#writing-patterns) covers what a new pattern needs. [AGENTS.md](AGENTS.md) covers working on the theme's files.

On a live site the same model is available through the Abilities API, as `metis/get-design-guide`: read-only, needs `edit_theme_options`, and read from the site as it is, so it follows the active style variation and anything changed in Global Styles. Call it with no arguments for the basic sections, which include `pagePatterns` — the patterns to build a page from, as a slug and a description each. Pass `fields` for the larger lists: style variations, block styles, utility classes, patterns, templates and template parts. Pass `patternContent` with pattern slugs to get their block markup, with any theme pattern nested in them already resolved, which is how an agent builds a page from the theme's own patterns rather than writing the blocks by hand.

## Mētis

Mētis is a block theme for creators in an unmapped moment: people who work in more than one form and keep finding their way as the work changes. Six starter-site templates — Business, News, Magazine, Portfolio, Writer and Personal — share one pattern library, six style variations and a Dark Mode switch.

The design is held in `theme.json`. `style.css` holds only what `theme.json` cannot express, and most of what it adds is a set of named utility classes that patterns opt into. Mētis is based on [Ichi](https://wordpress.org/themes/ichi/), which is based on Twenty Twenty-Five, and it keeps Twenty Twenty-Five's palette and font-size slugs, so patterns written for that theme find matching presets here.

## Color

Fourteen palette colors. The slugs are Twenty Twenty-Five's, and every style variation redefines all fourteen, so a slug names a role rather than a hue. The default values are in `theme.json`; a variation's are in its file in `styles/`.

| Slug | Default name | Role | Where the theme uses it |
| --- | --- | --- | --- |
| `base` | Snow | Page background, and the ink on inverted grounds | The root background; text, links and borders inside `accent-3` sections |
| `contrast` | Black | Text | Body text, headings, links, Separators, button fill, paragraphs inside quotes |
| `accent-3` | Strong Contrast | The inverted ground | Inverted sections and cards: dark in a light palette, light in a dark one. Same value as `contrast` in every palette, but it is a background, never an ink |
| `accent-4` | Black 75% | Secondary ink | The meta voice: dates, authors, terms, excerpts, Read more, comment dates, search placeholders, quote text. Also link hover, and the hover color of field borders |
| `accent-5` | Black 5% | Faint fill | The pressed state of a Button, the Close pill in the Navigation Overlay, the `shadow-2` shadow, and the Veil gradients |
| `accent-6` | Border | Faint line | Field, Date and Read more borders, and the `❝` of quotes. Same value as `accent-5`, but it is a line, never a fill |
| `base-3` | Snow 75% | Secondary ink on inverted grounds | Meta text, navigation and links inside `accent-3` sections, where `accent-4` would disappear |
| `base-2` | White | Raised surface | The ground of Quotes, Pullquotes and comment bubbles; button text |
| `accent-1` | Gold | Accent | The top color of the Gradient block style, and the Code block's border |
| `accent-2` | Coral | Accent | Patterns use it only through its gradient, `gradient-2` |
| `accent-7` | Green | Accent | Patterns use it only through its gradient, `gradient-3` |
| `accent-8` | Blue | Accent | Patterns use it only through its gradient, `gradient-4` |
| `accent-9` | Periwinkle | Accent | The Gradient's top color when the visitor's device is in dark mode; the stat cards in the Business starter site |
| `accent-10` | Pink | Accent | The cover labels in the Portfolio starter site |

Four pairs do the work. `base` and `contrast` are the page: background and ink. `accent-3` and `base` are that pair inverted: a dark band with light text in a light palette and the reverse in a dark one, which is how Mētis builds every inverted section, card and overlay rather than keeping a second set of colors. `accent-4` and `base-3` are the secondary inks for each of those grounds. `base-2` is the raised surface that sits on either.

Two slugs share a value with a neighbour on purpose, because the roles are what the style variations keep apart, not the hues: `accent-3` repeats `contrast`, and `accent-6` repeats `accent-5`. Treat them as distinct anyway — a variation is free to pull them apart, and `accent-3` as a text color or `accent-6` as a fill will read as a mistake the moment one does.

`accent-4`, `accent-5`, `accent-6` and `base-3` are translucent — the ink or the background at 75% and 5%. They tint whatever is under them, so they only read as intended on `base`, `accent-3` or `base-2`. On an accent ground, use `contrast` or `base` directly.

### Usage rules

-   **Use the slugs, never literal colors.** `var(--wp--preset--color--accent-4)` in CSS, `var:preset|color|accent-4` in block attributes, or `textColor`, `backgroundColor` and `borderColor`. A literal hex freezes one palette's look into all the others and breaks Dark Mode.
-   **Text is `contrast`, secondary text is `accent-4`.** Headings and body share `contrast`; everything that annotates them — date, author, terms, excerpt, Read more, time to read, comment meta — is `accent-4`, and turns `contrast` on hover. Inside an `accent-3` section the same pair becomes `base` and `base-3`.
-   **Links** carry `contrast` with an underline and go `accent-4` on hover. Navigation, Site Title and Post Title links do the reverse: no underline until hover. The `no-underline` utility class gives any other group the same behaviour.
-   **Buttons** fill with `contrast`, with `base-2` text, a 1px `contrast` border and 20px corners. Hover and focus drop the fill to `contrast` at 85%; pressing turns it `accent-5`, and every Button grows on hover and squishes on press (`style.css`). Core's Outline variation keeps the Veil rise gradient behind a light grey border.
-   **Form fields** — Search, the comment form and Jetpack forms — fill with the ink at 3.14%, written as `rgb(from var(--wp--preset--color--contrast) r g b / 3.14%)` so it follows the palette, with a 1px `accent-6` border, 5px corners (3px on a checkbox) and Open Runde text. The border turns `accent-4` on hover and focus.
-   **The accents are not link or button colors.** `accent-1`, `accent-2`, `accent-7` to `accent-10` exist for grounds, gradients and small marks. `accent-1` and `accent-9` are the only two the theme itself leans on, both in the Gradient block style.
-   **Lines** are 1px. Separators use `currentColor` with `contrast` as the text color; the dotted rules in the Tabs rail use `currentColor`; everything faint uses `accent-6`.
-   **Light or dark is not recorded.** Mētis sets no `settings.custom.controlScheme`. Four palettes are light — the default, Aeaea, Aeolia and Ithaca — and three are dark: Ismarus, Ogygia and Cimmeria. Read the variation's `base` to tell which.
-   **Three literals in the theme.** The Button Outline variation's border is `#d8d8d8`, so it stays the same grey under every palette, and the `shadow-1` and `shadow-3` presets carry their own ink values. They are the only hard-coded colors in the design, and exceptions rather than a precedent — `shadow-2` shows the preferred form, built from `accent-5`.

### Dark Mode

Dark Mode is a per-visitor switch, not a style variation the site owner picks. Add the class `metis-mode-toggle` to a Group — one holding an Icon works well — and `functions.php` gives it a button's role, focus and label. A click sets `data-metis-mode="dark"` on `<html>`, which swaps in the fourteen colors read from `styles/cimmeria.json`, and the choice follows the visitor across every page, including ones without the switch. The gradients are not swapped and do not need to be: each is built from palette colors, so the swap carries them.

The Header, minimal with menu button part and the Navigation Overlay already carry the switch. Because the swap redefines the same fourteen presets, anything styled with slugs follows it; anything styled with a literal color does not.

### Gradients

Twelve presets, all vertical. Core's defaults are off. The style variations define none of their own: every gradient is built from palette colors, so each variation gets its own rendering of the same twelve, and the names say which role fades rather than which hue.

| Slugs | Name | What it is |
| --- | --- | --- |
| `gradient-1` … `gradient-6` | Accent fade 1 … 6 | The matching accent fading into a transparent page background |
| `gradient-7`, `gradient-8` | Veil fade, Veil rise | `accent-5` fading down, or rising from nothing to `accent-5`. The most-used pair: a barely-there wash on cards and sections |
| `gradient-9`, `gradient-10` | Haze fade, Haze rise | The page background at 60% fading down, or rising. For scrims over images |
| `gradient-11`, `gradient-12` | Surface fade, Surface rise | `base-2` fading down from 40%, or rising to 60%. For scrims on light artwork |

### Duotone

Two presets. Core's defaults are off.

-   **`duotone-1`, "Black and white"** goes on photographs, so portraits and covers read as one set whatever the palette.
-   **`duotone-2`, "Artwork"** goes on logos, icons and flat artwork. The default is the same black-and-white, and Cimmeria, Ismarus and Ogygia redefine it to a single flat light color so dark artwork stays visible on their dark grounds. In Dark Mode, `functions.php` replaces it with an SVG filter that paints artwork in Cimmeria's Artwork color and keeps its alpha.

Aeaea, Aeolia and Ithaca define no duotone, so they inherit the default.

### Shadow

| Slug | Name | Shadow | Where |
| --- | --- | --- | --- |
| `shadow-1` | Soft | `0 8px 24px 0 #1a1a1a14` | Cards in patterns |
| `shadow-2` | Close | `0 2px 8px 0` `accent-5` | Quotes, Pullquotes and comment bubbles, from `theme.json`. The only shadow built from a palette color |
| `shadow-3` | Far | `12px 12px 50px rgba(26, 26, 26, 0.2)` | The featured book cover in the Writer starter site |

## Typography

Eight self-hosted families, in `assets/fonts/`, one directory per family, each credited under `== Fonts ==` in `readme.txt`. Open Runde ships as four static weights, one file per weight, and Faculty Glyphic as a single face; the other six are variable fonts, in files named `-vf-`, each with a true italic beside the upright rather than a slanted synthetic one.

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

Everything that annotates content shares one treatment: **Open Runde, Small, weight 500 or 600, letter-spacing 0**. `theme.json` sets it on each block that carries it — Post Date, Post Author Name, Post Terms, Post Excerpt, Read more, Time to Read, Comments Link and Count, comment author, date, edit and reply links, Site Tagline, Categories, Query No Results, Search, forms and labels.

For meta text you write yourself, there is a block style instead of a preset:

**Eyebrow** (`is-style-eyebrow`), on Paragraph, Heading and the Navigation Overlay's Close button, is the small uppercase line that opens a section: Open Runde, Small, weight 600, line-height 1.6, letter-spacing 0.01rem, uppercase. It is built from `style_data` in `functions.php`, so the Editor renders it natively and every property stays editable on the block. It is the most-used style in the theme — nearly every section in every pattern opens with one.

A style variation that changes the text font leaves the meta voice alone, since those blocks name Open Runde directly.

### Size scale

Eight steps. Core's default sizes are off, and `fluid` is on.

| Slug | Name | Size | Used for |
| --- | --- | --- | --- |
| `x-small` | X-Small | 0.75rem | Fine print. Only the Magazine starter site uses it |
| `small` | Small | 0.875rem | The meta voice, h6, buttons |
| `medium` | Medium | 1.125rem | Body text, post content, h5, Tabs, Query Title. Set in `theme.json`; no pattern needs to ask for it |
| `large` | Large | 1.25rem | Comments pagination and Accordion headings from `theme.json`; in patterns, the Post Title in lists and cards |
| `x-large` | X-Large | 1.75rem | h4, Post Title |
| `xx-large` | 2X-Large | 2.1875rem | h3, Query Pagination, the `❝` of quotes |
| `3-x-large` | 3X-Large | 2.75rem | h2 |
| `4-x-large` | 4X-Large | 4.25rem | h1, Accordion headings, the hanging `❝` |

X-Small through Large are fixed; X-Large and up are fluid and shrink on narrow screens. **Every style variation but Cimmeria redefines the whole scale**, sometimes substantially — Aeaea's Large is 1.75rem against the default 1.25rem, and its 4X-Large reaches 5rem. So a size preset is a step in the scale, not a measurement: pick the step by the job it does, and let the variation decide how big that is.

The slugs follow Twenty Twenty-Five, which is why the scale runs `xx-large`, `3-x-large`, `4-x-large` rather than carrying the `x` prefix all the way up.

### Conventions

-   **Headings** are Open Runde at weight 600, with line-height 1.2 at h1 and h2, 1.3 from h3 to h5, and 1.6 at h6. h6 is uppercase, which makes it a heading-shaped sibling of the Eyebrow style.
-   **Letter spacing** tightens as type grows: -0.04em at h1, -0.03em at h2, -0.02em from h3 to h5, -0.01rem on body text, and back to 0.01em at h6 and on buttons. The Site Title sets -0.04156em. The meta voice sets 0.
-   **Line height** is 1.6 on body text and post content.
-   **Weight** is 400 for text, 500 for the lighter meta blocks, 600 for headings, buttons and the Eyebrow, and 700 for Query Pagination.
-   **Writing mode** is on.
-   **`text-wrap: pretty`** is set in `style.css` on every heading, paragraph, blockquote and caption, so lines break more evenly. The `balance-text` class switches a short heading to `text-wrap: balance`.
-   **Headings are for structure, not for size.** Small labels and taglines use a Paragraph with the Eyebrow style, not an `h5` or `h6`, so the document outline stays readable. Each template carries one `h1` — a Heading, the Post Title, or the Query Title, which renders one by default. Two exceptions: `page-no-title` leaves the `h1` to the page's own content, and the News starter site holds a desktop and a mobile copy of its hero heading, only one of which is ever visible. Several hero patterns carry an `h1` too, so on a page that uses the default template, which already prints the title as one, change the pattern's to an `h2`.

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
-   **The masthead frame.** Every template opens with a full-width group named "Masthead with Gradient" carrying a 10px border in the page background color, which reads as an inset frame around the header and hero. Ten of the sixteen templates also give it the Gradient block style; the six starter sites put their own hero there instead.
-   **No gap above the footer:** `style.css` zeroes the footer part's top margin.

### Responsive styles

Mētis does its responsive work in block attributes, not in media queries. A block's `style` object can carry `@mobile` and `@tablet` keys holding the same properties as the block's own styles, which WordPress applies at its default breakpoints:

```json
"style":{"spacing":{"padding":{"top":"var:preset|spacing|80"}},"@tablet":{"spacing":{"padding":{"top":"var:preset|spacing|50"}}}}
```

55 of the 117 patterns use them, for padding and block gap, font size, borders, minimum heights, and the flex sizes of a Row's children. The masthead frame is the clearest case: a 10px `base` border on the top, right and left, set to `0px` and `none` at both `@tablet` and `@mobile`, so the frame is a desktop detail and phones get an edge-to-edge hero.

Reach for these before a [utility class](#utility-classes) or custom CSS. They are editable in the Editor, they travel with the block, and they are why the theme could retire two of its own utility classes. `theme.json` uses the same keys in `styles.blocks`, for the Tab List's padding and for two font sizes.

Mētis sets no `settings.breakpoints`, so the breakpoints are WordPress's defaults. The handful of hard breakpoints left in `style.css` — 480px, 782px and 783px — are there only for layouts that need a different structure rather than different values, such as `tabs-split` and `no-stacking`.

## Corners and lines

Six radius presets, set in `settings.border.radiusSizes` and referenced as `var:preset|border-radius|<slug>`:

| Slug | Size | Where |
| --- | --- | --- |
| `x-small` | 2px | The images in the vertical Tabs pattern, its only use |
| `small` | 5px | Featured Images, Avatars, form fields, images in patterns, the fourth corner of a comment bubble |
| `medium` | 10px | Quotes, Pullquotes, the Playlist, the Navigation Overlay's Close button, cards in patterns |
| `large` | 15px | The newsletter and pricing cards, the alternating features rows, the minimal header's pill |
| `x-large` | 20px | Buttons, and three corners of a comment bubble |
| `full` | 9999px | The Categories block, whose terms become outlined pills |

A comment bubble is `x-large` on three corners and `small` at the bottom left, so it points at its author. Use the slugs rather than the pixel values: a radius typed as a literal will not follow a change to the scale. One literal is left, the checkbox's 3px, inside a `css` string in `theme.json`.

Lines are 1px throughout; the only dotted lines in the theme are the rules in the `tabs-split` rail.

## Style variations

Six variations in `styles/`, beside the default in `theme.json`. Each is a ground, an ink, a set of accents, a text font, a heading font and its own size scale. The files carry no `slug`, so WordPress derives it from the file name.

| Title | Ground (`base`) | Ink (`contrast`) | Text font | Heading font |
| --- | --- | --- | --- | --- |
| Default (`theme.json`) | Snow `#FAFAFA` | Black | Recursive Linear | Open Runde |
| Aeaea | Cream `#FFF4E6` | Espresso | Google Sans | Texturina |
| Aeolia | Mist `#E6EAFF` | Wine | Texturina | Zalando SE |
| Ismarus | Mulberry `#6F063C` | Off White | Zalando SE | Bitter |
| Ithaca | Snow `#FAFAFA` | Deep Blue | Bitter | Faculty Glyphic |
| Ogygia | Forest `#255228` | Off White | Recursive Mono | Google Sans |
| Cimmeria | Black `#000000` | White | — | — |

Ismarus, Ogygia and Cimmeria are dark: their `base` is the dark color and `contrast` the light one, which flips every inverted section into a light card on a dark page. Ismarus and Ogygia also collapse `accent-2`, `accent-7`, `accent-8` and `accent-10` onto a single hue, so a pattern that leans on those four will look flatter there than in the default.

Cimmeria is colors only — no typography, no size scale. It is also the palette the Dark Mode switch reads, which is why it is the one variation to keep in step with any change to the default palette's fourteen slots.

Beyond color and type, each variation also carries a few per-block adjustments, usually to Post Excerpt, Site Title and the Tabs block.

## Block styles

`functions.php` registers eight. The class is `is-style-` plus the name.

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

Two of them need a little care:

-   **Gradient:** leave the Group's own Background empty. A picked color sits below the fade and leaves a hard edge on tall sections, and a picked gradient or image replaces the fade outright. For a flat band that matches the fade's top color, skip this style and give a plain Group a background of `accent-1`, which the Dark Mode switch swaps along with the rest of the palette.
-   **Glossy:** the sheen follows the button's corners through `border-radius: inherit` and deliberately avoids `overflow: hidden`, which would knock the button off its row's baseline.

Mētis also restyles core's own variations in `theme.json`: Button Outline (light grey border over the Veil rise gradient, filling `base-2` on hover) and Quote Plain (no ground, padding, corners or shadow).

## Templates and parts

### Templates

Every template is a one-line delegate to a pattern of the same name: `templates/index.html` is `<!-- wp:pattern {"slug":"metis/index"} /-->` and nothing else.

| Template | Pattern | Header | Footer | Shows |
| --- | --- | --- | --- | --- |
| `front-page` | `metis/front-page` | `header` | `footer` | A rotating hero labelled Templates, Patterns and Variations, an about band, two post lists, and a tour of the patterns and the six starter templates |
| `index` | `metis/index` | `header` | `footer` | The post feed as media rows |
| `archive` | `metis/archive` | `header` | `footer` | The archive title over the same media rows |
| `search` | `metis/search` | `header` | `footer` | The search title, then results as media rows. The field comes from the header, as on 404 |
| `single` | `metis/single` | `header` | `footer` | One column: the featured image in the masthead, title, a meta row, content, sharing buttons, an "About the article" block of author, categories and related topics, then comments |
| `single-no-image` | `metis/single-no-image` | `header` | `footer` | The same without the featured image, laid out 66/33 with an author card and related posts in the side column |
| `single-with-sidebar` | `metis/single-with-sidebar` | `header-filled` | `footer` | The same 66/33 body, under a full-bleed `metis-motion-blur` Cover of the featured image |
| `page` | `metis/page` | `header` | `footer` | Title and content |
| `page-no-title` | `metis/page-no-title` | `header` | `footer` | Content only |
| `404` | `metis/404` | `header` | `footer` | A heading and a line of text pointing at search. The field itself comes from the header, so a site on Header, minimal needs a Search block added here |
| `business` | `metis/business` | `header-filled` | `footer` | The Landmark studio: hero, services, clients, features, team, testimonial, pricing, FAQ, posts, newsletter |
| `news` | `metis/news` | `header-minimal` | `footer-links` | Parallel: a featured story, four-column desk, archive list and newsletter |
| `magazine` | `metis/magazine` | `header-filled` | `footer-links` | Almanac: the current issue, a category filter, the people behind it and the archive |
| `portfolio` | `metis/portfolio` | `header-filled` | `footer-contact` | Cora Vale: selected work, a ledger bio, dated experience and a playlist |
| `writer` | `metis/writer` | `header-minimal` | `footer-tagline` | Iris Calder: a featured book with praise, writings, books, talks and a timeline |
| `personal` | `metis/personal` | `header-minimal` | `footer` | Ada Fenn: a portrait, a bleeding accordion list and recent posts |

The last six are the starter sites. They are registered in `theme.json` under `customTemplates` for pages, alongside Page without Title (`page-no-title`) and the two single variants, so an editor picks them per page or post.

Mētis's template patterns carry no `Template Types:` header — the delegate file in `templates/` is what ties a pattern to a template.

### Template parts

| Part | Area | Pattern | Used in |
| --- | --- | --- | --- |
| `header` | header | `metis/header` | Front page, blog, archive, search, 404, both pages, Single, Single without Image. Uppercase title, a search bar, and the menu button that opens the Navigation Overlay |
| `header-filled` | header | `metis/header-filled` | Business, Magazine, Portfolio, Single with Sidebar. An inline menu on a dark bar, falling back to core's own responsive overlay |
| `header-minimal` | header | `metis/header-minimal` | News, Writer, Personal. An inline menu in a rounded pill, and the Dark Mode switch |
| `navigation-overlay` | navigation-overlay | `metis/navigation-overlay` | The `header` part, whose Navigation sets `"overlayMenu":"always"` and `"overlay":"navigation-overlay"`. Carries the Dark Mode switch |
| `comments` | uncategorized | `metis/comments` | Single, and Single with Sidebar through its content pattern |
| `footer` | footer | `metis/footer` | Everything but Magazine, News, Portfolio and Writer. A Fit Text watermark on a gradient |
| `footer-contact` | footer | `metis/footer-contact` | Portfolio |
| `footer-links` | footer | `metis/footer-links` | News, Magazine |
| `footer-tagline` | footer | `metis/footer-tagline` | Writer |

The `header` and `header-filled` parts include a search field and `header-minimal` does not. Neither the `search` nor the `404` template carries a Search block of its own, so a site that standardises on `header-minimal` should add one to both.

### Patterns

`patterns/` holds every template and part's markup plus the insertable library — 117 files in one flat directory, named by section and role: `posts-media.php`, `about-ledger.php`, `work-covers.php`, `header-filled.php`. The names follow the default themes, so the file name says what the pattern is rather than where it sits in a list.

Insertable patterns use core's pattern categories as they are, with three exceptions `functions.php` registers: `metis_page` (Pages) for the six full page layouts, `metis_posts` (Post layouts) for the theme's own post listings, and `metis_clients` (Clients) for the logo row. Core's generic Query Loop patterns are unregistered, so the inserter shows one Posts group rather than three.

38 of the 117 carry `Inserter: no`, in two groups:

-   **Template patterns**, named after the template they fill: `index`, `archive`, `search`, `404`, `front-page`, `page`, `page-no-title`, the three singles, and the six starter sites — sixteen in all.
-   **Shared sections**, named `hidden-*`: seventeen of them, each nested in more than one place. `hidden-business-content` is the body of both the Business template and the Business page pattern, which is how the two stay identical without being generated.

A handful of older hidden sections keep their own names: `business-newsletter`, `news-newsletter`, `sharing-buttons`, `footer-newsletter-card` and `comments`.

The header, footer and Navigation Overlay patterns *are* insertable, but each carries a `Block Types` header scoping it to its template part — `core/template-part/header`, `/footer` or `/navigation-overlay` — so it is offered when editing that part rather than when building a page.

The six `page-*.php` patterns are the starter sites as a single insertable pattern. Each is a thin wrapper: a masthead section and the same `hidden-*` content pattern the matching template uses, so a change to the section reaches both. Build a page from the section patterns unless one of the six fits whole: `page-business` resolves to about 590 lines of markup across thirteen patterns, which is a great deal to edit down if only part of it was wanted.

**Jetpack is optional.** The nine patterns built around Jetpack's form block — `cta-newsletter`, `cta-newsletter-card` and the seven `form-*` patterns — are unregistered when that block isn't available, so they never appear broken in the inserter. The template sections that use one check for the block first and print nothing without it, so the templates stay complete either way.

## Utility classes

Most of what `style.css` adds beyond `theme.json` is a set of opt-in classes for layouts the Editor cannot make on its own. Select a block, open **Advanced → Additional CSS class(es)**, and type the name; separate several with spaces. Doubled selectors (`.fill-cover.fill-cover`) let a class win over the block's own layout settings.

Prefer the Editor's own settings where they reach, including the `@mobile` and `@tablet` keys in [Responsive styles](#responsive-styles). Seven classes have already been retired that way: `grow` and `fill-width` became the block's flex and width controls, `equal-widths` the Grid layout, `equal-widths-phone` a phone-only Button width, `indent-first-line` the Heading's line indent, `no-symbol` the Plain block style on Post Author Name, and `no-stroke` the block's own border settings. `metis-day-night` went with them, unused. If you remember any of them, reach for the block's own settings.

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
| `no-underline` | Links inside show no underline until hover or focus. The most-used class in the theme, on every meta row |

### Image helpers

| Class | What it does |
| --- | --- |
| `dim-images` | Images inside show at half strength and brighten on hover or focus |

### Header and navigation

| Class | What it does |
| --- | --- |
| `menu-and-icon` | Shows the menu icon *and* the "Menu" label on the Navigation's open button — core offers one or the other — and sets the label in capitals. It adds its own icon only when the button has no SVG of its own |
| `search-inset` | Moves the Search text away from rounded corners |
| `metis-mode-toggle` | Turns a Group into the Dark Mode switch. See [Dark Mode](#dark-mode) |

### Sections

| Class | What it does |
| --- | --- |
| `hero-rotate` | On a Row of two to five Covers, they take turns opening — one wide while the others wait as slivers — four seconds each, and the Row keeps a 2:1 shape. Pure CSS; it retimes itself for the number of Covers |
| `tabs-split` | On a Tabs block, puts the tab list in a left column and the panels on the right, like a Columns block. Each tab becomes a large heading with a `+` that turns into `−` when open. Returns to tabs-above-panels at 782px and narrower |

Three of these need a particular setup:

-   **`hero-rotate`** wants two to five direct Cover children and nothing else; the animation is keyed to that count.
-   **`tabs-split`** reads the Tab List block's own typography settings, so a style variation or a per-block change can restyle it. Keep the headings in the tab list short.
-   **`pull-sides`** only has side margins to work with, so its neighbours need `on-top` or the pulled block will cover them.

**Reduced motion.** Every animation in the theme stops for a visitor who asks their device to reduce motion: the page crossfade, the Button hover and press, the Gradient's breathing, and `hero-rotate`, which stands still with the first Cover open. Anything you add with motion should do the same.

## Writing patterns

What a pattern in Mētis needs, on top of the [block patterns reference](https://developer.wordpress.org/block-editor/reference-guides/block-api/block-patterns/).

### Files and headers

-   **File names** are flat and descriptive, in `patterns/`: a section plus what makes this one different, as in the default themes — `posts-staggered.php`, `about-ledger.php`, `cta-newsletter.php`.
-   **Title** reads "Section, what makes this one different": `Posts, media list`, `About, ledger and portrait`, `Footer, watermark on gradient`. Template and part patterns take the plain name of what they fill.
-   **Slug** is `metis/` plus the file name, and the two must match.
-   **Description** is a full sentence saying what the pattern is, then what is in it. Patterns hidden from the inserter need one too, since agents read them through the REST API at `/wp/v2/block-patterns/patterns`.
-   **Categories** come from core's list, plus `metis_page` and `metis_clients`. A pattern with no category does not appear in the inserter under a heading of its own.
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

That is why `esc_html_x()` is the most-used i18n function in the theme. Put a translator comment above any string with a placeholder.

### Images

-   Build image URLs with `esc_url( get_template_directory_uri() )` and the path, as every pattern does:

```php
<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/metis-artifact--books.webp" alt="<?php esc_attr_e( 'Two book covers on a terracotta ground: red satellite terrain and a teal cover titled What the Water Keeps', 'metis' ); ?>"/>
```

-   Theme images are `.webp`, named `metis-artifact--<subject>.webp`. The three Playlist tracks are in `assets/audio/`.
-   Mētis writes alt text long and specific, describing the composition rather than labelling the subject, as the example above shows. Match that.
-   Credit every image's license under `== Images ==` in `readme.txt`.

### Cleaning up copied markup

Markup built in the Editor carries attributes that mean nothing on another site. `npm run verify:theme` catches most of them; remove them anyway, because the Editor adds back what it needs when the pattern is inserted.

-   **Attachment and post IDs**, both the `id` attribute and the `wp-image-<id>` class.
-   **`theme` on template part blocks.** The area comes from `templateParts` in `theme.json`, so the slug is enough.
-   **`patternName` and `categories` in block metadata**, which the Editor writes into blocks inserted from a pattern. Keep the rest, such as `name`.
-   **`queryId` on Query blocks** — unless the page carries more than one custom query with pagination, where each needs its own. Four patterns legitimately keep one: the Magazine and News starter sites and their two page patterns.
-   **Absolute URLs to uploads**, in place of a theme URI for a bundled asset.

### Presets and classes

-   Use the spacing, size and color presets, never fixed values. They keep the design consistent and let a variation, Global Styles or the Dark Mode switch change it in one place. The sections above say what each one is for.
-   Reach for the block's own settings first, including the `@mobile` and `@tablet` keys in [Responsive styles](#responsive-styles); then a [utility class](#utility-classes); then CSS. If a layout needs something none of them do, and more than one pattern would want it, add a class to `style.css` with a comment saying what it is for.
-   If you keep setting the same property on the same block, move it to `theme.json`.

### Block names

`metadata.name` shows in the List View, and it is what an agent reads to tell blocks apart. Mētis names blocks densely and by role — `Eyebrow`, `Meta: Date, Author and Category`, `Section title and read more`, `Column Stack`, `Card Wrapper` — and at this size those names are what makes a pattern's structure navigable at all. Name a block by what it does, not what it prints, name every wrapper you add, and translate the name as [Strings](#strings) describes.
