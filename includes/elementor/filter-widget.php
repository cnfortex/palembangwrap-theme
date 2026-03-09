<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class PW_Filter_Widget extends Widget_Base
{

    public function get_name()
    {
        return 'pw_filter';
    }
    public function get_title()
    {
        return 'PW Filter';
    }
    public function get_icon()
    {
        return 'eicon-filter';
    }
    public function get_categories()
    {
        return ['general'];
    }

    protected function register_controls()
    {

        $taxonomies = get_taxonomies(['public' => true], 'objects');
        $options = [];

        foreach ($taxonomies as $tax) {
            $options[$tax->name] = $tax->label;
        }

        $this->start_controls_section('filter_section', [
            'label' => 'Filter Settings',
        ]);

        $this->add_control('taxonomy', [
            'label' => 'Select Taxonomy',
            'type' => Controls_Manager::SELECT,
            'options' => $options,
        ]);

        $this->end_controls_section();
    }

    protected function render()
    {

        $settings = $this->get_settings_for_display();
        $taxonomy = $settings['taxonomy'];

        if (!$taxonomy || !taxonomy_exists($taxonomy))
            return;

        $terms = get_terms([
            'taxonomy' => $taxonomy,
            'hide_empty' => true,
        ]);

        $current = isset($_GET[$taxonomy]) ? explode(',', $_GET[$taxonomy]) : [];

        echo '<div class="pw-filter">';

        foreach ($terms as $term) {

            $is_active = in_array($term->slug, $current);

            $new_values = $current;

            if ($is_active) {
                $new_values = array_diff($current, [$term->slug]);
            } else {
                $new_values[] = $term->slug;
            }

            $base_url = get_permalink();
            $url = empty($new_values)
                ? remove_query_arg($taxonomy, $base_url)
                : add_query_arg($taxonomy, implode(',', $new_values), $base_url);

            echo '<a href="' . esc_url($url) . '" class="pw-filter-item '
                . ($is_active ? 'active' : '') . '">';

            echo esc_html($term->name);

            if ($is_active) {
                echo ' <span class="pw-remove">✕</span>';
            }

            echo '</a>';
        }

        echo '</div>';
    }
}
