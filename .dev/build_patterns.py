#!/usr/bin/env python3
"""Generate Lagoon's patterns.

Run from the theme root:

    python3 .dev/build_patterns.py
    node .dev/normalize-blocks.mjs      # then let the editor re-serialise them
    node .dev/validate-blocks.mjs       # and refuse anything it calls invalid

Every pattern file is committed as generated. Edit this file, never
patterns/*.php.

The sections follow the Lagoon HTML template section by section: the navy top
bar over the pale navigation row, the red-toned port hero with its two-panel
title box, the four features beside the company story, the statistics over a
dotted world map, the services on the navy band, the tabbed quote card that
straddles the band's edge, the red testimonial box, the blog cards with the
dark third card, and the red call-to-action box that straddles the footer.
The copy is one freight forwarder's, start to finish: Lagoon Logistics, a
family firm that moves chilled, frozen and time-critical freight.
"""

import json
import os
import sys

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))

from patternlib import (  # noqa: E402
    button, buttons, column, columns, cover, group, heading, image,
    paragraph, shortcode, sp, spacer,
)

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
PATTERNS = os.path.join(ROOT, "patterns")
WRITTEN = []

SECTIONS = ["lagoon-sections"]
PAGES = ["lagoon-pages"]

# A number in Ofcom's drama range and a placeholder domain: sample contact
# details must never belong to anyone.
PHONE = "+44 1632 960 418"
PHONE_HREF = "tel:+441632960418"
EMAIL = "hello@yourdomain.com"


def write(slug, title, content, categories=None, keywords=None,
          description=None, inserter=True, block_types=None):
    header = ["Title: " + title, "Slug: lagoon/" + slug]
    if categories:
        header.append("Categories: " + ", ".join(categories))
    if keywords:
        header.append("Keywords: " + ", ".join(keywords))
    if block_types:
        header.append("Block Types: " + ", ".join(block_types))
    if description:
        header.append("Description: " + description)
    if not inserter:
        header.append("Inserter: no")

    body = (
        "<?php\n/**\n * " + "\n * ".join(header) + "\n *\n * @package Lagoon\n */\n\n"
        "defined( 'ABSPATH' ) || exit;\n?>\n" + content.strip() + "\n"
    )
    with open(os.path.join(PATTERNS, slug + ".php"), "w") as fh:
        fh.write(body)
    WRITTEN.append(slug)


def home(path="/"):
    """A link to one of the starter pages, resolved when the pattern loads.

    A literal `/contact/` breaks on a site installed in a subdirectory; `#`
    goes nowhere. The pattern is PHP, so it can ask WordPress, and the link is
    correct in the page activation builds from it.
    """
    return "<?php echo esc_url( home_url( '%s' ) ); ?>" % path


def icon(name):
    """The class that draws a Tabler icon on the block that carries it.

    style.css draws the icon from the class with a mask filled in the text
    colour, so it follows the palette and dark mode, shows in the editor (an
    empty inline element would not), and changing it is an edit to Advanced →
    Additional CSS class(es). Every name needs a `.lagoon-icon--<name>` rule;
    .dev/dead-selectors.py checks it."""
    return "lagoon-icon--%s" % name


def flex_row(inner, justify=None, gap=None, wrap="wrap", vertical="center", extra_class=None):
    """A horizontal group, written directly; normalize-blocks.mjs canonicalises it."""
    layout = {"type": "flex", "flexWrap": wrap}
    if justify:
        layout["justifyContent"] = justify
    if vertical:
        layout["verticalAlignment"] = vertical
    data = {}
    if extra_class:
        data["className"] = extra_class
    if gap is not None:
        data["style"] = {"spacing": {"blockGap": sp(gap) if gap != "0" else "0"}}
    data["layout"] = layout
    cls = "wp-block-group" + (" " + extra_class if extra_class else "")
    return '<!-- wp:group %s -->\n<div class="%s">\n%s\n</div>\n<!-- /wp:group -->' % (
        json.dumps(data, separators=(",", ":")), cls, inner
    )


def kicker(text, align=None, color=None):
    """The template's small spaced capitals above a heading (its <h5>)."""
    return paragraph(text, align=align, color=color, style="lagoon-kicker")


def section_head(kick, title, align="center", on_dark=False):
    """A kicker and a section title, 80px above the content."""
    parts = [
        kicker(kick, align=align, color="brand-on-dark" if on_dark else None),
        heading(title, level=2, align=align, color="overlay" if on_dark else None),
    ]
    return group("\n".join(parts), layout="constrained" if align == "center" else "default",
                 gap="20", extra_class="lagoon-section-head")


