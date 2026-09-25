<?php
/**
 * Title: Quote request: tabbed card
 * Slug: lagoon/quote
 * Categories: lagoon-sections
 * Keywords: quote, form, estimate, shipment
 * Description: A navy heading band, then a white card across its lower edge with two tabs: the freight quote request and an ask-about-a-shipment form.
 *
 * @package Lagoon
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"lagoon-quote","layout":{"type":"constrained"},"anchor":"quote"} -->
<div class="wp-block-group alignfull lagoon-quote" id="quote"><!-- wp:group {"align":"full","className":"lagoon-quote__head","backgroundColor":"dark","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull lagoon-quote__head has-dark-background-color has-background"><!-- wp:group {"className":"lagoon-section-head","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-section-head"><!-- wp:paragraph {"className":"is-style-lagoon-kicker","style":{"typography":{"textAlign":"left"}},"textColor":"brand-on-dark"} -->
<p class="has-text-align-left is-style-lagoon-kicker has-brand-on-dark-color has-text-color">Get a quote now!</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"textAlign":"left"}},"textColor":"overlay"} -->
<h2 class="wp-block-heading has-text-align-left has-overlay-color has-text-color">Tell us what is moving, <br>and where to</h2>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"lagoon-tabs lagoon-quote__card","layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-tabs lagoon-quote__card"><!-- wp:group {"className":"lagoon-tab","layout":{"type":"default"},"anchor":"freight-quote"} -->
<div id="freight-quote" class="wp-block-group lagoon-tab"><!-- wp:heading {"level":3,"className":"lagoon-tab__label","fontSize":"medium"} -->
<h3 class="wp-block-heading lagoon-tab__label has-medium-font-size">Request a quote</h3>
<!-- /wp:heading -->

<!-- wp:shortcode -->
[lagoon_form type="quote" button="Request a quote"]
<!-- /wp:shortcode --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lagoon-tab","layout":{"type":"default"},"anchor":"shipment-question"} -->
<div id="shipment-question" class="wp-block-group lagoon-tab"><!-- wp:heading {"level":3,"className":"lagoon-tab__label","fontSize":"medium"} -->
<h3 class="wp-block-heading lagoon-tab__label has-medium-font-size">Ask about a shipment</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lagoon-tab__intro"} -->
<p class="lagoon-tab__intro">Booked with us already? Our operations desk reads every question and replies by email, usually within the hour during office time.</p>
<!-- /wp:paragraph -->

<!-- wp:shortcode -->
[lagoon_form type="shipment" button="Send question"]
<!-- /wp:shortcode --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
