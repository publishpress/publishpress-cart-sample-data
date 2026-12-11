<?php
/**
 * PublishPress Cart Demo Store functions.
 *
 * @package ppcart-demo-store
 */

defined('ABSPATH') || exit;

/**
 * Load the parent and child stylesheets.
 */
function ppcart_demo_store_enqueue_styles()
{
    wp_enqueue_style('ppcart-demo-store', get_stylesheet_uri(), array(), wp_get_theme()->get('Version'));
}
add_action('wp_enqueue_scripts', 'ppcart_demo_store_enqueue_styles');

/**
 * Add the theme stylesheet to the editor so cards look the same there.
 */
function ppcart_demo_store_editor_styles()
{
    add_editor_style('style.css');
}
add_action('after_setup_theme', 'ppcart_demo_store_editor_styles');

/**
 * Register the pattern category used by the store patterns.
 */
function ppcart_demo_store_pattern_categories()
{
    register_block_pattern_category('ppcart-demo-store', array('label' => __('Store', 'ppcart-demo-store')));
}
add_action('init', 'ppcart_demo_store_pattern_categories');

/**
 * Product post type used by PublishPress Cart.
 *
 * @return string
 */
function ppcart_demo_store_product_type()
{
    return function_exists('ppcart_live_post_type') ? ppcart_live_post_type('product') : 'ppcart_product';
}

/**
 * Product category taxonomy used by PublishPress Cart.
 *
 * @return string
 */
function ppcart_demo_store_category_taxonomy()
{
    return function_exists('ppcart_live_taxonomy') ? ppcart_live_taxonomy('product_cat') : 'ppcart_product_cat';
}

/**
 * URL of the Shop page, or the home page when there is none.
 *
 * @return string
 */
function ppcart_demo_store_shop_url()
{
    $page = get_page_by_path('shop');
    return $page instanceof WP_Post && 'publish' === $page->post_status ? get_permalink($page) : home_url('/');
}

/**
 * URL of the Cart account page, or an empty string.
 *
 * @return string
 */
function ppcart_demo_store_account_url()
{
    $page_id = absint(get_option('_ppcart_myaccount_page_id'));
    return $page_id && 'publish' === get_post_status($page_id) ? get_permalink($page_id) : '';
}

/**
 * URL of a product by slug, or the shop URL.
 *
 * @param string $slug Product slug.
 * @return string
 */
function ppcart_demo_store_product_url($slug)
{
    $product = get_page_by_path($slug, OBJECT, ppcart_demo_store_product_type());
    return $product instanceof WP_Post && 'publish' === $product->post_status ? get_permalink($product) : ppcart_demo_store_shop_url();
}

/**
 * Product categories that have products.
 *
 * @return WP_Term[]
 */
function ppcart_demo_store_categories()
{
    $taxonomy = ppcart_demo_store_category_taxonomy();
    if (! taxonomy_exists($taxonomy)) {
        return array();
    }
    $terms = get_terms(array('taxonomy' => $taxonomy, 'hide_empty' => true, 'orderby' => 'term_id'));
    return is_array($terms) ? $terms : array();
}

/**
 * First plan of a product.
 *
 * @param int $product_id Product ID.
 * @return array
 */
function ppcart_demo_store_first_plan($product_id)
{
    $meta = get_post_meta($product_id, '_' . ppcart_demo_store_product_type() . '_pay_options', true);
    if (! is_array($meta) || ! $meta) {
        $meta = get_post_meta($product_id, '_ppcart_pay_options', true);
    }
    return is_array($meta) && isset($meta[0]) && is_array($meta[0]) ? $meta[0] : array();
}

/**
 * Price text for a product, such as "$149" or "Free".
 *
 * @param int $product_id Product ID.
 * @return string
 */
function ppcart_demo_store_price($product_id)
{
    $plan = ppcart_demo_store_first_plan($product_id);
    if (! $plan) {
        return '';
    }
    $price = isset($plan['price']) ? (float) $plan['price'] : 0;
    if ('free' === ($plan['product_type'] ?? '') || $price <= 0) {
        return __('Free', 'ppcart-demo-store');
    }
    if (function_exists('ppcart_format_price')) {
        // Whole prices read better without decimals in a storefront: $149, not $149.00.
        $formatted = wp_strip_all_tags(ppcart_format_price($price, false));
        return floor($price) == $price ? preg_replace('/[.,]0+(?!\d)/', '', $formatted) : $formatted;
    }
    return '$' . number_format_i18n($price, floor($price) == $price ? 0 : 2);
}

/**
 * Short note under the price, such as "per month".
 *
 * @param int $product_id Product ID.
 * @return string
 */
function ppcart_demo_store_price_note($product_id)
{
    $plan = ppcart_demo_store_first_plan($product_id);
    if (! $plan) {
        return '';
    }
    $type = $plan['product_type'] ?? '';
    if ('recurring' === $type) {
        $interval = $plan['interval'] ?? 'month';
        /* translators: %s: billing interval such as month or year. */
        return sprintf(__('per %s, cancel anytime', 'ppcart-demo-store'), $interval);
    }
    if ('free' === $type || (float) ($plan['price'] ?? 0) <= 0) {
        return __('Instant download', 'ppcart-demo-store');
    }
    return __('One-time payment', 'ppcart-demo-store');
}

