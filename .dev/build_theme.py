#!/usr/bin/env python3
"""
Generates theme.json and every style variation from one table of colours.

Lagoon's brand is the template's signal red, #e72727, on a deep navy,
#262533. White on that red is 4.45:1 -- a hair under AA for the 13px button
labels and the testimonial copy the template sets on it -- and the template's
grey body text, #8f8f8f, is 3.3:1 on white. The palette therefore splits the
jobs:

- `brand` is the template red, for decoration: the bars under the counters,
  the hover rules, the icons, the triangle in a button's corner.
- `accent` is the red a label sits on: buttons, the testimonial box and the
  call-to-action band. It is a shade deeper than `brand` so that `on-accent`
  (white) clears 4.5:1.
- `primary` / `primary-deep` are the readable reds for links and the small
  spaced capitals above headings.
- `dark` is the navy of the top bar, the hero's title panel, the services
  band and the footer; `overlay` is text on it (and on photographs), `on-dark`
  body copy on it, and `brand-on-dark` the red kicker the template sets on
  the navy, lifted until it reads (#e72727 on #262533 is 3.4:1).

Nothing here is eyeballed: audit() computes every pair the design produces and
refuses to write a palette that fails, including the dark-mode palette that
assets/css/scheme.css derives at runtime.

Usage:  python3 .dev/build_theme.py
"""

import collections
import json
import os
import re

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
os.chdir(ROOT)

# ---------------------------------------------------------------------------
# Palette
# ---------------------------------------------------------------------------
# The same slugs in every variation, so a pattern written against them works
# under all of them. `overlay` is separate from `base` on purpose: text on the
# navy or on a photograph must stay near-white even when the palette is dark.
PALETTE = [
    ("Base",          "base",          "#ffffff"),
    ("Surface",       "surface",       "#f9f9ff"),   # the template's sidebar and navigation ground
    ("Contrast",      "contrast",      "#262533"),   # headings, the template's navy
    ("Muted",         "muted",         "#6c6b78"),   # body copy; the template's #8f8f8f is 3.3:1
    ("Primary",       "primary",       "#c41c1c"),   # readable red: links, kickers
    ("Primary deep",  "primary-deep",  "#9e1616"),   # hover
    ("Brand",         "brand",         "#e72727"),   # the template's red, decorative
    ("Accent",        "accent",        "#d92020"),   # button fill, the red bands
    ("Accent deep",   "accent-deep",   "#9e1616"),   # a button's edge where it needs one
    ("On accent",     "on-accent",     "#ffffff"),   # text on an accent fill
    ("Dark",          "dark",          "#262533"),   # top bar, hero panel, services band, footer
    ("Divider",       "divider",       "#e4e7e9"),
    ("Overlay",       "overlay",       "#ffffff"),   # text on `dark` and on photographs
    ("On dark",       "on-dark",       "#a9a8b8"),   # body copy on `dark`
    ("Brand on dark", "brand-on-dark", "#ff7373"),   # the red kicker on `dark`
]


def light(**kw):
    base = {"base": "#ffffff", "overlay": "#ffffff", "on-accent": "#ffffff"}
    base.update(kw)
    return base


