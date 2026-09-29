<?php
/**
 * ========== NEWSLETTER ==========
 * Content editable on this page's edit screen, Newsletter tab.
 */

$roha_news_newsletter_eyebrow = get_field( 'news_newsletter_eyebrow' ) ?: 'Stay Updated';
$roha_news_newsletter_heading = get_field( 'news_newsletter_heading' ) ?: 'Sign up for our <em>newsletter</em>';
$roha_news_newsletter_text    = get_field( 'news_newsletter_text' ) ?: 'Be the first to discover what\'s happening at Roha Medical Campus.';
$roha_news_newsletter_button  = get_field( 'news_newsletter_button_label' ) ?: 'Join';

$roha_newsletter_status = roha_form_status( 'newsletter' );
?>
<!-- NEWSLETTER -->
<section class="news-newsletter" id="newsletter-form">
    <div class="news-wrap">
        <div class="news-newsletter-grid">
            <div class="news-newsletter-text">
                <div class="news-eyebrow news-eyebrow-light"><?php echo esc_html( $roha_news_newsletter_eyebrow ); ?></div>
                <h2><?php echo wp_kses_post( $roha_news_newsletter_heading ); ?></h2>
                <p><?php echo esc_html( $roha_news_newsletter_text ); ?></p>
                <?php if ( 'success' === $roha_newsletter_status ) : ?>
                    <p class="news-newsletter-notice">Thanks for signing up!</p>
                <?php elseif ( 'error' === $roha_newsletter_status ) : ?>
                    <p class="news-newsletter-notice"><?php echo esc_html( roha_form_error_message() ); ?></p>
                <?php endif; ?>
            </div>
            <form class="news-newsletter-form" method="POST" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <input type="hidden" name="action" value="roha_newsletter_submit">
                <input type="hidden" name="source" value="news-media">
                <?php wp_nonce_field( 'roha_newsletter_form', 'roha_newsletter_form_nonce' ); ?>
                <span style="position:absolute;left:-9999px" aria-hidden="true">
                    <input type="text" name="roha_newsletter_hp" tabindex="-1" autocomplete="off">
                </span>
                <input type="email" name="email" placeholder="Enter your email" required>
                <button type="submit" class="news-btn news-btn-newsletter"><?php echo esc_html( $roha_news_newsletter_button ); ?></button>
            </form>
        </div>
    </div>
</section>
