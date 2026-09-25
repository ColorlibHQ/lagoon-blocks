<?php
/**
 * Title: Latest posts: three cards
 * Slug: lagoon/latest-posts
 * Categories: lagoon-sections
 * Keywords: blog, news, posts
 * Description: The three most recent posts as ruled cards; on a wide screen the third is set on its own photograph under a navy wash.
 *
 * @package Lagoon
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"lagoon-latest","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull lagoon-latest" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:group {"className":"lagoon-section-head","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group lagoon-section-head"><!-- wp:paragraph {"className":"is-style-lagoon-kicker","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center is-style-lagoon-kicker">Latest blog posts</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center">Notes from <br>the loading bay</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":2,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"lagoon-news","layout":{"type":"default"}} -->
<div class="wp-block-query lagoon-news"><!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"360/220"} /-->

<!-- wp:group {"className":"lagoon-news__box","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-news__box"><!-- wp:post-title {"level":3,"isLink":true,"className":"lagoon-news__title","fontSize":"large"} /-->

<!-- wp:post-excerpt {"excerptLength":18} /-->

<!-- wp:group {"className":"lagoon-news__meta","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group lagoon-news__meta"><!-- wp:post-date {"format":"jS M, Y","metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"fontSize":"small"} /-->

<!-- wp:post-comments-link {"className":"lagoon-comments-count","fontSize":"small"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center">Notes from our planners and drivers will appear here as soon as the first post is published.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
