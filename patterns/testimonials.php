<?php
/**
 * Title: Testimonials: red slider
 * Slug: lagoon/testimonials
 * Categories: lagoon-sections
 * Keywords: testimonials, reviews, clients
 * Description: Three client quotes in the template's red box with a portrait, name and role, one at a time with arrows beneath.
 *
 * @package Lagoon
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"lagoon-testimonials","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"},"anchor":"reviews"} -->
<div class="wp-block-group alignfull lagoon-testimonials" id="reviews" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:group {"className":"lagoon-section-head","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group lagoon-section-head"><!-- wp:paragraph {"className":"is-style-lagoon-kicker","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center is-style-lagoon-kicker">Client feedback</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center">What our clients say <br>about the service</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lagoon-testimonials__frame","layout":{"type":"constrained","contentSize":"730px"}} -->
<div class="wp-block-group lagoon-testimonials__frame"><!-- wp:group {"className":"lagoon-slider","layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-slider"><!-- wp:group {"className":"lagoon-testimonial lagoon-slide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"backgroundColor":"accent","textColor":"on-accent","layout":{"type":"constrained"}} -->
<div class="wp-block-group lagoon-testimonial lagoon-slide has-on-accent-color has-accent-background-color has-text-color has-background"><!-- wp:paragraph {"className":"lagoon-testimonial__text","style":{"typography":{"textAlign":"center"}},"textColor":"on-accent"} -->
<p class="has-text-align-center lagoon-testimonial__text has-on-accent-color has-text-color">“Our strawberries leave the farm at four in the afternoon and are in a Hamburg cold store by breakfast. In three summers Lagoon has not lost a single pallet to temperature.”</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"lagoon-testimonial__who","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group lagoon-testimonial__who"><!-- wp:image {"width":"60px","sizeSlug":"large","linkDestination":"none","className":"lagoon-testimonial__photo","style":{"border":{"radius":"50%"}}} -->
<figure class="wp-block-image size-large is-resized has-custom-border lagoon-testimonial__photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/client-1.webp' ) ); ?>" alt="Portrait of Tom Hadley" style="border-radius:50%;width:60px;height:auto"/></figure>
<!-- /wp:image -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"lagoon-testimonial__name","textColor":"on-accent"} -->
<p class="lagoon-testimonial__name has-on-accent-color has-text-color">Tom Hadley</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-testimonial__role","textColor":"on-accent","fontSize":"small"} -->
<p class="lagoon-testimonial__role has-on-accent-color has-text-color has-small-font-size">Operations director, soft-fruit grower</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lagoon-testimonial lagoon-slide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"backgroundColor":"accent","textColor":"on-accent","layout":{"type":"constrained"}} -->
<div class="wp-block-group lagoon-testimonial lagoon-slide has-on-accent-color has-accent-background-color has-text-color has-background"><!-- wp:paragraph {"className":"lagoon-testimonial__text","style":{"typography":{"textAlign":"center"}},"textColor":"on-accent"} -->
<p class="has-text-align-center lagoon-testimonial__text has-on-accent-color has-text-color">“We ship vaccines that must never leave two to eight degrees. The logger file arrives before we ask for it, and their planner answers the phone at midnight.”</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"lagoon-testimonial__who","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group lagoon-testimonial__who"><!-- wp:image {"width":"60px","sizeSlug":"large","linkDestination":"none","className":"lagoon-testimonial__photo","style":{"border":{"radius":"50%"}}} -->
<figure class="wp-block-image size-large is-resized has-custom-border lagoon-testimonial__photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/client-2.webp' ) ); ?>" alt="Portrait of Claire Dumont" style="border-radius:50%;width:60px;height:auto"/></figure>
<!-- /wp:image -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"lagoon-testimonial__name","textColor":"on-accent"} -->
<p class="lagoon-testimonial__name has-on-accent-color has-text-color">Claire Dumont</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-testimonial__role","textColor":"on-accent","fontSize":"small"} -->
<p class="lagoon-testimonial__role has-on-accent-color has-text-color has-small-font-size">Supply chain manager, medicines distributor</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lagoon-testimonial lagoon-slide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"backgroundColor":"accent","textColor":"on-accent","layout":{"type":"constrained"}} -->
<div class="wp-block-group lagoon-testimonial lagoon-slide has-on-accent-color has-accent-background-color has-text-color has-background"><!-- wp:paragraph {"className":"lagoon-testimonial__text","style":{"typography":{"textAlign":"center"}},"textColor":"on-accent"} -->
<p class="has-text-align-center lagoon-testimonial__text has-on-accent-color has-text-color">“When a ferry was cancelled the night before Mother's Day, our flowers were on the next sailing before we had even heard about the cancellation.”</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"lagoon-testimonial__who","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group lagoon-testimonial__who"><!-- wp:image {"width":"60px","sizeSlug":"large","linkDestination":"none","className":"lagoon-testimonial__photo","style":{"border":{"radius":"50%"}}} -->
<figure class="wp-block-image size-large is-resized has-custom-border lagoon-testimonial__photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/client-3.webp' ) ); ?>" alt="Portrait of Marcus Bello" style="border-radius:50%;width:60px;height:auto"/></figure>
<!-- /wp:image -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"lagoon-testimonial__name","textColor":"on-accent"} -->
<p class="lagoon-testimonial__name has-on-accent-color has-text-color">Marcus Bello</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-testimonial__role","textColor":"on-accent","fontSize":"small"} -->
<p class="lagoon-testimonial__role has-on-accent-color has-text-color has-small-font-size">Owner, wholesale florist</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
