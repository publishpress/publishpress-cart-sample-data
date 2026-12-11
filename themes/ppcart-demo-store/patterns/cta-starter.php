<?php
/**
 * Title: Free guide call to action
 * Slug: ppcart-demo-store/cta-starter
 * Categories: ppcart-demo-store, call-to-action
 * Description: A rounded panel that offers the free starter guide.
 *
 * @package ppcart-demo-store
 */

defined('ABSPATH') || exit;
?>
<!-- wp:group {"metadata":{"name":"Free guide"},"align":"full","style":{"spacing":{"padding":{"top":"0","bottom":"var:preset|spacing|70","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained","wideSize":"1240px"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:0;padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--40)"><!-- wp:group {"align":"wide","style":{"border":{"radius":"28px"},"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"backgroundColor":"accent-4","layout":{"type":"constrained","contentSize":"620px"}} -->
<div class="wp-block-group alignwide has-accent-4-background-color has-background" style="border-radius:28px;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)"><!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e('Not sure where to start?', 'ppcart-demo-store'); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><?php echo esc_html(ppcart_demo_store_text('cta_text', __('Download the free starter guide. It walks you through planning your first product in an afternoon, and it costs nothing.', 'ppcart-demo-store'))); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url(ppcart_demo_store_product_url(ppcart_demo_store_text('free_product', 'free-starter-guide'))); ?>"><?php esc_html_e('Get the free guide', 'ppcart-demo-store'); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
