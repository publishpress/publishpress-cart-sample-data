<?php
/**
 * Store profiles: the creator store (default) and the sports store.
 *
 * The profile is chosen when sample data is generated. The store designs read
 * their text, featured products and colours from here, falling back to the
 * creator store text written where it is used.
 *
 * @package publishpress-cart-sample-data
 */

defined('ABSPATH') || exit;

if (! function_exists('ppcart_sample_data_profile')) {
    /**
     * Active store profile: "creator" or "sports".
     */
    function ppcart_sample_data_profile()
    {
        return 'sports' === get_option('ppcart_sample_data_profile') ? 'sports' : 'creator';
    }
}

if (! function_exists('ppcart_sample_data_look')) {
    /**
     * Look of the installed store design: the Store and Sports designs set their own,
     * and the Block Pages design follows the sample data.
     */
    function ppcart_sample_data_look()
    {
        $store = get_option('ppcart_sample_data_store_backup');
        if (is_array($store) && ! empty($store['store']) && ! empty($store['look'])) {
            return 'sports' === $store['look'] ? 'sports' : 'creator';
        }
        return ppcart_sample_data_profile();
    }
}

if (! function_exists('ppcart_sample_data_profiles')) {
    /**
     * Profile names for the Sample Data screen.
     *
     * @return array Profile slug => array(label, description).
     */
    function ppcart_sample_data_profiles()
    {
        return array(
            'creator' => array(__('Creator store', 'publishpress-cart-sample-data'), __('Courses, templates, workshops, coaching and a monthly membership.', 'publishpress-cart-sample-data')),
            'sports'  => array(__('Sports store', 'publishpress-cart-sample-data'), __('Training plans, strength workouts, a sports camp, coaching and a monthly club membership.', 'publishpress-cart-sample-data')),
        );
    }
}

