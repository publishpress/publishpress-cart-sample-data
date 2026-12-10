<?php
/**
 * Title: Related products
 * Slug: ppcart-demo-store/related-products
 * Categories: ppcart-demo-store, query
 * Description: Three other products, for single product pages.
 *
 * @package ppcart-demo-store
 */

defined('ABSPATH') || exit;
?>
<!-- wp:group {"metadata":{"name":"Related products"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"accent-5","layout":{"type":"constrained","wideSize":"1240px"}} -->
<div class="wp-block-group alignfull has-accent-5-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"align":"wide","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}}} -->
<h2 class="wp-block-heading alignwide" style="margin-bottom:var(--wp--preset--spacing--50)"><?php esc_html_e('You might also like', 'ppcart-demo-store'); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><?php echo ppcart_demo_store_product_grid(array('per_page' => 3, 'columns' => 3, 'class' => 'ppcart-related')); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup. ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
