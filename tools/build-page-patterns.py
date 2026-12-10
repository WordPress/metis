"""Build the six starter-site page patterns from their templates.

Each starter site (Business, News, Magazine, Portfolio, Writer, Personal) is a page template whose
pattern holds a "Masthead with Gradient" section (header + hero), the page's <main>, and a footer part.
Its page pattern is the same page without the header and footer: the masthead minus its header group,
then the body with <main> turned into a plain group (the page template already has a <main>).

Page patterns declare `Post Types: page, wp_template` and `Block Types: core/post-content`, so WordPress
offers them when someone creates a new page.

Run after any change to patterns/business.php, news.php, magazine.php, portfolio.php, writer.php or
personal.php:  python3 tools/build-page-patterns.py

With --check it writes nothing and fails if a page pattern doesn't match its template. `npm run check`
runs it that way, as `npm run verify:page-patterns`.
"""
import os
import re
import sys

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))

PAGES = {
    "business": "The Landmark studio introduces itself: hero, services, clients, how it works, team, a testimonial and pricing.",
    "news": "Parallel's front page: a featured story, the latest news, the archive and a newsletter sign-up.",
    "magazine": "Almanac's front page: the current issue, a filter by category, the people who make it and the archive.",
    "portfolio": "Cora Vale's portfolio: a short profile, selected work, awards, years of experience and a playlist.",
    "writer": "Iris Calder's home: a portrait, a new book and its reviews, then writings, books and talks.",
    "personal": "Ada Fenn's home: a portrait, selected builds and the latest posts.",
}

HEADER_GROUP = re.compile(
    r'<!-- wp:group \{[^\n]*\} -->\n<div class="wp-block-group[^"]*"><!-- wp:template-part \{[^\n]*"area":"header"\} /--></div>\n<!-- /wp:group -->\n\n'
)

# The masthead's block name is translatable, so it's wrapped in esc_html_x().
MASTHEAD = re.compile(r'<!-- wp:group \{"tagName":"section","metadata":\{"name":"[^"]*\bMasthead with Gradient\b')

# A page's content is too narrow for four columns of posts, so its grid fits as many as there's room for.
FOUR_COLUMNS = ',"@tablet":{"layout":{"columnCount":2}},"@mobile":{"layout":{"columnCount":1}}},"layout":{"type":"grid","columnCount":4}'
FILL_COLUMNS = '},"layout":{"type":"grid","autoFit":true,"minimumColumnWidth":"16rem"}'


def build(slug, description):
    """Return the page pattern's path and its contents."""
    src = open(os.path.join(ROOT, "patterns", f"{slug}.php"), encoding="utf-8").read()
    body = src.split("?>\n", 1)[1]
    masthead = MASTHEAD.search(body)
    assert masthead, f"{slug}: no \"Masthead with Gradient\" section"
    start = masthead.start()
    end = body.index("<!-- wp:template-part ", body.index("</main>"))
    page = body[start:end].rstrip() + "\n"

    page, n = HEADER_GROUP.subn("", page, count=1)
    assert n == 1, f"{slug}: header group not found inside the masthead"
    assert page.count('"tagName":"main"') == 1 and page.count("</main>") == 1, f"{slug}: expected one <main>"
    page = page.replace('<!-- wp:group {"tagName":"main",', "<!-- wp:group {", 1)
    page = re.sub(r'<main class="wp-block-group', '<div class="wp-block-group', page, count=1)
    page = page.replace("</main>", "</div>", 1)
    page = page.replace(FOUR_COLUMNS, FILL_COLUMNS)
    assert "wp:template-part" not in page, f"{slug}: a template part is left in the page"

    header = (
        "<?php\n/**\n"
        f" * Title: Page, {slug}\n"
        f" * Slug: metis/page-{slug}\n"
        " * Categories: metis_page\n"
        " * Post Types: page, wp_template\n"
        " * Block Types: core/post-content\n"
        " * Viewport Width: 1400\n"
        f" * Description: {description}\n"
        " *\n"
        " * @package metis\n"
        " */\n\n?>\n"
    )
    return os.path.join(ROOT, "patterns", f"page-{slug}.php"), header + page


def read(path):
    try:
        return open(path, encoding="utf-8").read()
    except FileNotFoundError:
        return None


if __name__ == "__main__":
    check = "--check" in sys.argv[1:]
    stale = []
    for slug, description in PAGES.items():
        out, contents = build(slug, description)
        name = os.path.relpath(out, ROOT)
        if check:
            if read(out) != contents:
                stale.append(name)
        else:
            open(out, "w", encoding="utf-8").write(contents)
            print(name)

    if stale:
        print("These page patterns don't match their templates:", file=sys.stderr)
        for name in stale:
            print(f"  {name}", file=sys.stderr)
        print("Run python3 tools/build-page-patterns.py and commit the result.", file=sys.stderr)
        sys.exit(1)
    if check:
        print(f"All {len(PAGES)} page patterns match their templates.")
