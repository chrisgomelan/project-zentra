<?php
/**
 * Render file for About Banner Block
 */

$logo_url = $attributes['logo_url'] ?? '/wp-content/themes/child-zentra/assets/images/logo.webp';
$logo_alt = $attributes['logoAlt'] ?? 'Zentra Logo';
$tagline = $attributes['tagline'] ?? 'Secure Banking for a Digital World';
$title = $attributes['title'] ?? '';
$description = $attributes['description'] ?? '';
$mission = $attributes['mission'] ?? '';

$block_id = 'about-banner-' . substr(md5(serialize($attributes)), 0, 8);
?>

<div class="z-about-banner" id="<?php echo esc_attr($block_id); ?>">
    <!-- Background Blobs -->
    <div class="z-about-blob blob-1"></div>
    <div class="z-about-blob blob-2"></div>
    <div class="z-about-blob blob-3"></div>

    <div class="z-about-banner-inner">
        <div class="z-about-content-wrapper">
            <?php if ($logo_url): ?>
                <img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr($logo_alt); ?>"
                    class="z-about-banner-logo">
            <?php endif; ?>

            <?php if ($tagline): ?>
                <p class="z-about-banner-tagline">
                    <?php echo esc_html($tagline); ?>
                </p>
            <?php endif; ?>

            <?php if ($title): ?>
                <h1 class="z-about-banner-title">
                    <?php echo esc_html($title); ?>
                </h1>
            <?php endif; ?>

            <div class="z-about-banner-text">
                <?php if ($description): ?>
                    <p class="z-about-description"><?php echo esc_html($description); ?></p>
                <?php endif; ?>

                <?php if ($mission): ?>
                    <p class="z-about-mission"><?php echo esc_html($mission); ?></p>
                <?php endif; ?>
            </div>

            <!-- Custom nested blocks -->
            <div class="z-about-banner-custom-content">
                <?php echo $content; ?>
            </div>
        </div>
    </div>
</div>