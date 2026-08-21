<?php
/**
 * ========== RELEASE BODY ==========
 * Pulled from the current press_release post in the Loop. The imported
 * releases already open with an inline dateline inside the_content(), so
 * the separate dateline field only renders when one's explicitly set —
 * useful for new releases created from scratch in wp-admin.
 */

$roha_press_dateline = get_field( 'press_dateline' );
?>
<!-- RELEASE BODY -->
<section class="press-body">
    <div class="press-body-inner">

        <?php if ( $roha_press_dateline ) : ?>
        <div class="press-dateline"><?php echo esc_html( $roha_press_dateline ); ?></div>
        <?php endif; ?>

        <div class="press-paragraph"><?php the_content(); ?></div>

        <div class="press-share">
            <a href="https://twitter.com/RohaMedCampus" class="article-share-link" target="_blank">X</a>
            <a href="https://www.facebook.com/RohaMedicalCampus/" class="article-share-link" target="_blank">FB</a>
            <a href="https://et.linkedin.com/company/roha-medical-campus" class="article-share-link" target="_blank">in</a>
        </div>

        <div class="press-about">
            <div class="press-about-label">About Roha Medical Campus</div>
            <p>Roha Medical Campus is an integrated health campus under development in the heart of Addis Ababa, Ethiopia, providing world-class, high-quality, affordable healthcare. It is being developed by Roha Group, an investment firm that responsibly builds companies in Africa.</p>
        </div>

        <div class="press-media-contact">
            <div class="press-media-contact-label">Media Contact</div>
            <a href="mailto:media@rohamedicalcampus.com" class="press-media-contact-email">media@rohamedicalcampus.com</a>
        </div>
    </div>
</section>
