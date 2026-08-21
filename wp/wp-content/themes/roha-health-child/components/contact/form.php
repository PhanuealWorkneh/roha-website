<?php
/**
 * ========== CONTACT FORM ==========
 * Content editable on this page's edit screen, Form tab.
 * The field labels/placeholders are functional, not editorial, so they
 * stay fixed in code — only the surrounding copy and submit endpoint
 * are ACF-driven.
 */

$roha_contact_form_eyebrow = get_field( 'contact_form_eyebrow' ) ?: 'Send a Message';
$roha_contact_form_heading = get_field( 'contact_form_heading' ) ?: 'We\'d love to <em>hear from you</em>';
$roha_contact_form_button  = get_field( 'contact_form_button_label' ) ?: 'Send Message';
$roha_contact_form_note    = get_field( 'contact_form_note' ) ?: 'This form mirrors Roha\'s live Zoho contact form — connect submissions to that endpoint when wiring this up.';

$roha_contact_form_action = get_field( 'contact_form_action_url' );
?>
<!-- CONTACT FORM -->
<section class="contact-section contact-form-section">
    <div class="contact-wrap">
        <div class="contact-form-header">
            <div class="contact-eyebrow"><?php echo esc_html( $roha_contact_form_eyebrow ); ?></div>
            <h2><?php echo wp_kses_post( $roha_contact_form_heading ); ?></h2>
        </div>
        <div class="contact-form-container">
            <form class="contact-form" method="POST" action="<?php echo esc_url( $roha_contact_form_action ?: '#' ); ?>">
                <div class="contact-form-row">
                    <div class="contact-form-group">
                        <label for="contact-name">Name</label>
                        <input type="text" id="contact-name" name="name" placeholder="Your full name" required>
                    </div>
                    <div class="contact-form-group">
                        <label for="contact-email">Email</label>
                        <input type="email" id="contact-email" name="email" placeholder="you@example.com" required>
                    </div>
                </div>
                <div class="contact-form-group">
                    <label for="contact-subject">Subject</label>
                    <input type="text" id="contact-subject" name="subject" placeholder="What is this regarding?" required>
                </div>
                <div class="contact-form-group">
                    <label for="contact-message">Message</label>
                    <textarea id="contact-message" name="message" placeholder="Tell us more..." rows="5" required></textarea>
                </div>
                <button type="submit" class="contact-btn contact-btn-primary"><?php echo esc_html( $roha_contact_form_button ); ?></button>
                <?php if ( ! $roha_contact_form_action ) : ?>
                <p class="contact-form-note"><?php echo esc_html( $roha_contact_form_note ); ?></p>
                <?php endif; ?>
            </form>
        </div>
    </div>
</section>