/**
 * Block bindings source for product price fields.
 *
 * Bind a paragraph's content to "ppcart-demo-store/product" with args
 * {"key":"price"} or {"key":"price_note"}.
 */
function ppcart_demo_store_register_bindings()
{
    if (! function_exists('register_block_bindings_source')) {
        return;
    }
    register_block_bindings_source('ppcart-demo-store/product', array(
        'label' => __('Cart product', 'ppcart-demo-store'),
        'uses_context' => array('postId', 'postType'),
        'get_value_callback' => function ($source_args, $block_instance) {
            $post_id = isset($block_instance->context['postId']) ? (int) $block_instance->context['postId'] : get_the_ID();
            if (! $post_id) {
                return null;
            }
            $key = isset($source_args['key']) ? $source_args['key'] : 'price';
            if ('price_note' === $key) {
                return esc_html(ppcart_demo_store_price_note($post_id));
            }
            return esc_html(ppcart_demo_store_price($post_id));
        },
    ));
}
add_action('init', 'ppcart_demo_store_register_bindings');

/**
 * A Query Loop with the class "ppcart-related" lists other products and
 * leaves out the one being viewed. The query_loop_block_query_vars filter
 * receives the inner post template block, so note the query block first.
 */
function ppcart_demo_store_mark_related_query($parsed_block)
{
    if ('core/query' === $parsed_block['blockName'] && false !== strpos($parsed_block['attrs']['className'] ?? '', 'ppcart-related')) {
        $GLOBALS['ppcart_demo_store_related_query'] = true;
    }
    return $parsed_block;
}
add_filter('render_block_data', 'ppcart_demo_store_mark_related_query');

add_filter('query_loop_block_query_vars', function ($query) {
    if (! empty($GLOBALS['ppcart_demo_store_related_query'])) {
        $GLOBALS['ppcart_demo_store_related_query'] = false;
        if (is_singular()) {
            $exclude = isset($query['post__not_in']) ? (array) $query['post__not_in'] : array();
            $exclude[] = get_queried_object_id();
            $query['post__not_in'] = $exclude;
        }
    }
    return $query;
});

/**
 * Category pills: "All products" and one per product category.
 *
 * @return string Block markup.
 */
function ppcart_demo_store_category_pills()
{
    $taxonomy = ppcart_demo_store_category_taxonomy();
    $links = array();
    $current = is_tax($taxonomy) ? '' : ' aria-current="page"';
    $links[] = '<a href="' . esc_url(ppcart_demo_store_shop_url()) . '"' . $current . '>' . esc_html__('All products', 'ppcart-demo-store') . '</a>';
    foreach (ppcart_demo_store_categories() as $term) {
        $current = is_tax($taxonomy, $term->term_id) ? ' aria-current="page"' : '';
        $links[] = '<a href="' . esc_url(get_term_link($term)) . '"' . $current . '>' . esc_html($term->name) . '</a>';
    }
    return '<!-- wp:paragraph {"className":"ppcart-category-pills","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->'
        . '<p class="ppcart-category-pills" style="margin-top:var(--wp--preset--spacing--30);display:flex;flex-wrap:wrap;gap:8px">' . implode('', $links) . '</p>'
        . '<!-- /wp:paragraph -->';
}

/**
 * Query Loop block markup for a grid of product cards.
 *
 * @param array $args {
 *     @type int    $per_page  Products to show.
 *     @type int    $columns   Grid columns.
 *     @type bool   $inherit   Use the main query (archives).
 *     @type string $class     Extra class on the query block.
 *     @type bool   $paginate  Show pagination.
 * }
 * @return string
 */
