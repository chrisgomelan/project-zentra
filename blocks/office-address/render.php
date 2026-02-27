<?php
/**
 * Render file for Office Address Block
 */

$help_title = $attributes['helpTitle'] ?? 'Need Quick Answers?';
$help_desc = $attributes['helpDesc'] ?? 'Visit our Help Center to find answers to common questions and guides on using Zentra services.';
$help_btn_text = $attributes['helpBtnText'] ?? 'Visit Help Center';
$help_btn_link = $attributes['helpBtnLink'] ?? '#';

$address_title = $attributes['addressTitle'] ?? 'Office Address';
$office_name = $attributes['officeName'] ?? 'Head Office';
$address_lines = $attributes['addressLines'] ?? [];
$map_image = $attributes['mapImage'] ?? '';

$block_id = 'office-address-' . substr(md5(serialize($attributes)), 0, 8);
?>

<div class="z-office-block" id="<?php echo esc_attr($block_id); ?>">

    <!-- Help Box -->
    <div class="z-help-card">
        <div class="z-card-accent"></div>
        <div class="z-help-content-flex">
            <div class="z-help-text w-100">
                <h2 class="z-help-title "><?php echo esc_html($help_title); ?>
                </h2>

                <p class="z-help-desc"><?php echo esc_html($help_desc); ?></p>

                <div class="z-help-action text-end">
                    <a href="<?php echo esc_url($help_btn_link); ?>" class="z-btn-primary">
                        <?php echo esc_html($help_btn_text); ?>
                    </a>
                </div>
            </div>

        </div>
    </div>

    <!-- Address Box -->
    <div class="z-address-card">
        <div class="z-card-accent"></div>
        <div class="z-address-flex">
            <div class="z-address-info">
                <h2 class="z-address-title">
                    <span class="z-pin-icon">📍</span>
                    <?php echo esc_html($address_title); ?>
                </h2>
                <p class="z-office-name"><?php echo esc_html($office_name); ?></p>

                <div class="z-address-details">
                    <?php foreach ($address_lines as $line): ?>
                        <p><?php echo esc_html($line); ?></p>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="z-address-map">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3861.6667!2d121.0123!3d14.5500!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397c90b0b0b0b0b%3A0x0b0b0b0b0b0b0b0b!2sMakati%20City!5e0!3m2!1sen!2sph!4v1234567890123!5m2!1sen!2sph"
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>

</div>