def more(text, url):
    """The template's bold capital link under a card; a red bar slides in on hover."""
    return paragraph('<a href="%s">%s</a>' % (url, text), extra_class="lagoon-more")


def social_links(style="lagoon-plain", justify="left", services=("facebook", "x", "linkedin", "instagram")):
    data = {"size": "has-small-icon-size", "className": "is-style-" + style,
            "layout": {"type": "flex", "justifyContent": justify, "flexWrap": "wrap"}}
    return (
        '<!-- wp:social-links %s -->\n'
        '<ul class="wp-block-social-links has-small-icon-size is-style-%s">%s</ul>\n'
        '<!-- /wp:social-links -->' % (
            json.dumps(data, separators=(",", ":")), style,
            "".join('<!-- wp:social-link {"url":"#","service":"%s"} /-->' % s for s in services))
    )


def section(inner, background=None, padding="80", anchor=None, extra_class=None, text=None):
    return group(inner, align="full", background=background, padding_y=padding, text=text,
                 layout="constrained", anchor=anchor, extra_class=extra_class)


# ---------------------------------------------------------------------------
# Parts
# ---------------------------------------------------------------------------
def build_header():
    # The switch needs text inside it: an empty core/button renders nothing at
    # all. The label is for screen readers; inc/scheme.php adds the pressed state.
    toggle = buttons([button('<span class="screen-reader-text">Switch between light and dark mode</span>', "#",
                             extra_class="lagoon-scheme-toggle")])

    contacts = paragraph('<a class="%s" href="%s">%s</a><a class="%s" href="mailto:%s">%s</a>' % (
        icon("phone"), PHONE_HREF, PHONE, icon("mail"), EMAIL, EMAIL),
        color="overlay", extra_class="lagoon-topbar__contacts")
    topbar = group(flex_row(social_links(style="lagoon-plain") + "\n" + contacts,
                            justify="space-between", gap="30", wrap="nowrap", extra_class="lagoon-topbar__row"),
                   align="full", background="dark", text="overlay", layout="constrained",
                   extra_class="lagoon-topbar")

    brand = flex_row('<!-- wp:site-logo {"width":131} /-->\n<!-- wp:site-title {"level":0} /-->',
                     gap="30", wrap="nowrap", extra_class="lagoon-header__brand")
    nav = flex_row("\n".join([
        '<!-- wp:navigation {"overlayMenu":"mobile","layout":{"type":"flex","justifyContent":"right","flexWrap":"wrap"}} /-->',
        toggle,
    ]), justify="right", gap="30", wrap="nowrap", extra_class="lagoon-header__nav")
    main = flex_row(brand + "\n" + nav, justify="space-between", gap="40", wrap="nowrap",
                    extra_class="lagoon-header__main")

    write("header", "Header",
          group("\n".join([topbar, group(main, align="full", background="surface", layout="constrained",
                                         extra_class="lagoon-header__bar")]),
                align="full", layout="constrained", extra_class="lagoon-header"),
          keywords=["header", "navigation"],
          description="The template's two rows: a navy bar with social links, phone and email, over "
                      "the logo and the navigation on a pale ground.",
          block_types=["core/template-part/header"])


def cta_box():
    """The red box that sits across the top edge of the footer."""
    text = group("\n".join([
        paragraph("Get a quick response from our planners", color="on-accent", extra_class="lagoon-cta__kicker"),
        heading("Need a price by tomorrow?", level=2, color="on-accent", extra_class="lagoon-cta__title"),
    ]), layout="default", gap="20")
    box = flex_row(text + "\n" + buttons([button("Request a quote", home("/#quote"), style="lagoon-light")]),
                   justify="space-between", gap="40", extra_class="lagoon-cta__box")
    return group(group(box, layout="default", background="accent", text="on-accent", extra_class="lagoon-cta"),
                 align="full", layout="constrained", extra_class="lagoon-cta-wrap")


def build_footer():
    title = lambda text: heading(text, level=2, color="overlay", extra_class="lagoon-footer__title")
    col_about = column("\n".join([
        title("About us"),
        paragraph("Lagoon Logistics has moved chilled, frozen and time-critical freight by road, sea and air "
                  "from its cold store on the harbour since 1998.", color="on-dark"),
        paragraph('&copy; Lagoon Logistics. All rights reserved. Theme by <a href="https://colorlib.com/" rel="nofollow">Colorlib</a>.',
                  color="on-dark", size="small", extra_class="lagoon-footer__legal"),
    ]), width="41.66%")
    col_news = column("\n".join([
        title("Newsletter"),
        paragraph("Transit times, holiday cut-offs and port news, once a month.", color="on-dark"),
        shortcode('[lagoon_form type="newsletter"]'),
    ]), width="41.66%")
    col_social = column("\n".join([
        title("Follow us"),
        paragraph("Photos from the quay and the road.", color="on-dark"),
        social_links(style="lagoon-plain"),
    ]), width="16.66%")
    body = columns([col_about, col_news, col_social], gap="60", extra_class="lagoon-footer__columns")
    write("footer", "Footer",
          group(cta_box() + "\n" + group(body, align="full", background="dark", text="on-dark",
                                          layout="constrained", extra_class="lagoon-footer__body"),
                align="full", layout="constrained", extra_class="lagoon-footer"),
          keywords=["footer", "newsletter", "call to action"],
          description="The red call-to-action box across the footer's top edge, then three columns on the navy: "
                      "about and copyright, a newsletter sign-up, and social links.",
          block_types=["core/template-part/footer"])


