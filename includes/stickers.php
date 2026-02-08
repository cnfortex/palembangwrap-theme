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

function ocs_get_stickers()
{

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
        $img  = get_the_post_thumbnail_url($post->ID, 'full');
        $hex  = get_post_meta($post->ID, '_ocs_hex', true);
        $mode = get_post_meta($post->ID, '_ocs_mode', true) ?: 'auto';

        $items[] = [
            'name' => $post->post_title,
            'img'  => $img, // bisa null
            'hex'  => $hex,
            'mode' => $mode
        ];
    }

    wp_send_json([
        'items' => $items,
        'max'   => $query->max_num_pages,
    ]);
}

/**
 * Meta Box for Sticker Extra Fields
 */
add_action('add_meta_boxes', function () {
    add_meta_box(
        'ocs_sticker_meta',
        'Sticker Options',
        'ocs_sticker_meta_box_html',
        'ocs_sticker',
        'normal',
        'default'
    );
});

function ocs_sticker_meta_box_html($post)
{
    $hex  = get_post_meta($post->ID, '_ocs_hex', true);
    $mode = get_post_meta($post->ID, '_ocs_mode', true) ?: 'auto';

    wp_nonce_field('ocs_sticker_meta_save', 'ocs_sticker_meta_nonce');
?>

    <style>
        .ocs-field {
            margin-bottom: 15px;
        }
    </style>

    <div class="ocs-field">
        <label><strong>Hex Color (Optional)</strong></label><br>
        <input type="text" name="ocs_hex" value="<?php echo esc_attr($hex); ?>" placeholder="#FFCC00" style="width:200px;">
    </div>

    <div class="ocs-field">
        <label><strong>Display Mode</strong></label><br>
        <select name="ocs_mode" style="width:200px;">
            <option value="auto" <?php selected($mode, 'auto'); ?>>Auto</option>
            <option value="image" <?php selected($mode, 'image'); ?>>Use Image</option>
            <option value="hex" <?php selected($mode, 'hex'); ?>>Use Hex</option>
        </select>
    </div>

    <p>Jika mode = <strong>auto</strong> maka otomatis memakai gambar jika ada, jika tidak maka hex.</p>

<?php
}

add_action('save_post', function ($post_id) {
    if (
        !isset($_POST['ocs_sticker_meta_nonce']) ||
        !wp_verify_nonce($_POST['ocs_sticker_meta_nonce'], 'ocs_sticker_meta_save')
    ) {
        return;
    }

    update_post_meta($post_id, '_ocs_hex', sanitize_text_field($_POST['ocs_hex'] ?? ''));
    update_post_meta($post_id, '_ocs_mode', sanitize_text_field($_POST['ocs_mode'] ?? 'auto'));
});

/**
 * IMPORT HEX STICKERS FROM JSON
 * One-time importer
 * Trigger via: /wp-admin/?import_hex_stickers=1
 */
add_action('admin_init', function () {

    if (!isset($_GET['import_hex_stickers'])) {
        return;
    }

    // Hanya admin
    if (!current_user_can('manage_options')) {
        return;
    }

    $json_path = WP_CONTENT_DIR . '/uploads/sticker-colors.json';

    if (!file_exists($json_path)) {
        wp_die('JSON file not found: ' . $json_path);
    }

    $json = file_get_contents($json_path);
    $data = json_decode($json, true);

    if (!$data) {
        wp_die('Invalid JSON file.');
    }

    $imported = 0;
    $skipped  = 0;

    foreach ($data as $path => $color) {

        if (empty($color['hex'])) {
            continue;
        }

        // Ambil nama file: ID 8408.jpg
        $filename = basename($path);

        // Hapus ekstensi
        $name = pathinfo($filename, PATHINFO_FILENAME);

        // Ambil folder: LIQUID METAL
        $folder = basename(dirname($path));

        // Final name: LIQUID METAL/ID 8408
        $title = $folder . '/' . $name;

        // Cek apakah sudah ada
        $existing = get_page_by_title($title, OBJECT, 'ocs_sticker');

        if ($existing) {
            $skipped++;
            continue;
        }

        // Insert post
        $post_id = wp_insert_post([
            'post_type'   => 'ocs_sticker',
            'post_title'  => $title,
            'post_status' => 'publish',
        ]);

        if ($post_id) {
            update_post_meta($post_id, '_ocs_hex', sanitize_text_field($color['hex']));
            update_post_meta($post_id, '_ocs_mode', 'hex');
            $imported++;
        }
    }

    wp_die(
        "Import selesai.<br>
        Imported: $imported<br>
        Skipped (sudah ada): $skipped"
    );
});
