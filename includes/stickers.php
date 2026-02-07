<?php
defined('ABSPATH') || exit;

add_action('init', function () {
    register_post_type('ocs_sticker', [
        'labels' => [
            'name'          => 'Stickers',
            'singular_name' => 'Sticker',
            'add_new_item'  => 'Add New Sticker',
            'edit_item'     => 'Edit Sticker',
        ],
        'public'        => false,
        'show_ui'       => true,
        'menu_icon'     => 'dashicons-format-image',
        'supports'      => ['title', 'thumbnail'],
        'menu_position' => 25,
    ]);
});

add_action('wp_ajax_ocs_get_stickers', 'ocs_get_stickers');
add_action('wp_ajax_nopriv_ocs_get_stickers', 'ocs_get_stickers');

function ocs_get_stickers() {

    $page = max(1, intval($_GET['page'] ?? 1));
    $search = sanitize_text_field($_GET['search'] ?? '');

    $args = [
        'post_type'      => 'ocs_sticker',
        'posts_per_page' => 12,
        'paged'          => $page,
        'post_status'    => 'publish',
        's'              => $search,
    ];

    $query = new WP_Query($args);

    $items = [];

    foreach ($query->posts as $post) {
        $img = get_the_post_thumbnail_url($post->ID, 'full');
        if ($img) {
            $items[] = [
                'name' => $post->post_title,
                'img'  => $img,
            ];
        }
    }

    wp_send_json([
        'items' => $items,
        'max'   => $query->max_num_pages,
    ]);
}
