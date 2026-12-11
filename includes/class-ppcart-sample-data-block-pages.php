<?php
/**
 * Block pages design: store pages built from core blocks and the Cart
 * checkout block, shown with the default theme's own templates.
 *
 * @package publishpress-cart-sample-data
 */

defined('ABSPATH') || exit;

final class PPCart_Sample_Data_Block_Pages
{
    /** @var string Product post type. */
    private $product_type;

    /** @var string Product category taxonomy. */
    private $category_taxonomy;

    /** @var string Meta key holding a product's payment plans. */
    private $plans_meta_key;

    public function __construct($product_type, $category_taxonomy, $plans_meta_key)
    {
        $this->product_type = $product_type;
        $this->category_taxonomy = $category_taxonomy;
        $this->plans_meta_key = $plans_meta_key;
    }

    /**
     * Published products in shop order.
     *
     * @return WP_Post[]
     */
    public function products()
    {
        return get_posts(array('post_type' => $this->product_type, 'post_status' => 'publish', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC'));
    }

    /**
     * Product categories that have products, in creation order.
     *
     * @return WP_Term[]
     */
    public function categories()
    {
        $terms = get_terms(array('taxonomy' => $this->category_taxonomy, 'hide_empty' => true, 'orderby' => 'term_id'));
        return is_array($terms) ? $terms : array();
    }

    /**
     * Price text such as "$149" or "Free" for a product's first plan.
     */
    public function price($product_id)
    {
        $plans = get_post_meta($product_id, $this->plans_meta_key, true);
        $plan = is_array($plans) && isset($plans[0]) && is_array($plans[0]) ? $plans[0] : array();
        if (! $plan) { return ''; }
        $price = (float) ($plan['price'] ?? 0);
        if ('free' === ($plan['product_type'] ?? '') || $price <= 0) { return __('Free', 'publishpress-cart-sample-data'); }
        $text = function_exists('ppcart_format_price') ? wp_strip_all_tags(ppcart_format_price($price, false)) : '$' . number_format_i18n($price, 2);
        if (floor($price) == $price) { $text = preg_replace('/[.,]0+(?!\d)/', '', $text); }
        if ('recurring' === ($plan['product_type'] ?? '')) {
            /* translators: %s: price. */
            $text = sprintf(__('%s / month', 'publishpress-cart-sample-data'), $text);
        }
        return $text;
    }

    private function image($product, $size = 'large')
    {
        $url = $product instanceof WP_Post ? get_the_post_thumbnail_url($product, $size) : '';
        return $url ? $url : '';
    }

    private function product_by_slug($products, $slug)
    {
        foreach ($products as $product) {
            if ($product->post_name === $slug) { return $product; }
        }
        return $products ? $products[0] : null;
    }

    /**
     * Shop and category page grid: a core Query Loop of products.
     *
     * @param int $term_id Limit to one product category, or 0 for all.
     */
    public function product_grid($term_id = 0)
    {
        $query = array('perPage' => 12, 'pages' => 0, 'offset' => 0, 'postType' => $this->product_type, 'order' => 'asc', 'orderBy' => 'menu_order', 'author' => '', 'search' => '', 'exclude' => array(), 'sticky' => '', 'inherit' => false);
        if ($term_id) { $query['taxQuery'] = array($this->category_taxonomy => array((int) $term_id)); }
        $attrs = wp_json_encode(array('queryId' => 1, 'query' => $query, 'align' => 'wide', 'layout' => array('type' => 'default')));
        return '<!-- wp:query ' . $attrs . ' -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3"} /-->

<!-- wp:post-terms {"term":"' . esc_attr($this->category_taxonomy) . '","fontSize":"small"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}}}} /-->

<!-- wp:post-excerpt {"excerptLength":20} /-->

<!-- wp:read-more {"content":"' . esc_attr__('View product', 'publishpress-cart-sample-data') . '"} /-->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>' . esc_html__('No products found.', 'publishpress-cart-sample-data') . '</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->';
    }

    /**
     * Buttons linking the Shop page and each category page.
     *
     * @param int   $shop_id        Shop page ID.
     * @param array $category_pages Term ID => page ID.
     */
    public function category_buttons($shop_id, $category_pages)
    {
        $html = '<!-- wp:buttons {"align":"wide"} -->
<div class="wp-block-buttons alignwide"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="' . esc_url(get_permalink($shop_id)) . '">' . esc_html__('All products', 'publishpress-cart-sample-data') . '</a></div>
<!-- /wp:button -->';
        foreach ($this->categories() as $term) {
            if (empty($category_pages[$term->term_id])) { continue; }
            $html .= '

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="' . esc_url(get_permalink($category_pages[$term->term_id])) . '">' . esc_html($term->name) . '</a></div>
<!-- /wp:button -->';
        }
        return $html . '</div>
<!-- /wp:buttons -->';
    }

    public function shop_content($shop_id, $category_pages)
    {
        return '<!-- wp:paragraph -->
<p>' . esc_html(ppcart_sample_data_text('shop_intro', __('Courses, templates, coaching and membership for independent creators. Every product is delivered instantly after a secure checkout.', 'publishpress-cart-sample-data'))) . '</p>
<!-- /wp:paragraph -->

' . $this->category_buttons($shop_id, $category_pages) . '

<!-- wp:spacer {"height":"var:preset|spacing|40"} -->
<div style="height:var(--wp--preset--spacing--40)" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

' . $this->product_grid();
    }

    public function category_content($term, $shop_id, $category_pages)
    {
        return ($term->description ? '<!-- wp:paragraph -->
<p>' . esc_html($term->description) . '</p>
<!-- /wp:paragraph -->

' : '') . $this->category_buttons($shop_id, $category_pages) . '

<!-- wp:spacer {"height":"var:preset|spacing|40"} -->
<div style="height:var(--wp--preset--spacing--40)" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

' . $this->product_grid($term->term_id);
    }

    /**
     * Home page: hero, benefits, best sellers, category tiles, free guide checkout and questions.
     *
     * @param int   $shop_id        Shop page ID.
     * @param array $category_pages Term ID => page ID.
     */
    public function home_content($shop_id, $category_pages)
    {
        $products = $this->products();
        $shop_url = get_permalink($shop_id);
        $hero = $this->product_by_slug($products, ppcart_sample_data_text('hero_product', 'creator-course'));
        $guide = $this->product_by_slug($products, ppcart_sample_data_text('free_product', 'free-starter-guide'));
        $guide_url = $guide ? get_permalink($guide) : $shop_url;

        $html = '<!-- wp:group {"metadata":{"name":"Hero"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"backgroundColor":"accent-5","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-accent-5-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading {"level":1,"className":"is-style-text-display"} -->
<h1 class="wp-block-heading is-style-text-display">' . esc_html(ppcart_sample_data_text('hero_title', __('Learn the skills. Use the tools. Grow your creative business.', 'publishpress-cart-sample-data'))) . '</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>' . esc_html(ppcart_sample_data_text('hero_text', __('Step-by-step courses, ready-to-use templates, live workshops and one-on-one coaching. Buy once, get instant access, and learn at your own pace.', 'publishpress-cart-sample-data'))) . '</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="' . esc_url($shop_url) . '">' . esc_html__('Browse the shop', 'publishpress-cart-sample-data') . '</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="' . esc_url($guide_url) . '">' . esc_html__('Get the free guide', 'publishpress-cart-sample-data') . '</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->';
        if ($hero && $this->image($hero)) {
            $html .= '

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"large","linkDestination":"custom"} -->
<figure class="wp-block-image size-large"><a href="' . esc_url(get_permalink($hero)) . '"><img src="' . esc_url($this->image($hero)) . '" alt="' . esc_attr(get_post_meta(get_post_thumbnail_id($hero), '_wp_attachment_image_alt', true)) . '" style="aspect-ratio:1;object-fit:cover"/></a></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->';
        }
        $html .= '</div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

' . $this->benefits() . '

' . $this->bestsellers(array_slice($products, 0, 3), $shop_url) . '

' . $this->category_tiles($category_pages);

        if ($guide) {
            $html .= '

<!-- wp:group {"metadata":{"name":"Free guide checkout"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"backgroundColor":"accent-5","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-accent-5-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading -->
<h2 class="wp-block-heading">' . esc_html(ppcart_sample_data_text('free_title', __('Not sure where to start? Get the free starter guide', 'publishpress-cart-sample-data'))) . '</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>' . esc_html(ppcart_sample_data_text('free_text', __('It walks you through planning your first product in an afternoon. Enter your details below and it is yours straight away.', 'publishpress-cart-sample-data'))) . '</p>
<!-- /wp:paragraph -->

<!-- wp:publishpress-cart/checkout-form {"pid":"' . (int) $guide->ID . '","styleSettings":{"density":"compact"}} /--></div>
<!-- /wp:group -->';
        }

        return $html . '

' . $this->faq();
    }

    private function benefits()
    {
        $items = array(
            array(__('Instant access', 'publishpress-cart-sample-data'), __('Downloads and lessons unlock the moment you check out.', 'publishpress-cart-sample-data')),
            array(__('Secure checkout', 'publishpress-cart-sample-data'), __('Pay safely by card. Your details never touch this site.', 'publishpress-cart-sample-data')),
            array(__('Learn at your pace', 'publishpress-cart-sample-data'), __('Keep your purchases in your account and come back anytime.', 'publishpress-cart-sample-data')),
            array(__('Real people', 'publishpress-cart-sample-data'), __('Questions about an order? Reply to your receipt and we help.', 'publishpress-cart-sample-data')),
        );
        $items = ppcart_sample_data_text('benefits', $items);
        $html = '<!-- wp:columns {"metadata":{"name":"Benefits"},"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|30"}}}} -->
<div class="wp-block-columns alignwide" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--30)">';
        foreach ($items as $item) {
            $html .= '<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size">' . esc_html($item[0]) . '</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">' . esc_html($item[1]) . '</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

';
        }
        return $html . '</div>
<!-- /wp:columns -->';
    }

    private function bestsellers($products, $shop_url)
    {
        if (! $products) { return ''; }
        $html = '<!-- wp:group {"metadata":{"name":"Bestsellers"},"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading -->
<h2 class="wp-block-heading">' . esc_html__('Start with a bestseller', 'publishpress-cart-sample-data') . '</h2>
<!-- /wp:heading -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns">';
        foreach ($products as $product) {
            $url = get_permalink($product);
            $html .= '<!-- wp:column -->
<div class="wp-block-column">' . ($this->image($product) ? '<!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"large","linkDestination":"custom"} -->
<figure class="wp-block-image size-large"><a href="' . esc_url($url) . '"><img src="' . esc_url($this->image($product)) . '" alt="" style="aspect-ratio:4/3;object-fit:cover"/></a></figure>
<!-- /wp:image -->

' : '') . '<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="' . esc_url($url) . '">' . esc_html(get_the_title($product)) . '</a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}}} -->
<p style="font-weight:700">' . esc_html($this->price($product->ID)) . '</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">' . esc_html($product->post_excerpt) . '</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="' . esc_url($url) . '">' . esc_html__('View product', 'publishpress-cart-sample-data') . '</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

