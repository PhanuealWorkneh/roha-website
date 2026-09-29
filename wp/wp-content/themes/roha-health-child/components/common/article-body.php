<?php
$roha_share_url     = get_permalink();
$roha_share_url_enc = urlencode( $roha_share_url );
$roha_share_title   = urlencode( get_the_title() );
?>
<!-- ARTICLE BODY -->
<section class="article-body">
    <div class="article-body-inner">

        <div class="article-share article-share--top">
            <span class="article-share-label">Share this article</span>
            <a href="https://twitter.com/intent/tweet?url=<?php echo $roha_share_url_enc; ?>&text=<?php echo $roha_share_title; ?>" class="article-share-link" target="_blank" rel="noopener" aria-label="Share on X"><i class="fa-brands fa-x-twitter"></i></a>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $roha_share_url_enc; ?>" class="article-share-link" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo $roha_share_url_enc; ?>" class="article-share-link" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="mailto:?subject=<?php echo $roha_share_title; ?>&body=<?php echo $roha_share_url_enc; ?>" class="article-share-link" aria-label="Share by email"><i class="fa-solid fa-envelope"></i></a>
            <button type="button" class="article-share-link article-share-copy" data-share-url="<?php echo esc_url( $roha_share_url ); ?>" aria-label="Copy link"><i class="fa-solid fa-link"></i></button>
        </div>

        <div class="article-content"><?php the_content(); ?></div>

        <div class="article-share">
            <span class="article-share-label">Share this article</span>
            <a href="https://twitter.com/intent/tweet?url=<?php echo $roha_share_url_enc; ?>&text=<?php echo $roha_share_title; ?>" class="article-share-link" target="_blank" rel="noopener" aria-label="Share on X"><i class="fa-brands fa-x-twitter"></i></a>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $roha_share_url_enc; ?>" class="article-share-link" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo $roha_share_url_enc; ?>" class="article-share-link" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="mailto:?subject=<?php echo $roha_share_title; ?>&body=<?php echo $roha_share_url_enc; ?>" class="article-share-link" aria-label="Share by email"><i class="fa-solid fa-envelope"></i></a>
            <button type="button" class="article-share-link article-share-copy" data-share-url="<?php echo esc_url( $roha_share_url ); ?>" aria-label="Copy link"><i class="fa-solid fa-link"></i></button>
        </div>

    </div>
</section>

<script>
(function () {
    var copyButtons = document.querySelectorAll( '.article-share-copy' );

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
