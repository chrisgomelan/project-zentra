<?php
/**
 * Render file for Contact Section Block
 */

// CF7

$cf7_id = $attributes['cf7ID'] ?? '';


$form_title = $attributes['formTitle'] ?? 'Send Us a Message';
$form_subtitle = $attributes['formSubtitle'] ?? 'Fill out the form below and our team will get back to you shortly.';
$methods_title = $attributes['methodsTitle'] ?? 'Contact Methods';

// Support Method
$support_icon = $attributes['supportIcon'] ?? 'fa-solid fa-phone';
$support_title = $attributes['supportTitle'] ?? 'Customer Support';
$support_highlight = $attributes['supportHighlight'] ?? '24/7 Customer Assistance';
$support_desc = $attributes['supportDesc'] ?? 'Speak with our support specialists for immediate help with your banking needs.';
$support_detail_label = $attributes['supportDetailLabel'] ?? 'Phone:';
$support_detail_value = $attributes['supportDetailValue'] ?? '+6394206678';

// Email Method
$email_icon = $attributes['emailIcon'] ?? 'fa-solid fa-envelope';
$email_title = $attributes['emailTitle'] ?? 'Email Support';
$email_highlight = $attributes['emailHighlight'] ?? 'Email Us Anytime';
$email_desc = $attributes['emailDesc'] ?? 'Send your inquiries or concerns and our team will respond promptly.';
$email_detail_label = $attributes['emailDetailLabel'] ?? 'Email:';
$email_detail_value = $attributes['emailDetailValue'] ?? 'support@zentra.com';

// Chat Method
$chat_icon = $attributes['chatIcon'] ?? 'fa-solid fa-comment-dots';
$chat_title = $attributes['chatTitle'] ?? 'Live Chat';
$chat_highlight = $attributes['chatHighlight'] ?? 'Instant Chat Support';
$chat_desc = $attributes['chatDesc'] ?? 'Chat with our support team directly through the app or website.';
$chat_btn_text = $attributes['chatBtnText'] ?? 'Start Live Chat';

$block_id = 'contact-section-' . substr(md5(serialize($attributes)), 0, 8);
?>

<div class="z-contact-section" id="<?php echo esc_attr($block_id); ?>">
    <div class="z-contact-grid">
        <!-- Left Column: Form -->
        <div class="z-contact-card z-contact-form-card">
            <div class="z-card-accent"></div>
            <h2 class="z-contact-card-title">
                <?php echo esc_html($form_title); ?>
            </h2>
            <p class="z-contact-card-subtitle">
                <?php echo esc_html($form_subtitle); ?>
            </p>

            <?php if ($cf7_id): ?>
                <?php echo do_shortcode('[contact-form-7 id="' . $cf7_id . '"]'); ?>
            <?php else: ?>
                <p>No form selected.</p>
            <?php endif; ?>

            <!-- <form class="z-contact-form">
                <div class="z-form-group">
                    <label>
                        First Name:
                        <input type="text" name="first_name" placeholder="Enter your first name">
                    </label>
                </div>

                <div class="z-form-group">
                    <label>
                        Last Name:
                        <input type="text" name="last_name" placeholder="Enter your last name">
                    </label>
                </div>

                <div class="z-form-group">
                    <label>
                        E-Mail:
                        <input type="email" name="email" placeholder="Enter your email">
                    </label>
                </div>

                <div class="z-form-group z-textarea-group">

                    <textarea name="message" placeholder="Message / Concern."></textarea>
                </div>

                <div class="z-form-submit">
                    <button type="submit" id="btnSubmit" class="z-btn-primary">Submit</button>
                </div>
            </form> -->
        </div>

        <!-- Right Column: Methods -->
        <div class="z-contact-card z-contact-methods-card">
            <div class="z-card-accent"></div>
            <h2 class="z-contact-card-title">
                <?php echo esc_html($methods_title); ?>
            </h2>

            <!-- Support -->
            <div class="z-contact-method">
                <div class="z-method-header">
                    <i class="<?php echo esc_attr($support_icon); ?>"></i>
                    <h3><?php echo esc_html($support_title); ?></h3>
                </div>
                <div class="z-method-content">
                    <div class="z-method-highlight-container flex column">
                        <p class="z-method-highlight"><?php echo esc_html($support_highlight); ?></p>
                        <p><?php echo esc_html($support_desc); ?></p>
                    </div>
                    <?php if ($support_detail_value): ?>
                        <p class="z-method-detail"><?php echo esc_html($support_detail_label); ?>
                            <span><?php echo esc_html($support_detail_value); ?></span>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Email -->
            <div class="z-contact-method">
                <div class="z-method-header">
                    <i class="<?php echo esc_attr($email_icon); ?>"></i>
                    <h3><?php echo esc_html($email_title); ?></h3>
                </div>
                <div class="z-method-content">
                    <div class="z-method-highlight-container flex column">
                        <p class="z-method-highlight"><?php echo esc_html($email_highlight); ?></p>
                        <p><?php echo esc_html($email_desc); ?></p>
                    </div>
                    <?php if ($email_detail_value): ?>
                        <p class="z-method-detail"><?php echo esc_html($email_detail_label); ?>
                            <span><?php echo esc_html($email_detail_value); ?></span>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Chat -->
            <div class="z-contact-method">
                <div class="z-method-header">
                    <i class="<?php echo esc_attr($chat_icon); ?>"></i>
                    <h3><?php echo esc_html($chat_title); ?></h3>
                </div>
                <div class="z-method-content">
                    <div class="z-method-highlight-container flex column">
                        <p class="z-method-highlight"><?php echo esc_html($chat_highlight); ?></p>
                        <p><?php echo esc_html($chat_desc); ?></p>
                    </div>
                </div>
                <?php if ($chat_btn_text): ?>
                    <div class="z-method-action">
                        <button id="btnLiveChat" class="z-btn-primary"><?php echo esc_html($chat_btn_text); ?></button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>