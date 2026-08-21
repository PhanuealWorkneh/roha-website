<?php
/**
 * ========== NEWSLETTER ==========
 * Content editable on this page's edit screen, Newsletter tab.
 */

$roha_contact_newsletter_eyebrow = get_field( 'contact_newsletter_eyebrow' ) ?: 'Stay Updated';
$roha_contact_newsletter_heading = get_field( 'contact_newsletter_heading' ) ?: 'Sign up for our <em>newsletter</em>';
$roha_contact_newsletter_text    = get_field( 'contact_newsletter_text' ) ?: 'Be the first to discover what\'s happening at Roha Medical Campus.';
$roha_contact_newsletter_button  = get_field( 'contact_newsletter_button_label' ) ?: 'Join';
$roha_contact_newsletter_action  = get_field( 'contact_newsletter_action_url' );
?>
<!-- NEWSLETTER -->
<section class="contact-newsletter">
    <div class="contact-wrap">
        <div class="contact-newsletter-grid">
            <div class="contact-newsletter-text">
                <div class="contact-eyebrow contact-eyebrow-light"><?php echo esc_html( $roha_contact_newsletter_eyebrow ); ?></div>
                <h2><?php echo wp_kses_post( $roha_contact_newsletter_heading ); ?></h2>
                <p><?php echo esc_html( $roha_contact_newsletter_text ); ?></p>
            </div>
            <form class="contact-newsletter-form" method="POST" action="<?php echo esc_url( $roha_contact_newsletter_action ?: '#' ); ?>">
                <input type="email" name="email" placeholder="Enter your email" required>
                <button type="submit" class="contact-btn contact-btn-newsletter"><?php echo esc_html( $roha_contact_newsletter_button ); ?></button>
            </form>
        </div>
    </div>
</section>
