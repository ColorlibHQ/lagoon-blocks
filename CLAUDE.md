# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

**Lagoon 1.0.0** is a Colorlib **WordPress block theme** (Full Site Editing)
for freight forwarders, logistics and transport companies. 27 patterns, 14
templates, 3 parts, 8 colour palettes × 5 type pairings, 5 starter pages built
on activation, visitor dark mode, WooCommerce styling, and freight-quote,
shipment-question, contact and newsletter forms that need no plugin. Text
domain and slug `lagoon`.

It was rebuilt from the **Lagoon HTML template**
(`preview.colorlib.com/theme/lagoon/`, Bootstrap 4 + jQuery): the navy top bar
over the pale navigation, the red-toned port hero with its two-panel title
box, the 2×2 features beside the company story, the statistics grid and
counters over a dotted world map, the services cards on the navy band, the
tabbed quote card straddling the band's lower edge, the red testimonial box,
the blog cards with the dark third card and the red call-to-action box across
the footer's top edge. Judged with side-by-side full-page renders
(`.dev/compare.mjs`), not property by property. The template's `elements.html`
(a type and form sampler) and `login.html` (a 404 on the preview) have no
counterpart. The Elementor edition's demo is `colorlibhub.com/lagoon/` (repo
`ColorlibHQ/lagoon`, theme dir `lagoon-logistics` on the hub; it bundles its
Elementor widgets in `inc/elementor-widgets/` and needs Elementor).

**Block theme only, no companion plugin, no page builder, no jQuery.**
Distribution is **outside WordPress.org**: `Update URI` points at
`updates.colorlib.com`. It is **not** a static HTML template — the HTML-template
upgrade phases and R2 preview flow in the global instructions do not apply.

Provenance: toolchain and `inc/` ported from Industry
(`~/Fresh Projects/industry-blocks`, itself Horseclub's fixed checkers plus
Dreamrs' directory-independent updater, child-theme-safe stylesheet enqueue and
the 1.0.1 privacy patch to the update User-Agent). **Every leftover word from a
source theme is a silent bug**: `grep -riE "industry|horseclub|dreamrs|unioncorp|pato|daren"`
must find nothing outside this paragraph (the English word "industries" aside).

## The story (demo content)

One firm: Lagoon Logistics, a family-run forwarder founded 1998 with a cold
store beside the port, specialising in chilled, frozen and time-critical
freight (food, flowers, medicines) by road, sea, air and rail between
Northern Europe and the Mediterranean. Sample contact details are fictional:
`hello@yourdomain.com`, +44 1632 960 418 (Ofcom drama range).

Every photograph is Pexels (readme.txt credits each; `.dev/photo-credits.txt`
lists theme and demo photos). The template's photographs were traced (Yandex
reverse search + OpenCV template matching); every logistics one showed a
legible carrier or brand (Grimaldi, Maersk, CMA CGM, Blue Angels, Peterbilt)
or could not be verified as free, so none ships. Container photos almost
always carry carrier names — check any replacement at full size.

## Commands

```bash
python3 .dev/build_theme.py        # theme.json + styles/**; audits every palette (and dark mode), refuses a failing one
python3 .dev/build_patterns.py     # patterns/*.php (deletes and rewrites them all)
node    .dev/build-fonts.mjs       # assets/fonts: Roboto Condensed + Archivo variable, latin + latin-ext

# A throwaway WordPress on this theme's port (9494). Restart it after any
# pattern change: starter pages are copies made at activation.
npx -y @wp-playground/cli@3.1.54 server --port=9494 --php=8.3 --wp=latest \
  --mount-before-install="$PWD:/wordpress/wp-content/themes/lagoon" \
  --blueprint=.dev/blueprint.json --login

node .dev/normalize-blocks.mjs     # ALWAYS after build_patterns.py (twice: the second must rewrite 0)
node .dev/validate-blocks.mjs      # 0 invalid across patterns, templates, parts, stored pages, menus
node .dev/editor-check.mjs         # every pattern opened in the editor
bash .dev/check-rendered.sh        # contrast + buttons (8 palettes × light/dark) + overflow + alignment + dead selectors
python3 .dev/dead-selectors.py
node .dev/compare.mjs              # .dev/compare/<page>-<width>.jpg, template left, theme right
bash .dev/build-zip.sh             # /tmp/lagoon-build/lagoon.zip
```

Playwright and sharp come from `node_modules`, a symlink (gitignored) to
`~/Fresh Projects/tailwind-templates/node_modules`.

Theme Check: `bash .dev/build-zip.sh <dir>`, mount `<dir>/lagoon` in a
Playground with `.dev/blueprint-themecheck.json`, then `node .dev/theme-check.mjs`.

## Where things live