COLOR_SETS = {
    "colors-1-lagoon": ("Lagoon", light(
        surface="#f9f9ff", contrast="#262533", muted="#6c6b78",
        primary="#c41c1c", **{"primary-deep": "#9e1616"},
        brand="#e72727", accent="#d92020", **{"accent-deep": "#9e1616"},
        dark="#262533", divider="#e4e7e9", **{"on-dark": "#a9a8b8", "brand-on-dark": "#ff7373"})),
    "colors-2-harbour": ("Harbour", light(
        surface="#f5f8fc", contrast="#15233a", muted="#5b6677",
        primary="#1a5fae", **{"primary-deep": "#144a88"},
        brand="#2a86e8", accent="#1a64b8", **{"accent-deep": "#144a88"},
        dark="#15233a", divider="#dfe6ef", **{"on-dark": "#a7b4c6", "brand-on-dark": "#7ab8f5"})),
    "colors-3-tanker": ("Tanker", light(
        surface="#f4f9f8", contrast="#12302e", muted="#56676a",
        primary="#0c6e68", **{"primary-deep": "#0a5550"},
        brand="#16a89f", accent="#0e7a73", **{"accent-deep": "#0a5550"},
        dark="#12302e", divider="#dce9e7", **{"on-dark": "#a3bcb9", "brand-on-dark": "#5fd4cb"})),
    "colors-4-cargo": ("Cargo", light(
        surface="#fbf7f4", contrast="#2a211c", muted="#6a5f58",
        primary="#b23c0b", **{"primary-deep": "#8c2f09"},
        brand="#f26b1d", accent="#c2410c", **{"accent-deep": "#8c2f09"},
        dark="#2a211c", divider="#eee4dc", **{"on-dark": "#c2b5ab", "brand-on-dark": "#ff9a5c"})),
    "colors-5-customs": ("Customs", light(
        surface="#f5f9f6", contrast="#17281c", muted="#58665b",
        primary="#1f6e30", **{"primary-deep": "#175425"},
        brand="#2f9e44", accent="#237a35", **{"accent-deep": "#175425"},
        dark="#17281c", divider="#dde9e0", **{"on-dark": "#a9bdad", "brand-on-dark": "#6fd183"})),
    "colors-6-plum": ("Plum", light(
        surface="#faf6fb", contrast="#251a2b", muted="#675c6c",
        primary="#7a2a8e", **{"primary-deep": "#5f206f"},
        brand="#ab4bc8", accent="#862e9c", **{"accent-deep": "#5f206f"},
        dark="#251a2b", divider="#ece2ef", **{"on-dark": "#bcaec2", "brand-on-dark": "#d38ae8"})),
    # Dark palettes: `base` is the page, so it is dark here. A bright button
    # takes the DARK label, and its edge must be light to show on the page.
    "colors-7-night-port": ("Night port", {
        "base": "#121219", "surface": "#1b1b24", "contrast": "#f1f1f5", "muted": "#a9a9b8",
        "primary": "#ff6b6b", "primary-deep": "#ff9a9a",
        "brand": "#e72727", "accent": "#ff5c5c", "accent-deep": "#ff5c5c", "on-accent": "#121219",
        "dark": "#0a0a0f", "divider": "#2c2c38",
        "overlay": "#ffffff", "on-dark": "#b3b3c2", "brand-on-dark": "#ff7a7a"}),
    "colors-8-deep-sea": ("Deep sea", {
        "base": "#0d1b24", "surface": "#13252f", "contrast": "#eef5f8", "muted": "#a2b4be",
        "primary": "#4fc3e8", "primary-deep": "#8ad8f0",
        "brand": "#1ea5d4", "accent": "#4fc3e8", "accent-deep": "#4fc3e8", "on-accent": "#0d1b24",
        "dark": "#06121a", "divider": "#22394a",
        "overlay": "#ffffff", "on-dark": "#a8bcc8", "brand-on-dark": "#6fd0ef"}),
}
DEFAULT_COLORS = "colors-1-lagoon"

# Typography. Roboto Condensed is the template's only face. Archivo is the
# wider alternative, the kind of grotesque a freight firm's paperwork is set
# in; the system stack is the zero-download option. Two families, five pairings.
TYPE_SETS = {
    "type-1-roboto-condensed": ("Roboto Condensed throughout", "roboto-condensed", "roboto-condensed", None),
    "type-2-archivo-roboto-condensed": ("Archivo headings, Roboto Condensed text", "archivo", "roboto-condensed", None),
    "type-3-roboto-condensed-archivo": ("Roboto Condensed headings, Archivo text", "roboto-condensed", "archivo", None),
    "type-4-roboto-condensed-system": ("Roboto Condensed headings, system text", "roboto-condensed", "system", None),
    "type-5-system": ("System fonts", "system", "system", None),
}