def box(title, inner):
    """One of the sidebar's pale boxes."""
    parts = []
    if title:
        parts.append(heading(title, level=2, size="large", extra_class="lagoon-box__title"))
    parts.append(inner)
    return group("\n".join(parts), layout="constrained", gap="40", style="lagoon-box")


def build_sidebar():
    inner = "\n".join([
        box(None, '<!-- wp:search {"label":"Search","showLabel":false,"placeholder":"Search keyword","buttonText":"Search","buttonPosition":"button-outside"} /-->'),
        box("Category", '<!-- wp:categories {"showPostCounts":true,"className":"lagoon-counts"} /-->'),
        box("Recent posts", '<!-- wp:latest-posts {"postsToShow":4,"displayPostDate":true,"displayFeaturedImage":true,"featuredImageSizeSlug":"thumbnail","featuredImageAlign":"left","featuredImageSizeWidth":80,"featuredImageSizeHeight":80,"className":"lagoon-recent"} /-->'),
        box("Tag cloud", '<!-- wp:tag-cloud {"smallestFontSize":"0.8125rem","largestFontSize":"0.8125rem","className":"lagoon-tags"} /-->'),
        box("Newsletter", shortcode('[lagoon_form type="newsletter" layout="stacked" button="Subscribe"]')),
    ])
    write("sidebar", "Sidebar", group(inner, layout="constrained", gap="50", extra_class="lagoon-sidebar"),
          keywords=["sidebar"], inserter=False,
          description="Search, categories, recent posts, tags and the newsletter, each in a pale box.")


# ---------------------------------------------------------------------------
# Sections
# ---------------------------------------------------------------------------
def title_box(title_block, right, extra_class):
    """The template's two-panel box: a navy panel with the title set right,
    beside a white panel with a line of copy and a dark button in its corner."""
    return columns([
        column(title_block, background="dark", extra_class="lagoon-panel lagoon-panel--title"),
        column(right, background="base", extra_class="lagoon-panel lagoon-panel--text"),
    ], extra_class="lagoon-titlebox " + extra_class)


def build_hero():
    box_ = title_box(
        heading("Cold freight, on time", level=1, align="right", color="overlay", extra_class="lagoon-hero__title"),
        "\n".join([
            paragraph("Chilled and frozen food, flowers and medicines, moved by road, sea and air between Northern "
                      "Europe and the Mediterranean at the temperature they left at."),
            buttons([button("Request a quote", home("/#quote"), style="lagoon-dark")],
                    align="right"),
        ]),
        "lagoon-hero__box")
    write("hero", "Hero",
          cover(group(box_, layout="default", extra_class="lagoon-titlebox__row"), "hero", overlay="brand", dim=100, min_height=694,
                extra_class="lagoon-hero lagoon-duotone", focal=(0.7, 0.5)),
          categories=SECTIONS, keywords=["hero", "banner"],
          description="Port cranes at dusk, toned in the brand colour, behind the template's two-panel title box.")


FEATURES = [
    ("message-question", "Ask about a shipment",
     "Already booked with us? Send your reference and our operations desk will tell you where the load is "
     "and when it arrives.", "Ask our desk", "/#shipment-question"),
    ("phone", "Have a question?",
     "Not sure whether a load needs chilled or frozen, road or air? A planner who moves it every day "
     "will answer.", "Contact us", "/contact/"),
    ("file-invoice", "Get a quote",
     "Tell us what, from where, to where and when. A written price comes back within one working day, "
     "transit time included.", "Start a quote", "/#quote"),
    ("file-certificate", "Customs and paperwork",
     "Export declarations and health certificates prepared in-house, so a load is never held at a border "
     "for a missing stamp.", "See our services", "/services/"),
]


def feature(name, title, text, link, path):
    return column(group("\n".join([
        paragraph("", extra_class="lagoon-feature__icon " + icon(name), placeholder=" "),
        heading(title, level=3, size="large", extra_class="lagoon-feature__title"),
        paragraph(text),
        more(link, home(path)),
    ]), layout="constrained", gap="30", extra_class="lagoon-feature"))


