<?php
/**
 * Items come from the Gallery post type (wp-admin > Gallery), tagged with
 * the "Videos" Gallery Category. Each card links to the item's own page
 * (see single-gallery_item.php), where the video actually plays.
 */
$roha_videos_query = new WP_Query( array(
	'post_type'      => 'gallery_item',
	'posts_per_page' => -1,
	'orderby'        => 'date',
	'order'          => 'DESC',
	'no_found_rows'  => true,
	'tax_query'      => array(
		array(
			'taxonomy' => 'gallery_category',
			'field'    => 'name',
			'terms'    => 'Videos',
		),
	),
) );
?>
<!-- VIDEOS -->
<section id="videos" class="gallery-section gallery-section-soft">
    <div class="gallery-wrap">
        <div class="gallery-section-label">Videos</div>
        <?php if ( $roha_videos_query->have_posts() ) : ?>
        <div class="gallery-video-grid">
            <?php while ( $roha_videos_query->have_posts() ) : $roha_videos_query->the_post();
                $roha_thumb_id = get_post_thumbnail_id();
            ?>
            <a href="<?php the_permalink(); ?>" class="gallery-video-card">
                <div class="gallery-video-thumb"<?php echo $roha_thumb_id ? ' style="background-image:url(' . esc_url( wp_get_attachment_image_url( $roha_thumb_id, 'medium' ) ) . ');background-size:cover;background-position:center;"' : ''; ?>>
                    <div class="gallery-video-play"></div>
                </div>
                <div class="gallery-video-info">
                    <div class="gallery-video-title"><?php the_title(); ?></div>
                    <div class="gallery-video-meta"><?php echo esc_html( get_the_date() ); ?></div>
                </div>
            </a>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
        <?php else : ?>
        <p class="gallery-empty">No videos uploaded yet — add some from the Gallery menu in wp-admin.</p>
        <?php endif; ?>
    </div>
</section>
