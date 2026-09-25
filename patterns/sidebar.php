<?php
/**
 * Title: Sidebar
 * Slug: lagoon/sidebar
 * Keywords: sidebar
 * Description: Search, categories, recent posts, tags and the newsletter, each in a pale box.
 * Inserter: no
 *
 * @package Lagoon
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"className":"lagoon-sidebar","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group lagoon-sidebar"><!-- wp:group {"className":"is-style-lagoon-box","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-lagoon-box"><!-- wp:search {"label":"Search","showLabel":false,"placeholder":"Search keyword","buttonText":"Search"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-lagoon-box","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-lagoon-box"><!-- wp:heading {"className":"lagoon-box__title","fontSize":"large"} -->
<h2 class="wp-block-heading lagoon-box__title has-large-font-size">Category</h2>
<!-- /wp:heading -->

<!-- wp:categories {"showPostCounts":true,"className":"lagoon-counts"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-lagoon-box","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-lagoon-box"><!-- wp:heading {"className":"lagoon-box__title","fontSize":"large"} -->
<h2 class="wp-block-heading lagoon-box__title has-large-font-size">Recent posts</h2>
<!-- /wp:heading -->

<!-- wp:latest-posts {"postsToShow":4,"displayPostDate":true,"displayFeaturedImage":true,"featuredImageAlign":"left","featuredImageSizeWidth":80,"featuredImageSizeHeight":80,"className":"lagoon-recent"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-lagoon-box","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-lagoon-box"><!-- wp:heading {"className":"lagoon-box__title","fontSize":"large"} -->
<h2 class="wp-block-heading lagoon-box__title has-large-font-size">Tag cloud</h2>
<!-- /wp:heading -->

<!-- wp:tag-cloud {"smallestFontSize":"0.8125rem","largestFontSize":"0.8125rem","className":"lagoon-tags"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-lagoon-box","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-lagoon-box"><!-- wp:heading {"className":"lagoon-box__title","fontSize":"large"} -->
<h2 class="wp-block-heading lagoon-box__title has-large-font-size">Newsletter</h2>
<!-- /wp:heading -->

<!-- wp:shortcode -->
[lagoon_form type="newsletter" layout="stacked" button="Subscribe"]
<!-- /wp:shortcode --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
