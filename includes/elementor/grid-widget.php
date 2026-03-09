<?php

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class PW_Grid_Widget extends Widget_Base
{

    public function get_name()
    {
        return 'pw_grid';
    }

    public function get_title()
    {
        return 'PW Grid';
    }

    public function get_icon()
    {
        return 'eicon-post-grid';
    }

    public function get_categories()
    {
        return ['general'];
    }

    protected function register_controls()
    {

        $this->start_controls_section('query_section', [
            'label' => 'Query Settings',
        ]);

        $post_types = get_post_types(['public' => true], 'objects');
        $options = [];
        foreach ($post_types as $pt) {
            $options[$pt->name] = $pt->label;
        }

        $this->add_control('post_type', [
            'label' => 'Post Type',
            'type' => Controls_Manager::SELECT,
            'options' => $options,
            'default' => 'post',
        ]);

        $this->add_control('posts_per_page', [
            'label' => 'Posts Per Page',
            'type' => Controls_Manager::NUMBER,
            'default' => 12,
        ]);

        $this->add_control('columns_desktop', [
            'label' => 'Columns Desktop',
            'type' => Controls_Manager::NUMBER,
            'default' => 3,
        ]);

        $this->add_control('tax_relation', [
            'label' => 'Taxonomy Relation',
            'type' => Controls_Manager::SELECT,
            'default' => 'AND',
            'options' => [
                'AND' => 'AND',
                'OR' => 'OR',
            ],
        ]);

        $this->add_control('click_action', [
            'label' => 'Click Action',
            'type' => Controls_Manager::SELECT,
            'default' => 'detail',
            'options' => [
                'detail' => 'Go To Detail Page',
                'lightbox' => 'Open Lightbox',
            ],
        ]);

        $this->end_controls_section();
    }

    protected function render()
    {

        $settings = $this->get_settings_for_display();
        $paged = get_query_var('paged') ? get_query_var('paged') : 1;

        /**
         * =========================
         * TAX QUERY
         * =========================
         */

        $tax_query = [];
        $tax_query['relation'] = $settings['tax_relation'];

        foreach ($_GET as $key => $value) {

            if (!taxonomy_exists($key))
                continue;

            $terms = array_filter(
                array_map('sanitize_text_field', explode(',', $value))
            );

            if (empty($terms))
                continue;

            $tax_query[] = [
                'taxonomy' => $key,
                'field' => 'slug',
                'terms' => $terms,
            ];
        }

        if (count($tax_query) <= 1) {
            $tax_query = [];
        }

        /**
         * =========================
         * SEARCH & SORT
         * =========================
         */

        $search = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';
        $orderby = isset($_GET['orderby']) ? sanitize_text_field($_GET['orderby']) : 'date';
        $order = isset($_GET['order']) ? sanitize_text_field($_GET['order']) : 'DESC';

        $allowed_orderby = ['date', 'title', 'menu_order'];
        if (!in_array($orderby, $allowed_orderby)) {
            $orderby = 'date';
        }

        $order = strtoupper($order) === 'ASC' ? 'ASC' : 'DESC';

        $args = [
            'post_type' => $settings['post_type'],
            'posts_per_page' => $settings['posts_per_page'],
            'paged' => $paged,
            's' => $search,
            'orderby' => $orderby,
            'order' => $order,
        ];

        // Always exclude "Staff" category posts from the grid
        $exclude_staff = [
            'taxonomy' => 'project_category',
            'field' => 'slug',
            'terms' => ['staff'],
            'operator' => 'NOT IN',
        ];

        if (!empty($tax_query)) {
            $tax_query[] = $exclude_staff;
            $args['tax_query'] = $tax_query;
        } else {
            $args['tax_query'] = [$exclude_staff];
        }

        $query = new WP_Query($args);

        echo '<div class="pw-grid-wrapper">';
        echo '<div class="pw-grid" style="--columns:' . esc_attr($settings['columns_desktop']) . ';">';

        if ($query->have_posts()):

            while ($query->have_posts()):
                $query->the_post();

                $image = has_post_thumbnail()
                    ? get_the_post_thumbnail_url(get_the_ID(), 'large')
                    : '';

                // Fetch custom meta fields for Advanced Lightbox
                $video_url = get_post_meta(get_the_ID(), '_youtube_video_url', true);
                $material_url = get_post_meta(get_the_ID(), '_material_product_url', true);
                ?>

                <div class="pw-card">

                    <?php if (isset($settings['click_action']) && $settings['click_action'] === 'lightbox'): ?>
                        <div class="pw-card-link pw-lightbox-trigger pw-stretched-link" data-image="<?php echo esc_url($image); ?>"
                            data-material-url="<?php echo esc_url($material_url); ?>" data-video-url="<?php echo esc_url($video_url); ?>">
                        </div>
                    <?php else: ?>
                        <a href="<?php the_permalink(); ?>" class="pw-card-link pw-stretched-link"></a>
                    <?php endif; ?>

                    <div class="pw-image">
                        <?php
                        if ($image) {
                            echo '<img src="' . esc_url($image) . '" alt="' . esc_attr(get_the_title()) . '">';
                        }
                        ?>
                    </div>

                    <div class="pw-content">
                        <h3 class="pw-title"><?php the_title(); ?></h3>

                        <?php
                        $taxonomies = get_object_taxonomies(get_post_type(), 'objects');

                        if (!empty($taxonomies)):
                            echo '<div class="pw-taxonomies">';

                            foreach ($taxonomies as $taxonomy) {

                                $terms = get_the_terms(get_the_ID(), $taxonomy->name);

                                if ($terms && !is_wp_error($terms)) {
                                    foreach ($terms as $term) {
                                        $filter_url = add_query_arg(
                                            $taxonomy->name,
                                            $term->slug,
                                            get_permalink()
                                        );
                                        echo '<a href="' . esc_url($filter_url) . '" class="pw-term">' . esc_html($term->name) . '</a>';
                                    }
                                }
                            }

                            echo '</div>';
                        endif;
                        ?>

                    </div>

                </div>
                <?php
            endwhile;

        else:
            echo '<p>No posts found.</p>';
        endif;

        echo '</div>';

        /**
         * =========================
         * PAGINATION
         * =========================
         */

        $big = 999999999;

        $pagination = paginate_links([
            'base' => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
            'format' => '?paged=%#%',
            'current' => max(1, $paged),
            'total' => $query->max_num_pages,
            'type' => 'array',
            'add_args' => $_GET,
        ]);

        if ($pagination) {
            echo '<div class="pw-pagination">';
            foreach ($pagination as $link) {
                echo $link;
            }
            echo '</div>';
        }

        echo '</div>';

        wp_reset_postdata();

        if ($settings['click_action'] === 'lightbox') {
            $this->render_lightbox();
        }
    }

    private function render_lightbox()
    {
        ?>

        <div class="pw-lightbox" id="pwLightbox">
            <span class="pw-lightbox-close">&times;</span>
            <div class="pw-lightbox-content"
                style="width: 100%; max-width: 1000px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 20px;">
                <div id="pw-lightbox-media"
                    style="width: 100%; display: flex; justify-content: center; align-items: center; min-height: 400px;">
                    <img class="pw-lightbox-image" src="" style="max-height: 75vh; object-fit: contain;">
                </div>
                <div class="pw-lightbox-actions" style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
                    <a href="#" id="pw-elem-btn-material" target="_blank"
                        style="display:none; padding: 12px 24px; background: #fad7a0; color: #000; font-weight: bold; border-radius: 6px; text-decoration: none;">Lihat
                        Detail Bahan</a>
                    <button id="pw-elem-btn-video"
                        style="display:none; padding: 12px 24px; background: transparent; color: #fad7a0; border: 2px solid #fad7a0; font-weight: bold; border-radius: 6px; cursor: pointer;">Tonton
                        Video Hasil</button>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener("DOMContentLoaded", function () {

                const triggers = document.querySelectorAll(".pw-lightbox-trigger");
                const lightbox = document.getElementById("pwLightbox");
                const mediaContainer = document.getElementById("pw-lightbox-media");
                const closeBtn = document.querySelector(".pw-lightbox-close");
                const btnMaterial = document.getElementById("pw-elem-btn-material");
                const btnVideo = document.getElementById("pw-elem-btn-video");

                let currentVideoUrl = '';
                let currentImgUrl = '';

                triggers.forEach(trigger => {
                    trigger.addEventListener("click", function () {
                        currentImgUrl = this.getAttribute("data-image");
                        const materialUrl = this.getAttribute("data-material-url");
                        currentVideoUrl = this.getAttribute("data-video-url");

                        if (!currentImgUrl) return;

                        // Set image
                        mediaContainer.innerHTML = `<img class="pw-lightbox-image" src="${currentImgUrl}" style="max-height: 75vh; object-fit: contain; width: 100%;">`;

                        // Material btn
                        if (materialUrl) {
                            btnMaterial.href = materialUrl;
                            btnMaterial.style.display = 'inline-block';
                        } else {
                            btnMaterial.style.display = 'none';
                        }

                        // Video btn
                        if (currentVideoUrl) {
                            btnVideo.style.display = 'inline-block';
                        } else {
                            btnVideo.style.display = 'none';
                        }

                        lightbox.classList.add("active");
                    });
                });

                btnVideo.addEventListener("click", function () {
                    if (!currentVideoUrl) return;

                    let videoId = '';
                    if (currentVideoUrl.includes('youtube.com/watch?v=')) {
                        videoId = currentVideoUrl.split('v=')[1].split('&')[0];
                    } else if (currentVideoUrl.includes('youtu.be/')) {
                        videoId = currentVideoUrl.split('youtu.be/')[1].split('?')[0];
                    } else {
                        mediaContainer.innerHTML = `<iframe src="${currentVideoUrl}" style="width: 100%; aspect-ratio: 16/9; border: none;" allowfullscreen></iframe>`;
                        this.style.display = 'none';
                        return;
                    }

                    mediaContainer.innerHTML = `<iframe src="https://www.youtube.com/embed/${videoId}?autoplay=1" style="width: 100%; aspect-ratio: 16/9; border: none;" allowfullscreen allow="autoplay"></iframe>`;
                    this.style.display = 'none';
                });

                function closeLb() {
                    lightbox.classList.remove("active");
                    mediaContainer.innerHTML = '';
                }

                closeBtn.addEventListener("click", closeLb);

                lightbox.addEventListener("click", function (e) {
                    if (e.target === lightbox) {
                        closeLb();
                    }
                });

                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape' && lightbox.classList.contains('active')) closeLb();
                });

            });
        </script>

        <?php
    }
}
