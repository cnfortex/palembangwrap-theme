<?php
defined('ABSPATH') || exit;

add_action('elementor/widgets/register', function($widgets_manager) {

    require_once __DIR__ . '/grid-widget.php';
    require_once __DIR__ . '/filter-widget.php';
    require_once __DIR__ . '/toolbar-widget.php';

    $widgets_manager->register(new \PW_Grid_Widget());
    $widgets_manager->register(new \PW_Filter_Widget());
    $widgets_manager->register(new \PW_Toolbar_Widget());

});
