<?php
/**
 * Title: Product category tiles
 * Slug: ppcart-demo-store/category-tiles
 * Categories: ppcart-demo-store
 * Description: One image tile per PublishPress Cart product category.
 *
 * @package ppcart-demo-store
 */

defined('ABSPATH') || exit;

$ppcart_demo_terms = ppcart_demo_store_categories();
if (! $ppcart_demo_terms) {
    return;
}
?>
<!-- wp:group {"metadata":{"name":"Shop by category"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained","wideSize":"1240px"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"align":"wide","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}}} -->
<h2 class="wp-block-heading alignwide" style="margin-bottom:var(--wp--preset--spacing--50)"><?php esc_html_e('Shop by category', 'ppcart-demo-store'); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40","top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide"><?php
foreach ($ppcart_demo_terms as $ppcart_demo_term) :
    $ppcart_demo_posts = get_posts(array('post_type' => ppcart_demo_store_product_type(), 'posts_per_page' => 1, 'orderby' => 'menu_order', 'order' => 'DESC', 'tax_query' => array(array('taxonomy' => $ppcart_demo_term->taxonomy, 'terms' => $ppcart_demo_term->term_id)), 'meta_key' => '_thumbnail_id')); // phpcs:ignore WordPress.DB.SlowDBQuery
    $ppcart_demo_img = $ppcart_demo_posts ? get_the_post_thumbnail_url($ppcart_demo_posts[0], 'large') : '';
    /* translators: %d: number of products. */
    $ppcart_demo_count = sprintf(_n('%d product', '%d products', $ppcart_demo_term->count, 'ppcart-demo-store'), $ppcart_demo_term->count);
    ?><!-- wp:column -->
<div class="wp-block-column"><!-- wp:cover {"url":"<?php echo esc_url($ppcart_demo_img); ?>","dimRatio":0,"customGradient":"linear-gradient(180deg,rgba(15,31,30,0.05) 20%,rgba(15,31,30,0.6) 55%,rgba(15,31,30,0.94) 100%)","minHeight":340,"contentPosition":"bottom left","isDark":true,"className":"ppcart-category-tile","style":{"border":{"radius":"20px"},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover has-custom-content-position is-position-bottom-left ppcart-category-tile" style="border-radius:20px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40);min-height:340px"><?php if ($ppcart_demo_img) : ?><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url($ppcart_demo_img); ?>" data-object-fit="cover"/><?php endif; ?><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim has-background-gradient" style="background:linear-gradient(180deg,rgba(15,31,30,0.05) 20%,rgba(15,31,30,0.6) 55%,rgba(15,31,30,0.94) 100%)"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":3,"style":{"color":{"text":"#ffffff"},"spacing":{"margin":{"bottom":"4px"}}},"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-text-color has-x-large-font-size" style="color:#ffffff;margin-bottom:4px"><a href="<?php echo esc_url(get_term_link($ppcart_demo_term)); ?>"><?php echo esc_html($ppcart_demo_term->name); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"color":{"text":"#ffffffd9"},"typography":{"fontSize":"0.9375rem"}}} -->
<p class="has-text-color" style="color:#ffffffd9;font-size:0.9375rem"><?php echo esc_html($ppcart_demo_term->description ? $ppcart_demo_term->description : $ppcart_demo_count); ?></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column --><?php endforeach; ?></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