def build_features():
    grid = "\n".join(columns([feature(*f) for f in FEATURES[i:i + 2]], gap="40") for i in (0, 2))
    story = "\n".join([
        kicker("About our company"),
        heading("Freight that <br>cannot wait, <br>kept cold.", level=2, extra_class="lagoon-about__title"),
        paragraph("A family-run forwarder since 1998, for loads that must stay between two and eight degrees, "
                  "or below minus eighteen.", extra_class="lagoon-lede"),
        paragraph("Lagoon Logistics began with two refrigerated trucks on the quay beside the harbour lagoon. "
                  "Today we are 140 planners, drivers and warehouse staff, with our own multi-temperature fleet, "
                  "a 12,000-pallet cold store beside the port and partners at the ferry, container and air-cargo "
                  "terminals from Rotterdam to Valencia. Every consignment has one named planner from booking "
                  "to delivery."),
        buttons([button("Learn more about us", home("/about/"))]),
    ])
    write("features", "Features beside the company story",
          section(columns([
              column(group(grid, layout="default", gap="40"), width="58.33%"),
              column(group(story, layout="default", gap="30", extra_class="lagoon-about"), width="41.67%",
                     vertical="center"),
          ], gap="60", vertical="center"), anchor="about-us", extra_class="lagoon-features"),
          categories=SECTIONS, keywords=["features", "about", "services", "icons"],
          description="Four features with line icons in a two-by-two grid, beside the kicker, headline, "
                      "story and button of the about block.")


SECTORS = [
    ("snowflake", "Chilled and frozen food"),
    ("plant-2", "Flowers and plants"),
    ("pill", "Pharmaceuticals"),
    ("shopping-cart", "Retail and e-commerce"),
    ("tool", "Machinery and spares"),
    ("building-store", "Hotels and catering"),
]

COUNTERS = [
    ("package", "18,400+", "Shipments delivered"),
    ("users", "620", "Regular clients"),
    ("world", "46", "Countries reached"),
    ("weight", "95,000", "Tonnes moved"),
]


def build_stats():
    tiles = group("\n".join(
        paragraph(label, align="center", extra_class="lagoon-sector " + icon(name)) for name, label in SECTORS),
        layout="default", extra_class="lagoon-sectors")
    left = "\n".join([
        section_head("Lagoon in numbers", "The freight we moved <br>for our clients last year", align="left"),
        paragraph("Who we carry for", extra_class="lagoon-sectors__label screen-reader-text"),
        tiles,
    ])

    def counter(name, number, label):
        return column(group("\n".join([
            paragraph("", extra_class="lagoon-counter__icon " + icon(name), placeholder=" "),
            paragraph(number, extra_class="lagoon-counter__number"),
            paragraph(label, extra_class="lagoon-counter__label"),
        ]), layout="default", gap="20", extra_class="lagoon-counter"))

    right = "\n".join(columns([counter(*c) for c in COUNTERS[i:i + 2]], gap="40", stack_on_mobile=False)
                      for i in (0, 2))
    write("stats", "Statistics over a world map",
          section(columns([
              column(left, width="58.33%"),
              column(group(right, layout="default", gap="40"), width="33.33%", extra_class="lagoon-counters"),
          ], gap="60", extra_class="lagoon-stats__row"), extra_class="lagoon-stats", anchor="numbers"),
          categories=SECTIONS, keywords=["counters", "numbers", "statistics", "sectors"],
          description="The sectors we carry for in a ruled grid and four counters with icons, over a dotted "
                      "world map; the counters count up when scrolled into view.")


SERVICES = [
    ("service-road", "A white articulated truck on a mountain road below snow-capped peaks",
     "Road <br>freight",
     "Full and part loads in our own multi-temperature trailers, with two drivers on the long runs."),
    ("service-sea", "The bow of a loaded container ship moving through calm water at sunset",
     "Sea <br>freight",
     "Reefer containers booked, packed and watched through the port, full or shared, weekly to the Mediterranean."),
    ("service-air", "The empty main deck of a cargo aircraft, its roller floor lit from the open nose",
     "Air <br>freight",
     "Medicines and cut flowers on the first flight out, with our own cool-chain handover at the terminal."),
    ("service-warehouse", "A long, bright warehouse aisle between blue and yellow pallet racking",
     "Cold-store <br>warehousing",
     "12,000 chilled and frozen pallet spaces beside the port, with pick, pack and next-day cross-dock."),
    ("service-rail", "Rail tracks fanning out across a freight yard under an orange sunset",
     "Rail and <br>intermodal",
     "Unaccompanied trailers by rail across the Alps: fewer emissions on the long leg, our trucks at each end."),
    ("service-customs", "A hand filling in a consignment form on a clipboard, a parcel above it",
     "Customs and <br>paperwork",
     "Export declarations, health and plant certificates and transit papers, prepared by our own brokers."),
]


