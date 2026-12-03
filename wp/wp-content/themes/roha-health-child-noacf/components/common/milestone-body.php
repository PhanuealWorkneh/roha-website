<?php
/**
 * ========== MILESTONE BODY ==========
 * Pulled from the current milestone post in the Loop.
 */
$roha_milestone_image     = get_field( 'milestone_image' );
$roha_milestone_image_url = ! empty( $roha_milestone_image['sizes']['large'] )
	? $roha_milestone_image['sizes']['large']
	: ( $roha_milestone_image['url'] ?? '' );

$roha_share_url     = get_permalink();
$roha_share_url_enc = urlencode( $roha_share_url );
$roha_share_title   = urlencode( get_the_title() );
?>
<?php if ( $roha_milestone_image_url ) : ?>
<!-- MILESTONE IMAGE -->
<div class="milestone-image">
    <img src="<?php echo esc_url( $roha_milestone_image_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
</div>
<?php endif; ?>

<!-- MILESTONE BODY -->
<section class="milestone-body">
    <div class="milestone-body-inner">

        <div class="milestone-share milestone-share--top">
            <span class="milestone-share-label">Share this article</span>
            <a href="https://twitter.com/intent/tweet?url=<?php echo $roha_share_url_enc; ?>&text=<?php echo $roha_share_title; ?>" class="milestone-share-link" target="_blank" rel="noopener" aria-label="Share on X"><i class="fa-brands fa-x-twitter"></i></a>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $roha_share_url_enc; ?>" class="milestone-share-link" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo $roha_share_url_enc; ?>" class="milestone-share-link" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="mailto:?subject=<?php echo $roha_share_title; ?>&body=<?php echo $roha_share_url_enc; ?>" class="milestone-share-link" aria-label="Share by email"><i class="fa-solid fa-envelope"></i></a>
            <button type="button" class="milestone-share-link milestone-share-copy" data-share-url="<?php echo esc_url( $roha_share_url ); ?>" aria-label="Copy link"><i class="fa-solid fa-link"></i></button>
        </div>

        <?php if ( get_the_content() ) : ?>
        <div class="milestone-content"><?php the_content(); ?></div>
        <?php else : ?>
        <p class="milestone-content-empty">Details coming soon.</p>
        <?php endif; ?>

        <div class="milestone-share">
            <span class="milestone-share-label">Share this article</span>
            <a href="https://twitter.com/intent/tweet?url=<?php echo $roha_share_url_enc; ?>&text=<?php echo $roha_share_title; ?>" class="milestone-share-link" target="_blank" rel="noopener" aria-label="Share on X"><i class="fa-brands fa-x-twitter"></i></a>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $roha_share_url_enc; ?>" class="milestone-share-link" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo $roha_share_url_enc; ?>" class="milestone-share-link" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="mailto:?subject=<?php echo $roha_share_title; ?>&body=<?php echo $roha_share_url_enc; ?>" class="milestone-share-link" aria-label="Share by email"><i class="fa-solid fa-envelope"></i></a>
            <button type="button" class="milestone-share-link milestone-share-copy" data-share-url="<?php echo esc_url( $roha_share_url ); ?>" aria-label="Copy link"><i class="fa-solid fa-link"></i></button>
        </div>

    </div>
</section>

<script>
(function () {
    var copyButtons = document.querySelectorAll( '.milestone-share-copy' );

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
