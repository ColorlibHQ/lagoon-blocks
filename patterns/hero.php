<?php
/**
 * Title: Hero
 * Slug: lagoon/hero
 * Categories: lagoon-sections
 * Keywords: hero, banner
 * Description: Port cranes at dusk, toned in the brand colour, behind the template's two-panel title box.
 *
 * @package Lagoon
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/hero.webp' ) ); ?>","overlayColor":"brand","isUserOverlayColor":true,"focalPoint":{"x":0.7,"y":0.5},"minHeight":694,"align":"full","className":"lagoon-hero lagoon-duotone","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull lagoon-hero lagoon-duotone" style="min-height:694px"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hero.webp' ) ); ?>" style="object-position:70% 50%" data-object-fit="cover" data-object-position="70% 50%"/><span aria-hidden="true" class="wp-block-cover__background has-brand-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"lagoon-titlebox__row","layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-titlebox__row"><!-- wp:columns {"className":"lagoon-titlebox lagoon-hero__box"} -->
<div class="wp-block-columns lagoon-titlebox lagoon-hero__box"><!-- wp:column {"className":"lagoon-panel lagoon-panel\u002d\u002dtitle","backgroundColor":"dark"} -->
<div class="wp-block-column lagoon-panel lagoon-panel--title has-dark-background-color has-background"><!-- wp:heading {"level":1,"className":"lagoon-hero__title","style":{"typography":{"textAlign":"right"}},"textColor":"overlay"} -->
<h1 class="wp-block-heading has-text-align-right lagoon-hero__title has-overlay-color has-text-color">Cold freight, on time</h1>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"lagoon-panel lagoon-panel\u002d\u002dtext","backgroundColor":"base"} -->
<div class="wp-block-column lagoon-panel lagoon-panel--text has-base-background-color has-background"><!-- wp:paragraph -->
<p>Chilled and frozen food, flowers and medicines, moved by road, sea and air between Northern Europe and the Mediterranean at the temperature they left at.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"right"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-lagoon-dark"} -->
<div class="wp-block-button is-style-lagoon-dark"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/#quote' ) ); ?>">Request a quote</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
