<?php
/**
 * Title: Header
 * Slug: lagoon/header
 * Keywords: header, navigation
 * Block Types: core/template-part/header
 * Description: The template's two rows: a navy bar with social links, phone and email, over the logo and the navigation on a pale ground.
 *
 * @package Lagoon
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"lagoon-header","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull lagoon-header"><!-- wp:group {"align":"full","className":"lagoon-topbar","backgroundColor":"dark","textColor":"overlay","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull lagoon-topbar has-overlay-color has-dark-background-color has-text-color has-background"><!-- wp:group {"className":"lagoon-topbar__row","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group lagoon-topbar__row"><!-- wp:social-links {"size":"has-small-icon-size","className":"is-style-lagoon-plain","layout":{"type":"flex","justifyContent":"left","flexWrap":"wrap"}} -->
<ul class="wp-block-social-links has-small-icon-size is-style-lagoon-plain"><!-- wp:social-link {"url":"#","service":"facebook"} /-->

<!-- wp:social-link {"url":"#","service":"x"} /-->

<!-- wp:social-link {"url":"#","service":"linkedin"} /-->

<!-- wp:social-link {"url":"#","service":"instagram"} /--></ul>
<!-- /wp:social-links -->

<!-- wp:paragraph {"className":"lagoon-topbar__contacts","textColor":"overlay"} -->
<p class="lagoon-topbar__contacts has-overlay-color has-text-color"><a class="lagoon-icon--phone" href="tel:+441632960418">+44 1632 960 418</a><a class="lagoon-icon--mail" href="mailto:hello@yourdomain.com">hello@yourdomain.com</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"lagoon-header__bar","backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull lagoon-header__bar has-surface-background-color has-background"><!-- wp:group {"className":"lagoon-header__main","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group lagoon-header__main"><!-- wp:group {"className":"lagoon-header__brand","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group lagoon-header__brand"><!-- wp:site-logo {"width":131} /-->

<!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lagoon-header__nav","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right","verticalAlignment":"center"}} -->
<div class="wp-block-group lagoon-header__nav"><!-- wp:navigation {"layout":{"type":"flex","justifyContent":"right","flexWrap":"wrap"}} /-->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"lagoon-scheme-toggle"} -->
<div class="wp-block-button lagoon-scheme-toggle"><a class="wp-block-button__link wp-element-button" href="#"><span class="screen-reader-text">Switch between light and dark mode</span></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
