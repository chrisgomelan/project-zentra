<?php
/**
 * Render file for Core Values Block
 */

$values = $attributes['values'] ?? [];

$block_id = 'core-values-' . substr(md5(serialize($attributes)), 0, 8);
?>

<div class="z-core-values" id="<?php echo esc_attr($block_id); ?>">
    <div class="z-core-values-grid">
        <?php foreach ($values as $value): ?>
            <div class="z-core-values-card">
                <h3 class="z-core-values-card-title">
                    <?php echo esc_html($value['title'] ?? ''); ?>
                </h3>
                <p class="z-core-values-card-description">
                    <?php echo esc_html($value['description'] ?? ''); ?>
                </p>
            </div>
        <?php endforeach; ?>
    </div>
</div>