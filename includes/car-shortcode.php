<?php
defined('ABSPATH') || exit;

add_shortcode('car_mockup', function () {

    ob_start();
    ?>

    <section class="car-mockup-section">

        <div class="ui-panel">
            <label>Background:</label>
            <input type="color" id="bgColor" value="#ffffff">
        </div>

        <div class="sticker-picker" id="stickerPicker"></div>

        <div class="car-wrapper">

            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/background.png" class="bg" />

            <div class="color-full"></div>

            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/shadows.png" class="shadows layer" />

            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/car-base.png" class="car-base layer" />

            <div class="pattern-mask layer" id="patternMask"></div>

            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/car-light-modification-4.png" class="light4 layer" />
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/car-light-modification-6.png" class="light6 layer" />
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/car-light-modification-7.png" class="light7 layer" />
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/car-light-modification-8.png" class="light8 layer" />

            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/car-tire-interior.png" class="tire layer" />

        </div>
    </section>

    <?php
    return ob_get_clean();
});
