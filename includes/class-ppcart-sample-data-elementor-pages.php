<?php
/** Elementor store pages backed by the generated Cart catalog. */

defined('ABSPATH') || exit;

final class PPCart_Sample_Data_Elementor_Pages
{
    private $catalog;

    public function __construct($product_type, $category_taxonomy, $plans_meta_key)
    {
        $this->catalog = new PPCart_Sample_Data_Block_Pages($product_type, $category_taxonomy, $plans_meta_key);
    }

    public function categories()
    {
        return $this->catalog->categories();
    }

    /** Save native Elementor data; each headline, image, link and card stays editable. */
    public function save_page($page_id, $elements)
    {
        update_post_meta($page_id, '_wp_page_template', 'elementor_header_footer');
        update_post_meta($page_id, '_elementor_edit_mode', 'builder');
        update_post_meta($page_id, '_elementor_template_type', 'wp-page');
        update_post_meta($page_id, '_elementor_version', defined('ELEMENTOR_VERSION') ? ELEMENTOR_VERSION : '');
        update_post_meta($page_id, '_elementor_data', wp_slash(wp_json_encode($elements)));
        update_post_meta($page_id, '_elementor_page_settings', array('hide_title' => 'yes'));
        wp_update_post(array('ID' => $page_id, 'post_content' => wp_strip_all_tags(get_the_title($page_id))));
    }

    private function id()
    {
        return substr(md5(wp_generate_uuid4()), 0, 8);
    }

    private function container($class, $children, $extra = array())
    {
        return array('id' => $this->id(), 'elType' => 'container', 'isInner' => false,
            'settings' => array_merge(array('css_classes' => 'ppcart-el-' . $class, 'content_width' => 'full', 'flex_direction' => 'column'), $extra),
            'elements' => $children);
    }

    private function widget($type, $settings)
    {
        return array('id' => $this->id(), 'elType' => 'widget', 'widgetType' => $type, 'settings' => $settings, 'elements' => array());
    }

    private function heading($text, $level = 'h2')
    {
        return $this->widget('heading', array('title' => $text, 'header_size' => $level));
    }

    private function text($text)
    {
        return $this->widget('text-editor', array('editor' => '<p>' . esc_html($text) . '</p>'));
    }

    private function button($text, $url)
    {
        return $this->widget('button', array('text' => $text, 'link' => array('url' => esc_url_raw($url))));
    }

    private function image($post, $alt = '')
    {
        $id = get_post_thumbnail_id($post);
        if (! $id) { return null; }
        return $this->widget('image', array('image' => array('id' => $id, 'url' => wp_get_attachment_image_url($id, 'large'), 'alt' => $alt), 'image_size' => 'large', 'link_to' => 'custom', 'link' => array('url' => get_permalink($post))));
    }

    private function product_by_slug($slug)
    {
        foreach ($this->catalog->products() as $product) {
            if ($product->post_name === $slug) { return $product; }
        }
        return null;
    }

    private function product_card($product)
    {
        $children = array();
        $image = $this->image($product);
        if ($image) { $children[] = $image; }
        $children[] = $this->heading(esc_html(get_the_title($product)), 'h3');
        $children[] = $this->text($this->catalog->price($product->ID));
        $children[] = $this->text($product->post_excerpt);
        $children[] = $this->button(__('View product', 'publishpress-cart-sample-data'), get_permalink($product));
        return $this->container('product-card', $children);
    }

    private function product_grid($products)
    {
        $cards = array();
        foreach ($products as $product) { $cards[] = $this->product_card($product); }
        return $this->container('product-grid', $cards);
    }

    private function category_links($shop_id, $category_pages)
    {
        $links = array($this->button(__('All products', 'publishpress-cart-sample-data'), get_permalink($shop_id)));
        foreach ($this->categories() as $term) {
            if (! empty($category_pages[$term->term_id])) {
                $links[] = $this->button($term->name, get_permalink($category_pages[$term->term_id]));
            }
        }
        return $this->container('category-links', $links);
    }

