<?php
/**
 * WrapStyle-Inspired Portfolio Gallery
 * Shortcode: [wrap_portfolio]
 */

// 1. Register Taxonomies for 'project' CPT (if not already registered)
add_action('init', 'pw_register_portfolio_taxonomies', 0);
function pw_register_portfolio_taxonomies()
{
    $labels_brand = array('name' => 'Project Brands', 'singular_name' => 'Project Brand');
    register_taxonomy('project_brand', 'project', array('labels' => $labels_brand, 'hierarchical' => true, 'show_in_rest' => true));

    $labels_color = array('name' => 'Project Colors', 'singular_name' => 'Project Color');
    register_taxonomy('project_color', 'project', array('labels' => $labels_color, 'hierarchical' => false, 'show_in_rest' => true));
}

// 2. Add Custom Term Meta for 'project_color' (Hex Color Code)
add_action('project_color_add_form_fields', 'pw_add_project_color_meta');
function pw_add_project_color_meta()
{
    ?>
    <div class="form-field">
        <label for="color_hex">Hex Color Code</label>
        <input type="text" name="color_hex" id="color_hex" value="">
        <p>Enter the exact hex color code (e.g., #ff0000 or linear-gradient(...)) to show as a swatch.</p>
    </div>
    <?php
}

add_action('project_color_edit_form_fields', 'pw_edit_project_color_meta', 10, 2);
function pw_edit_project_color_meta($term, $taxonomy)
{
    $value = get_term_meta($term->term_id, 'color_hex', true);
    ?>
    <tr class="form-field">
        <th scope="row" valign="top"><label for="color_hex">Hex Color Code</label></th>
        <td>
            <input type="text" name="color_hex" id="color_hex" value="<?php echo esc_attr($value); ?>">
            <p class="description">Enter the exact hex color code (e.g., #ff0000).</p>
        </td>
    </tr>
    <?php
}

add_action('created_project_color', 'pw_save_project_color_meta', 10, 2);
add_action('edited_project_color', 'pw_save_project_color_meta', 10, 2);
function pw_save_project_color_meta($term_id, $tt_id)
{
    if (isset($_POST['color_hex'])) {
        update_term_meta($term_id, 'color_hex', sanitize_text_field($_POST['color_hex']));
    }
}

// 3. Register Custom Meta Boxes for 'project' CPT
add_action('add_meta_boxes', 'pw_add_project_meta_boxes');
function pw_add_project_meta_boxes()
{
    add_meta_box('pw_project_details', 'Project Portfolio Details', 'pw_render_project_meta_box', 'project', 'normal', 'high');
}

function pw_render_project_meta_box($post)
{
    $material_url = get_post_meta($post->ID, '_material_product_url', true);
    $youtube_url = get_post_meta($post->ID, '_youtube_video_url', true);
    ?>
    <p>
        <label for="_material_product_url"><strong>Material WooCommerce Product URL:</strong></label><br>
        <input type="url" name="_material_product_url" id="_material_product_url" style="width:100%"
            value="<?php echo esc_url($material_url); ?>">
    </p>
    <p>
        <label for="_youtube_video_url"><strong>YouTube Walkaround Video URL:</strong></label><br>
        <input type="url" name="_youtube_video_url" id="_youtube_video_url" style="width:100%"
            value="<?php echo esc_url($youtube_url); ?>">
    </p>
    <?php
}

add_action('save_post', 'pw_save_project_meta_box');
function pw_save_project_meta_box($post_id)
{
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE)
        return;
    if (isset($_POST['_material_product_url'])) {
        update_post_meta($post_id, '_material_product_url', sanitize_url($_POST['_material_product_url']));
    }
    if (isset($_POST['_youtube_video_url'])) {
        update_post_meta($post_id, '_youtube_video_url', sanitize_url($_POST['_youtube_video_url']));
    }
}

// 4. Shortcode + Layout Template
add_shortcode('wrap_portfolio', 'pw_portfolio_shortcode');
function pw_portfolio_shortcode()
{
    wp_enqueue_style('pw-portfolio-css', get_stylesheet_directory_uri() . '/assets/css/portfolio-gallery.css');
    wp_enqueue_script('pw-portfolio-js', get_stylesheet_directory_uri() . '/assets/js/portfolio-gallery.js', array(), null, true);
    wp_localize_script('pw-portfolio-js', 'pwPortfolioAjax', array(
        'ajaxurl' => admin_url('admin-ajax.php')
    ));

    $categories = get_terms(array('taxonomy' => 'project_category', 'hide_empty' => false));
    $brands = get_terms(array('taxonomy' => 'project_brand', 'hide_empty' => false));
    $colors = get_terms(array('taxonomy' => 'project_color', 'hide_empty' => false));

    ob_start();
    ?>
    <div class="pw-portfolio-wrapper">
        <!-- Sidebar Filters -->
        <aside class="pw-portfolio-sidebar">
            <div class="filter-group">
                <input type="text" id="pw-search" placeholder="Search projects...">
            </div>

            <div class="filter-group">
                <select id="pw-sort">
                    <option value="date_desc">Newest First</option>
                    <option value="date_asc">Oldest First</option>
                    <option value="title_asc">Title A-Z</option>
                </select>
            </div>

            <div class="filter-group checkboxes">
                <h4>Category</h4>
                <?php foreach ($categories as $cat): ?>
                    <label><input type="checkbox" name="project_category[]" value="<?php echo esc_attr($cat->slug); ?>">
                        <?php echo esc_html($cat->name); ?>
                    </label>
                <?php endforeach; ?>
            </div>

            <div class="filter-group checkboxes">
                <h4>Car Brand</h4>
                <?php foreach ($brands as $brand): ?>
                    <label><input type="checkbox" name="project_brand[]" value="<?php echo esc_attr($brand->slug); ?>">
                        <?php echo esc_html($brand->name); ?>
                    </label>
                <?php endforeach; ?>
            </div>

            <div class="filter-group swatches">
                <h4>Color</h4>
                <div class="color-swatch-container">
                    <?php foreach ($colors as $color):
                        $hex = get_term_meta($color->term_id, 'color_hex', true) ?: '#333';
                        ?>
                        <label class="color-swatch-label" title="<?php echo esc_attr($color->name); ?>">
                            <input type="checkbox" name="project_color[]" value="<?php echo esc_attr($color->slug); ?>">
                            <span class="swatch-color" style="background: <?php echo esc_attr($hex); ?>"></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
        </aside>

        <!-- Main Grid Area -->
        <main class="pw-portfolio-grid-area">
            <div id="pw-portfolio-grid" class="pw-portfolio-grid">
                <!-- AJAX Content Injected Here -->
            </div>

            <button id="pw-load-more" style="display:none;" class="pw-btn-primary">Load More</button>
        </main>
    </div>

    <!-- Lightbox -->
    <div id="pw-portfolio-lightbox" class="pw-lightbox-modal">
        <span class="pw-lightbox-close">&times;</span>
        <div class="pw-lightbox-content">
            <div class="pw-lightbox-media-container" id="pw-lightbox-media"></div>
            <div class="pw-lightbox-actions">
                <a href="#" id="pw-btn-material" class="pw-btn-primary" target="_blank" style="display:none;">Lihat Detail
                    Bahan</a>
                <button id="pw-btn-video" class="pw-btn-secondary" style="display:none;">Tonton Video Hasil</button>
            </div>
            <h3 id="pw-lightbox-title"></h3>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

// 5. AJAX Filter Logic
add_action('wp_ajax_filter_portfolio', 'pw_ajax_filter_portfolio');
add_action('wp_ajax_nopriv_filter_portfolio', 'pw_ajax_filter_portfolio');

function pw_ajax_filter_portfolio()
{
    $paged = isset($_POST['paged']) ? intval($_POST['paged']) : 1;
    $search = isset($_POST['search']) ? sanitize_text_field($_POST['search']) : '';
    $sort = isset($_POST['sort']) ? sanitize_text_field($_POST['sort']) : 'date_desc';

    $args = array(
        'post_type' => 'project',
        'post_status' => 'publish',
        'posts_per_page' => 12,
        'paged' => $paged,
        's' => $search
    );

    // Sorting
    if ($sort === 'date_asc') {
        $args['orderby'] = 'date';
        $args['order'] = 'ASC';
    } elseif ($sort === 'title_asc') {
        $args['orderby'] = 'title';
        $args['order'] = 'ASC';
    } else {
        $args['orderby'] = 'date';
        $args['order'] = 'DESC';
    }

    // Taxonomy queries
    $tax_query = array('relation' => 'AND');
    $taxonomies = array('project_category', 'project_brand', 'project_color');

    foreach ($taxonomies as $tax) {
        if (!empty($_POST[$tax])) {
            $tax_query[] = array(
                'taxonomy' => $tax,
                'field' => 'slug',
                'terms' => array_map('sanitize_text_field', $_POST[$tax])
            );
        }
    }

    if (count($tax_query) > 1) {
        $args['tax_query'] = $tax_query;
    }

    $query = new WP_Query($args);

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();

            $img_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
            $material_url = get_post_meta(get_the_ID(), '_material_product_url', true);
            $video_url = get_post_meta(get_the_ID(), '_youtube_video_url', true);

            // Fetch terms for overlay
            $b_terms = wp_get_post_terms(get_the_ID(), 'project_brand', array('fields' => 'names'));
            $c_terms = wp_get_post_terms(get_the_ID(), 'project_category', array('fields' => 'names'));
            $subtitle = (!is_wp_error($b_terms) && !empty($b_terms)) ? $b_terms[0] : '';
            if (!is_wp_error($c_terms) && !empty($c_terms)) {
                $subtitle .= ($subtitle ? ' - ' : '') . $c_terms[0];
            }

            ?>
            <div class="pw-portfolio-item" data-image="<?php echo esc_url($img_url); ?>"
                data-title="<?php echo esc_attr(get_the_title()); ?>" data-material-url="<?php echo esc_url($material_url); ?>"
                data-video-url="<?php echo esc_url($video_url); ?>">

                <?php if ($img_url): ?>
                    <img src="<?php echo esc_url($img_url); ?>" alt="<?php the_title(); ?>" loading="lazy">
                <?php else: ?>
                    <div class="pw-portfolio-noimg">No Image</div>
                <?php endif; ?>

                <div class="pw-portfolio-overlay">
                    <span class="pw-portfolio-subtitle">
                        <?php echo esc_html($subtitle); ?>
                    </span>
                    <h3 class="pw-portfolio-title">
                        <?php the_title(); ?>
                    </h3>
                </div>
            </div>
            <?php
        }
    } else {
        echo '<p class="pw-no-results">No projects matched your criteria.</p>';
    }

    wp_reset_postdata();
    wp_die();
}
