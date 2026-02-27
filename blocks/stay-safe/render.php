<?php
/**
 * Render file for Stay Safe Block
 */

$title = $attributes['title'] ?? 'Stay Safe Online';
$description = $attributes['description'] ?? 'Zentra will never ask for your password or one-time codes. Always protect your banking credentials.';
$image = $attributes['image'] ?? '/wp-content/themes/child-zentra/assets/images/stay-safe-man.webp';
$image_alt = $attributes['imageAlt'] ?? 'Stay Safe Online';

$block_id = 'stay-safe-' . substr(md5(serialize($attributes)), 0, 8);
?>

<div class="z-stay-safe-section" id="<?php echo esc_attr($block_id); ?>">
    <div class="z-stay-safe-inner">
        <div class="z-stay-safe-flex">
            <!-- Left Side: Content -->
            <div class="z-stay-safe-content">
                <h2 class="z-stay-safe-title">
                    <?php echo esc_html($title); ?>
                </h2>
                <p class="z-stay-safe-desc">
                    <?php echo esc_html($description); ?>
                </p>
            </div>

            <!-- Right Side: Image -->
            <div class="z-stay-safe-media">
                <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($image_alt); ?>"
                    class="z-stay-safe-img">
            </div>
        </div>
    </div>
</div>