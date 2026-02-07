<?php
defined('ABSPATH') || exit;

add_shortcode('car_mockup', function () {

    $uri = get_stylesheet_directory_uri() . '/assets/img';

    ob_start();
?>

    <section class="car-mockup-section">

        <div class="car-wrapper">

            <!-- 1. Background -->
            <img src="<?php echo $uri; ?>/background.png" class="bg" />

            <!-- 2. Color Full -->
            <div class="color-full"></div>

            <!-- 3. Shadows -->
            <img src="<?php echo $uri; ?>/shadows.png" class="shadows layer" />

            <!-- 4. Car Base -->
            <img src="<?php echo $uri; ?>/car-base.png" class="car-base layer" />

            <!-- 6. Pattern Mask -->
            <div class="pattern-mask layer" id="patternMask"></div>

            <!-- 7. Light Mods -->
            <img src="<?php echo $uri; ?>/car-light-modification-4.png" class="light4 layer" />
            <img src="<?php echo $uri; ?>/car-light-modification-6.png" class="light6 layer" />
            <img src="<?php echo $uri; ?>/car-light-modification-7.png" class="light7 layer" />
            <img src="<?php echo $uri; ?>/car-light-modification-8.png" class="light8 layer" />

            <!-- 8. Tire -->
            <img src="<?php echo $uri; ?>/car-tire-interior.png" class="tire layer" />

            <!-- 9. Pattern Overlay -->
            <div class="pattern-overlay layer" id="patternOverlay"></div>

        </div>

        <div class="sticker-selected-name" id="stickerName"></div>

        <!-- COLOR PICKER UI -->
        <div class="ui-panel">
            <label>Background:</label>
            <input type="color" id="bgColor" value="#ffffff">
        </div>

        <div class="sticker-controls">
            <input type="text" id="stickerSearch" placeholder="Search sticker...">
        </div>

        <div class="sticker-picker" id="stickerPicker"></div>

        <div class="sticker-pagination">
            <button id="stickerPrev">Prev</button>
            <span id="stickerPageInfo"></span>
            <button id="stickerNext">Next</button>
        </div>

    </section>

<?php
    return ob_get_clean();
});
