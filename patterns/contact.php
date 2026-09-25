<?php
/**
 * Title: Contact: map, form and details
 * Slug: lagoon/contact
 * Categories: lagoon-sections
 * Keywords: contact, form, map
 * Description: A map across the width, then the message form beside the address, phone and email.
 *
 * @package Lagoon
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"lagoon-contact","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"},"anchor":"contact"} -->
<div class="wp-block-group alignfull lagoon-contact" id="contact" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:html -->
<iframe class="lagoon-map" title="Map of the docks around our cold store" loading="lazy" src="https://www.openstreetmap.org/export/embed.html?bbox=-1.4230%2C50.8880%2C-1.3780%2C50.9060&amp;layer=mapnik" style="width:100%;height:480px;border:0"></iframe>
<!-- /wp:html -->

<!-- wp:spacer {"height":"var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dspacing\u002d\u002d70)"} -->
<div style="height:var(--wp--preset--spacing--70)" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"66.66%"} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size">Get in touch</h2>
<!-- /wp:heading -->

<!-- wp:shortcode -->
[lagoon_form type="contact" button="Send message"]
<!-- /wp:shortcode --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:group {"className":"lagoon-contact__details","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-contact__details"><!-- wp:paragraph {"className":"lagoon-contact-item lagoon-icon\u002d\u002dhome"} -->
<p class="lagoon-contact-item lagoon-icon--home"><strong>Lagoon Quay, Harbour Road</strong><br>Southampton, United Kingdom</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-contact-item lagoon-icon\u002d\u002dphone"} -->
<p class="lagoon-contact-item lagoon-icon--phone"><strong><a href="tel:+441632960418">+44 1632 960 418</a></strong><br>Monday to Saturday, 6am to 10pm</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-contact-item lagoon-icon\u002d\u002dmail"} -->
<p class="lagoon-contact-item lagoon-icon--mail"><strong><a href="mailto:hello@yourdomain.com">hello@yourdomain.com</a></strong><br>Send us your question any time</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
