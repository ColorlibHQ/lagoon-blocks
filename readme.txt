=== Lagoon ===

Contributors: colorlib
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.1
License: GNU General Public License v2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
Tags: blog, portfolio, full-site-editing, block-patterns, block-styles, template-editing, wide-blocks, accessibility-ready, translation-ready, custom-colors, custom-menu, custom-logo, featured-images, threaded-comments, one-column, two-columns, right-sidebar, rtl-language-support, sticky-post, theme-options

A block theme for freight forwarders, logistics and transport companies.

== Description ==

Lagoon is a full site editing theme for freight forwarders, logistics and
transport companies: road, sea and air services on a navy band, a tabbed
freight quote request beside an ask-about-a-shipment form, counters over a
dotted world map, client testimonials, a blog and a contact page with a map.
The quote, shipment, contact and newsletter forms need no plugin.

It is built from the Lagoon HTML template: the navy top bar over the pale
navigation, the red-toned port hero with its two-panel title box, the four
features beside the company story, the statistics grid, the services cards,
the tabbed quote card, the red testimonial box, the blog cards and the red
call-to-action box across the footer are all there, as blocks you can edit.

Activate it on a new site and it builds the pages for you — Home, About,
Services, Blog and Contact — with a menu to match. On a site that already has
pages it leaves them alone.

Eight colour palettes and five type pairings, each checked for contrast before
release rather than by eye. Visitor-facing dark mode that follows the reader's
system setting until they choose for themselves. WooCommerce is styled if you
install it and loads nothing if you do not.

== Installation ==

1. In WordPress, go to Appearance → Themes → Add New Theme → Upload Theme.
2. Choose lagoon.zip and click Install Now, then Activate.
3. Appearance → Editor is where the header, footer, colours and templates live.

== Frequently Asked Questions ==

= Do I need a plugin for the quote form? =

No. The freight quote, shipment question, contact and newsletter forms are
part of the theme and send with WordPress's own wp_mail() to the site's admin
address. If your host cannot send mail, install any SMTP plugin — whatever
fixes a lost password-reset email fixes the forms too. To send submissions
somewhere else (a CRM, a transport management system, a mailing list), hook
the `lagoon_form_handlers` filter and return true. The services offered in
the quote form's first field come from the `lagoon_quote_services` filter.

A quote form is a request, not a booking: the theme stores nothing, prices
nothing and confirms nothing, and says so to the visitor.

= Does the theme track shipments? =

No. The template's "Track Shipment" tab would need live data from a carrier or
a transport management system, which a theme does not have. Lagoon's second
tab is an honest "Ask about a shipment" form instead: the visitor sends a
booking reference and a question, and a person answers by email. A plugin that
does real tracking can take over the tab's content.

= How do I change the colours? =