def service_card(slug, alt, title, text, link, path):
    return column(group("\n".join([
        image(slug, alt, ratio="360/200", extra_class="lagoon-service__photo"),
        group("\n".join([
            heading(title, level=3, size="large", color="overlay", extra_class="lagoon-service__title"),
            paragraph(text, color="on-dark", extra_class="lagoon-service__text"),
            more(link, home(path)),
        ]), layout="default", gap="30", extra_class="lagoon-service__box"),
    ]), layout="default", extra_class="lagoon-service"))


def build_services():
    head = section_head("Our offered services", "Road, sea and air, <br>kept at temperature", on_dark=True)
    cards = columns([service_card(*s, link="Learn more", path="/services/") for s in SERVICES[:3]], gap="40")
    write("services", "Services: three cards on the navy band",
          section(head + "\n" + cards, background="dark", text="on-dark", anchor="services",
                  extra_class="lagoon-services"),
          categories=SECTIONS, keywords=["services", "cards", "freight"],
          description="Road, sea and air freight as three photograph cards on the navy band; each card turns "
                      "white on hover.")

    rows = "\n".join(columns([service_card(*s, link="Request a price", path="/services/#quote")
                              for s in SERVICES[i:i + 3]], gap="40") for i in (0, 3))
    head = section_head("Our offered services", "Six ways we move <br>your freight", on_dark=True)
    write("services-all", "Services: six cards on the navy band",
          section(head + "\n" + group(rows, layout="default", gap="40"), background="dark", text="on-dark",
                  anchor="services", extra_class="lagoon-services"),
          categories=SECTIONS, keywords=["services", "cards", "freight"],
          description="All six services in two rows of photograph cards on the navy band.")


def build_quote():
    head = group(section_head("Get a quote now!", "Tell us what is moving, <br>and where to", align="left",
                              on_dark=True),
                 align="full", background="dark", layout="constrained", extra_class="lagoon-quote__head")
    tabs = group("\n".join([
        group("\n".join([
            heading("Request a quote", level=3, size="medium", extra_class="lagoon-tab__label"),
            shortcode('[lagoon_form type="quote" button="Request a quote"]'),
        ]), layout="default", anchor="freight-quote", extra_class="lagoon-tab"),
        group("\n".join([
            heading("Ask about a shipment", level=3, size="medium", extra_class="lagoon-tab__label"),
            paragraph("Booked with us already? Our operations desk reads every question and replies by email, "
                      "usually within the hour during office time.", extra_class="lagoon-tab__intro"),
            shortcode('[lagoon_form type="shipment" button="Send question"]'),
        ]), layout="default", anchor="shipment-question", extra_class="lagoon-tab"),
    ]), layout="default", extra_class="lagoon-tabs lagoon-quote__card")
    write("quote", "Quote request: tabbed card",
          group(head + "\n" + group(tabs, layout="constrained"), align="full", layout="constrained",
                anchor="quote", extra_class="lagoon-quote"),
          categories=SECTIONS, keywords=["quote", "form", "estimate", "shipment"],
          description="A navy heading band, then a white card across its lower edge with two tabs: the freight "
                      "quote request and an ask-about-a-shipment form.")


QUOTES = [
    ("Our strawberries leave the farm at four in the afternoon and are in a Hamburg cold store by breakfast. "
     "In three summers Lagoon has not lost a single pallet to temperature.",
     "client-1", "Tom Hadley", "Operations director, soft-fruit grower"),
    ("We ship vaccines that must never leave two to eight degrees. The logger file arrives before we ask for it, "
     "and their planner answers the phone at midnight.",
     "client-2", "Claire Dumont", "Supply chain manager, medicines distributor"),
    ("When a ferry was cancelled the night before Mother's Day, our flowers were on the next sailing before "
     "we had even heard about the cancellation.",
     "client-3", "Marcus Bello", "Owner, wholesale florist"),
]


def testimonial(text, slug, name, role):
    who = flex_row("\n".join([
        image(slug, "Portrait of %s" % name, width="60px", rounded="50%", extra_class="lagoon-testimonial__photo"),
        group("\n".join([
            paragraph(name, color="on-accent", extra_class="lagoon-testimonial__name"),
            paragraph(role, color="on-accent", size="small", extra_class="lagoon-testimonial__role"),
        ]), layout="default"),
    ]), justify="center", gap="30", wrap="nowrap", extra_class="lagoon-testimonial__who")
    return group("\n".join([
        paragraph("&ldquo;%s&rdquo;" % text, align="center", color="on-accent", extra_class="lagoon-testimonial__text"),
        who,
    ]), layout="constrained", background="accent", text="on-accent", gap="40",
        extra_class="lagoon-testimonial lagoon-slide")


