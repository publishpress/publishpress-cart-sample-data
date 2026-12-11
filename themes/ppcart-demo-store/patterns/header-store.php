<?php
/**
 * Title: Store header
 * Slug: ppcart-demo-store/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 *
 * @package ppcart-demo-store
 */

defined('ABSPATH') || exit;

$ppcart_demo_nav_id = absint(get_option('ppcart_demo_store_navigation_id'));
$ppcart_demo_account = ppcart_demo_store_account_url();
$ppcart_demo_guide = ppcart_demo_store_product_url(ppcart_demo_store_text('free_product', 'free-starter-guide'));

if ($ppcart_demo_nav_id && 'wp_navigation' === get_post_type($ppcart_demo_nav_id)) {
    $ppcart_demo_nav = '<!-- wp:navigation {"ref":' . $ppcart_demo_nav_id . ',"overlayBackgroundColor":"base","overlayTextColor":"contrast","layout":{"type":"flex","justifyContent":"center"},"ariaLabel":"' . esc_attr__('Shop', 'ppcart-demo-store') . '"} /-->';
} else {
    $ppcart_demo_links = '<!-- wp:navigation-link {"label":"' . esc_attr__('Shop all', 'ppcart-demo-store') . '","url":"' . esc_url(ppcart_demo_store_shop_url()) . '","kind":"custom"} /-->';
    foreach (ppcart_demo_store_categories() as $ppcart_demo_term) {
        $ppcart_demo_links .= '<!-- wp:navigation-link {"label":"' . esc_attr($ppcart_demo_term->name) . '","url":"' . esc_url(get_term_link($ppcart_demo_term)) . '","kind":"custom"} /-->';
    }
    $ppcart_demo_nav = '<!-- wp:navigation {"overlayBackgroundColor":"base","overlayTextColor":"contrast","layout":{"type":"flex","justifyContent":"center"},"ariaLabel":"' . esc_attr__('Shop', 'ppcart-demo-store') . '"} -->' . $ppcart_demo_links . '<!-- /wp:navigation -->';
}
?>
<!-- wp:group {"metadata":{"name":"Announcement"},"className":"ppcart-store-announcement","style":{"spacing":{"padding":{"top":"10px","bottom":"10px","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}},"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"backgroundColor":"accent-1","textColor":"base","layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-group ppcart-store-announcement has-base-color has-accent-1-background-color has-text-color has-background has-link-color" style="padding-top:10px;padding-right:var(--wp--preset--spacing--30);padding-bottom:10px;padding-left:var(--wp--preset--spacing--30)"><!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"0.875rem","fontWeight":"600"}}} -->
<p class="has-text-align-center" style="font-size:0.875rem;font-weight:600"><?php
/* translators: %s: link to the free starter guide. */
printf(esc_html(ppcart_demo_store_text('announcement', __('New here? %s and start your first project today.', 'ppcart-demo-store'))), '<a href="' . esc_url($ppcart_demo_guide) . '">' . esc_html(ppcart_demo_store_text('announcement_link', __('Get the free starter guide', 'ppcart-demo-store'))) . '</a>');
?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Store header"},"align":"full","className":"ppcart-store-header","style":{"spacing":{"padding":{"top":"18px","bottom":"18px","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"border":{"bottom":{"color":"var:preset|color|accent-6","width":"1px"}}},"layout":{"type":"constrained","wideSize":"1240px"}} -->
<div class="wp-block-group alignfull ppcart-store-header" style="border-bottom-color:var(--wp--preset--color--accent-6);border-bottom-width:1px;padding-top:18px;padding-right:var(--wp--preset--spacing--40);padding-bottom:18px;padding-left:var(--wp--preset--spacing--40)"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><?php if (has_custom_logo()) : ?><!-- wp:site-logo {"width":40} /-->

<?php else : ?><!-- wp:html -->
<a class="ppcart-store-brand-mark" href="<?php echo esc_url(home_url('/')); ?>" aria-hidden="true" tabindex="-1"><?php echo esc_html(function_exists('mb_substr') ? mb_substr(get_bloginfo('name'), 0, 1) : substr(get_bloginfo('name'), 0, 1)); ?></a>
<!-- /wp:html -->

<?php endif; ?><!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->

<?php echo $ppcart_demo_nav; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped values above. ?>

<!-- wp:group {"className":"ppcart-store-header-actions","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group ppcart-store-header-actions"><?php if ($ppcart_demo_account) : ?><!-- wp:paragraph {"className":"ppcart-store-account","fontSize":"small"} -->
<p class="ppcart-store-account has-small-font-size"><a href="<?php echo esc_url($ppcart_demo_account); ?>"><?php esc_html_e('My account', 'ppcart-demo-store'); ?></a></p>
<!-- /wp:paragraph -->

<?php endif; ?><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"style":{"spacing":{"padding":{"top":"10px","bottom":"10px","left":"20px","right":"20px"}}}} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url(ppcart_demo_store_shop_url()); ?>" style="padding-top:10px;padding-right:20px;padding-bottom:10px;padding-left:20px"><?php esc_html_e('Shop now', 'ppcart-demo-store'); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
