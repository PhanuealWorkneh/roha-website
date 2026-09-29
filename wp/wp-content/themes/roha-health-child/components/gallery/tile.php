<?php
/**
 * Renders one Gallery Item tile inside a `.gallery-grid`. Included from
 * inside a WP_Query loop, right after the_post(), by both section.php
 * (one category's grid) and all-grid.php (every category's items in one
 * combined grid) — kept as a single partial so the tile markup only needs
 * to be maintained in one place.
 */
$roha_tile_permalink      = get_permalink();
$roha_tile_cover_url      = roha_get_gallery_item_cover_url( get_the_ID() );
$roha_tile_cover_is_video = roha_gallery_item_cover_is_video( get_the_ID() );
$roha_tile_video_embed    = $roha_tile_cover_is_video ? get_field( 'cover_video', get_the_ID() ) : '';
$roha_tile_media_style    = $roha_tile_cover_url ? ' style="background-image:url(' . esc_url( $roha_tile_cover_url ) . ');background-size:cover;background-position:center;"' : '';

$roha_tile_categories = get_the_terms( get_the_ID(), 'gallery_category' );
$roha_tile_category   = ( $roha_tile_categories && ! is_wp_error( $roha_tile_categories ) ) ? $roha_tile_categories[0] : null;
?>
<div class="gallery-tile">
    <?php if ( $roha_tile_video_embed ) : ?>
        <button type="button" class="gallery-tile-media gallery-tile-media-video"<?php echo $roha_tile_media_style; ?> data-gallery-video="<?php echo esc_attr( $roha_tile_video_embed ); ?>" aria-label="<?php echo esc_attr( sprintf( 'Play video: %s', get_the_title() ) ); ?>">
            <span class="gallery-tile-play"></span>
        </button>
    <?php else : ?>
        <a href="<?php echo esc_url( $roha_tile_permalink ); ?>" class="gallery-tile-media"<?php echo $roha_tile_media_style; ?>></a>
    <?php endif; ?>
    <div class="gallery-tile-footer">
        <a href="<?php echo esc_url( $roha_tile_permalink ); ?>" class="gallery-tile-caption"><?php the_title(); ?></a>
        <a href="<?php echo esc_url( $roha_tile_permalink ); ?>" class="gallery-tile-cta">Explore <span class="gallery-tile-cta-arrow">&rarr;</span></a>
    </div>
    <?php if ( $roha_tile_category ) : ?>
        <div class="gallery-tile-category"><?php echo esc_html( $roha_tile_category->name ); ?></div>
    <?php endif; ?>
</div>
