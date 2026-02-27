<?php
/**
 * Render file for Scroll Reveal Wrapper
 */

// Attributes
$animation = $attributes['animation'] ?? 'fade-up';
$delay = $attributes['delay'] ?? '0';

// Classes
$classes = [
    'z-reveal',
    'z-reveal-' . $animation
];

// Combine content
?>
<div class="z-reveal" data-animation="<?php echo esc_attr($animation); ?>" data-delay="<?php echo esc_attr($delay); ?>">
    <?php echo $content; ?>
</div>