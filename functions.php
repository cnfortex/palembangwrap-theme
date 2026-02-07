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
        'post_type'      => 'ocs_sticker',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
    ]);

    $data = [];

    foreach ($stickers as $sticker) {
        $img = get_the_post_thumbnail_url($sticker->ID, 'full');
        if ($img) {
            $data[] = [
                'name' => $sticker->post_title,
                'img'  => $img,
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
 * Load modules
 */
require_once get_stylesheet_directory() . '/includes/stickers.php';
require_once get_stylesheet_directory() . '/includes/car-shortcode.php';
