<?php
/** Render the generated Elementor checkout design at its Cart product URL. */

defined('ABSPATH') || exit;

$ppcart_elementor_page_id = absint(get_post_meta(get_queried_object_id(), '_ppcart_sample_data_elementor_page', true));

get_header();
?>
<main id="content" class="site-main ppcart-el-checkout-page">
    <?php echo \Elementor\Plugin::$instance->frontend->get_builder_content_for_display($ppcart_elementor_page_id, true); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor renders trusted page widgets and the Cart checkout form. ?>
</main>
<?php
get_footer();