function ppcart_demo_store_product_grid($args = array())
{
    $args = wp_parse_args($args, array('per_page' => 6, 'columns' => 3, 'inherit' => false, 'class' => '', 'paginate' => false));
    $class = trim('ppcart-product-grid ' . $args['class']);
    $query = array(
        'perPage' => (int) $args['per_page'],
        'pages' => 0,
        'offset' => 0,
        'postType' => ppcart_demo_store_product_type(),
        'order' => 'asc',
        'orderBy' => 'menu_order',
        'author' => '',
        'search' => '',
        'exclude' => array(),
        'sticky' => '',
        'inherit' => (bool) $args['inherit'],
    );
    $attrs = wp_json_encode(array('queryId' => 10 + absint(crc32($class)) % 900, 'query' => $query, 'className' => $class, 'layout' => array('type' => 'default')));
    $template = wp_json_encode(array('layout' => array('type' => 'grid', 'columnCount' => (int) $args['columns'], 'minimumColumnWidth' => '17rem')));

    $no_results = __('No products are available yet. Generate the Cart sample data to fill the store.', 'ppcart-demo-store');
    $view = __('View product', 'ppcart-demo-store');

    $pagination = $args['paginate'] ? '<!-- wp:query-pagination {"paginationArrow":"arrow","layout":{"type":"flex","justifyContent":"space-between"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->' : '';

    return '<!-- wp:query ' . $attrs . ' -->
<div class="wp-block-query ' . esc_attr($class) . '"><!-- wp:post-template ' . $template . ' -->
<!-- wp:group {"className":"ppcart-product-card","style":{"border":{"radius":"20px","width":"1px","color":"var:preset|color|accent-6"},"spacing":{"padding":{"top":"12px","bottom":"var:preset|spacing|30","left":"12px","right":"12px"},"blockGap":"12px"}},"backgroundColor":"base","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group ppcart-product-card has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--accent-6);border-width:1px;border-radius:20px;padding-top:12px;padding-right:12px;padding-bottom:var(--wp--preset--spacing--30);padding-left:12px"><!-- wp:post-featured-image {"aspectRatio":"4/3","style":{"border":{"radius":"14px"}}} /-->

<!-- wp:group {"style":{"spacing":{"padding":{"left":"8px","right":"8px"},"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="padding-right:8px;padding-left:8px"><!-- wp:post-terms {"term":"' . esc_attr(ppcart_demo_store_category_taxonomy()) . '"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"large"} /-->

<!-- wp:post-excerpt {"excerptLength":18,"style":{"typography":{"lineHeight":"1.5"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"small"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ppcart-product-card-footer","style":{"spacing":{"padding":{"left":"8px","right":"8px"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group ppcart-product-card-footer" style="padding-right:8px;padding-left:8px"><!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"ppcart-product-price","metadata":{"bindings":{"content":{"source":"ppcart-demo-store/product","args":{"key":"price"}}}},"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"large"} -->
<p class="ppcart-product-price has-large-font-size" style="margin-top:0;margin-bottom:0"></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"ppcart-demo-store/product","args":{"key":"price_note"}}}},"style":{"spacing":{"margin":{"top":"0","bottom":"0"}},"typography":{"fontSize":"0.8125rem"},"color":{"text":"#1f2a29b3"}}} -->
<p class="has-text-color" style="color:#1f2a29b3;margin-top:0;margin-bottom:0;font-size:0.8125rem"></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:read-more {"content":"' . esc_attr($view) . '","style":{"border":{"radius":"999px"},"spacing":{"padding":{"top":"10px","bottom":"10px","left":"18px","right":"18px"}},"typography":{"fontSize":"0.875rem","fontWeight":"700"},"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"backgroundColor":"accent-1","textColor":"base"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>' . esc_html($no_results) . '</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results -->
' . $pagination . '</div>
<!-- /wp:query -->';
}

/**
 * Image URL for a product, falling back to an image bundled with the theme.
 *
 * @param string $slug     Product slug.
 * @param string $fallback File name in assets/images.
 * @return string
 */
function ppcart_demo_store_product_image($slug, $fallback)
{
    $product = get_page_by_path($slug, OBJECT, ppcart_demo_store_product_type());
    if ($product instanceof WP_Post && has_post_thumbnail($product)) {
        $url = get_the_post_thumbnail_url($product, 'large');
        if ($url) {
            return $url;
        }
    }
    return get_theme_file_uri('assets/images/' . $fallback);
}

/**
 * Product category and tag archives.
 *
 * Cart products are excluded from search, and WordPress builds the post type
 * list for taxonomy archives from searchable types only, so these archives
 * would otherwise be empty. Products are also listed in shop order.
 *
 * @param WP_Query $query Main query.
 */
function ppcart_demo_store_product_archives($query)
{
    if (is_admin() || ! $query->is_main_query()) {
        return;
    }
    $taxonomies = array(ppcart_demo_store_category_taxonomy(), function_exists('ppcart_live_taxonomy') ? ppcart_live_taxonomy('product_tag') : 'ppcart_product_tag');
    if ($query->is_tax($taxonomies)) {
        $query->set('post_type', ppcart_demo_store_product_type());
        $query->set('orderby', 'menu_order');
        $query->set('order', 'ASC');
    }
}
add_action('pre_get_posts', 'ppcart_demo_store_product_archives');

/**
 * Store text for the active sample data profile, or the default (creator store) text.
 *
 * @param string $key     Text key.
 * @param mixed  $default Default text.
 * @return mixed
 */
function ppcart_demo_store_text($key, $default)
{
    return function_exists('ppcart_sample_data_text') ? ppcart_sample_data_text($key, $default) : $default;
}

/**
 * Recolour the theme for the active sample data profile.
 */
function ppcart_demo_store_profile_colors()
{
    if (! function_exists('ppcart_sample_data_profile_css')) { return; }
    $css = ppcart_sample_data_profile_css('theme');
    if ($css) { wp_add_inline_style('ppcart-demo-store', $css); }
}
add_action('wp_enqueue_scripts', 'ppcart_demo_store_profile_colors', 20);
