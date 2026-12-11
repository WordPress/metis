# Contributing to Mētis

Thank you for your interest in Mētis! A heads-up before you open a pull request:

## The theme is under active construction

Mētis is being designed in the open, right now. Templates, patterns, template parts and design tokens change substantially week to week as the design develops. That has a practical consequence for contributions:

**Please open an issue (or comment on an existing one) before submitting changes to templates, patterns, parts, `theme.json` or the stylesheets.**

Polish, accessibility and content refinements are genuinely valuable — but applied mid-construction they usually land on layouts that are about to change, and reconciling the overlap costs more than it saves on both sides. When the structure stabilizes we will say so in the repository, and passes of that kind will be very welcome (and easier to review).

## What helps right now

- **Bug reports** — anything broken on a fresh install: rendering errors, editor breakage, invalid markup. Open an issue with steps to reproduce.
- **Tooling and CI** — linting, validation, workflows. These do not collide with the design work.
- **Discussion** — questions and observations in issues are read and appreciated, and they inform the build.

## Before you contribute

- [Link your GitHub and WordPress.org profiles][link-profiles] so you receive props on commits that land in this repo.
- Read and follow the [WordPress Community Code of Conduct][coc].

[link-profiles]: https://make.wordpress.org/core/handbook/tutorials/linking-your-github-and-w-org-profiles/
[coc]: https://make.wordpress.org/handbook/community-code-of-conduct/

## How the theme is put together

Two files in the theme describe it, and both are worth reading before you change anything:

- **[DESIGN.md](DESIGN.md)** — how to design with Mētis: the fourteen color slugs and what each is for, the type and spacing scales, the six style variations and the Dark Mode switch, the block styles, the utility classes, which pattern fills each template and part, and what a new pattern needs.
- **[AGENTS.md](AGENTS.md)** — how to work on the theme's files: the directory map, the architectural decisions, and the conventions that are easy to get wrong.

Both ship with the theme, so they stay true for any copy of it: no links to this repository, and no commands that only this repository has. Repository tooling and docs — `.github/`, `.agents/`, `CONTRIBUTING.md`, `README.md`, `.wp-env.json`, `composer.json`, `package.json` — stay here.

## A note on structure

Templates are composed from the patterns in `patterns/` — in most cases a template or section you see in the Site Editor originates in a pattern file, which is the source of truth. If you spot a divergence between a template and its pattern,  that is worth an issue rather than a silent fix: knowing *which side drifted* matters to us.

Two sets of files are generated, and both have a check that fails on drift: `style.min.css`, from `style.css`; and the six `patterns/page-*.php` starter site page patterns, from their template patterns. Edit the source, regenerate, and include both files.

## Working with coding agents

Contributions written with help from a coding agent are welcome. Three things make them land smoothly:

- **Point the agent at [AGENTS.md](AGENTS.md) first.** Most agents read it automatically; if yours doesn't, say so in the prompt. It links on to DESIGN.md, which holds the design model the theme is built on. Without them an agent will reliably invent its own color names, hard-code hex values, and reformat block markup.
- **For pattern edits, there's a skill.** [`.agents/skills/edit-theme-pattern/`](.agents/skills/edit-theme-pattern/SKILL.md) covers what only surfaces once someone inserts a pattern: registration, block validation, portability and translation.
- **Review the diff yourself before opening the pull request,** and test it in a real WordPress install. You are the author of the change; the agent is a tool you used.

Three failure modes come up often enough to name:

- **Reformatted block markup.** The delimiters in `templates/`, `parts/` and `patterns/` are Gutenberg's serialization. An agent that pretty-prints them produces a diff of hundreds of lines that the next editor round-trip undoes. If your diff is much larger than the change you meant to make, this is why.
- **Hand-edited generated files.** See the note on structure above.
- **Stale color or size slugs.** The palette and the font-size scale follow Twenty Twenty-Five. An agent working from an older copy of the theme, or from another theme's conventions, may reach for slugs that no longer exist. `npm run verify:theme` catches the ones in `theme.json`; the rest show up as blocks that render with no color at all.

## Development environment

See [Development environment](README.md#development-environment) in the README for the `wp-env` setup, the stylesheet build, and the checks.

When you change `style.css`, run `npm run build` and commit the regenerated `style.min.css` with it. Sites load the minified copy, and a pull request fails its checks if the two files don't match. If `style.min.css` conflicts in a merge or rebase, resolve `style.css` and run `npm run build` again.

## Opening a pull request

Follow the [pull request template](.github/PULL_REQUEST_TEMPLATE.md), including the AI disclosure section. Disclosure is expected, not discouraged: what matters is that a human reviewed the change, understands it, and tested it.

- Link the issue the change fixes.
- Run `npm run check`. It runs the same checks as CI, and it passes on a clean tree, so anything it reports comes from your change.
- Check the front end **and** the Site Editor, and at least one style variation besides the default — variations redefine all fourteen colors and the whole font-size scale. If the change touches color, check Dark Mode too. Say what you checked in Testing Instructions.
- Keep the diff to the change you meant to make.
- Don't bump `Version:` or add a changelog entry unless the issue asks for it. `Version:` stays at `1.0.0` until release, so tell copies apart by the git commit, not the version.

## Contributor attribution (props)

When merging a pull request, make sure all meaningful contributors receive proper credit. The WordPress [Props Bot][props-bot] leaves a comment on the pull request with the appropriate `Co-authored-by` lines.

Review the Props Bot list to confirm the contributors should be credited, then copy those lines to the bottom of the squash merge commit message:

```text
Co-authored-by: githubusername <dotorgusername@git.wordpress.org>
```

The `Co-authored-by` lines must:

- Be preceded by a blank line.
- Appear at the very end of the commit message.
- Include everyone who meaningfully contributed to the pull request or linked issues, through code, design, documentation, testing, review, or other substantive contributions.

Do not omit the Props Bot attribution when cleaning up the squash merge commit description. These trailers allow WordPress.org to correctly recognize contributions made through GitHub. See the [WordPress Contributor Attribution
("Props") guide][props-guide] for additional details.

[props-bot]: https://github.com/WordPress/props-bot-action
[props-guide]: https://make.wordpress.org/core/handbook/best-practices/contributor-attribution-props/

## Questions

If something is unclear, open a
[GitHub issue](https://github.com/WordPress/metis/issues).
