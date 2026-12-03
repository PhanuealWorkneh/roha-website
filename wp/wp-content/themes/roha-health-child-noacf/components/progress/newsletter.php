<?php
$roha_newsletter_status = roha_form_status( 'newsletter' );

$roha_progress_newsletter_eyebrow      = get_field( 'progress_newsletter_eyebrow' ) ?: 'Stay Updated';
$roha_progress_newsletter_heading      = get_field( 'progress_newsletter_heading' ) ?: 'Sign up for our <em>newsletter</em>';
$roha_progress_newsletter_text         = get_field( 'progress_newsletter_text' ) ?: "Be the first to discover what's happening at Roha Medical Campus.";
$roha_progress_newsletter_button_label = get_field( 'progress_newsletter_button_label' ) ?: 'Join';
?>
<!-- NEWSLETTER -->
<section class="progress-newsletter" id="newsletter-form">
    <div class="progress-newsletter-inner">
        <div class="progress-newsletter-text">
            <div class="progress-eyebrow progress-eyebrow-light"><?php echo esc_html( $roha_progress_newsletter_eyebrow ); ?></div>
            <h2><?php echo wp_kses_post( $roha_progress_newsletter_heading ); ?></h2>
            <p><?php echo esc_html( $roha_progress_newsletter_text ); ?></p>
            <?php if ( 'success' === $roha_newsletter_status ) : ?>
                <p class="progress-newsletter-notice">Thanks for signing up!</p>
            <?php elseif ( 'error' === $roha_newsletter_status ) : ?>
                <p class="progress-newsletter-notice"><?php echo esc_html( roha_form_error_message() ); ?></p>
            <?php endif; ?>
        </div>
        <form class="progress-newsletter-form" method="POST" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
            <input type="hidden" name="action" value="roha_newsletter_submit">
            <input type="hidden" name="source" value="progress">
            <?php wp_nonce_field( 'roha_newsletter_form', 'roha_newsletter_form_nonce' ); ?>
            <span style="position:absolute;left:-9999px" aria-hidden="true">
                <input type="text" name="roha_newsletter_hp" tabindex="-1" autocomplete="off">
            </span>
            <input type="email" name="email" placeholder="Enter your email" required>
            <button type="submit" class="progress-btn progress-btn-newsletter"><?php echo esc_html( $roha_progress_newsletter_button_label ); ?></button>
        </form>
    </div>
</section>