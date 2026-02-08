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

add_action('admin_enqueue_scripts', function ($hook) {

    global $post;

    if ($hook !== 'post.php' && $hook !== 'post-new.php') {
        return;
    }

    if ($post && $post->post_type !== 'ocs_sticker') {
        return;
    }

    wp_enqueue_style('wp-color-picker');
    wp_enqueue_script('wp-color-picker');

    wp_add_inline_script(
        'wp-color-picker',
        'jQuery(document).ready(function($){

            // Init color picker
            $(".ocs-color-picker").wpColorPicker();

            // Eyedropper
            $(".ocs-eyedropper").on("click", async function() {

                if (!window.EyeDropper) {
                    alert("Eyedropper tidak didukung browser ini.");
                    return;
                }

                const eyeDropper = new EyeDropper();

                try {
                    const result = await eyeDropper.open();
                    $(".ocs-color-picker").wpColorPicker("color", result.sRGBHex);
                } catch (e) {
                    console.log("Eyedropper cancelled");
                }

            });

        });'
    );
});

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

        $thumb_mode = get_post_meta($post->ID, '_ocs_thumb_mode', true) ?: 'auto';
        $thumb_id   = get_post_meta($post->ID, '_ocs_thumb_image', true);
        $thumb_img  = $thumb_id ? wp_get_attachment_url($thumb_id) : '';

        $items[] = [
            'name' => $post->post_title,
            'img'  => $img,
            'hex'  => $hex,
            'mode' => $mode,
            'thumb_mode' => $thumb_mode,
            'thumb_img'  => $thumb_img,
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

    $thumb_mode = get_post_meta($post->ID, '_ocs_thumb_mode', true) ?: 'auto';
    $thumb_id   = get_post_meta($post->ID, '_ocs_thumb_image', true);
    $thumb_url  = $thumb_id ? wp_get_attachment_url($thumb_id) : '';

    wp_nonce_field('ocs_sticker_meta_save', 'ocs_sticker_meta_nonce');
?>
    <style>
        .ocs-field {
            margin-bottom: 15px;
        }

        .ocs-thumb-preview img {
            max-width: 100px;
            display: block;
            margin-top: 10px;
        }
    </style>

    <h3>Mockup Settings</h3>

    <div class="ocs-field">
        <label><strong>Hex Color (Optional)</strong></label><br>
        <input type="text"
            name="ocs_hex"
            value="<?php echo esc_attr($hex); ?>"
            class="ocs-color-picker"
            data-default-color="#ffffff">

        <button type="button" class="button ocs-eyedropper">
            Eyedropper
        </button>
    </div>

    <div class="ocs-field">
        <label><strong>Display Mode</strong></label><br>
        <select name="ocs_mode" style="width:200px;">
            <option value="auto" <?php selected($mode, 'auto'); ?>>Auto</option>
            <option value="image" <?php selected($mode, 'image'); ?>>Use Image</option>
            <option value="hex" <?php selected($mode, 'hex'); ?>>Use Hex</option>
        </select>
    </div>

    <hr>
    <h3>Thumbnail Settings</h3>

    <div class="ocs-field">
        <label><strong>Thumbnail Mode</strong></label><br>
        <select name="ocs_thumb_mode" style="width:200px;">
            <option value="auto" <?php selected($thumb_mode, 'auto'); ?>>Use Mockup Source</option>
            <option value="image" <?php selected($thumb_mode, 'image'); ?>>Use Custom Image</option>
        </select>
    </div>

    <div class="ocs-field">
        <label><strong>Thumbnail Image</strong></label><br>
        <input type="hidden" name="ocs_thumb_image" id="ocs_thumb_image" value="<?php echo esc_attr($thumb_id); ?>">
        <button type="button" class="button" id="ocs_thumb_upload">Upload Image</button>

        <div class="ocs-thumb-preview">
            <?php if ($thumb_url): ?>
                <img src="<?php echo esc_url($thumb_url); ?>">
            <?php endif; ?>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let button = document.getElementById("ocs_thumb_upload");
            let input = document.getElementById("ocs_thumb_image");

            if (!button) return;

            button.addEventListener("click", function(e) {
                e.preventDefault();
                let frame = wp.media({
                    title: "Select Thumbnail",
                    multiple: false,
                    library: {
                        type: "image"
                    },
                    button: {
                        text: "Use this image"
                    }
                });

                frame.on("select", function() {
                    let attachment = frame.state().get("selection").first().toJSON();
                    input.value = attachment.id;
                    location.reload();
                });

                frame.open();
            });
        });
    </script>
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

    update_post_meta($post_id, '_ocs_thumb_mode', sanitize_text_field($_POST['ocs_thumb_mode'] ?? 'auto'));
    update_post_meta($post_id, '_ocs_thumb_image', intval($_POST['ocs_thumb_image'] ?? 0));
});

/**
 * LINK EXISTING MEDIA THUMBNAILS TO STICKERS
 * Trigger: /wp-admin/?link_sticker_thumbs=1
 */
// add_action('admin_init', function () {

//     if (!isset($_GET['link_sticker_thumbs'])) {
//         return;
//     }

//     if (!current_user_can('manage_options')) {
//         return;
//     }

//     $json_path = WP_CONTENT_DIR . '/uploads/sticker-colors.json';

//     if (!file_exists($json_path)) {
//         wp_die('JSON file not found.');
//     }

//     $json = file_get_contents($json_path);
//     $data = json_decode($json, true);

//     if (!$data) {
//         wp_die('Invalid JSON.');
//     }

//     $linked = 0;
//     $not_found = 0;

//     foreach ($data as $path => $color) {

//         // Ambil nama: TPU-9627
//         $filename = basename($path);
//         $name = pathinfo($filename, PATHINFO_FILENAME);
//         $folder = basename(dirname($path));
//         $title = $folder . '/' . $name;

//         // Cari sticker
//         $sticker = get_page_by_title($title, OBJECT, 'ocs_sticker');
//         if (!$sticker) {
//             continue;
//         }

//         // Cari attachment berdasarkan nama file
//         $attachment = get_posts([
//             'post_type' => 'attachment',
//             'name' => sanitize_title($name),
//             'posts_per_page' => 1,
//         ]);

//         if ($attachment) {
//             update_post_meta($sticker->ID, '_ocs_thumb_mode', 'image');
//             update_post_meta($sticker->ID, '_ocs_thumb_image', $attachment[0]->ID);
//             $linked++;
//         } else {
//             $not_found++;
//         }
//     }

//     wp_die(
//         "Link selesai.<br>
//         Thumbnails linked: $linked<br>
//         Not found: $not_found"
//     );
// });
