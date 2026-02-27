<?php

/**
 * Render file for Testimonials Block
 */

$title = $attributes['title'] ?? 'Why Customers<br>Choose Us';
$subtitle = $attributes['subtitle'] ?? '';
$button_text = $attributes['buttonText'] ?? '';
$button_link = $attributes['buttonLink'] ?? '#';
$testimonials = $attributes['testimonials'] ?? [];

$block_id = 'testimonials-' . substr(md5(serialize($attributes)), 0, 8);
?>

<div class="z-testimonials-section z-has-soft-blobs" id="<?php echo esc_attr($block_id); ?>">
    <div class="z-testi-inner-container">
        <div class="z-testi-header">
            <h2 class="z-testi-title">
                <?php echo wp_kses_post($title); ?>
            </h2>
            <?php if ($subtitle): ?>
                <p class="z-testi-subtitle">
                    <?php echo esc_html($subtitle); ?>
                </p>
            <?php endif; ?>
        </div>

        <div class="z-testi-grid">
            <?php foreach ($testimonials as $item): ?>
                <div class="z-testi-card">
                    <div class="z-testi-bg">
                        <img src="<?php echo esc_url($item['image']); ?>"
                            alt="<?php echo esc_attr($item['alt'] ?? $item['name']); ?>">
                    </div>
                    <div class="z-testi-content">
                        <div class="z-testi-quote-mark">
                            <img src="/wp-content/uploads/2026/02/quote.webp" alt="Quote">
                        </div>
                        <p class="z-testi-quote-text">
                            <?php echo esc_html($item['quote']); ?>
                        </p>
                        <p class="z-testi-author">—
                            <?php echo esc_html($item['name']); ?>,
                            <?php echo esc_html($item['role']); ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($button_text): ?>
            <div class="z-testi-footer">
                <a href="<?php echo esc_url($button_link); ?>" class="z-testi-read-more">
                    <?php echo esc_html($button_text); ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>