';
        }
        return $html . '</div>
<!-- /wp:columns -->

<!-- wp:paragraph -->
<p><a href="' . esc_url($shop_url) . '">' . esc_html__('View all products →', 'publishpress-cart-sample-data') . '</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->';
    }

    private function category_tiles($category_pages)
    {
        $terms = $this->categories();
        if (! $terms) { return ''; }
        $html = '<!-- wp:group {"metadata":{"name":"Shop by category"},"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading -->
<h2 class="wp-block-heading">' . esc_html__('Shop by category', 'publishpress-cart-sample-data') . '</h2>
<!-- /wp:heading -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns">';
        foreach ($terms as $term) {
            $posts = get_posts(array('post_type' => $this->product_type, 'posts_per_page' => 1, 'orderby' => 'menu_order', 'order' => 'DESC', 'tax_query' => array(array('taxonomy' => $term->taxonomy, 'terms' => $term->term_id)))); // phpcs:ignore WordPress.DB.SlowDBQuery
            $img = $posts ? $this->image($posts[0]) : '';
            $url = ! empty($category_pages[$term->term_id]) ? get_permalink($category_pages[$term->term_id]) : '';
            $html .= '<!-- wp:column -->
<div class="wp-block-column"><!-- wp:cover {"url":"' . esc_url($img) . '","dimRatio":60,"overlayColor":"accent-3","minHeight":300,"contentPosition":"bottom left","isDark":true,"style":{"border":{"radius":"10px"}}} -->
<div class="wp-block-cover is-dark has-custom-content-position is-position-bottom-left" style="border-radius:10px;min-height:300px"><span aria-hidden="true" class="wp-block-cover__background has-accent-3-background-color has-background-dim-60 has-background-dim"></span>' . ($img ? '<img class="wp-block-cover__image-background" alt="" src="' . esc_url($img) . '" data-object-fit="cover"/>' : '') . '<div class="wp-block-cover__inner-container"><!-- wp:heading {"level":3,"style":{"elements":{"link":{"color":{"text":"#ffffff"}}},"color":{"text":"#ffffff"}}} -->
<h3 class="wp-block-heading has-text-color has-link-color" style="color:#ffffff">' . ($url ? '<a href="' . esc_url($url) . '">' . esc_html($term->name) . '</a>' : esc_html($term->name)) . '</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"color":{"text":"#ffffff"}},"fontSize":"small"} -->
<p class="has-text-color has-small-font-size" style="color:#ffffff">' . esc_html($term->description) . '</p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column -->

