<?php
/**
 * Title: Store benefits
 * Slug: ppcart-demo-store/benefits
 * Categories: ppcart-demo-store, features
 * Description: Four short reasons to buy, in a row.
 *
 * @package ppcart-demo-store
 */

defined('ABSPATH') || exit;

$ppcart_demo_benefits = array(
    array('↓', __('Instant access', 'ppcart-demo-store'), __('Downloads and lessons unlock the moment you check out.', 'ppcart-demo-store')),
    array('✓', __('Secure checkout', 'ppcart-demo-store'), __('Pay safely by card. Your details never touch this site.', 'ppcart-demo-store')),
    array('◷', __('Learn at your pace', 'ppcart-demo-store'), __('Keep your purchases in your account and come back anytime.', 'ppcart-demo-store')),
    array('☺', __('Real people', 'ppcart-demo-store'), __('Questions about an order? Reply to your receipt and we help.', 'ppcart-demo-store')),
);
$ppcart_demo_benefit_text = ppcart_demo_store_text('benefits', null);
if (is_array($ppcart_demo_benefit_text)) {
    foreach ($ppcart_demo_benefit_text as $ppcart_demo_index => $ppcart_demo_text) {
        if (isset($ppcart_demo_benefits[$ppcart_demo_index])) { $ppcart_demo_benefits[$ppcart_demo_index] = array($ppcart_demo_benefits[$ppcart_demo_index][0], $ppcart_demo_text[0], $ppcart_demo_text[1]); }
    }
}
?>
<!-- wp:group {"metadata":{"name":"Benefits"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"margin":{"top":"0","bottom":"0"}},"border":{"bottom":{"color":"var:preset|color|accent-6","width":"1px"}}},"layout":{"type":"constrained","wideSize":"1240px"}} -->
<div class="wp-block-group alignfull" style="border-bottom-color:var(--wp--preset--color--accent-6);border-bottom-width:1px;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40","top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide"><?php foreach ($ppcart_demo_benefits as $ppcart_demo_benefit) : ?><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group"><!-- wp:html -->
<span class="ppcart-benefit-icon" aria-hidden="true"><?php echo esc_html($ppcart_demo_benefit[0]); ?></span>
<!-- /wp:html -->

<!-- wp:group {"style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1rem"},"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<h3 class="wp-block-heading" style="margin-top:0;margin-bottom:0;font-size:1rem"><?php echo esc_html($ppcart_demo_benefit[1]); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.5"},"spacing":{"margin":{"top":"0"}}}} -->
<p style="margin-top:0;font-size:0.875rem;line-height:1.5"><?php echo esc_html($ppcart_demo_benefit[2]); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --><?php endforeach; ?></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