def build_testimonials():
    head = section_head("Client feedback", "What our clients say <br>about the service")
    slider = group("\n".join(testimonial(*q) for q in QUOTES), layout="default", extra_class="lagoon-slider")
    write("testimonials", "Testimonials: red slider",
          section(head + "\n" + group(slider, layout="constrained", content_size="730px",
                                      extra_class="lagoon-testimonials__frame"),
                  anchor="reviews", extra_class="lagoon-testimonials"),
          categories=SECTIONS, keywords=["testimonials", "reviews", "clients"],
          description="Three client quotes in the template's red box with a portrait, name and role, one at a "
                      "time with arrows beneath.")


def build_latest_posts():
    query = (
        '<!-- wp:query {"queryId":2,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post",'
        '"order":"desc","orderBy":"date","inherit":false},"className":"lagoon-news","layout":{"type":"default"}} -->\n'
        '<div class="wp-block-query lagoon-news"><!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":3}} -->\n'
        '<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"360/220"} /-->\n'
        + group("\n".join([
            '<!-- wp:post-title {"isLink":true,"level":3,"fontSize":"large","className":"lagoon-news__title"} /-->',
            '<!-- wp:post-excerpt {"excerptLength":18} /-->',
            flex_row("\n".join([
                '<!-- wp:post-date {"format":"jS M, Y","fontSize":"small"} /-->',
                '<!-- wp:post-comments-link {"fontSize":"small","className":"lagoon-comments-count"} /-->',
            ]), gap="30", extra_class="lagoon-news__meta"),
        ]), layout="default", gap="30", extra_class="lagoon-news__box") + '\n'
        '<!-- /wp:post-template -->\n'
        '<!-- wp:query-no-results -->\n'
        + paragraph("Notes from our planners and drivers will appear here as soon as the first post is published.",
                    align="center") + '\n'
        '<!-- /wp:query-no-results --></div>\n'
        '<!-- /wp:query -->'
    )
    inner = section_head("Latest blog posts", "Notes from <br>the loading bay")
    write("latest-posts", "Latest posts: three cards",
          section(inner + "\n" + query, extra_class="lagoon-latest"),
          categories=SECTIONS, keywords=["blog", "news", "posts"],
          description="The three most recent posts as ruled cards; on a wide screen the third is set on its own "
                      "photograph under a navy wash.")


def build_contact():
    def item(name, first, second):
        return paragraph("<strong>%s</strong><br>%s" % (first, second), extra_class="lagoon-contact-item " + icon(name))

    details = group("\n".join([
        item("home", "Lagoon Quay, Harbour Road", "Southampton, United Kingdom"),
        item("phone", '<a href="%s">%s</a>' % (PHONE_HREF, PHONE), "Monday to Saturday, 6am to 10pm"),
        item("mail", '<a href="mailto:%s">%s</a>' % (EMAIL, EMAIL), "Send us your question any time"),
    ]), layout="default", gap="40", extra_class="lagoon-contact__details")
    form = group("\n".join([
        heading("Get in touch", level=2, size="x-large"),
        shortcode('[lagoon_form type="contact" button="Send message"]'),
    ]), layout="default", gap="40")
    map_block = (
        '<!-- wp:html -->\n'
        '<iframe class="lagoon-map" title="Map of the docks around our cold store" loading="lazy" '
        'src="https://www.openstreetmap.org/export/embed.html?bbox=-1.4230%2C50.8880%2C-1.3780%2C50.9060&amp;layer=mapnik" '
        'style="width:100%;height:480px;border:0"></iframe>\n'
        '<!-- /wp:html -->'
    )
    inner = map_block + "\n" + spacer("70") + "\n" + columns(
        [column(form, width="66.66%"), column(details, width="33.33%")], gap="60")
    write("contact", "Contact: map, form and details",
          section(inner, anchor="contact", extra_class="lagoon-contact"),
          categories=SECTIONS, keywords=["contact", "form", "map"],
          description="A map across the width, then the message form beside the address, phone and email.")


