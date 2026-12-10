---
name: edit-theme-pattern
description: Change an existing Metis WordPress block pattern and check the result with the repository's checks. Use when revising copy, media, styling, or block markup in patterns/; do not use for template-only or theme.json-only changes.
license: GPL-2.0-or-later
---

# Edit a Metis pattern

Change a pattern without breaking the things that only surface once someone inserts it: registration, block validation, portability, and translation.

## Before the edit

Read the pattern and two or three neighbors with a similar purpose. Note the category, inserter visibility, and the presets already used for the same role. Keep the change inside those conventions.

`npm run check` passes on trunk, so anything it reports after your edit comes from your change.

## Making the edit

Prefer block markup produced by the editor over markup written by hand. Keep the header untouched unless the change is about registration, and keep the slug matching the filename.

Watch for the things that make a pattern work on one site only:

- attachment IDs, post IDs, and `wp-image-` classes left behind by the editor;
- a `queryId` on a Query block, unless the page has more than one custom query and pagination, where each custom query needs its own;
- absolute URLs to uploads, rather than a theme URI for bundled assets;
- a `theme` attribute pinning a block to one theme;
- fixed colors, spacing, or fonts where a `theme.json` preset says the same thing.

Keep visible strings translatable with the `metis` text domain, and put a translator comment above any string with placeholders. Block names and descriptions in `metadata` need translating too, since editors see them:

```php
<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Image Wrapper', 'Name of a Group block', 'metis' ); ?>"}} -->
```

## Checking the result

```sh
composer run format    # Fix PHP spacing with phpcbf.
npm run verify:theme   # Check pattern headers, block markup, and theme.json.
npm run check          # Run every check, as pull requests do.
```

Every check fails on a problem, and none can be skipped for one pattern. Fix what they report. If a check is wrong about a pattern, fix the check in its own pull request.

## In WordPress

Insert the edited pattern and confirm it arrives without block recovery or validation warnings. Edit the text and media you changed, save, and reload. Check the front end, narrow and wide viewports, and any style variation the change affects. Check headings, reading order, keyboard focus, contrast, and RTL where relevant.

## Reporting

Say what behavior changed and which problems you fixed. Include before-and-after screenshots for visual changes, taken from the running site.
