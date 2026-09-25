<?php
/**
 * Title: Posts list
 * Slug: lagoon/hidden-posts-list
 * Description: The post list used by the blog and every archive: photograph with a date badge, title, excerpt, categories and comments.
 * Inserter: no
 *
 * @package Lagoon
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:query {"queryId":0,"query":{"perPage":5,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"lagoon-posts","layout":{"type":"default"}} -->
<div class="wp-block-query lagoon-posts"><!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"750/375"} /-->

<!-- wp:group {"className":"lagoon-date","layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-date"><!-- wp:post-date {"format":"d","metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"className":"lagoon-date__day"} /-->

<!-- wp:post-date {"format":"M","metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"className":"lagoon-date__month"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lagoon-posts__body","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group lagoon-posts__body"><!-- wp:post-title {"isLink":true,"fontSize":"large"} /-->

<!-- wp:post-excerpt {"excerptLength":36} /-->

<!-- wp:group {"className":"lagoon-post__meta","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group lagoon-post__meta"><!-- wp:post-terms {"term":"category","className":"lagoon-post-cats","fontSize":"small"} /-->

<!-- wp:post-comments-link {"className":"lagoon-comments-count","fontSize":"small"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>Nothing here yet. Try a search, or start again from the home page.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results -->

<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query -->