# ---------------------------------------------------------------------------
# Hidden patterns: the pieces templates are built from.
# ---------------------------------------------------------------------------
def banner(slug, title, description, title_block, line, current):
    """The inner pages' banner: the hero's box, smaller, over the same port."""
    crumb = flex_row("\n".join([
        paragraph('<a href="%s">Home</a>' % home("/"), color="overlay", extra_class="lagoon-breadcrumb__home"),
        current,
    ]), gap="30", wrap="wrap", extra_class="lagoon-breadcrumb")
    box_ = title_box(title_block, "\n".join([line, crumb]), "lagoon-banner__box")
    write(slug, title, cover(group(box_, layout="default", extra_class="lagoon-titlebox__row"), "hero", overlay="brand", dim=100, min_height=320,
                             extra_class="lagoon-banner lagoon-duotone", focal=(0.75, 0.2)),
          inserter=False, description=description)


def build_hidden():
    here = lambda text: paragraph(text, color="overlay")
    tagline = '<!-- wp:site-tagline /-->'
    banner("hidden-page-banner", "Page banner", "The banner a page title sits on.",
           '<!-- wp:post-title {"level":1,"textAlign":"right","textColor":"overlay"} /-->', tagline,
           '<!-- wp:post-title {"level":0,"textColor":"overlay"} /-->')
    banner("hidden-single-banner", "Post banner", "The banner a post sits under.",
           heading("From the blog", level=2, align="right", color="overlay", extra_class="lagoon-banner__title"),
           paragraph("Notes from our planners, drivers and warehouse team."), here("Blog"))
    banner("hidden-blog-banner", "Blog banner", "The heading for the posts page.",
           heading("Our blog", level=1, align="right", color="overlay"),
           paragraph("Notes from our planners, drivers and warehouse team."), here("Blog"))
    banner("hidden-archive-banner", "Archive banner", "The banner an archive title sits on.",
           '<!-- wp:query-title {"type":"archive","textAlign":"right","textColor":"overlay","showPrefix":false} /-->',
           paragraph("Every post filed here, newest first."), here("Archive"))
    banner("hidden-search-banner", "Search banner", "The banner search results sit under.",
           heading("Search", level=1, align="right", color="overlay"),
           '<!-- wp:query-title {"type":"search","level":2,"fontSize":"medium","className":"lagoon-banner__query"} /-->',
           here("Search"))
    banner("hidden-404-banner", "Not found banner", "The banner of the page that is not there.",
           heading("Not found", level=1, align="right", color="overlay"),
           paragraph("That address does not lead anywhere on this site."), here("404"))

    posts = (
        '<!-- wp:query {"queryId":0,"query":{"perPage":5,"pages":0,"offset":0,"postType":"post",'
        '"order":"desc","orderBy":"date","inherit":true},"className":"lagoon-posts","layout":{"type":"default"}} -->\n'
        '<div class="wp-block-query lagoon-posts"><!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} -->\n'
        '<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"750/375"} /-->\n'
        + group("\n".join([
            '<!-- wp:post-date {"format":"d","className":"lagoon-date__day"} /-->',
            '<!-- wp:post-date {"format":"M","className":"lagoon-date__month"} /-->',
        ]), layout="default", extra_class="lagoon-date") + '\n'
        + group("\n".join([
            '<!-- wp:post-title {"isLink":true,"level":2,"fontSize":"large"} /-->',
            '<!-- wp:post-excerpt {"excerptLength":36} /-->',
            flex_row("\n".join([
                '<!-- wp:post-terms {"term":"category","fontSize":"small","className":"lagoon-post-cats"} /-->',
                '<!-- wp:post-comments-link {"fontSize":"small","className":"lagoon-comments-count"} /-->',
            ]), gap="30", extra_class="lagoon-post__meta"),
        ]), layout="default", gap="30", extra_class="lagoon-posts__body") + '\n'
        '<!-- /wp:post-template -->\n'
        '<!-- wp:query-no-results -->\n'
        + paragraph("Nothing here yet. Try a search, or start again from the home page.") + '\n'
        '<!-- /wp:query-no-results -->\n'
        '<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"center"}} -->\n'
        '<!-- wp:query-pagination-previous /-->\n'
        '<!-- wp:query-pagination-numbers /-->\n'
        '<!-- wp:query-pagination-next /-->\n'
        '<!-- /wp:query-pagination --></div>\n'
        '<!-- /wp:query -->'
    )
    write("hidden-posts-list", "Posts list", posts, inserter=False,
          description="The post list used by the blog and every archive: photograph with a date badge, title, "
                      "excerpt, categories and comments.")

    meta = flex_row("\n".join([
        '<!-- wp:post-terms {"term":"category","fontSize":"small","className":"lagoon-post-cats"} /-->',
        '<!-- wp:post-date {"fontSize":"small","className":"lagoon-post-date"} /-->',
        '<!-- wp:post-comments-link {"fontSize":"small","className":"lagoon-comments-count"} /-->',
    ]), gap="30", extra_class="lagoon-post__meta")
    write("hidden-post-meta", "Post meta", meta, inserter=False,
          description="Categories, date and comment count for a single post.")

    author = group(columns([
        column('<!-- wp:avatar {"size":90,"style":{"border":{"radius":"50%"}}} /-->', width="90px"),
        column("\n".join([
            '<!-- wp:post-author-name {"fontSize":"medium","className":"lagoon-author__name"} /-->',
            '<!-- wp:post-author-biography {"fontSize":"small"} /-->',
        ])),
    ], gap="40", vertical="center", stack_on_mobile=False), layout="default", style="lagoon-box",
        extra_class="lagoon-author")
    write("hidden-author", "Author box", author, inserter=False,
          description="The writer's picture, name and biography under a post.")

    comments = (
        '<!-- wp:comments {"className":"lagoon-comments"} -->\n'
        '<div class="wp-block-comments lagoon-comments">\n'
        '<!-- wp:comments-title {"level":2,"fontSize":"large"} /-->\n'
        '<!-- wp:comment-template -->\n'
        '<!-- wp:columns {"isStackedOnMobile":false,"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->\n'
        '<div class="wp-block-columns is-not-stacked-on-mobile">'
        '<!-- wp:column {"width":"60px"} -->\n<div class="wp-block-column" style="flex-basis:60px">'
        '<!-- wp:avatar {"size":60,"style":{"border":{"radius":"50%"}}} /--></div>\n<!-- /wp:column -->\n'
        '<!-- wp:column -->\n<div class="wp-block-column">'
        '<!-- wp:comment-content /-->\n'
        '<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->\n'
        '<div class="wp-block-group">'
        '<!-- wp:comment-author-name {"fontSize":"small"} /-->\n'
        '<!-- wp:comment-date {"fontSize":"small"} /-->\n'
        '<!-- wp:comment-reply-link {"className":"lagoon-reply","fontSize":"x-small"} /-->'
        '</div>\n<!-- /wp:group -->'
        '</div>\n<!-- /wp:column --></div>\n'
        '<!-- /wp:columns -->\n'
        '<!-- /wp:comment-template -->\n'
        '<!-- wp:comments-pagination {"layout":{"type":"flex","justifyContent":"left"}} -->\n'
        '<!-- wp:comments-pagination-previous /-->\n'
        '<!-- wp:comments-pagination-numbers /-->\n'
        '<!-- wp:comments-pagination-next /-->\n'
        '<!-- /wp:comments-pagination -->\n'
        '<!-- wp:post-comments-form /-->\n'
        '</div>\n'
        '<!-- /wp:comments -->'
    )
    write("hidden-comments", "Comments", comments, inserter=False,
          description="The comments and the reply form for a single post.")

    notfound = "\n".join([
        heading("This consignment went astray", level=2, align="center"),
        paragraph("The address may be old, or the page may have moved. "
                  "Try a search, or start again from the home page.", align="center"),
        '<!-- wp:search {"label":"Search","showLabel":false,"placeholder":"Search the site","buttonText":"Search","align":"center"} /-->',
        buttons([button("Back to the home page", home("/"))], align="center"),
    ])
    write("hidden-404", "404 content",
          section(group(notfound, layout="constrained", content_size="620px", gap="40")),
          inserter=False, description="What a visitor sees when nothing is there.")