LATIN = ("U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, "
         "U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD")
LATIN_EXT = ("U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, "
             "U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, "
             "U+2C60-2C7F, U+A720-A7FF")

# name, CSS stack, [(weight, file stem)] -- each stem ships as -latin and -latin-ext.
FAMILIES = collections.OrderedDict([
    ("roboto-condensed", ("Roboto Condensed",
                          "'Roboto Condensed', 'Arial Narrow', 'Helvetica Neue', sans-serif",
                          [("100 900", "roboto-condensed-%s-wght-normal")])),
    ("archivo", ("Archivo", "Archivo, system-ui, -apple-system, 'Segoe UI', sans-serif",
                 [("100 900", "archivo-%s-wght-normal")])),
    ("system", ("System", "system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif", [])),
])


def fluid(minimum, maximum):
    return collections.OrderedDict([("min", minimum), ("max", maximum)])


# The template's scale, restated: 12px top bar and kickers, 13px navigation
# and buttons, 16px body on a 30px line, 21px card titles, 42px section titles
# and counters, 48px on the hero panel.
FONT_SIZES = [
    ("X Small",  "x-small",  "0.75rem",   None),
    ("Small",    "small",    "0.875rem",  None),
    ("Medium",   "medium",   "1rem",      None),
    ("Large",    "large",    "1.3125rem", fluid("1.1875rem", "1.3125rem")),
    ("X Large",  "x-large",  "1.75rem",   fluid("1.5rem", "1.75rem")),
    ("Heading",  "heading",  "2.625rem",  fluid("1.875rem", "2.625rem")),
    ("Display",  "display",  "3rem",      fluid("2.1875rem", "3rem")),
]

# The template's section gap is 150px, 100px under 992px; 80 lands on it.
# 70 is the 80px under a section title, 50px on a phone.
SPACING = [
    ("20", "0.5rem"),
    ("30", "1rem"),
    ("40", "1.875rem"),
    ("50", "clamp(2rem, 3.5vw, 3.125rem)"),
    ("60", "clamp(2.5rem, 5vw, 3.75rem)"),
    ("70", "clamp(3.125rem, 6vw, 5rem)"),
    ("80", "clamp(5rem, 10vw, 9.375rem)"),
]

# Every foreground/background pair the design puts together, at the ratio it
# needs: 4.5 for text, 3 for large numerals, graphics and a button's edge.
CONTRAST_CHECKS = [
    ("contrast", "base", 4.5), ("contrast", "surface", 4.5),
    ("muted", "base", 4.5), ("muted", "surface", 4.5),
    ("primary", "base", 4.5), ("primary", "surface", 4.5),
    ("primary-deep", "base", 4.5), ("primary-deep", "surface", 4.5),
    # A label on the red: buttons, the testimonial box, the call-to-action band.
    ("on-accent", "accent", 4.5),
    # A red button is its own edge on the page (WCAG 1.4.11, 3:1).
    ("accent", "base", 3.0), ("accent", "surface", 3.0),
    # The navy grounds.
    ("overlay", "dark", 4.5), ("on-dark", "dark", 4.5), ("brand-on-dark", "dark", 4.5),
    # A red button on the navy (the footer's newsletter) is not checked here:
    # a deep accent is under 3:1 against `dark` in most palettes, so on the
    # navy every button carries the template's white inner hairline, which
    # is its edge (style.css; .dev/button-boundary.mjs measures it).
    # The dark button style: `contrast` fill, `base` label.
    ("base", "contrast", 4.5),
]