if (! function_exists('ppcart_sample_data_sports_text')) {
    /**
     * Sports store text, keyed by where it is used.
     */
    function ppcart_sample_data_sports_text()
    {
        return array(
            'tagline'             => __('Training plans, coaching and club membership for athletes', 'publishpress-cart-sample-data'),
            'hero_product'        => 'marathon-training-plan',
            'membership_product'  => 'club-membership',
            'free_product'        => 'free-warm-up-guide',
            'hero_fallback'       => 'hero-sports.jpg',
            'membership_fallback' => 'membership-sports.jpg',
            'hero_eyebrow'        => __('For runners and athletes', 'publishpress-cart-sample-data'),
            'hero_title'          => __('Train smarter. Race faster. Enjoy every session.', 'publishpress-cart-sample-data'),
            'hero_text'           => __('Structured training plans, strength workouts, sports camps and one-on-one coaching. Buy once, start today, and train at your own pace.', 'publishpress-cart-sample-data'),
            'hero_note'           => __('Secure checkout · Instant access · Plans in your account', 'publishpress-cart-sample-data'),
            'hero_alt'            => __('Runner training on an outdoor track', 'publishpress-cart-sample-data'),
            'announcement'        => __('New here? %s and plan your first week today.', 'publishpress-cart-sample-data'),
            'announcement_link'   => __('Get the free warm-up guide', 'publishpress-cart-sample-data'),
            'benefits'            => array(
                array(__('Instant access', 'publishpress-cart-sample-data'), __('Plans and workouts unlock the moment you check out.', 'publishpress-cart-sample-data')),
                array(__('Secure checkout', 'publishpress-cart-sample-data'), __('Pay safely by card. Your details never touch this site.', 'publishpress-cart-sample-data')),
                array(__('Train at your pace', 'publishpress-cart-sample-data'), __('Keep your plans in your account and come back anytime.', 'publishpress-cart-sample-data')),
                array(__('Real coaches', 'publishpress-cart-sample-data'), __('Questions about an order? Reply to your receipt and a coach helps.', 'publishpress-cart-sample-data')),
            ),
            'membership_alt'      => __('Club members running together', 'publishpress-cart-sample-data'),
            'membership_eyebrow'  => __('The club', 'publishpress-cart-sample-data'),
            'membership_title'    => __('Train with the club, every week', 'publishpress-cart-sample-data'),
            'membership_text'     => __('Members get weekly group sessions, a new training block every month, race-day discounts and a community of athletes chasing the same goals.', 'publishpress-cart-sample-data'),
            'membership_points'   => array(
                __('Weekly group training sessions', 'publishpress-cart-sample-data'),
                __('A new training block every month', 'publishpress-cart-sample-data'),
                __('Pause or cancel from your account', 'publishpress-cart-sample-data'),
            ),
            'membership_button'   => __('Join the club', 'publishpress-cart-sample-data'),
            'faq'                 => array(
                array(__('How do I get my plan after I buy?', 'publishpress-cart-sample-data'), __('Your plan appears on the confirmation page straight after checkout, in your receipt email, and under Downloads in your account.', 'publishpress-cart-sample-data')),
                array(__('Do I need an account to buy?', 'publishpress-cart-sample-data'), __('No. Enter your email at checkout and an account is set up for you so you can return to your orders later.', 'publishpress-cart-sample-data')),
                array(__('Can I pause or cancel the club membership?', 'publishpress-cart-sample-data'), __('Yes. Open your account, go to Subscriptions, and pause or cancel whenever you like.', 'publishpress-cart-sample-data')),
                array(__('How does personal coaching work?', 'publishpress-cart-sample-data'), __('After you buy coaching you get a link to book your first video call, and your coach builds a plan around your goals and schedule.', 'publishpress-cart-sample-data')),
            ),
            'cta_text'            => __('Download the free warm-up guide. Ten minutes of drills that get you ready for any session, and it costs nothing.', 'publishpress-cart-sample-data'),
            'free_title'          => __('Not sure where to start? Get the free warm-up guide', 'publishpress-cart-sample-data'),
            'free_text'           => __('Ten minutes of drills that get you ready for any run or workout. Enter your details below and it is yours straight away.', 'publishpress-cart-sample-data'),
            'free_footer'         => __('Free warm-up guide', 'publishpress-cart-sample-data'),
            'shop_intro'          => __('Training plans, strength workouts, sports camps, coaching and club membership. Every product is delivered instantly after a secure checkout.', 'publishpress-cart-sample-data'),
            'footer_text'         => __('Training plans, coaching, camps and a friendly club for runners and athletes. Every purchase is delivered instantly through a secure checkout.', 'publishpress-cart-sample-data'),
        );
    }
}

if (! function_exists('ppcart_sample_data_text')) {
    /**
     * Text for the installed store design's look.
     *
     * @param string $key     Text key.
     * @param mixed  $default Creator store text, used for the creator profile or a missing key.
     * @return mixed
     */
    function ppcart_sample_data_text($key, $default)
    {
        if ('sports' !== ppcart_sample_data_look()) { return $default; }
        $text = ppcart_sample_data_sports_text();
        return array_key_exists($key, $text) ? $text[$key] : $default;
    }
}

if (! function_exists('ppcart_sample_data_profile_css')) {
    /**
     * CSS that recolours the store designs for the active profile.
     *
     * @param string $design "theme" or "blocks".
     */
    function ppcart_sample_data_profile_css($design)
    {
        if ('sports' !== ppcart_sample_data_look()) { return ''; }
        $colors = 'theme' === $design
            ? array('base' => '#f7f9fc', 'contrast' => '#0f172a', 'accent-1' => '#1d4ed8', 'accent-2' => '#f97316', 'accent-3' => '#0b1530', 'accent-4' => '#e3ebff', 'accent-5' => '#eaf0f8', 'accent-6' => '#0f172a26')
            : array('contrast' => '#0b1530', 'accent-5' => '#e6eefc');
        $css = '';
        foreach ($colors as $slug => $value) {
            $css .= '--wp--preset--color--' . $slug . ':' . $value . ';';
        }
        return 'body{' . $css . '}';
    }
}
