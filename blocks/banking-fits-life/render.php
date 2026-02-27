<?php
/**
 * Render file for Banking Fits Your Life Block
 */

$title = $attributes['title'] ?? '';
$main_image = $attributes['mainImage'] ?? '';
$features = $attributes['features'] ?? [];
$bg_color = $attributes['bgColor'] ?? '#0F2A4A';

$block_id = 'banking-fits-life-' . substr(md5(serialize($attributes)), 0, 8);
?>

<div class="z-fits-section" id="<?php echo esc_attr($block_id); ?>"
    style="background-color: <?php echo esc_attr($bg_color); ?>;">
    <div class="z-fits-inner">
        <div class="z-fits-flex">
            <!-- Left Side: Laptop Image -->
            <div class="z-fits-media">
                <?php if ($main_image): ?>
                    <img src="<?php echo esc_url($main_image); ?>"
                        alt="<?php echo esc_attr($attributes['mainImageAlt'] ?? 'Banking Features'); ?>" class="z-fits-img">
                <?php endif; ?>
            </div>

            <!-- Right Side: Content -->
            <div class="z-fits-content">
                <?php if ($title): ?>
                    <h2 class="z-fits-title">
                        <?php echo esc_html($title); ?>
                    </h2>
                <?php endif; ?>

                <ul class="z-fits-features">
                    <?php foreach ($features as $feature): ?>
                        <li>
                            <span class="z-fits-feature-text">
                                <?php echo esc_html($feature); ?>
                            </span>
                            <span class="z-fits-feature-check">
                                <svg width="34" height="34" viewBox="0 0 34 34" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M30 0H4C2.9431 0 1.92953 0.421427 1.17937 1.17143C0.429194 1.92857 0 2.94214 0 4V30C0 31.0569 0.429194 32.0714 1.17937 32.8286C1.92953 33.5786 2.9431 34 4 34H30C31.0569 34 32.0714 33.5786 32.8216 32.8286C33.5708 32.0714 34 31.0569 34 30V4C34 2.94214 33.5708 1.92857 32.8216 1.17143C32.0714 0.421427 31.0569 0 30 0ZM30 4V30H4V4H30ZM13.0417 26.5L5.58333 19L8.2325 16.35L13.0417 21.16L25.4025 8.78L28.0517 11.43L13.0417 26.5Z"
                                        fill="white" />
                                </svg>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>