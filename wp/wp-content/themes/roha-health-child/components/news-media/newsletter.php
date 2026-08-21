<?php
/**
 * ========== NEWSLETTER ==========
 * Content editable on this page's edit screen, Newsletter tab.
 */

$roha_news_newsletter_eyebrow = get_field( 'news_newsletter_eyebrow' ) ?: 'Stay Updated';
$roha_news_newsletter_heading = get_field( 'news_newsletter_heading' ) ?: 'Sign up for our <em>newsletter</em>';
$roha_news_newsletter_text    = get_field( 'news_newsletter_text' ) ?: 'Be the first to discover what\'s happening at Roha Medical Campus.';
$roha_news_newsletter_button  = get_field( 'news_newsletter_button_label' ) ?: 'Join';
$roha_news_newsletter_action  = get_field( 'news_newsletter_action_url' );
?>
<!-- NEWSLETTER -->
<section class="news-newsletter">
    <div class="news-wrap">
        <div class="news-newsletter-grid">
            <div class="news-newsletter-text">
                <div class="news-eyebrow news-eyebrow-light"><?php echo esc_html( $roha_news_newsletter_eyebrow ); ?></div>
                <h2><?php echo wp_kses_post( $roha_news_newsletter_heading ); ?></h2>
                <p><?php echo esc_html( $roha_news_newsletter_text ); ?></p>
            </div>
            <form class="news-newsletter-form" method="POST" action="<?php echo esc_url( $roha_news_newsletter_action ?: '#' ); ?>">
                <input type="email" name="email" placeholder="Enter your email" required>
                <button type="submit" class="news-btn news-btn-newsletter"><?php echo esc_html( $roha_news_newsletter_button ); ?></button>
            </form>
        </div>
    </div>
</section>
