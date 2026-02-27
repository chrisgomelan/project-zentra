<?php
/**
 * Render file for Why Choose Grid Block
 */

$section_title = $attributes['sectionTitle'] ?? 'Why Choose Zentra';
$cards = $attributes['cards'] ?? [];

$block_id = 'why-choose-' . substr(md5(serialize($attributes)), 0, 8);
?>

<div class="z-why-choose" id="<?php echo esc_attr($block_id); ?>">
    <?php if ($section_title): ?>
        <h2 class="z-why-choose-title">
            <?php echo esc_html($section_title); ?>
        </h2>
    <?php endif; ?>

    <div class="z-why-choose-grid">
        <?php foreach ($cards as $card): ?>
            <div class="z-why-choose-card">
                <div class="z-why-choose-image">
                    <img src="<?php echo esc_url($card['image'] ?? ''); ?>"
                        alt="<?php echo esc_attr($card['alt'] ?? $card['title'] ?? ''); ?>">
                </div>
                <div class="z-why-choose-content">
                    <h3 class="z-why-choose-card-title">
                        <?php echo esc_html($card['title'] ?? ''); ?>
                    </h3>
                    <p class="z-why-choose-card-description">
                        <?php echo esc_html($card['description'] ?? ''); ?>
                    </p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>