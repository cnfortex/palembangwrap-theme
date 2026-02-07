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
