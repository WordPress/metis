# Mētis

Mētis is an official WordPress block theme currently under development.

## Documentation

- **[DESIGN.md](DESIGN.md)** — how to design with Mētis: the fourteen color slugs and what each is for, the type and spacing scales, the style variations and the Dark Mode switch, the block styles, the utility classes, which pattern fills each template and part, and what a new pattern needs.
- **[AGENTS.md](AGENTS.md)** — how to work on the theme's files: the directory map, the architectural decisions, and the conventions that are easy to get wrong. Coding agents should read this first.
- **[CONTRIBUTING.md](CONTRIBUTING.md)** — what helps right now, and what we expect from a pull request.

## Development environment

The recommended development environment uses [`wp-env`](https://developer.wordpress.org/block-editor/reference-guides/packages/packages-env/) so contributors can start the same WordPress configuration with a small set of commands.

### Requirements

- Node.js 24.18 or later
- npm
- Composer, for the PHP checks
- Docker Desktop or another running Docker-compatible daemon

If you use `nvm`, run `nvm use` to select the version in `.nvmrc`.

### First-time setup

```sh
npm install
npm run env:setup
```

This starts WordPress, mounts and activates Metis, and installs and activates the Theme Check plugin.

- Site: <http://localhost:8898>
- Administration: <http://localhost:8898/wp-admin/>
- Username: `admin`
- Password: `password`

WordPress debugging, script debugging, and theme development mode are enabled. PHP notices, warnings, and errors are written to `wp-content/debug.log` rather than displayed in the browser.

### Everyday commands

```sh
npm run env:start   # Start the existing environment.
npm run env:status  # Show its current status and ports.
npm run env:stop    # Stop it without deleting its data.
npm run env:clean   # Delete its WordPress and database data.
```

`npm run env:clean` is destructive. The next `npm run env:setup` creates a fresh site.

### Existing WordPress installation

You can also place this repository at `wp-content/themes/metis` in an existing WordPress development installation and activate Mētis from Appearance → Themes.

Enable theme development mode and debugging in that installation while contributing:

```php
define( 'WP_DEVELOPMENT_MODE', 'theme' );
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );
define( 'SCRIPT_DEBUG', true );
```

### Editing the stylesheet

Sites load `style.min.css`, a minified copy of `style.css`. When `SCRIPT_DEBUG` is on, as it is in the `wp-env` setup above, the theme loads `style.css` instead, so your edits show up right away.

Edit `style.css`, never `style.min.css`, then regenerate the minified copy and commit both files:

```sh
npm run build   # Regenerate style.min.css from style.css.
npm run watch   # Or regenerate it every time style.css changes.
```

If `style.min.css` conflicts in a merge or rebase, don't edit it: resolve `style.css`, then run `npm run build`.

### Checks

Every pull request runs the same checks as `npm run check`. To run them yourself:

```sh
composer install
npm run check
```

- `npm run verify:css` checks the CSS against the WordPress CSS Coding Standards.
- `npm run verify:page-patterns` checks that the six starter-site page patterns match their templates. `python3 tools/build-page-patterns.py` rebuilds them.
- `npm run verify:phpcs` checks PHP against the WordPress Coding Standards. `composer run format` fixes what it can.
- `npm run verify:style-min` checks that `style.min.css` matches `style.css`.
- `npm run verify:theme` checks the pattern headers and the block markup in patterns, templates, and template parts, including any text that isn't translatable, and validates `theme.json` and the style variations against the schema for the theme's "Requires at least" version.

### Browser-only testing

[Open Mētis in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/WordPress/metis/trunk/.github/blueprint.json) to try the latest `trunk` in a throwaway WordPress site in your browser, with Mētis already active. Nothing to install; close the tab and it's gone. The Blueprint lives at [`.github/blueprint.json`](.github/blueprint.json).

