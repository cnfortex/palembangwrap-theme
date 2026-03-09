<?php
defined('ABSPATH') || exit;

/**
 * Enqueue styles & scripts
 */
add_action('wp_enqueue_scripts', function () {

    // Parent theme style
    wp_enqueue_style(
        'parent-style',
        get_template_directory_uri() . '/style.css'
    );

    // Child theme style
    wp_enqueue_style(
        'child-style',
        get_stylesheet_uri(),
        ['parent-style']
    );

    // Car mockup CSS
    wp_enqueue_style(
        'car-mockup',
        get_stylesheet_directory_uri() . '/assets/css/car-mockup.css',
        [],
        null
    );

    // Car mockup JS
    wp_enqueue_script(
        'car-mockup',
        get_stylesheet_directory_uri() . '/assets/js/car-mockup.js',
        [],
        null,
        true
    );

    wp_localize_script('car-mockup', 'OcsAjax', [
        'url' => admin_url('admin-ajax.php'),
    ]);

    // Load sticker data for JS
    $stickers = get_posts([
        'post_type' => 'ocs_sticker',
        'posts_per_page' => -1,
        'post_status' => 'publish',
    ]);

    $data = [];

    foreach ($stickers as $sticker) {
        $img = get_the_post_thumbnail_url($sticker->ID, 'full');
        if ($img) {
            $data[] = [
                'name' => $sticker->post_title,
                'img' => $img,
            ];
        }
    }

    wp_localize_script('car-mockup', 'OcsStickers', $data);
});

/**
 * Register Gutenberg block
 */
add_action('init', function () {
    register_block_type(
        get_stylesheet_directory() . '/blocks/car-mockup'
    );
});

/**
 * Google Ads Global Site Tag - di semua halaman
 */
add_action('wp_head', function () {
    ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-17952969656"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', 'AW-17952969656');
    </script>
    <?php
});

/**
 * Google Ads Conversion Event - klik tombol WA
 */
add_action('wp_footer', function () {
    ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var waButtons = document.querySelectorAll('.shortcode_wa_button');
            waButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    gtag('event', 'conversion', {
                        'send_to': 'AW-17952969656/YHlnCJ6_pfkbELin0vBC'
                    });
                });
            });
        });
    </script>
    <?php
});

/**
 * Load modules
 */
require_once get_stylesheet_directory() . '/includes/stickers.php';
require_once get_stylesheet_directory() . '/includes/car-shortcode.php';
require_once get_stylesheet_directory() . '/includes/elementor/register-widgets.php';

/**
 * Flush rewrite rules on theme activation
 */
add_action('after_switch_theme', function () {
    flush_rewrite_rules();
});