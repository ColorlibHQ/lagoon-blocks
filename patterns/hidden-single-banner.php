<?php
/**
 * Title: Post banner
 * Slug: lagoon/hidden-single-banner
 * Description: The banner a post sits under.
 * Inserter: no
 *
 * @package Lagoon
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/hero.webp' ) ); ?>","overlayColor":"brand","isUserOverlayColor":true,"focalPoint":{"x":0.75,"y":0.2},"minHeight":320,"align":"full","className":"lagoon-banner lagoon-duotone","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull lagoon-banner lagoon-duotone" style="min-height:320px"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hero.webp' ) ); ?>" style="object-position:75% 20%" data-object-fit="cover" data-object-position="75% 20%"/><span aria-hidden="true" class="wp-block-cover__background has-brand-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"lagoon-titlebox__row","layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-titlebox__row"><!-- wp:columns {"className":"lagoon-titlebox lagoon-banner__box"} -->
<div class="wp-block-columns lagoon-titlebox lagoon-banner__box"><!-- wp:column {"className":"lagoon-panel lagoon-panel\u002d\u002dtitle","backgroundColor":"dark"} -->
<div class="wp-block-column lagoon-panel lagoon-panel--title has-dark-background-color has-background"><!-- wp:heading {"className":"lagoon-banner__title","style":{"typography":{"textAlign":"right"}},"textColor":"overlay"} -->
<h2 class="wp-block-heading has-text-align-right lagoon-banner__title has-overlay-color has-text-color">From the blog</h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"lagoon-panel lagoon-panel\u002d\u002dtext","backgroundColor":"base"} -->
<div class="wp-block-column lagoon-panel lagoon-panel--text has-base-background-color has-background"><!-- wp:paragraph -->
<p>Notes from our planners, drivers and warehouse team.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"lagoon-breadcrumb","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group lagoon-breadcrumb"><!-- wp:paragraph {"className":"lagoon-breadcrumb__home","textColor":"overlay"} -->
<p class="lagoon-breadcrumb__home has-overlay-color has-text-color"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"overlay"} -->
<p class="has-overlay-color has-text-color">Blog</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
