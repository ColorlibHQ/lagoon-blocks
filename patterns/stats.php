<?php
/**
 * Title: Statistics over a world map
 * Slug: lagoon/stats
 * Categories: lagoon-sections
 * Keywords: counters, numbers, statistics, sectors
 * Description: The sectors we carry for in a ruled grid and four counters with icons, over a dotted world map; the counters count up when scrolled into view.
 *
 * @package Lagoon
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"lagoon-stats","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"},"anchor":"numbers"} -->
<div class="wp-block-group alignfull lagoon-stats" id="numbers" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:columns {"className":"lagoon-stats__row","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns lagoon-stats__row"><!-- wp:column {"width":"58.33%"} -->
<div class="wp-block-column" style="flex-basis:58.33%"><!-- wp:group {"className":"lagoon-section-head","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-section-head"><!-- wp:paragraph {"className":"is-style-lagoon-kicker","style":{"typography":{"textAlign":"left"}}} -->
<p class="has-text-align-left is-style-lagoon-kicker">Lagoon in numbers</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"textAlign":"left"}}} -->
<h2 class="wp-block-heading has-text-align-left">The freight we moved <br>for our clients last year</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"lagoon-sectors__label screen-reader-text"} -->
<p class="lagoon-sectors__label screen-reader-text">Who we carry for</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"lagoon-sectors","layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-sectors"><!-- wp:paragraph {"className":"lagoon-sector lagoon-icon\u002d\u002dsnowflake","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center lagoon-sector lagoon-icon--snowflake">Chilled and frozen food</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-sector lagoon-icon\u002d\u002dplant-2","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center lagoon-sector lagoon-icon--plant-2">Flowers and plants</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-sector lagoon-icon\u002d\u002dpill","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center lagoon-sector lagoon-icon--pill">Pharmaceuticals</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-sector lagoon-icon\u002d\u002dshopping-cart","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center lagoon-sector lagoon-icon--shopping-cart">Retail and e-commerce</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-sector lagoon-icon\u002d\u002dtool","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center lagoon-sector lagoon-icon--tool">Machinery and spares</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-sector lagoon-icon\u002d\u002dbuilding-store","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center lagoon-sector lagoon-icon--building-store">Hotels and catering</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%","className":"lagoon-counters"} -->
<div class="wp-block-column lagoon-counters" style="flex-basis:33.33%"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:columns {"isStackedOnMobile":false,"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns is-not-stacked-on-mobile"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"lagoon-counter","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-counter"><!-- wp:paragraph {"placeholder":" ","className":"lagoon-counter__icon lagoon-icon\u002d\u002dpackage"} -->
<p class="lagoon-counter__icon lagoon-icon--package"></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-counter__number"} -->
<p class="lagoon-counter__number">18,400+</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-counter__label"} -->
<p class="lagoon-counter__label">Shipments delivered</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"lagoon-counter","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-counter"><!-- wp:paragraph {"placeholder":" ","className":"lagoon-counter__icon lagoon-icon\u002d\u002dusers"} -->
<p class="lagoon-counter__icon lagoon-icon--users"></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-counter__number"} -->
<p class="lagoon-counter__number">620</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-counter__label"} -->
<p class="lagoon-counter__label">Regular clients</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"isStackedOnMobile":false,"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns is-not-stacked-on-mobile"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"lagoon-counter","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-counter"><!-- wp:paragraph {"placeholder":" ","className":"lagoon-counter__icon lagoon-icon\u002d\u002dworld"} -->
<p class="lagoon-counter__icon lagoon-icon--world"></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-counter__number"} -->
<p class="lagoon-counter__number">46</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-counter__label"} -->
<p class="lagoon-counter__label">Countries reached</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"lagoon-counter","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-counter"><!-- wp:paragraph {"placeholder":" ","className":"lagoon-counter__icon lagoon-icon\u002d\u002dweight"} -->
<p class="lagoon-counter__icon lagoon-icon--weight"></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-counter__number"} -->
<p class="lagoon-counter__number">95,000</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-counter__label"} -->
<p class="lagoon-counter__label">Tonnes moved</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
