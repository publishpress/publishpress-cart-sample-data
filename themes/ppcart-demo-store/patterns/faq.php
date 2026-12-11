<?php
/**
 * Title: Store questions and answers
 * Slug: ppcart-demo-store/faq
 * Categories: ppcart-demo-store, text
 * Description: Common questions about buying, downloads and subscriptions.
 *
 * @package ppcart-demo-store
 */

defined('ABSPATH') || exit;

$ppcart_demo_faq = array(
    array(__('How do I get my files after I buy?', 'ppcart-demo-store'), __('Your downloads appear on the confirmation page straight after checkout, in your receipt email, and under Downloads in your account.', 'ppcart-demo-store')),
    array(__('Do I need an account to buy?', 'ppcart-demo-store'), __('No. Enter your email at checkout and an account is set up for you so you can return to your orders later.', 'ppcart-demo-store')),
    array(__('Can I pause or cancel the membership?', 'ppcart-demo-store'), __('Yes. Open your account, go to Subscriptions, and pause or cancel whenever you like.', 'ppcart-demo-store')),
    array(__('How do coaching sessions work?', 'ppcart-demo-store'), __('After you buy a coaching package you get a link to book your first video call at a time that suits you.', 'ppcart-demo-store')),
);
$ppcart_demo_faq = ppcart_demo_store_text('faq', $ppcart_demo_faq);
?>
<!-- wp:group {"metadata":{"name":"Questions"},"anchor":"faq","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained","contentSize":"760px"}} -->
<div id="faq" class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"textAlign":"center","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}}} -->
<h2 class="wp-block-heading has-text-align-center" style="margin-bottom:var(--wp--preset--spacing--50)"><?php esc_html_e('Questions, answered', 'ppcart-demo-store'); ?></h2>
<!-- /wp:heading -->
<?php foreach ($ppcart_demo_faq as $ppcart_demo_item) : ?>

<!-- wp:details {"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}}} -->
<details class="wp-block-details" style="padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)"><summary><?php echo esc_html($ppcart_demo_item[0]); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html($ppcart_demo_item[1]); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<?php endforeach; ?></div>
<!-- /wp:group -->
