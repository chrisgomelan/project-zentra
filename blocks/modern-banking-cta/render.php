<?php
/**
 * Render file for Modern Banking CTA Block
 */

$title = $attributes['title'] ?? '';
$main_button_text = $attributes['mainButtonText'] ?? '';
$main_button_link = $attributes['mainButtonLink'] ?? '#';
$main_button_style = $attributes['mainButtonStyle'] ?? 'primary';
$show_secondary = $attributes['showSecondaryButton'] ?? false;
$secondary_button_text = $attributes['secondaryButtonText'] ?? '';
$secondary_button_link = $attributes['secondaryButtonLink'] ?? '#';
$secondary_button_style = $attributes['secondaryButtonStyle'] ?? 'secondary';
$side_image = $attributes['sideImage'] ?? '';
$side_image_alt = $attributes['sideImageAlt'] ?? 'Modern Banking';

$block_id = 'modern-banking-cta-' . substr(md5(serialize($attributes)), 0, 8);
?>

<div class="z-cta-section" id="<?php echo esc_attr($block_id); ?>">
    <div class="z-cta-inner">
        <div class="z-cta-flex">
            <!-- Left Side: Content -->
            <div class="z-cta-content">
                <?php if ($title): ?>
                    <h2 class="z-cta-title">
                        <?php echo esc_html($title); ?>
                    </h2>
                <?php endif; ?>

                <div class="z-cta-buttons">
                    <?php if ($main_button_text): ?>
                        <a href="<?php echo esc_url($main_button_link); ?>"
                            class="z-btn-<?php echo esc_attr($main_button_style); ?>">
                            <?php echo esc_html($main_button_text); ?>
                        </a>
                    <?php endif; ?>

                    <?php if ($show_secondary && $secondary_button_text): ?>
                        <a href="<?php echo esc_url($secondary_button_link); ?>"
                            class="z-btn-<?php echo esc_attr($secondary_button_style); ?>">
                            <?php echo esc_html($secondary_button_text); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Side: Image -->
            <div class="z-cta-media">
                <?php if ($side_image): ?>
                    <img src="<?php echo esc_url($side_image); ?>" alt="<?php echo esc_attr($side_image_alt); ?>"
                        class="z-cta-man">
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>