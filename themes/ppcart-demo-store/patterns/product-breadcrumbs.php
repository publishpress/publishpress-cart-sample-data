<?php
/**
 * Title: Product breadcrumbs
 * Slug: ppcart-demo-store/product-breadcrumbs
 * Categories: ppcart-demo-store
 * Inserter: no
 *
 * @package ppcart-demo-store
 */

defined('ABSPATH') || exit;

$ppcart_demo_id = get_queried_object_id();
$ppcart_demo_terms = $ppcart_demo_id ? get_the_terms($ppcart_demo_id, ppcart_demo_store_category_taxonomy()) : array();
$ppcart_demo_crumbs = '<a href="' . esc_url(home_url('/')) . '">' . esc_html__('Home', 'ppcart-demo-store') . '</a> / <a href="' . esc_url(ppcart_demo_store_shop_url()) . '">' . esc_html__('Shop', 'ppcart-demo-store') . '</a>';
if (is_array($ppcart_demo_terms) && $ppcart_demo_terms) {
    $ppcart_demo_crumbs .= ' / <a href="' . esc_url(get_term_link($ppcart_demo_terms[0])) . '">' . esc_html($ppcart_demo_terms[0]->name) . '</a>';
}
?>
<!-- wp:paragraph {"className":"ppcart-breadcrumbs","fontSize":"small"} -->
<p class="ppcart-breadcrumbs has-small-font-size"><?php echo $ppcart_demo_crumbs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></p>
<!-- /wp:paragraph -->
