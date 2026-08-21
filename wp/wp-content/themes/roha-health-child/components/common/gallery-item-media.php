<?php
$roha_gallery_media_ids = roha_get_gallery_media_ids( get_the_ID() );
?>
<!-- GALLERY ITEM MEDIA -->
<div class="gallery-item-media">
    <?php if ( $roha_gallery_media_ids ) : ?>
        <div class="gallery-item-media-grid">
            <?php foreach ( $roha_gallery_media_ids as $roha_gallery_media_index => $roha_gallery_media_id ) :
                $roha_gallery_is_video = wp_attachment_is( 'video', $roha_gallery_media_id );
                $roha_gallery_media_url = $roha_gallery_is_video ? wp_get_attachment_url( $roha_gallery_media_id ) : wp_get_attachment_image_url( $roha_gallery_media_id, 'large' );
            ?>
                <div class="gallery-item-media-cell<?php echo ( 0 === $roha_gallery_media_index ) ? ' gallery-item-media-cell-lead' : ''; ?>">
                    <?php if ( $roha_gallery_is_video ) : ?>
                        <video src="<?php echo esc_url( $roha_gallery_media_url ); ?>" controls></video>
                    <?php else : ?>
                        <img src="<?php echo esc_url( $roha_gallery_media_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" />
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php elseif ( has_post_thumbnail() ) : ?>
        <div class="gallery-item-media-grid">
            <div class="gallery-item-media-cell gallery-item-media-cell-lead">
                <?php the_post_thumbnail( 'large' ); ?>
            </div>
        </div>
    <?php endif; ?>
</div>