    private function section($title, $intro, $children = array())
    {
        $elements = array($this->heading($title));
        if ($intro) { $elements[] = $this->text($intro); }
        return $this->container('section', array_merge($elements, $children));
    }

    public function home_content($shop_id, $category_pages)
    {
        $products = $this->catalog->products();
        $hero = $this->product_by_slug(ppcart_sample_data_text('hero_product', 'creator-course'));
        $member = $this->product_by_slug(ppcart_sample_data_text('membership_product', 'monthly-membership'));
        $guide = $this->product_by_slug(ppcart_sample_data_text('free_product', 'free-starter-guide'));
        $hero_text = array(
            $this->text(ppcart_sample_data_text('hero_eyebrow', __('Made for independent creators', 'publishpress-cart-sample-data'))),
            $this->heading(ppcart_sample_data_text('hero_title', __('Make something worth sharing. Sell it with confidence.', 'publishpress-cart-sample-data')), 'h1'),
            $this->text(ppcart_sample_data_text('hero_text', __('Practical courses, templates, coaching and membership to help you turn your ideas into products people love.', 'publishpress-cart-sample-data'))),
            $this->button(__('Explore the shop', 'publishpress-cart-sample-data'), get_permalink($shop_id)),
        );
        $hero_items = array($this->container('hero-copy', $hero_text));
        if ($hero && $this->image($hero)) { $hero_items[] = $this->container('hero-image', array($this->image($hero))); }
        $sections = array($this->container('hero', $hero_items));

        $benefits = ppcart_sample_data_text('benefits', array(
            array(__('Instant access', 'publishpress-cart-sample-data'), __('Downloads and lessons unlock the moment you check out.', 'publishpress-cart-sample-data')),
            array(__('Secure checkout', 'publishpress-cart-sample-data'), __('Pay safely by card.', 'publishpress-cart-sample-data')),
            array(__('Learn at your pace', 'publishpress-cart-sample-data'), __('Keep your purchases in your account.', 'publishpress-cart-sample-data')),
            array(__('Real people', 'publishpress-cart-sample-data'), __('Questions about an order? We help.', 'publishpress-cart-sample-data')),
        ));
        $benefit_cards = array();
        foreach ($benefits as $item) { $benefit_cards[] = $this->container('benefit', array($this->heading($item[0], 'h3'), $this->text($item[1]))); }
        $sections[] = $this->container('benefits', $benefit_cards);
        $sections[] = $this->section(__('Start with a bestseller', 'publishpress-cart-sample-data'), '', array($this->product_grid(array_slice($products, 0, 3))));
        $sections[] = $this->section(__('Find your next step', 'publishpress-cart-sample-data'), '', array($this->category_links($shop_id, $category_pages)));

        if ($member) {
            $member_items = array($this->heading(ppcart_sample_data_text('membership_title', __('Join a community that keeps you moving', 'publishpress-cart-sample-data'))),
                $this->text(ppcart_sample_data_text('membership_text', __('Get fresh resources, support and a place to grow every month.', 'publishpress-cart-sample-data'))),
                $this->button(ppcart_sample_data_text('membership_button', __('Explore membership', 'publishpress-cart-sample-data')), get_permalink($member)));
            $sections[] = $this->container('membership', $member_items);
        }
        if ($guide) {
            $sections[] = $this->section(
                ppcart_sample_data_text('free_title', __('Not sure where to start? Get the free starter guide', 'publishpress-cart-sample-data')),
                ppcart_sample_data_text('free_text', __('A simple first step, delivered straight to your inbox.', 'publishpress-cart-sample-data')),
                array($this->widget('shortcode', array('shortcode' => '[ppcart_form id="' . (int) $guide->ID . '"]')))
            );
        }
        return $sections;
    }

