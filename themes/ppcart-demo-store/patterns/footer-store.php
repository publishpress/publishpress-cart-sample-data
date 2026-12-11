<?php
/**
 * Title: Store footer
 * Slug: ppcart-demo-store/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 *
 * @package ppcart-demo-store
 */

defined('ABSPATH') || exit;

$ppcart_demo_account = ppcart_demo_store_account_url();
?>
<!-- wp:group {"metadata":{"name":"Store footer"},"align":"full","className":"ppcart-store-footer","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"margin":{"top":"0"}},"elements":{"link":{"color":{"text":"var:preset|color|base"}},"heading":{"color":{"text":"var:preset|color|base"}}}},"backgroundColor":"accent-3","textColor":"base","layout":{"type":"constrained","wideSize":"1240px"}} -->
<div class="wp-block-group alignfull ppcart-store-footer has-base-color has-accent-3-background-color has-text-color has-background has-link-color" style="margin-top:0;padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:site-title {"level":0,"style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}}}} /-->

<!-- wp:site-tagline {"style":{"color":{"text":"#fbf8f3bf"},"typography":{"fontSize":"0.9375rem","fontWeight":"400"}}} /-->

<!-- wp:paragraph {"style":{"color":{"text":"#fbf8f3bf"},"typography":{"fontSize":"0.9375rem"}}} -->
<p class="has-text-color" style="color:#fbf8f3bf;font-size:0.9375rem"><?php echo esc_html(ppcart_demo_store_text('footer_text', __('Courses, templates, coaching and a friendly membership for independent creators. Every purchase is delivered instantly through a secure checkout.', 'ppcart-demo-store'))); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"0.8125rem","textTransform":"uppercase","letterSpacing":"0.1em"}}} -->
<h2 class="wp-block-heading" style="font-size:0.8125rem;letter-spacing:0.1em;text-transform:uppercase"><?php esc_html_e('Shop', 'ppcart-demo-store'); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"style":{"typography":{"fontSize":"0.9375rem","lineHeight":"2"}}} -->
<ul style="font-size:0.9375rem;line-height:2" class="wp-block-list"><!-- wp:list-item -->
<li><a href="<?php echo esc_url(ppcart_demo_store_shop_url()); ?>"><?php esc_html_e('All products', 'ppcart-demo-store'); ?></a></li>
<!-- /wp:list-item -->
<?php foreach (ppcart_demo_store_categories() as $ppcart_demo_term) : ?>
<!-- wp:list-item -->
<li><a href="<?php echo esc_url(get_term_link($ppcart_demo_term)); ?>"><?php echo esc_html($ppcart_demo_term->name); ?></a></li>
<!-- /wp:list-item -->
<?php endforeach; ?></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"0.8125rem","textTransform":"uppercase","letterSpacing":"0.1em"}}} -->
<h2 class="wp-block-heading" style="font-size:0.8125rem;letter-spacing:0.1em;text-transform:uppercase"><?php esc_html_e('Help', 'ppcart-demo-store'); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"style":{"typography":{"fontSize":"0.9375rem","lineHeight":"2"}}} -->
<ul style="font-size:0.9375rem;line-height:2" class="wp-block-list"><?php if ($ppcart_demo_account) : ?><!-- wp:list-item -->
<li><a href="<?php echo esc_url($ppcart_demo_account); ?>"><?php esc_html_e('My account', 'ppcart-demo-store'); ?></a></li>
<!-- /wp:list-item -->
<?php endif; ?><!-- wp:list-item -->
<li><a href="<?php echo esc_url(home_url('/#faq')); ?>"><?php esc_html_e('Questions and answers', 'ppcart-demo-store'); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url(ppcart_demo_store_product_url(ppcart_demo_store_text('free_product', 'free-starter-guide'))); ?>"><?php echo esc_html(ppcart_demo_store_text('free_footer', __('Free starter guide', 'ppcart-demo-store'))); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"0.8125rem","textTransform":"uppercase","letterSpacing":"0.1em"}}} -->
<h2 class="wp-block-heading" style="font-size:0.8125rem;letter-spacing:0.1em;text-transform:uppercase"><?php esc_html_e('Follow', 'ppcart-demo-store'); ?></h2>
<!-- /wp:heading -->

<!-- wp:social-links {"iconColor":"base","iconColorValue":"#fbf8f3","size":"has-normal-icon-size","className":"is-style-logos-only","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}}} -->
<ul class="wp-block-social-links has-normal-icon-size has-icon-color is-style-logos-only"><!-- wp:social-link {"url":"#","service":"instagram"} /-->

<!-- wp:social-link {"url":"#","service":"youtube"} /-->

<!-- wp:social-link {"url":"#","service":"linkedin"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:separator {"align":"wide","style":{"color":{"background":"#fbf8f326"},"spacing":{"margin":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|30"}}},"className":"is-style-wide"} -->
<hr class="wp-block-separator alignwide has-text-color has-alpha-channel-opacity has-background is-style-wide" style="margin-top:var(--wp--preset--spacing--50);margin-bottom:var(--wp--preset--spacing--30);background-color:#fbf8f326;color:#fbf8f326"/>
<!-- /wp:separator -->

<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"style":{"color":{"text":"#fbf8f3bf"},"typography":{"fontSize":"0.8125rem"}}} -->
<p class="has-text-color" style="color:#fbf8f3bf;font-size:0.8125rem">© <?php echo esc_html(gmdate('Y') . ' ' . get_bloginfo('name')); ?></p>
<!-- /wp:paragraph -->

<?php if (false === stripos(get_bloginfo('name'), 'PublishPress Cart')) : // Skip the credit when the site is already named after Cart. ?><!-- wp:paragraph {"style":{"color":{"text":"#fbf8f3bf"},"typography":{"fontSize":"0.8125rem"}}} -->
<p class="has-text-color" style="color:#fbf8f3bf;font-size:0.8125rem"><?php
/* translators: %s: PublishPress Cart link. */
printf(esc_html__('Store powered by %s', 'ppcart-demo-store'), '<a href="https://publishpress.com/">PublishPress Cart</a>');
?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
