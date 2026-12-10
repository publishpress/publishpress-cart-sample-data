<?php
/**
 * Title: Featured products
 * Slug: ppcart-demo-store/featured-products
 * Categories: ppcart-demo-store, query
 * Description: Section heading and the first three PublishPress Cart products.
 *
 * @package ppcart-demo-store
 */

defined('ABSPATH') || exit;
?>
<!-- wp:group {"metadata":{"name":"Featured products"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained","wideSize":"1240px"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)"><!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"0.8125rem","fontWeight":"700","textTransform":"uppercase","letterSpacing":"0.12em"}},"textColor":"accent-1"} -->
<p class="has-accent-1-color has-text-color" style="font-size:0.8125rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase"><?php esc_html_e('Most popular', 'ppcart-demo-store'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<h2 class="wp-block-heading" style="margin-top:0;margin-bottom:0"><?php esc_html_e('Start with a bestseller', 'ppcart-demo-store'); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}}} -->
<p style="font-weight:700"><a href="<?php echo esc_url(ppcart_demo_store_shop_url()); ?>"><?php esc_html_e('View all products →', 'ppcart-demo-store'); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><?php echo ppcart_demo_store_product_grid(array('per_page' => 3, 'columns' => 3, 'class' => 'ppcart-featured')); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup. ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