# Checked against the dark-mode palette scheme.css derives (see _dark_scheme).
DARK_CHECKS = [
    ("contrast", "base", 4.5), ("contrast", "surface", 4.5),
    ("muted", "base", 4.5), ("muted", "surface", 4.5),
    ("primary", "base", 4.5), ("primary", "surface", 4.5),
    ("primary-deep", "base", 4.5),
    ("on-accent", "accent", 4.5),
    ("accent", "base", 3.0), ("accent", "surface", 3.0),
    ("overlay", "dark", 4.5), ("on-dark", "dark", 4.5), ("brand-on-dark", "dark", 4.5),
    ("base", "contrast", 4.5),
]


# ---------------------------------------------------------------------------
# Contrast
# ---------------------------------------------------------------------------
def _channel(value):
    value = value / 255
    return value / 12.92 if value <= 0.04045 else ((value + 0.055) / 1.055) ** 2.4


def luminance(hex_colour):
    r, g, b = (int(hex_colour[i:i + 2], 16) for i in (1, 3, 5))
    return 0.2126 * _channel(r) + 0.7152 * _channel(g) + 0.0722 * _channel(b)


def contrast_ratio(a, b):
    la, lb = luminance(a), luminance(b)
    lighter, darker = max(la, lb), min(la, lb)
    return (lighter + 0.05) / (darker + 0.05)


# ---------------------------------------------------------------------------
# theme.json
# ---------------------------------------------------------------------------
def od(*pairs):
    return collections.OrderedDict(pairs)


def var(slug):
    return "var(--wp--preset--color--%s)" % slug


def fs(slug):
    return "var(--wp--preset--font-size--%s)" % slug


def ff(slug):
    return "var(--wp--preset--font-family--%s)" % slug


def sp(slug):
    valid = {s for s, _ in SPACING}
    if slug not in valid:
        raise SystemExit("spacing %r is not on the scale %s" % (slug, sorted(valid)))
    return "var(--wp--preset--spacing--%s)" % slug


def palette(colors):
    missing = [slug for _, slug, _ in PALETTE if slug not in colors]
    if missing:
        raise SystemExit("palette is missing %s" % ", ".join(missing))
    return [od(("name", name), ("slug", slug), ("color", colors[slug])) for name, slug, _ in PALETTE]


def font_families():
    out = []
    for key, (name, stack, faces) in FAMILIES.items():
        entry = od(("name", name), ("slug", key), ("fontFamily", stack))
        if faces:
            entry["fontFace"] = []
            for weight, stem in faces:
                for subset, rng in (("latin", LATIN), ("latin-ext", LATIN_EXT)):
                    entry["fontFace"].append(od(
                        ("fontFamily", name), ("fontStyle", "normal"), ("fontWeight", weight),
                        ("fontDisplay", "swap"),
                        ("src", ["file:./assets/fonts/%s.woff2" % (stem % subset)]),
                        ("unicodeRange", rng),
                    ))
        out.append(entry)
    return out


def font_files():
    files = []
    for _, (_, _, faces) in FAMILIES.items():
        for _, stem in faces:
            files += ["%s.woff2" % (stem % s) for s in ("latin", "latin-ext")]
    return files


GRADIENTS = []