    public function shop_content($shop_id, $category_pages)
    {
        $catalog = shortcode_exists('ppcart_shop')
            ? array($this->widget('shortcode', array('shortcode' => '[ppcart_shop perpage="24" pagination="numbers"]')))
            : array($this->product_grid($this->catalog->products()));
        return array(
            $this->container('page-intro', array($this->heading(__('The shop', 'publishpress-cart-sample-data'), 'h1'), $this->text(ppcart_sample_data_text('shop_intro', __('Courses, templates, coaching and membership for independent creators.', 'publishpress-cart-sample-data'))))),
            $this->category_links($shop_id, $category_pages),
            $this->section(__('All products', 'publishpress-cart-sample-data'), '', $catalog),
        );
    }

    public function category_content($term, $shop_id, $category_pages)
    {
        $products = array();
        foreach ($this->catalog->products() as $product) {
            if (has_term($term->term_id, $term->taxonomy, $product)) { $products[] = $product; }
        }
        $catalog = shortcode_exists('ppcart_shop')
            ? array($this->widget('shortcode', array('shortcode' => '[ppcart_shop categories="' . (int) $term->term_id . '" perpage="24" pagination="numbers"]')))
            : array($this->product_grid($products));
        return array(
            $this->container('page-intro', array($this->heading($term->name, 'h1'), $this->text($term->description))),
            $this->category_links($shop_id, $category_pages),
            $this->section(__('Explore products', 'publishpress-cart-sample-data'), '', $catalog),
        );
    }

    private function store_page_content($title, $intro, $shortcode, $class)
    {
        return array(
            $this->container('page-intro', array($this->heading($title, 'h1'), $this->text($intro))),
            $this->container($class, array($this->widget('shortcode', array('shortcode' => $shortcode)))),
        );
    }

    public function cart_content()
    {
        return $this->store_page_content(__('Your cart', 'publishpress-cart-sample-data'), __('Review your products before checkout.', 'publishpress-cart-sample-data'), '[ppcart_cart]', 'cart-page');
    }

    public function checkout_content()
    {
        return $this->store_page_content(__('Checkout', 'publishpress-cart-sample-data'), __('Complete your order securely.', 'publishpress-cart-sample-data'), '[ppcart_cart_checkout]', 'cart-checkout-page');
    }

    public function confirmation_content()
    {
        return $this->store_page_content(__('Order confirmation', 'publishpress-cart-sample-data'), __('Your order details are below.', 'publishpress-cart-sample-data'), '[ppcart_sample_confirmation]', 'confirmation-page');
    }

    /** A native Elementor checkout layout for one generated Cart product. */
    public function product_content($product, $shop_id)
    {
        $image = $this->image($product);
        $details = array();
        if ($image) { $details[] = $image; }
        $details[] = $this->widget('text-editor', array('editor' => wp_kses_post($product->post_content)));
        if ($shop_id) { $details[] = $this->button(__('Back to the shop', 'publishpress-cart-sample-data'), get_permalink($shop_id)); }

        $checkout = array(
            $this->heading(__('Secure checkout', 'publishpress-cart-sample-data'), 'h2'),
            $this->widget('shortcode', array('shortcode' => '[ppcart_form id="' . (int) $product->ID . '"]')),
        );

        return array(
            $this->container('page-intro', array(
                $this->text(__('Instant access after checkout', 'publishpress-cart-sample-data')),
                $this->heading(esc_html(get_the_title($product)), 'h1'),
                $this->text($product->post_excerpt),
            )),
            $this->container('checkout-layout', array(
                $this->container('checkout-details', $details),
                $this->container('checkout-form', $checkout),
            )),
        );
    }

    public function account_content()
    {
        return array(
            $this->container('page-intro', array(
                $this->heading(__('My account', 'publishpress-cart-sample-data'), 'h1'),
                $this->text(__('Your orders, downloads and subscriptions in one place.', 'publishpress-cart-sample-data')),
            )),
            $this->container('account', array($this->widget('shortcode', array('shortcode' => '[ppcart_account]')))),
        );
    }
}
