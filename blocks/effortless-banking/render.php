<?php
/**
 * Render file for Effortless Banking Block
 */

$section_title = $attributes['sectionTitle'] ?? '';
$main_title = $attributes['mainTitle'] ?? '';
$description = $attributes['description'] ?? '';
$button_text = $attributes['buttonText'] ?? '';
$button_link = $attributes['buttonLink'] ?? '#';
$button_style = $attributes['buttonStyle'] ?? 'primary';
$main_image = $attributes['mainImage'] ?? '';
$features = $attributes['features'] ?? [];

$block_id = 'effortless-banking-' . substr(md5(serialize($attributes)), 0, 8);
?>

<div class="z-effortless-section" id="<?php echo esc_attr($block_id); ?>">
    <div class="z-effortless-inner">
        <?php if ($section_title): ?>
            <h2 class="z-effortless-top-title">
                <?php echo esc_html($section_title); ?>
            </h2>
        <?php endif; ?>

        <div class="z-effortless-flex">
            <!-- Left Side: Image with Blob -->
            <div class="z-effortless-media">
                <div class="z-effortless-circle"></div>
                <?php if ($main_image): ?>
                    <img src="<?php echo esc_url($main_image); ?>"
                        alt="<?php echo esc_attr($attributes['mainImageAlt'] ?? 'Effortless Banking'); ?>"
                        class="z-effortless-man">
                <?php endif; ?>
            </div>

            <!-- Right Side: Content -->
            <div class="z-effortless-content">
                <?php if ($main_title): ?>
                    <h3 class="z-effortless-main-title">
                        <?php echo esc_html($main_title); ?>
                    </h3>
                <?php endif; ?>

                <hr class="z-effortless-divider">

                <ul class="z-effortless-features">
                    <?php foreach ($features as $feature): ?>
                        <li>
                            <span class="z-feature-text">
                                <?php echo esc_html($feature); ?>
                            </span>
                            <span class="z-feature-check">
                                <svg width="38" height="38" viewBox="0 0 38 38" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M33.3333 0H4.16667C3.0616 0 2.00179 0.438987 1.22039 1.22039C0.438987 2.00179 0 3.0616 0 4.16667V33.3333C0 34.4384 0.438987 35.4982 1.22039 36.2796C2.00179 37.061 3.0616 37.5 4.16667 37.5H33.3333C34.4384 37.5 35.4982 37.061 36.2796 36.2796C37.061 35.4982 37.5 34.4384 37.5 33.3333V4.16667C37.5 3.0616 37.061 2.00179 36.2796 1.22039C35.4982 0.438987 34.4384 0 33.3333 0ZM33.3333 4.16667V33.3333H4.16667V4.16667H33.3333ZM14.5833 29.1667L6.25 20.8333L9.1875 17.875L14.5833 23.2708L28.3125 9.54167L31.25 12.5"
                                        fill="#362F4F" />
                                </svg>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <?php if ($description): ?>
                    <p class="z-effortless-description">
                        <?php echo esc_html($description); ?>
                    </p>
                <?php endif; ?>

                <?php if ($button_text): ?>
                    <div class="z-effortless-btn-wrapper">
                        <a href="<?php echo esc_url($button_link); ?>" class="z-btn-<?php echo esc_attr($button_style); ?>">
                            <?php echo esc_html($button_text); ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>