def build_settings():
    return od(
        ("appearanceTools", True),
        ("useRootPaddingAwareAlignments", True),
        # The template is a Bootstrap 4 layout: a 1140px container with 15px
        # gutters, so 1110px of content. Wide is the blog's article + sidebar.
        ("layout", od(("contentSize", "1110px"), ("wideSize", "1290px"))),
        ("color", od(("custom", True), ("defaultPalette", False), ("defaultGradients", False),
                     ("defaultDuotone", False),
                     ("palette", palette(COLOR_SETS[DEFAULT_COLORS][1])),
                     ("gradients", [od(("name", n), ("slug", s), ("gradient", g)) for n, s, g in GRADIENTS]))),
        ("typography", od(
            ("fluid", True), ("customFontSize", True), ("defaultFontSizes", False),
            ("fontFamilies", font_families()),
            # A size with no fluid range is fixed: left to WordPress's default
            # fluid rule, 16px body copy shrinks on a phone.
            ("fontSizes", [od(("name", name), ("slug", slug), ("size", size), ("fluid", f if f else False))
                           for name, slug, size, f in FONT_SIZES]),
        )),
        ("spacing", od(("units", ["px", "em", "rem", "vh", "vw", "%"]),
                       ("padding", True), ("margin", True), ("blockGap", True),
                       ("defaultSpacingSizes", False),
                       ("spacingSizes", [od(("name", name), ("slug", name), ("size", size))
                                         for name, size in SPACING]))),
        ("border", od(("color", True), ("radius", True), ("style", True), ("width", True))),
        ("shadow", od(("defaultPresets", False), ("presets", [
            # The template's red glow under the quote card, the testimonial and
            # the call-to-action band, mixed from the palette so it follows it.
            od(("name", "Glow"), ("slug", "glow"),
               ("shadow", "0 40px 91px -37px color-mix(in srgb, var(--wp--preset--color--accent) 50%, transparent)")),
            od(("name", "Card"), ("slug", "card"),
               ("shadow", "0 10px 30px -10px color-mix(in srgb, var(--wp--preset--color--accent) 20%, transparent)")),
            od(("name", "Header"), ("slug", "header"), ("shadow", "0 3px 16px 0 rgba(0, 0, 0, 0.1)")),
        ]))),
    )


def build_styles():
    return od(
        ("color", od(("background", var("base")), ("text", var("muted")))),
        ("typography", od(("fontFamily", ff("roboto-condensed")), ("fontSize", fs("medium")),
                          ("fontWeight", "400"), ("lineHeight", "1.875"))),
        ("spacing", od(("blockGap", sp("40")),
                       ("padding", od(("top", "0px"), ("bottom", "0px"),
                                      ("left", sp("40")), ("right", sp("40")))))),
        ("elements", od(
            ("heading", od(("typography", od(("fontFamily", ff("roboto-condensed")), ("fontWeight", "700"),
                                             ("lineHeight", "1.3"))),
                           ("color", od(("text", var("contrast")))))),
            ("h1", od(("typography", od(("fontSize", fs("display")))))),
            ("h2", od(("typography", od(("fontSize", fs("heading")))))),
            ("h3", od(("typography", od(("fontSize", fs("x-large")))))),
            ("h4", od(("typography", od(("fontSize", fs("large")))))),
            ("h5", od(("typography", od(("fontSize", "1.125rem"))))),
            ("h6", od(("typography", od(("fontSize", fs("medium")))))),
            ("link", od(("color", od(("text", var("primary")))),
                        (":hover", od(("color", od(("text", var("primary-deep")))))))),
            ("button", od(
                # The template's square red button, 60px tall, bold spaced
                # capitals. Its inner hairline and the triangle in its corner
                # are drawn in style.css; the label is `on-accent`, measured
                # against the fill in every palette and in dark mode.
                ("color", od(("background", var("accent")), ("text", var("on-accent")))),
                ("typography", od(("fontFamily", "inherit"), ("fontWeight", "700"),
                                  ("fontSize", "0.8125rem"), ("lineHeight", "1.5"),
                                  ("letterSpacing", "0.03em"), ("textTransform", "uppercase"))),
                ("border", od(("radius", "0px"), ("width", "0px"), ("style", "solid"))),
                ("spacing", od(("padding", od(("top", "1.3rem"), ("bottom", "1.3rem"),
                                              ("left", "2.5rem"), ("right", "2.5rem"))))),
            )),
            ("caption", od(("typography", od(("fontSize", fs("small")))))),
        )),
        ("blocks", od(
            ("core/separator", od(("color", od(("text", var("divider")))))),
            ("core/site-title", od(("typography", od(("fontWeight", "700"), ("fontSize", "1.25rem"),
                                                     ("lineHeight", "1.1"))),
                                   ("elements", od(("link", od(("color", od(("text", var("contrast")))),
                                                               ("typography", od(("textDecoration", "none"))))))))),
            ("core/navigation", od(("typography", od(("fontSize", "0.8125rem"), ("fontWeight", "700"),
                                                     ("textTransform", "uppercase"))))),
            ("core/post-title", od(("elements", od(("link", od(("color", od(("text", var("contrast")))),
                                                               ("typography", od(("textDecoration", "none"))))))))),
            ("core/quote", od(("border", od(("left", od(("color", var("brand")), ("style", "solid"),
                                                        ("width", "2px"))))),
                              ("color", od(("background", var("surface")))),
                              ("spacing", od(("padding", od(("top", sp("40")), ("bottom", sp("40")),
                                                            ("left", sp("40")), ("right", sp("40")))))),
                              ("typography", od(("fontStyle", "italic")))),
             ),
            ("core/pullquote", od(("border", od(("top", od(("color", var("brand")), ("style", "solid"), ("width", "2px"))),
                                                ("bottom", od(("color", var("brand")), ("style", "solid"), ("width", "2px"))))))),
        )),
    )


