<?php

/**
 * Header Default
 */
return array(
	'title'      => esc_html__('Header Default', 'lensation'),
	'categories' => array('axton', 'header'),
	'content'    => '<!-- wp:group {"metadata":{"categories":["lensation","header"],"patternName":"lensation/header-default","name":"Header Default"},"align":"full","className":"wp-header-with-cart","layout":{"inherit":true,"type":"constrained"}} -->
<div class="wp-block-group alignfull wp-header-with-cart">
  <!-- wp:group {"align":"full","className":"main-site-header ","style":{"spacing":{"blockGap":"0"}},"layout":{"inherit":true,"type":"constrained"}} -->
  <div class="wp-block-group alignfull main-site-header">
    <!-- wp:group {"className":"site-logo","layout":{"type":"constrained","justifyContent":"left"}} -->
    <div class="wp-block-group site-logo">
      <!-- wp:site-logo {"width":44,"shouldSyncIcon":false,"align":"left"} /-->
      <!-- wp:group {"className":"main-site-title"} -->
      <div class="wp-block-group main-site-title">
        <!-- wp:site-title /-->
        <!-- wp:site-tagline /-->
      </div>
      <!-- /wp:group -->
    </div>
    <!-- /wp:group -->
    <!-- wp:navigation {"metadata":{"ignoredHookedBlocks":["woocommerce/customer-account","woocommerce/mini-cart"]},"className":"site-navigation","layout":{"type":"flex","setCascadingProperties":true,"justifyContent":"left"}} /-->
  </div>
  <!-- /wp:group -->
</div>
<!-- /wp:group -->',
);
