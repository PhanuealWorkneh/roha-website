<?php
$roha_gallery_terms = get_the_terms( get_the_ID(), 'gallery_category' );
$roha_gallery_tag    = ( $roha_gallery_terms && ! is_wp_error( $roha_gallery_terms ) ) ? $roha_gallery_terms[0]->name : '';
?>
<!-- GALLERY ITEM HEADER -->
<header class="gallery-item-header">
    <div class="gallery-item-header-inner">
        <a href="<?php echo esc_url( roha_page_url( 'gallery' ) ); ?>" class="gallery-item-back-link">← Back to Gallery</a>
        <div class="gallery-item-meta">
            <?php if ( $roha_gallery_tag ) : ?>
                <span class="gallery-item-tag"><?php echo esc_html( $roha_gallery_tag ); ?></span>
            <?php endif; ?>
            <span class="gallery-item-date"><?php echo esc_html( get_the_date() ); ?></span>
        </div>
        <h1 class="gallery-item-title"><?php the_title(); ?></h1>
    </div>
</header>