| Concern | File(s) |
| --- | --- |
| Palettes, type, spacing, element styles | `.dev/build_theme.py` → `theme.json`, `styles/**` (never edit the JSON) |
| Every section, part body, hidden partial and page | `.dev/build_patterns.py` (+ `.dev/patternlib.py`) → `patterns/*.php` |
| Header / footer / sidebar parts | `parts/*.html`, each one `wp:pattern` reference |
| Templates (14) | `templates/*.html` — hand-written, validated by validate-blocks |
| Components, block styles, header, icons | `style.css` (also the editor stylesheet) |
| Quote, shipment, contact and newsletter forms | `inc/enquiry.php` (`[lagoon_form type= layout= button=]`) + `assets/css/forms.css` |
| Starter pages + menu on activation | `inc/front-page-setup.php` |
| Dark mode | `inc/scheme.php`, `assets/css/scheme.css`, `assets/js/scheme-toggle.js` |
| Reveals, counters, testimonials slider, quote tabs, header shadow | `assets/js/interactions.js` |
| Self-hosted updates | `inc/updates.php` (matched by Update URI, not directory) |
| WooCommerce | `inc/woocommerce.php`, `assets/css/woocommerce.css` |
| Demo content (colorlibhub + Playground, not shipped) | `.dev/demo/import.php`, `.dev/demo/media/` |
| colorlib.com page material | `.dev/publish/` |

## Conventions that matter

- **Never hand-write pattern markup.** Generate it, then `normalize-blocks.mjs`
  re-serialises it through the real `wp.blocks.serialize`.
- **Colours are palette slugs that name jobs.** `brand` is the template's red,
  decorative (rules, icons, button triangles, the hero's tone). `accent` is
  the red a label sits on — buttons, the testimonial box, the CTA box — with
  `on-accent` as its text. `primary`/`primary-deep` are readable reds for
  links and kickers. `dark` is the navy (top bar, hero panel, services band,
  footer); `overlay` is text on it and on photographs, `on-dark` body copy on
  it, `brand-on-dark` the red kicker on it. Every pair is in
  `CONTRAST_CHECKS`/`DARK_CHECKS`.
- **Buttons** are the template's: a fill, a hairline 5px inside and a
  triangle in the corner (`::before`/`::after` with `--lagoon-button-mark`).
  Hover turns the inside white inside a 5px accent frame. On the navy a red
  button relies on that pale hairline for its edge.
- **The hero is duotone by CSS**: the cover image goes grey and the `brand`
  overlay multiplies over it (`.lagoon-duotone`), so it follows the palette.
- **Dark mode mixes from `brand`**, which it never redefines; build_theme.py
  reads scheme.css, refuses unknown slugs and self-mixes, and audits the result.
- **Preset classes carry `!important`**; size kickers and counters by class.
- **Icons are classes on the block** (`lagoon-icon--<name>` sets
  `--lagoon-icon`); the component draws it on `::before`. Every name needs a
  rule; dead-selectors and editor-check check.
- **Counters** are plain paragraphs (`.lagoon-counter__number`); the script
  counts up from whatever figure is typed, keeping decimals and suffixes.
- **Quote tabs**: each `.lagoon-tab` group starts with a heading; the script
  builds the tab row from them and opens the tab a URL hash points into
  (`/#shipment-question`, or a form's result anchor). Without JS both forms show.
- **No fake tracking.** The template's "Track Shipment" tab is an honest
  "Ask about a shipment" question form; quotes are requests, never bookings.
- **Bands on the same ground share one gap** (the `.lagoon-x + .lagoon-y`
  padding rules in style.css), as the template's sections do.
- **The CTA box lives in the footer part**, straddling a half-page/half-navy
  gradient.
- **Starter content is inserted with `wp_slash()` and with kses lifted** for
  the theme's own inserts (the contact map iframe).
- **`get_page_by_path()` also matches attachments** — never use it.
- **Forms are one shortcode**; redirect target in a hidden field checked with
  `wp_validate_redirect()`; honeypot; nonce; `lagoon_form_handlers` lets a
  demo or a CRM take the submission.
- **Nothing depends on the directory name**: updates match the Update URI, the
  stylesheet is enqueued by template path, and no code compares
  `get_stylesheet()` to a literal. Tested mounted as `lagoon-blocks`.

## Release checklist

1. `php -l` every PHP file, `node --check` every JS file, JSON parses.
2. Regenerate; `build_theme.py` must print no contrast failures.
3. Fresh Playground; normalize → validate → editor-check → check-rendered.sh.
4. `compare.mjs` and look at the renders.
5. Bump `Version:` (style.css), `LAGOON_VERSION` (functions.php), `Stable tag:`
   (readme.txt) and add a changelog entry.
6. `build-zip.sh`, Theme Check the built theme, regenerate the .pot.
