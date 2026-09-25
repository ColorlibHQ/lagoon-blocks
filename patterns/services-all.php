<?php
/**
 * Title: Services: six cards on the navy band
 * Slug: lagoon/services-all
 * Categories: lagoon-sections
 * Keywords: services, cards, freight
 * Description: All six services in two rows of photograph cards on the navy band.
 *
 * @package Lagoon
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"lagoon-services","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"backgroundColor":"dark","textColor":"on-dark","layout":{"type":"constrained"},"anchor":"services"} -->
<div class="wp-block-group alignfull lagoon-services has-on-dark-color has-dark-background-color has-text-color has-background" id="services" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:group {"className":"lagoon-section-head","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group lagoon-section-head"><!-- wp:paragraph {"className":"is-style-lagoon-kicker","style":{"typography":{"textAlign":"center"}},"textColor":"brand-on-dark"} -->
<p class="has-text-align-center is-style-lagoon-kicker has-brand-on-dark-color has-text-color">Our offered services</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"textAlign":"center"}},"textColor":"overlay"} -->
<h2 class="wp-block-heading has-text-align-center has-overlay-color has-text-color">Six ways we move <br>your freight</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"lagoon-service","layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-service"><!-- wp:image {"aspectRatio":"360/200","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"lagoon-service__photo"} -->
<figure class="wp-block-image size-large lagoon-service__photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/service-road.webp' ) ); ?>" alt="A white articulated truck on a mountain road below snow-capped peaks" style="aspect-ratio:360/200;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"lagoon-service__box","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-service__box"><!-- wp:heading {"level":3,"className":"lagoon-service__title","textColor":"overlay","fontSize":"large"} -->
<h3 class="wp-block-heading lagoon-service__title has-overlay-color has-text-color has-large-font-size">Road <br>freight</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lagoon-service__text","textColor":"on-dark"} -->
<p class="lagoon-service__text has-on-dark-color has-text-color">Full and part loads in our own multi-temperature trailers, with two drivers on the long runs.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-more"} -->
<p class="lagoon-more"><a href="<?php echo esc_url( home_url( '/services/#quote' ) ); ?>">Request a price</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"lagoon-service","layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-service"><!-- wp:image {"aspectRatio":"360/200","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"lagoon-service__photo"} -->
<figure class="wp-block-image size-large lagoon-service__photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/service-sea.webp' ) ); ?>" alt="The bow of a loaded container ship moving through calm water at sunset" style="aspect-ratio:360/200;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"lagoon-service__box","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-service__box"><!-- wp:heading {"level":3,"className":"lagoon-service__title","textColor":"overlay","fontSize":"large"} -->
<h3 class="wp-block-heading lagoon-service__title has-overlay-color has-text-color has-large-font-size">Sea <br>freight</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lagoon-service__text","textColor":"on-dark"} -->
<p class="lagoon-service__text has-on-dark-color has-text-color">Reefer containers booked, packed and watched through the port, full or shared, weekly to the Mediterranean.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-more"} -->
<p class="lagoon-more"><a href="<?php echo esc_url( home_url( '/services/#quote' ) ); ?>">Request a price</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"lagoon-service","layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-service"><!-- wp:image {"aspectRatio":"360/200","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"lagoon-service__photo"} -->
<figure class="wp-block-image size-large lagoon-service__photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/service-air.webp' ) ); ?>" alt="The empty main deck of a cargo aircraft, its roller floor lit from the open nose" style="aspect-ratio:360/200;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"lagoon-service__box","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-service__box"><!-- wp:heading {"level":3,"className":"lagoon-service__title","textColor":"overlay","fontSize":"large"} -->
<h3 class="wp-block-heading lagoon-service__title has-overlay-color has-text-color has-large-font-size">Air <br>freight</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lagoon-service__text","textColor":"on-dark"} -->
<p class="lagoon-service__text has-on-dark-color has-text-color">Medicines and cut flowers on the first flight out, with our own cool-chain handover at the terminal.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-more"} -->
<p class="lagoon-more"><a href="<?php echo esc_url( home_url( '/services/#quote' ) ); ?>">Request a price</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"lagoon-service","layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-service"><!-- wp:image {"aspectRatio":"360/200","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"lagoon-service__photo"} -->
<figure class="wp-block-image size-large lagoon-service__photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/service-warehouse.webp' ) ); ?>" alt="A long, bright warehouse aisle between blue and yellow pallet racking" style="aspect-ratio:360/200;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"lagoon-service__box","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-service__box"><!-- wp:heading {"level":3,"className":"lagoon-service__title","textColor":"overlay","fontSize":"large"} -->
<h3 class="wp-block-heading lagoon-service__title has-overlay-color has-text-color has-large-font-size">Cold-store <br>warehousing</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lagoon-service__text","textColor":"on-dark"} -->
<p class="lagoon-service__text has-on-dark-color has-text-color">12,000 chilled and frozen pallet spaces beside the port, with pick, pack and next-day cross-dock.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-more"} -->
<p class="lagoon-more"><a href="<?php echo esc_url( home_url( '/services/#quote' ) ); ?>">Request a price</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"lagoon-service","layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-service"><!-- wp:image {"aspectRatio":"360/200","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"lagoon-service__photo"} -->
<figure class="wp-block-image size-large lagoon-service__photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/service-rail.webp' ) ); ?>" alt="Rail tracks fanning out across a freight yard under an orange sunset" style="aspect-ratio:360/200;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"lagoon-service__box","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-service__box"><!-- wp:heading {"level":3,"className":"lagoon-service__title","textColor":"overlay","fontSize":"large"} -->
<h3 class="wp-block-heading lagoon-service__title has-overlay-color has-text-color has-large-font-size">Rail and <br>intermodal</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lagoon-service__text","textColor":"on-dark"} -->
<p class="lagoon-service__text has-on-dark-color has-text-color">Unaccompanied trailers by rail across the Alps: fewer emissions on the long leg, our trucks at each end.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-more"} -->
<p class="lagoon-more"><a href="<?php echo esc_url( home_url( '/services/#quote' ) ); ?>">Request a price</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"lagoon-service","layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-service"><!-- wp:image {"aspectRatio":"360/200","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"lagoon-service__photo"} -->
<figure class="wp-block-image size-large lagoon-service__photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/service-customs.webp' ) ); ?>" alt="A hand filling in a consignment form on a clipboard, a parcel above it" style="aspect-ratio:360/200;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"lagoon-service__box","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-service__box"><!-- wp:heading {"level":3,"className":"lagoon-service__title","textColor":"overlay","fontSize":"large"} -->
<h3 class="wp-block-heading lagoon-service__title has-overlay-color has-text-color has-large-font-size">Customs and <br>paperwork</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lagoon-service__text","textColor":"on-dark"} -->
<p class="lagoon-service__text has-on-dark-color has-text-color">Export declarations, health and plant certificates and transit papers, prepared by our own brokers.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lagoon-more"} -->
<p class="lagoon-more"><a href="<?php echo esc_url( home_url( '/services/#quote' ) ); ?>">Request a price</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
