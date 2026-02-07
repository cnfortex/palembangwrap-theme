<?php
if (!defined('ABSPATH')) exit;

$uri = get_stylesheet_directory_uri() . '/assets/img';
?>

<section class="car-mockup-section">

    <div class="ui-panel">
        <label>Background:</label>
        <input type="color" id="bgColor" value="#ffffff">
    </div>

    <div class="sticker-picker" id="stickerPicker"></div>

    <div class="car-wrapper">

        <img src="<?php echo $uri; ?>/background.png" class="bg" />

        <div class="color-full"></div>

        <img src="<?php echo $uri; ?>/shadows.png" class="shadows layer" />

        <img src="<?php echo $uri; ?>/car-base.png" class="car-base layer" />

        <div class="pattern-mask layer" id="patternMask"></div>

        <img src="<?php echo $uri; ?>/car-light-modification-4.png" class="light4 layer" />
        <img src="<?php echo $uri; ?>/car-light-modification-6.png" class="light6 layer" />
        <img src="<?php echo $uri; ?>/car-light-modification-7.png" class="light7 layer" />
        <img src="<?php echo $uri; ?>/car-light-modification-8.png" class="light8 layer" />

        <img src="<?php echo $uri; ?>/car-tire-interior.png" class="tire layer" />

    </div>
</section>