Appearance → Editor → Styles → Browse styles. Eight palettes are included —
Lagoon (the template's own red and navy), Harbour, Tanker, Cargo, Customs,
Plum, and the dark Night port and Deep sea — and each restyles every section,
the photograph in the hero included: it is toned in the palette's brand colour.

= Why is the button red a little deeper than the template's? =

White words on the template's red, #e72727, are 4.45:1, a hair under WCAG AA
for the small capitals on its buttons, and its grey body text, #8f8f8f, is
3.3:1 on white. So buttons and the red boxes use #d92020 (4.8:1 with white),
body copy is a darker grey, and the template's red stays for the rules, the
icons and the corner triangles.

= How do I change the map on the contact page? =

The map is a Custom HTML block holding an OpenStreetMap embed. Open
openstreetmap.org, find your site, choose Share → HTML, and paste the new
address into the block's src.

= Can I turn dark mode off? =

Yes: add add_filter( 'lagoon_enable_dark_mode', '__return_false' ); to a
child theme or a small plugin. The switch in the header disappears with it.

= Can I turn the scroll animations off? =

Yes: add add_filter( 'lagoon_enable_scroll_animations', '__return_false' );
to a child theme or a small plugin. That stops the reveals and the counting;
visitors who have asked their system for reduced motion never see either. The
testimonials slider and the quote card's tabs keep working.

= What does the update check send? =

Lagoon is distributed from colorlib.com, not the WordPress.org directory, so
it asks updates.colorlib.com for new versions, twice a day at most. It sends
the theme's version, the WordPress and PHP versions, the locale, whether the
site is a multisite, and a one-way hash of the site address — no site name, no
email address, nothing personal. add_filter( 'lagoon_check_for_updates',
'__return_false' ); stops it entirely.

== Theme Check ==

Theme Check reports REQUIRED findings that are deliberate, and each is the
price of something the theme does on purpose.

1. **add_shortcode() in inc/enquiry.php.** The forms have to keep working after
   a pattern is expanded into a page's content, where PHP never runs. A
   shortcode is the only mechanism WordPress offers for that. Moving it to a
   plugin would mean the quote form stops working the moment the plugin is
   disabled, on a page the theme built.
2. **Update URI in style.css.** This theme is distributed outside the
   WordPress.org directory and checks colorlib.com for its own updates. A theme
   inside the directory must not carry this header.
3. **Photo credits naming Pixabay.** The original photos ship under the Pexels
   License, but the sea-freight photograph was uploaded to Pexels by its
   Pixabay account, and the credit below names that account. The Pexels
   License is not GPL-compatible; replace the photographs with your own and
   the finding goes with them.

== Copyright ==

Lagoon WordPress Theme, (C) 2026 Colorlib.
Lagoon is distributed under the terms of the GNU GPL v2 or later.

Roboto Condensed and Archivo
License: SIL Open Font License 1.1
Source: https://fontsource.org/

Tabler Icons
License: MIT, https://github.com/tabler/tabler-icons/blob/main/LICENSE
Source: https://tabler.io/icons

World map (assets/images/world-map.svg)
Dots drawn by the theme from Natural Earth's 1:110m land outlines (public
domain, https://www.naturalearthdata.com/), read through the world-atlas
package (ISC).

The logo mark (assets/icons/mark.svg) is the theme's own, under the GPL.

Photographs
All from Pexels, under the Pexels License, https://www.pexels.com/license/.
Photographer, then the photograph's page.

* hero.webp — kublizz,
  https://www.pexels.com/photo/silhouettes-of-container-cranes-against-the-red-sky-at-dusk-16680653/
* service-road.webp — 500photos.com,
  https://www.pexels.com/photo/white-dump-truck-near-pine-tress-during-daytime-93398/
* service-sea.webp — Pixabay (Pexels account),
  https://www.pexels.com/photo/boat-in-body-of-water-262353/
* service-air.webp — Ramaz Bluashvili,
  https://www.pexels.com/photo/interior-view-of-an-empty-cargo-plane-32509735/
* service-warehouse.webp — Handi Boyz LLC,
  https://www.pexels.com/photo/stacks-of-cardboard-boxes-5775099/
* service-rail.webp — Soly Moses,
  https://www.pexels.com/photo/railroad-tracks-at-sunset-13545908/
* service-customs.webp — Tima Miroshnichenko,
  https://www.pexels.com/photo/person-writing-on-a-paper-on-top-of-a-steering-wheel-6169871/
* client-1.webp — Vincent Santamaria,
  https://www.pexels.com/photo/portrait-of-a-business-professional-in-suit-37148308/
* client-2.webp — Augusto Carneiro Junior,
  https://www.pexels.com/photo/professional-headshot-of-a-young-businesswoman-30468665/
* client-3.webp — Joseph Eulo,
  https://www.pexels.com/photo/portrait-of-a-smiling-man-with-a-mustache-12311567/

== Guided starter sites ==

Choose Appearance > Starter Sites to preview 6 designs. Pick a four-page site
or one scrolling page. Edit your title, logo, main action, cards, palette and
type before applying. A link to an external service is optional.

International freight, Moving company, Courier service, Warehousing, Trucking company, Supply chain management.

Edit the service headings to change the quote choices. The separate shipment form emails your team for updates. No live tracking connection is required.

Apply publishes new pages and changes the homepage, navigation, global styles
and template parts. Keep existing pages or use Undo before editing the new
content. Edit pages in Pages and template parts in Appearance > Editor.
Replace sample copy, imagery, dates and prices before launch. Setup is
optional. Updating the theme does not apply a starter.

Additional image credits
property-flat.webp property-terrace.webp — Colorlib, Unapp theme, GPL v2 or later. Fictional demonstration scenes created with OpenAI image generation.
* sector-2.webp — Korie Jenkins,
  https://www.pexels.com/photo/city-at-night-9501147/ (Pexels License, https://www.pexels.com/license/)
* sector-4.webp — Willians Huerta,
  https://www.pexels.com/photo/industrial-warehouse-with-forklift-and-shelving-36398150/ (Pexels License, https://www.pexels.com/license/)
* counters.webp — Pixabay (Pexels account),
  https://www.pexels.com/photo/low-angle-view-of-slightly-opened-door-structure-221047/ (Pexels License, https://www.pexels.com/license/)

== Changelog ==

= 1.1.1 =
* Add Appearance → Share your site. Administrators can opt in to a private Colorlib review, check status and withdraw without a plugin.

= 1.1.0 =
* Add 6 optional native block starters with personalized previews, full and one-page layouts and guarded Undo. Tested on WordPress 7.2.

= 1.0.0 =
* Initial release.