def build_theme():
    return od(
        ("$schema", "https://schemas.wp.org/trunk/theme.json"),
        ("version", 3),
        ("settings", build_settings()),
        ("styles", build_styles()),
        ("customTemplates", [
            od(("name", "page-no-title"), ("title", "Page without banner"), ("postTypes", ["page"])),
            od(("name", "page-with-sidebar"), ("title", "Page with sidebar"), ("postTypes", ["page"])),
            od(("name", "single-no-sidebar"), ("title", "Post without sidebar"), ("postTypes", ["post"])),
        ]),
        ("templateParts", [
            od(("name", "header"), ("title", "Header"), ("area", "header")),
            od(("name", "footer"), ("title", "Footer"), ("area", "footer")),
            od(("name", "sidebar"), ("title", "Sidebar"), ("area", "uncategorized")),
        ]),
    )


def build_color_variation(slug, name, colors):
    return od(
        ("$schema", "https://schemas.wp.org/trunk/theme.json"),
        ("version", 3), ("title", name),
        ("settings", od(("color", od(("palette", palette(colors)))))),
    )


def build_type_variation(slug, name, heading, body, weight):
    typography = od(("fontFamily", ff(body)))
    if weight:
        typography["fontWeight"] = weight
    return od(
        ("$schema", "https://schemas.wp.org/trunk/theme.json"),
        ("version", 3), ("title", name),
        ("styles", od(
            ("typography", typography),
            ("elements", od(
                ("heading", od(("typography", od(("fontFamily", ff(heading)))))),
                ("button", od(("typography", od(("fontFamily", ff(body)))))),
            )),
            ("blocks", od(("core/site-title", od(("typography", od(("fontFamily", ff(heading)))))))),
        )),
    )


def write(path, data):
    os.makedirs(os.path.dirname(path) or ".", exist_ok=True)
    with open(path, "w", encoding="utf-8") as handle:
        json.dump(data, handle, indent="\t", ensure_ascii=False)
        handle.write("\n")
    return path


def _mix_with_white(hex_colour, percent):
    """CSS `color-mix(in srgb, <colour> <percent>%, white)`, per channel."""
    channels = [int(hex_colour[i:i + 2], 16) for i in (1, 3, 5)]
    share = percent / 100
    return "#" + "".join("%02x" % round(c * share + 255 * (1 - share)) for c in channels)


