<?php
/**
 * Items come from the Gallery post type (wp-admin > Gallery), tagged with
 * the "Photos" Gallery Category. Each tile links to the item's own page
 * (see single-gallery_item.php).
 */
$roha_photos_query = new WP_Query( array(
	'post_type'      => 'gallery_item',
	'posts_per_page' => -1,
	'orderby'        => 'date',
	'order'          => 'DESC',
	'no_found_rows'  => true,
	'tax_query'      => array(
		array(
			'taxonomy' => 'gallery_category',
			'field'    => 'name',
			'terms'    => 'Photos',
		),
	),
) );
?>
<!-- PHOTOS -->
<section id="photos" class="gallery-section">
    <div class="gallery-wrap">
        <div class="gallery-section-label">Photos</div>
        <?php if ( $roha_photos_query->have_posts() ) : ?>
        <div class="gallery-grid">
            <?php while ( $roha_photos_query->have_posts() ) : $roha_photos_query->the_post();
                $roha_thumb_id = get_post_thumbnail_id();
            ?>
            <a href="<?php the_permalink(); ?>" class="gallery-item"<?php echo $roha_thumb_id ? ' style="background-image:url(' . esc_url( wp_get_attachment_image_url( $roha_thumb_id, 'medium' ) ) . ');background-size:cover;background-position:center;"' : ''; ?>>
                <span><?php the_title(); ?></span>
            </a>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
        <?php else : ?>
        <p class="gallery-empty">No photos uploaded yet — add some from the Gallery menu in wp-admin.</p>
        <?php endif; ?>
    </div>
</section>
