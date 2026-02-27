<?php
/**
 * Render file for Contact Section Block
 */

$form_title = $attributes['formTitle'] ?? 'Send Us a Message';
$form_subtitle = $attributes['formSubtitle'] ?? 'Fill out the form below and our team will get back to you shortly.';
$methods_title = $attributes['methodsTitle'] ?? 'Contact Methods';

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

            <form class="z-contact-form">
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
            </form>
        </div>

        <!-- Right Column: Methods -->
        <div class="z-contact-card z-contact-methods-card">
            <div class="z-card-accent"></div>
            <h2 class="z-contact-card-title">
                <?php echo esc_html($methods_title); ?>
            </h2>

            <div class="z-contact-method">
                <div class="z-method-header">
                    <i class="fa-solid fa-phone"></i>
                    <h3>Customer Support</h3>
                </div>
                <div class="z-method-content">
                    <p class="z-method-highlight">24/7 Customer Assistance</p>
                    <p>Speak with our support specialists for immediate help with your banking needs.</p>
                    <p class="z-method-detail">Phone: <span>+6394206678</span></p>
                </div>
            </div>

            <div class="z-contact-method">
                <div class="z-method-header">
                    <i class="fa-solid fa-envelope"></i>
                    <h3>Email Support</h3>
                </div>
                <div class="z-method-content">
                    <p class="z-method-highlight">Email Us Anytime</p>
                    <p>Send your inquiries or concerns and our team will respond promptly.</p>
                    <p class="z-method-detail">Email: <span>support@zentra.com</span></p>
                </div>
            </div>

            <div class="z-contact-method">
                <div class="z-method-header">
                    <i class="fa-solid fa-comment-dots"></i>
                    <h3>Live Chat</h3>
                </div>
                <div class="z-method-content">
                    <p class="z-method-highlight">Instant Chat Support</p>
                    <p>Chat with our support team directly through the app or website.</p>
                </div>
                <div class="z-method-action">
                    <button id="btnLiveChat" class="z-btn-primary">Start Live Chat</button>
                </div>
            </div>
        </div>
    </div>
</div>