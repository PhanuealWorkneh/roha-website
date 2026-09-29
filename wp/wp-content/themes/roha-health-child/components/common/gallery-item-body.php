<?php
$roha_share_url     = get_permalink();
$roha_share_url_enc = urlencode( $roha_share_url );
$roha_share_title   = urlencode( get_the_title() );
$roha_has_content   = (bool) get_the_content();
?>
<?php if ( $roha_has_content ) : ?>
<!-- GALLERY ITEM BODY -->
<section class="gallery-item-body">
    <div class="gallery-item-body-inner">

        <div class="gallery-item-share gallery-item-share--top">
            <span class="gallery-item-share-label">Share this article</span>
            <a href="https://twitter.com/intent/tweet?url=<?php echo $roha_share_url_enc; ?>&text=<?php echo $roha_share_title; ?>" class="gallery-item-share-link" target="_blank" rel="noopener" aria-label="Share on X"><i class="fa-brands fa-x-twitter"></i></a>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $roha_share_url_enc; ?>" class="gallery-item-share-link" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo $roha_share_url_enc; ?>" class="gallery-item-share-link" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="mailto:?subject=<?php echo $roha_share_title; ?>&body=<?php echo $roha_share_url_enc; ?>" class="gallery-item-share-link" aria-label="Share by email"><i class="fa-solid fa-envelope"></i></a>
            <button type="button" class="gallery-item-share-link gallery-item-share-copy" data-share-url="<?php echo esc_url( $roha_share_url ); ?>" aria-label="Copy link"><i class="fa-solid fa-link"></i></button>
        </div>

        <div class="gallery-item-content"><?php the_content(); ?></div>

    </div>
</section>
<?php else : ?>
<!-- GALLERY ITEM SHARE (no body content — sits right before the media starts) -->
<div class="gallery-item-share-lead">
    <div class="gallery-item-share gallery-item-share--top">
        <span class="gallery-item-share-label">Share this article</span>
        <a href="https://twitter.com/intent/tweet?url=<?php echo $roha_share_url_enc; ?>&text=<?php echo $roha_share_title; ?>" class="gallery-item-share-link" target="_blank" rel="noopener" aria-label="Share on X"><i class="fa-brands fa-x-twitter"></i></a>
        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $roha_share_url_enc; ?>" class="gallery-item-share-link" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
        <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo $roha_share_url_enc; ?>" class="gallery-item-share-link" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
        <a href="mailto:?subject=<?php echo $roha_share_title; ?>&body=<?php echo $roha_share_url_enc; ?>" class="gallery-item-share-link" aria-label="Share by email"><i class="fa-solid fa-envelope"></i></a>
        <button type="button" class="gallery-item-share-link gallery-item-share-copy" data-share-url="<?php echo esc_url( $roha_share_url ); ?>" aria-label="Copy link"><i class="fa-solid fa-link"></i></button>
    </div>
</div>
<?php endif; ?>
