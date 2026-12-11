<?php
/**
 * Title: Shop introduction
 * Slug: ppcart-demo-store/shop-intro
 * Categories: ppcart-demo-store
 * Inserter: no
 *
 * @package ppcart-demo-store
 */

defined('ABSPATH') || exit;

$ppcart_demo_tax = ppcart_demo_store_category_taxonomy();
$ppcart_demo_is_term = is_tax($ppcart_demo_tax);
$ppcart_demo_term = $ppcart_demo_is_term ? get_queried_object() : null;
$ppcart_demo_title = $ppcart_demo_term ? $ppcart_demo_term->name : __('Shop all products', 'ppcart-demo-store');
$ppcart_demo_text = $ppcart_demo_term && $ppcart_demo_term->description ? $ppcart_demo_term->description : ppcart_demo_store_text('shop_intro', __('Courses, templates, coaching and membership for independent creators. Every product is delivered instantly after a secure checkout.', 'ppcart-demo-store'));
?>
<!-- wp:group {"metadata":{"name":"Shop introduction"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"accent-5","layout":{"type":"constrained","wideSize":"1240px"}} -->
<div class="wp-block-group alignfull has-accent-5-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"ppcart-breadcrumbs","fontSize":"small"} -->
<p class="ppcart-breadcrumbs has-small-font-size"><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'ppcart-demo-store'); ?></a> / <?php if ($ppcart_demo_term) : ?><a href="<?php echo esc_url(ppcart_demo_store_shop_url()); ?>"><?php esc_html_e('Shop', 'ppcart-demo-store'); ?></a> / <?php echo esc_html($ppcart_demo_term->name); ?><?php else : ?><?php esc_html_e('Shop', 'ppcart-demo-store'); ?><?php endif; ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"style":{"spacing":{"margin":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|20"}}}} -->
<h1 class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--30);margin-bottom:var(--wp--preset--spacing--20)"><?php echo esc_html($ppcart_demo_title); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.125rem"},"layout":{"selfStretch":"fit"}}} -->
<p style="font-size:1.125rem;max-width:640px"><?php echo esc_html($ppcart_demo_text); ?></p>
<!-- /wp:paragraph -->

<?php echo ppcart_demo_store_category_pills(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
