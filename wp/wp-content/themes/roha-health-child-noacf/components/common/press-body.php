<?php
/**
 * ========== RELEASE BODY ==========
 * Pulled from the current press_release post in the Loop. The imported
 * releases already open with an inline dateline inside the_content(), so
 * the separate dateline field only renders when one's explicitly set —
 * useful for new releases created from scratch in wp-admin.
 */

$roha_press_dateline = get_field( 'press_dateline' );
$roha_share_url      = get_permalink();
$roha_share_url_enc  = urlencode( $roha_share_url );
$roha_share_title    = urlencode( get_the_title() );
?>
<!-- RELEASE BODY -->
<section class="press-body">
    <div class="press-body-inner">

        <div class="press-share press-share--top">
            <span class="press-share-label">Share this article</span>
            <a href="https://twitter.com/intent/tweet?url=<?php echo $roha_share_url_enc; ?>&text=<?php echo $roha_share_title; ?>" class="press-share-link" target="_blank" rel="noopener" aria-label="Share on X"><i class="fa-brands fa-x-twitter"></i></a>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $roha_share_url_enc; ?>" class="press-share-link" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo $roha_share_url_enc; ?>" class="press-share-link" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="mailto:?subject=<?php echo $roha_share_title; ?>&body=<?php echo $roha_share_url_enc; ?>" class="press-share-link" aria-label="Share by email"><i class="fa-solid fa-envelope"></i></a>
            <button type="button" class="press-share-link press-share-copy" data-share-url="<?php echo esc_url( $roha_share_url ); ?>" aria-label="Copy link"><i class="fa-solid fa-link"></i></button>
        </div>

        <?php if ( $roha_press_dateline ) : ?>
        <div class="press-dateline"><?php echo esc_html( $roha_press_dateline ); ?></div>
        <?php endif; ?>

        <div class="press-paragraph"><?php the_content(); ?></div>

        <div class="press-share">
            <span class="press-share-label">Share this article</span>
            <a href="https://twitter.com/intent/tweet?url=<?php echo $roha_share_url_enc; ?>&text=<?php echo $roha_share_title; ?>" class="press-share-link" target="_blank" rel="noopener" aria-label="Share on X"><i class="fa-brands fa-x-twitter"></i></a>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $roha_share_url_enc; ?>" class="press-share-link" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo $roha_share_url_enc; ?>" class="press-share-link" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="mailto:?subject=<?php echo $roha_share_title; ?>&body=<?php echo $roha_share_url_enc; ?>" class="press-share-link" aria-label="Share by email"><i class="fa-solid fa-envelope"></i></a>
            <button type="button" class="press-share-link press-share-copy" data-share-url="<?php echo esc_url( $roha_share_url ); ?>" aria-label="Copy link"><i class="fa-solid fa-link"></i></button>
        </div>

        <div class="press-about">
            <div class="press-about-label">About Roha Health</div>
            <p>Roha Health is a pan-African healthcare company committed to expanding access to high-quality, dignified healthcare across Africa. Its flagship facility, Roha Advanced Multispecialty Hospital, is currently under construction in Addis Ababa, Ethiopia, and is designed to provide comprehensive, internationally benchmarked care to patients in Ethiopia and across the region.</p>
        </div>

        <div class="press-media-contact">
            <div class="press-media-contact-label">Media Contact</div>
            <a href="mailto:media@rohamedicalcampus.com" class="press-media-contact-email">media@rohamedicalcampus.com</a>
        </div>
    </div>
</section>

<script>
(function () {
    var copyButtons = document.querySelectorAll( '.press-share-copy' );

    copyButtons.forEach( function ( button ) {
        button.addEventListener( 'click', function () {
            var url  = button.getAttribute( 'data-share-url' );
            var icon = button.querySelector( 'i' );

            var showCopied = function () {
                icon.className = 'fa-solid fa-check';
                button.classList.add( 'is-copied' );
                setTimeout( function () {
                    icon.className = 'fa-solid fa-link';
                    button.classList.remove( 'is-copied' );
                }, 2000 );
            };

            if ( navigator.clipboard && navigator.clipboard.writeText ) {
                navigator.clipboard.writeText( url ).then( showCopied );
            } else {
                var temp = document.createElement( 'textarea' );
                temp.value = url;
                temp.style.position = 'fixed';
                temp.style.opacity = '0';
                document.body.appendChild( temp );
                temp.select();
                document.execCommand( 'copy' );
                document.body.removeChild( temp );
                showCopied();
            }
        } );
    } );
})();
</script>
