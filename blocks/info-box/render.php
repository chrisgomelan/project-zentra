<?php
/**
 * Render file for Info Box Block
 */

$title = $attributes['title'] ?? '';
$title_color = $attributes['titleColor'] ?? '#000000';
$title_size = $attributes['titleSize'] ?? '24px';
$description = $attributes['description'] ?? '';
$description_color = $attributes['descriptionColor'] ?? '#222222';
$description_size = $attributes['descriptionSize'] ?? '18px';

$triangle_path = get_stylesheet_directory_uri() . '/assets/images/svgs/blue-triangle.svg';

$block_id = 'info-box-' . substr(md5(serialize($attributes)), 0, 8);
?>

<div class="z-info-box" id="<?php echo esc_attr($block_id); ?>">
    <div class="z-info-header">
        <h3 class="z-info-title"
            style="color: <?php echo esc_attr($title_color); ?>; font-size: <?php echo esc_attr($title_size); ?>;">
            <?php echo esc_html($title); ?>
        </h3>
        <span class="z-info-triangle">
            <img src="<?php echo esc_url($triangle_path); ?>" alt="triangle">
        </span>
    </div>

    <?php if (!empty($description)): ?>
        <div class="z-info-description"
            style="color: <?php echo esc_attr($description_color); ?>; font-size: <?php echo esc_attr($description_size); ?>;">
            <?php
            $desc_lines = is_array($description) ? $description : [$description];
            foreach ($desc_lines as $line): ?>
                <p><?php echo wp_kses_post($line); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($attributes['showLine'] ?? false): ?>
        <hr class="z-info-line">
    <?php endif; ?>
</div>