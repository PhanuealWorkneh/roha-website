<?php
/**
 * ========== CONTACT FORM ==========
 * Content editable on this page's edit screen, Form tab.
 * The field labels/placeholders are functional, not editorial, so they
 * stay fixed in code — only the surrounding copy is ACF-driven. Submits to
 * roha_handle_contact_form_submit() in inc/contact-form.php, which stores
 * the message and emails the Form Settings notification address.
 */

$roha_contact_form_eyebrow = get_field( 'contact_form_eyebrow' ) ?: 'Send a Message';
$roha_contact_form_heading = get_field( 'contact_form_heading' ) ?: 'We\'d love to <em>hear from you</em>';
$roha_contact_form_button  = get_field( 'contact_form_button_label' ) ?: 'Send Message';

$roha_contact_form_status = roha_form_status( 'contact' );
?>
<!-- CONTACT FORM -->
<section class="contact-section contact-form-section" id="contact-form">
    <div class="contact-wrap">
        <div class="contact-form-header">
            <div class="contact-eyebrow"><?php echo esc_html( $roha_contact_form_eyebrow ); ?></div>
            <h2><?php echo wp_kses_post( $roha_contact_form_heading ); ?></h2>
        </div>
        <div class="contact-form-container">
            <?php if ( 'success' === $roha_contact_form_status ) : ?>
                <p class="contact-form-notice contact-form-notice--success">Thank you — your message has been sent. We'll be in touch shortly.</p>
            <?php elseif ( 'error' === $roha_contact_form_status ) : ?>
                <p class="contact-form-notice contact-form-notice--error"><?php echo esc_html( roha_form_error_message() ); ?></p>
            <?php endif; ?>
            <form class="contact-form" method="POST" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <input type="hidden" name="action" value="roha_contact_submit">
                <?php wp_nonce_field( 'roha_contact_form', 'roha_contact_form_nonce' ); ?>
                <div style="position:absolute;left:-9999px" aria-hidden="true">
                    <label for="contact-hp">Leave this field empty</label>
                    <input type="text" id="contact-hp" name="roha_contact_hp" tabindex="-1" autocomplete="off">
                </div>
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
            </form>
        </div>
    </div>
</section>
