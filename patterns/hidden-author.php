<?php
/**
 * Title: Author box
 * Slug: lagoon/hidden-author
 * Description: The writer's picture, name and biography under a post.
 * Inserter: no
 *
 * @package Lagoon
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"className":"is-style-lagoon-box lagoon-author","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-lagoon-box lagoon-author"><!-- wp:columns {"verticalAlignment":"center","isStackedOnMobile":false,"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center is-not-stacked-on-mobile"><!-- wp:column {"width":"90px"} -->
<div class="wp-block-column" style="flex-basis:90px"><!-- wp:avatar {"size":90,"style":{"border":{"radius":"50%"}}} /--></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:post-author-name {"className":"lagoon-author__name","fontSize":"medium"} /-->

<!-- wp:post-author-biography {"fontSize":"small"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