def _dark_scheme(colors):
    """The palette as assets/css/scheme.css turns it, read from the file itself.

    Read rather than restated: the numbers live in the CSS, and a second copy
    here would drift from it. Every `--wp--preset--color--X` the dark class
    sets is either a fixed hex or `color-mix(in srgb, var(--…--Y) N%, white)`;
    anything else is refused, and so is any slug the palette does not define
    (a colour-mix on an undefined variable makes the declaration invalid, the
    variable stops resolving and every button renders as bare text while
    every text check still passes). A slug may not mix from itself: that is a
    cycle, and CSS drops it the same way.
    """
    css = open("assets/css/scheme.css", encoding="utf-8").read()
    defined = {slug for _, slug, _ in PALETTE}
    referenced = set(re.findall(r"var\(--wp--preset--color--([a-z0-9-]+)\)", css))
    unknown = sorted(referenced - defined)
    if unknown:
        raise SystemExit("scheme.css reads colour slugs the palette does not define: %s" % ", ".join(unknown))
    out = dict(colors)
    for block in re.findall(r"\.lagoon-dark\s*\{([^}]*)\}", css):
        for slug, value in re.findall(r"--wp--preset--color--([a-z0-9-]+):\s*([^;]+);", block):
            value = value.strip()
            m = re.match(r"color-mix\(in srgb,\s*var\(--wp--preset--color--([a-z0-9-]+)\)\s*(\d+)%,\s*white\)$", value)
            if m:
                if m.group(1) == slug:
                    raise SystemExit("scheme.css: `%s` mixes from itself" % slug)
                out[slug] = _mix_with_white(colors[m.group(1)], int(m.group(2)))
            elif re.match(r"#[0-9a-fA-F]{6}$", value):
                out[slug] = value.lower()
            else:
                raise SystemExit("scheme.css: cannot read the dark-mode `%s`: %s" % (slug, value))
    return out


def audit():
    problems = []
    print("  palette        label/fill  fill/base  primary/base  muted/base   dark: label  edge  primary")
    for slug, (name, colors) in sorted(COLOR_SETS.items()):
        for fg, bg, need in CONTRAST_CHECKS:
            ratio = contrast_ratio(colors[fg], colors[bg])
            if ratio < need:
                problems.append("%s: %s on %s is %.2f, needs %.1f" % (name, fg, bg, ratio, need))
        dark = _dark_scheme(colors)
        for fg, bg, need in DARK_CHECKS:
            ratio = contrast_ratio(dark[fg], dark[bg])
            if ratio < need:
                problems.append("%s (dark mode): %s on %s is %.2f, needs %.1f" % (name, fg, bg, ratio, need))
        print("  %-13s %10.2f  %9.2f  %12.2f  %10.2f  %11.2f  %4.2f  %7.2f" % (
            name, contrast_ratio(colors["on-accent"], colors["accent"]),
            contrast_ratio(colors["accent"], colors["base"]),
            contrast_ratio(colors["primary"], colors["base"]),
            contrast_ratio(colors["muted"], colors["base"]),
            contrast_ratio(dark["on-accent"], dark["accent"]),
            contrast_ratio(dark["accent"], dark["base"]),
            contrast_ratio(dark["primary"], dark["base"])))
    print("\n  for the record: white on the template's #e72727 is %.2f:1, #e72727 on its navy %.2f:1, "
          "its #8f8f8f body text %.2f:1 on white."
          % (contrast_ratio("#ffffff", "#e72727"), contrast_ratio("#e72727", "#262533"),
             contrast_ratio("#8f8f8f", "#ffffff")))
    if problems:
        raise SystemExit("\nContrast failures:\n  " + "\n  ".join(problems))


def check_fonts():
    missing = [f for f in font_files() if not os.path.exists(os.path.join("assets/fonts", f))]
    if missing:
        print("\n  warning: fonts not downloaded yet (node .dev/build-fonts.mjs): %s" % ", ".join(missing))


def main():
    audit()
    written = [write("theme.json", build_theme())]
    for slug, (name, colors) in sorted(COLOR_SETS.items()):
        written.append(write("styles/colors/%s.json" % slug, build_color_variation(slug, name, colors)))
    for slug, (name, heading, body, weight) in sorted(TYPE_SETS.items()):
        written.append(write("styles/typography/%s.json" % slug,
                             build_type_variation(slug, name, heading, body, weight)))
    check_fonts()
    print("\n  %d files written" % len(written))
    for path in written:
        print("    " + path)


if __name__ == "__main__":
    main()
