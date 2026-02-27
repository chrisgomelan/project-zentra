<?php
/**
 * Render file for Zentra Coming Soon Block
 */

$badge_text = $attributes['badgeText'] ?? 'Coming Soon';
$main_title = $attributes['mainTitle'] ?? 'Exciting New Features are on the Way';
$description = $attributes['description'] ?? '';
$show_home = $attributes['showHomeButton'] ?? true;
$show_contact = $attributes['showContactButton'] ?? true;
?>

<div class="zentra-coming-soon-block">
    <!-- Animated Background Blobs -->
    <div class="cs-blob blob-1"></div>
    <div class="cs-blob blob-2"></div>

    <div class="cs-container">
        <?php if (!empty($badge_text)): ?>
            <div class="cs-badge"><?php echo esc_html($badge_text); ?></div>
        <?php endif; ?>

        <div class="cs-content">
            <?php if (!empty($main_title)): ?>
                <h1><?php echo wp_kses_post($main_title); ?></h1>
            <?php endif; ?>

            <?php if (!empty($description)): ?>
                <p><?php echo wp_kses_post($description); ?></p>
            <?php endif; ?>
            
            <div class="cs-actions">
                <?php if ($show_home): ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="cs-btn cs-btn-primary">Back to Home</a>
                <?php endif; ?>
                
                <?php if ($show_contact): ?>
                    <a href="<?php echo esc_url(home_url('/contact-us')); ?>" class="cs-btn cs-btn-secondary">Notify Me</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