# ---------------------------------------------------------------------------
# Whole pages
# ---------------------------------------------------------------------------
def ref(slug):
    return '<!-- wp:pattern {"slug":"lagoon/%s"} /-->' % slug


def build_pages():
    # The template's own order on each page.
    pages = {
        "page-home": ("Page: home", ["hero", "features", "stats", "services", "quote", "testimonials",
                                     "latest-posts"]),
        "page-about": ("Page: about", ["features", "testimonials", "stats"]),
        "page-services": ("Page: services", ["services-all", "quote", "stats"]),
        "page-contact": ("Page: contact", ["contact"]),
    }
    for slug, (title, refs) in pages.items():
        write(slug, title, "\n".join(ref(r) for r in refs), categories=PAGES,
              description="A complete %s page, built from the theme's sections, as the template lays it out."
              % title.split(": ")[1])


def main():
    os.makedirs(PATTERNS, exist_ok=True)
    for name in os.listdir(PATTERNS):
        if name.endswith(".php"):
            os.remove(os.path.join(PATTERNS, name))
    build_header()
    build_footer()
    build_sidebar()
    build_hidden()
    build_hero()
    build_features()
    build_stats()
    build_services()
    build_quote()
    build_testimonials()
    build_latest_posts()
    build_contact()
    build_pages()

    for slug in sorted(WRITTEN):
        print("  patterns/%s.php" % slug)
    print("\n%d patterns" % len(WRITTEN))


if __name__ == "__main__":
    main()
