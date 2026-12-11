<?php
/**
 * Title: Membership highlight
 * Slug: ppcart-demo-store/membership-band
 * Categories: ppcart-demo-store, call-to-action
 * Description: A dark band that promotes the monthly membership.
 *
 * @package ppcart-demo-store
 */

defined('ABSPATH') || exit;

$ppcart_demo_member = get_page_by_path(ppcart_demo_store_text('membership_product', 'monthly-membership'), OBJECT, ppcart_demo_store_product_type());
$ppcart_demo_price = $ppcart_demo_member instanceof WP_Post ? ppcart_demo_store_price($ppcart_demo_member->ID) : '';
$ppcart_demo_url = ppcart_demo_store_product_url(ppcart_demo_store_text('membership_product', 'monthly-membership'));
$ppcart_demo_points = ppcart_demo_store_text('membership_points', array(__('New templates added every month', 'ppcart-demo-store'), __('Live Q&A sessions with replays', 'ppcart-demo-store'), __('Pause or cancel from your account', 'ppcart-demo-store')));
?>
<!-- wp:group {"metadata":{"name":"Membership"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"margin":{"top":"0","bottom":"0"}},"elements":{"heading":{"color":{"text":"var:preset|color|base"}},"link":{"color":{"text":"var:preset|color|base"}}}},"backgroundColor":"accent-1","textColor":"base","layout":{"type":"constrained","wideSize":"1240px"}} -->
<div class="wp-block-group alignfull has-base-color has-accent-1-background-color has-text-color has-background has-link-color" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--40)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|70","top":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%"><!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"large","style":{"border":{"radius":"24px"}}} -->
<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url(ppcart_demo_store_product_image(ppcart_demo_store_text('membership_product', 'monthly-membership'), ppcart_demo_store_text('membership_fallback', 'membership.jpg'))); ?>" alt="<?php echo esc_attr(ppcart_demo_store_text('membership_alt', __('Creative professionals working together', 'ppcart-demo-store'))); ?>" style="border-radius:24px;aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"0.8125rem","fontWeight":"700","textTransform":"uppercase","letterSpacing":"0.12em"},"color":{"text":"#f6b8a6"}}} -->
<p class="has-text-color" style="color:#f6b8a6;font-size:0.8125rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase"><?php echo esc_html(ppcart_demo_store_text('membership_eyebrow', __('The membership', 'ppcart-demo-store'))); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}}}} -->
<h2 class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--20)"><?php echo esc_html(ppcart_demo_store_text('membership_title', __('Everything new, every month, in one place', 'ppcart-demo-store'))); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html(ppcart_demo_store_text('membership_text', __('Members get each new template pack, a monthly live Q&A, the full replay library and a community of creators working on the same problems.', 'ppcart-demo-store'))); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"ppcart-check-list"} -->
<ul class="wp-block-list ppcart-check-list"><!-- wp:list-item -->
<li><?php echo esc_html($ppcart_demo_points[0]); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html($ppcart_demo_points[1]); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html($ppcart_demo_points[2]); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:button {"backgroundColor":"base","textColor":"accent-3"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-accent-3-color has-base-background-color has-text-color has-background wp-element-button" href="<?php echo esc_url($ppcart_demo_url); ?>"><?php
if ($ppcart_demo_price) {
    /* translators: %s: monthly price. */
    printf(esc_html__('Join for %s a month', 'ppcart-demo-store'), esc_html($ppcart_demo_price));
} else {
    echo esc_html(ppcart_demo_store_text('membership_button', __('Join the membership', 'ppcart-demo-store')));
}
?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
