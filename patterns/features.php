<?php
/**
 * Title: Features beside the company story
 * Slug: lagoon/features
 * Categories: lagoon-sections
 * Keywords: features, about, services, icons
 * Description: Four features with line icons in a two-by-two grid, beside the kicker, headline, story and button of the about block.
 *
 * @package Lagoon
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"lagoon-features","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"},"anchor":"about-us"} -->
<div class="wp-block-group alignfull lagoon-features" id="about-us" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"width":"58.33%"} -->
<div class="wp-block-column" style="flex-basis:58.33%"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"lagoon-feature","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group lagoon-feature"><!-- wp:paragraph {"placeholder":" ","className":"lagoon-feature__icon lagoon-icon\u002d\u002dmessage-question"} -->
<p class="lagoon-feature__icon lagoon-icon--message-question"></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"lagoon-feature__title","fontSize":"large"} -->
<h3 class="wp-block-heading lagoon-feature__title has-large-font-size">Ask about a shipment</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Already booked with us? Send your reference and our operations desk will tell you where the load is and when it arrives.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-more"} -->
<p class="lagoon-more"><a href="<?php echo esc_url( home_url( '/#shipment-question' ) ); ?>">Ask our desk</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"lagoon-feature","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group lagoon-feature"><!-- wp:paragraph {"placeholder":" ","className":"lagoon-feature__icon lagoon-icon\u002d\u002dphone"} -->
<p class="lagoon-feature__icon lagoon-icon--phone"></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"lagoon-feature__title","fontSize":"large"} -->
<h3 class="wp-block-heading lagoon-feature__title has-large-font-size">Have a question?</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Not sure whether a load needs chilled or frozen, road or air? A planner who moves it every day will answer.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-more"} -->
<p class="lagoon-more"><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact us</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"lagoon-feature","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group lagoon-feature"><!-- wp:paragraph {"placeholder":" ","className":"lagoon-feature__icon lagoon-icon\u002d\u002dfile-invoice"} -->
<p class="lagoon-feature__icon lagoon-icon--file-invoice"></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"lagoon-feature__title","fontSize":"large"} -->
<h3 class="wp-block-heading lagoon-feature__title has-large-font-size">Get a quote</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Tell us what, from where, to where and when. A written price comes back within one working day, transit time included.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-more"} -->
<p class="lagoon-more"><a href="<?php echo esc_url( home_url( '/#quote' ) ); ?>">Start a quote</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"lagoon-feature","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group lagoon-feature"><!-- wp:paragraph {"placeholder":" ","className":"lagoon-feature__icon lagoon-icon\u002d\u002dfile-certificate"} -->
<p class="lagoon-feature__icon lagoon-icon--file-certificate"></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"lagoon-feature__title","fontSize":"large"} -->
<h3 class="wp-block-heading lagoon-feature__title has-large-font-size">Customs and paperwork</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Export declarations and health certificates prepared in-house, so a load is never held at a border for a missing stamp.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-more"} -->
<p class="lagoon-more"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">See our services</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"41.67%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:41.67%"><!-- wp:group {"className":"lagoon-about","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-about"><!-- wp:paragraph {"className":"is-style-lagoon-kicker"} -->
<p class="is-style-lagoon-kicker">About our company</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"lagoon-about__title"} -->
<h2 class="wp-block-heading lagoon-about__title">Freight that <br>cannot wait, <br>kept cold.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lagoon-lede"} -->
<p class="lagoon-lede">A family-run forwarder since 1998, for loads that must stay between two and eight degrees, or below minus eighteen.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Lagoon Logistics began with two refrigerated trucks on the quay beside the harbour lagoon. Today we are 140 planners, drivers and warehouse staff, with our own multi-temperature fleet, a 12,000-pallet cold store beside the port and partners at the ferry, container and air-cargo terminals from Rotterdam to Valencia. Every consignment has one named planner from booking to delivery.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/about/' ) ); ?>">Learn more about us</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