';
        }
        return $html . '</div>
<!-- /wp:columns --></div>
<!-- /wp:group -->';
    }

    private function faq()
    {
        $items = array(
            array(__('How do I get my files after I buy?', 'publishpress-cart-sample-data'), __('Your downloads appear on the confirmation page straight after checkout, in your receipt email, and under Downloads in your account.', 'publishpress-cart-sample-data')),
            array(__('Can I pause or cancel the membership?', 'publishpress-cart-sample-data'), __('Yes. Open your account, go to Subscriptions, and pause or cancel whenever you like.', 'publishpress-cart-sample-data')),
            array(__('How do coaching sessions work?', 'publishpress-cart-sample-data'), __('After you buy a coaching package you get a link to book your first video call at a time that suits you.', 'publishpress-cart-sample-data')),
        );
        $items = ppcart_sample_data_text('faq', $items);
        $html = '<!-- wp:group {"metadata":{"name":"Questions"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:heading -->
<h2 class="wp-block-heading">' . esc_html__('Questions, answered', 'publishpress-cart-sample-data') . '</h2>
<!-- /wp:heading -->';
        foreach ($items as $item) {
            $html .= '

<!-- wp:details -->
<details class="wp-block-details"><summary>' . esc_html($item[0]) . '</summary><!-- wp:paragraph -->
<p>' . esc_html($item[1]) . '</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->';
        }
        return $html . '</div>
<!-- /wp:group -->';
    }
}
