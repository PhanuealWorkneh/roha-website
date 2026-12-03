<?php
/**
 * 404 template.
 */

get_header();
?>

<style>
<?php require ROHA_THEME_DIR . '/components/common/error-404.css'; ?>
</style>

<!-- 404 -->
<section class="error-404-section">
    <div class="error-404-inner">
        <div class="error-404-code">404</div>
        <h1>Page not found</h1>
        <p class="error-404-sub">The page you're looking for may have been moved, renamed, or no longer exists.</p>
        <div class="error-404-actions">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-primary">Back to Home</a>
            <a href="<?php echo esc_url( roha_page_url( 'news-media' ) ); ?>" class="error-404-link">News &amp; Media</a>
            <a href="<?php echo esc_url( roha_page_url( 'contact-us' ) ); ?>" class="error-404-link">Contact Us</a>
        </div>
    </div>
</section>

<?php get_footer(); ?>
