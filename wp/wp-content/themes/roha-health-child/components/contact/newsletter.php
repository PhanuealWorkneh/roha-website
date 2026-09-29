<?php
/**
 * ========== NEWSLETTER ==========
 * Content editable on this page's edit screen, Newsletter tab.
 */

$roha_contact_newsletter_eyebrow = get_field( 'contact_newsletter_eyebrow' ) ?: 'Stay Updated';
$roha_contact_newsletter_heading = get_field( 'contact_newsletter_heading' ) ?: 'Sign up for our <em>newsletter</em>';
$roha_contact_newsletter_text    = get_field( 'contact_newsletter_text' ) ?: 'Be the first to discover what\'s happening at Roha Health.';
$roha_contact_newsletter_button  = get_field( 'contact_newsletter_button_label' ) ?: 'Join';

$roha_newsletter_status = roha_form_status( 'newsletter' );
?>
<!-- NEWSLETTER -->
<section class="contact-newsletter" id="newsletter-form">
    <div class="contact-wrap">
        <div class="contact-newsletter-grid">
            <div class="contact-newsletter-text">
                <div class="contact-eyebrow contact-eyebrow-light"><?php echo esc_html( $roha_contact_newsletter_eyebrow ); ?></div>
                <h2><?php echo wp_kses_post( $roha_contact_newsletter_heading ); ?></h2>
                <p><?php echo esc_html( $roha_contact_newsletter_text ); ?></p>
                <?php if ( 'success' === $roha_newsletter_status ) : ?>
                    <p class="contact-newsletter-notice">Thanks for signing up!</p>
                <?php elseif ( 'error' === $roha_newsletter_status ) : ?>
                    <p class="contact-newsletter-notice"><?php echo esc_html( roha_form_error_message() ); ?></p>
                <?php endif; ?>
            </div>
            <form class="contact-newsletter-form" method="POST" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <input type="hidden" name="action" value="roha_newsletter_submit">
                <input type="hidden" name="source" value="contact">
                <?php wp_nonce_field( 'roha_newsletter_form', 'roha_newsletter_form_nonce' ); ?>
                <span style="position:absolute;left:-9999px" aria-hidden="true">
                    <input type="text" name="roha_newsletter_hp" tabindex="-1" autocomplete="off">
                </span>
                <input type="email" name="email" placeholder="Enter your email" required>
                <button type="submit" class="contact-btn contact-btn-newsletter"><?php echo esc_html( $roha_contact_newsletter_button ); ?></button>
            </form>
        </div>
    </div>
</section>
