# Lagoon: colorlib.com product page material

The page at https://colorlib.com/wp/themes/lagoon/ is rendered from
`page-spec.json` (the words, the screenshots by file name, the features,
questions, details, the card and the Yoast title and description) by
`render-page.php`, the shared renderer of the 2026 block-theme series, copied
here unchanged, so every page in the series keeps one layout.

Edit the spec, not the page.

## Screenshots

`images/` holds every image the page uses:

- eight section shots, each exactly 1140×792 (a 1440×1000 viewport at scale 1,
  scaled with LANCZOS, progressive JPEG q82), named
  `lagoon-block-theme-<what>.jpg`;
- `lagoon-block-theme-colour-palettes.jpg`, the home page's header and toned
  hero under each of the eight palettes, four across, 1140 wide;
- `lagoon-free-logistics-wordpress-theme.jpg` (1200×800), the page's
  featured and social image, named as `card` in the spec;
- `lagoon-free-logistics-wordpress-theme-card.jpg` (1200×900), the card on
  the /wp/themes/ listing, the home hero only.

`images/alt.json` has alt text for every one, written from the picture.
`listing-card.txt` has the listing's picker line, card blurb and card alt.

Every shot is a Playground capture with the demo imported. To re-shoot from
the live demo instead:

    WP_URL=https://colorlibhub.com/lagoon-blocks node .dev/publish/shoot.mjs <raw-dir>
    python3 .dev/publish/finish.py <raw-dir>

`shoot.mjs` reports any line of text cut by the frame's edges.

## Rendering the page

Run on hetzner as the PHP user, from the WordPress root:

    sudo -u web_colorlib_com env CLT_SPEC=/path/page-spec.json \
      wp --url=https://colorlib.com/wp/ eval "require '/path/render-page.php';"

It updates the existing page — slug `lagoon` under the themes listing, 5091 —
in place (status, title, thumbnail and SEO meta are kept), refuses to save
while an image is missing, and prints checks. It does not create the page:
make the draft first (or point `CLT_PAGE_ID` at it). Then purge the FastCGI
key for the page and `cf-purge-url` it.

A replaced screenshot keeps its file name: delete the old attachment first,
remove its stale `.jpg.avif` sidecars, then purge its URLs at Cloudflare.
