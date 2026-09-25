<?php
/**
 * Title: Post meta
 * Slug: lagoon/hidden-post-meta
 * Description: Categories, date and comment count for a single post.
 * Inserter: no
 *
 * @package Lagoon
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"className":"lagoon-post__meta","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group lagoon-post__meta"><!-- wp:post-terms {"term":"category","className":"lagoon-post-cats","fontSize":"small"} /-->

<!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"className":"lagoon-post-date","fontSize":"small"} /-->

<!-- wp:post-comments-link {"className":"lagoon-comments-count","fontSize":"small"} /--></div>
<!-- /wp:group -->
