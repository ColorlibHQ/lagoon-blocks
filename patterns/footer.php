<?php
/**
 * Title: Footer
 * Slug: lagoon/footer
 * Keywords: footer, newsletter, call to action
 * Block Types: core/template-part/footer
 * Description: The red call-to-action box across the footer's top edge, then three columns on the navy: about and copyright, a newsletter sign-up, and social links.
 *
 * @package Lagoon
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"lagoon-footer","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull lagoon-footer"><!-- wp:group {"align":"full","className":"lagoon-cta-wrap","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull lagoon-cta-wrap"><!-- wp:group {"className":"lagoon-cta","backgroundColor":"accent","textColor":"on-accent","layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-cta has-on-accent-color has-accent-background-color has-text-color has-background"><!-- wp:group {"className":"lagoon-cta__box","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group lagoon-cta__box"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"lagoon-cta__kicker","textColor":"on-accent"} -->
<p class="lagoon-cta__kicker has-on-accent-color has-text-color">Get a quick response from our planners</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"lagoon-cta__title","textColor":"on-accent"} -->
<h2 class="wp-block-heading lagoon-cta__title has-on-accent-color has-text-color">Need a price by tomorrow?</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-lagoon-light"} -->
<div class="wp-block-button is-style-lagoon-light"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/#quote' ) ); ?>">Request a quote</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"lagoon-footer__body","backgroundColor":"dark","textColor":"on-dark","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull lagoon-footer__body has-on-dark-color has-dark-background-color has-text-color has-background"><!-- wp:columns {"className":"lagoon-footer__columns","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns lagoon-footer__columns"><!-- wp:column {"width":"41.66%"} -->
<div class="wp-block-column" style="flex-basis:41.66%"><!-- wp:heading {"className":"lagoon-footer__title","textColor":"overlay"} -->
<h2 class="wp-block-heading lagoon-footer__title has-overlay-color has-text-color">About us</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"on-dark"} -->
<p class="has-on-dark-color has-text-color">Lagoon Logistics has moved chilled, frozen and time-critical freight by road, sea and air from its cold store on the harbour since 1998.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-footer__legal","textColor":"on-dark","fontSize":"small"} -->
<p class="lagoon-footer__legal has-on-dark-color has-text-color has-small-font-size">© Lagoon Logistics. All rights reserved. Theme by <a href="https://colorlib.com/" rel="nofollow">Colorlib</a>.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"41.66%"} -->
<div class="wp-block-column" style="flex-basis:41.66%"><!-- wp:heading {"className":"lagoon-footer__title","textColor":"overlay"} -->
<h2 class="wp-block-heading lagoon-footer__title has-overlay-color has-text-color">Newsletter</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"on-dark"} -->
<p class="has-on-dark-color has-text-color">Transit times, holiday cut-offs and port news, once a month.</p>
<!-- /wp:paragraph -->

<!-- wp:shortcode -->
[lagoon_form type="newsletter"]
<!-- /wp:shortcode --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"16.66%"} -->
<div class="wp-block-column" style="flex-basis:16.66%"><!-- wp:heading {"className":"lagoon-footer__title","textColor":"overlay"} -->
<h2 class="wp-block-heading lagoon-footer__title has-overlay-color has-text-color">Follow us</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"on-dark"} -->
<p class="has-on-dark-color has-text-color">Photos from the quay and the road.</p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"size":"has-small-icon-size","className":"is-style-lagoon-plain","layout":{"type":"flex","justifyContent":"left","flexWrap":"wrap"}} -->
<ul class="wp-block-social-links has-small-icon-size is-style-lagoon-plain"><!-- wp:social-link {"url":"#","service":"facebook"} /-->

<!-- wp:social-link {"url":"#","service":"x"} /-->

<!-- wp:social-link {"url":"#","service":"linkedin"} /-->

<!-- wp:social-link {"url":"#","service":"instagram"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
