<?php
/**
 * Title: Store hero
 * Slug: ppcart-demo-store/hero
 * Categories: ppcart-demo-store, banner
 * Description: Headline, two buttons and a featured product image with its price.
 *
 * @package ppcart-demo-store
 */

defined('ABSPATH') || exit;

$ppcart_demo_course = get_page_by_path(ppcart_demo_store_text('hero_product', 'creator-course'), OBJECT, ppcart_demo_store_product_type());
$ppcart_demo_course_price = $ppcart_demo_course instanceof WP_Post ? ppcart_demo_store_price($ppcart_demo_course->ID) : '';
$ppcart_demo_image = ppcart_demo_store_product_image(ppcart_demo_store_text('hero_product', 'creator-course'), ppcart_demo_store_text('hero_fallback', 'hero.jpg'));
?>
<!-- wp:group {"metadata":{"name":"Hero"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"accent-5","layout":{"type":"constrained","wideSize":"1240px"}} -->
<div class="wp-block-group alignfull has-accent-5-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--40)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|70","top":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"52%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:52%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"0.8125rem","fontWeight":"700","textTransform":"uppercase","letterSpacing":"0.12em"}},"textColor":"accent-1"} -->
<p class="has-accent-1-color has-text-color" style="font-size:0.8125rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase"><?php echo esc_html(ppcart_demo_store_text('hero_eyebrow', __('For independent creators', 'ppcart-demo-store'))); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<h1 class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--30)"><?php echo esc_html(ppcart_demo_store_text('hero_title', __('Learn the skills. Use the tools. Grow your creative business.', 'ppcart-demo-store'))); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.1875rem","lineHeight":"1.6"}}} -->
<p style="font-size:1.1875rem;line-height:1.6"><?php echo esc_html(ppcart_demo_store_text('hero_text', __('Step-by-step courses, ready-to-use templates, live workshops and one-on-one coaching. Buy once, get instant access, and learn at your own pace.', 'ppcart-demo-store'))); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url(ppcart_demo_store_shop_url()); ?>"><?php esc_html_e('Browse the shop', 'ppcart-demo-store'); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url(ppcart_demo_store_product_url(ppcart_demo_store_text('free_product', 'free-starter-guide'))); ?>"><?php esc_html_e('Get the free guide', 'ppcart-demo-store'); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem"},"spacing":{"margin":{"top":"var:preset|spacing|30"}},"color":{"text":"#1f2a29b3"}}} -->
<p class="has-text-color" style="color:#1f2a29b3;margin-top:var(--wp--preset--spacing--30);font-size:0.875rem"><?php echo esc_html(ppcart_demo_store_text('hero_note', __('Secure checkout · Instant access · Downloads in your account', 'ppcart-demo-store'))); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"48%","className":"ppcart-hero-media"} -->
<div class="wp-block-column is-vertically-aligned-center ppcart-hero-media" style="flex-basis:48%"><!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"large","style":{"border":{"radius":"24px"}}} -->
<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url($ppcart_demo_image); ?>" alt="<?php echo esc_attr(ppcart_demo_store_text('hero_alt', __('Course lessons on a laptop in a home studio', 'ppcart-demo-store'))); ?>" style="border-radius:24px;aspect-ratio:1;object-fit:cover"/></figure>
<!-- /wp:image -->
<?php if ($ppcart_demo_course instanceof WP_Post) : ?>

<!-- wp:group {"className":"ppcart-hero-badge","style":{"border":{"radius":"16px"},"spacing":{"padding":{"top":"14px","bottom":"14px","left":"18px","right":"18px"},"blockGap":"2px"}},"backgroundColor":"base","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group ppcart-hero-badge has-base-background-color has-background" style="border-radius:16px;padding-top:14px;padding-right:18px;padding-bottom:14px;padding-left:18px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"0.75rem","fontWeight":"700","textTransform":"uppercase","letterSpacing":"0.08em"}},"textColor":"accent-1"} -->
<p class="has-accent-1-color has-text-color" style="font-size:0.75rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase"><?php esc_html_e('Bestseller', 'ppcart-demo-store'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}}} -->
<p style="font-weight:700"><a href="<?php echo esc_url(get_permalink($ppcart_demo_course)); ?>"><?php echo esc_html(get_the_title($ppcart_demo_course)); ?></a> · <?php echo esc_html($ppcart_demo_course_price); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php endif; ?></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
