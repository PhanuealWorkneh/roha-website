<?php
/**
 * ========== MORE GALLERY ITEMS ==========
 * Prefers other items in the current item's own gallery_category; if that
 * category has no other items (this is the only one in it), falls back to
 * pulling from the rest of the Gallery instead of showing nothing.
 */
$roha_gallery_more_terms   = get_the_terms( get_the_ID(), 'gallery_category' );
$roha_gallery_more_term_id = ( $roha_gallery_more_terms && ! is_wp_error( $roha_gallery_more_terms ) ) ? $roha_gallery_more_terms[0]->term_id : 0;

$roha_more_gallery = null;

if ( $roha_gallery_more_term_id ) {
	$roha_more_gallery = new WP_Query( array(
		'post_type'      => 'gallery_item',
		'posts_per_page' => 4,
		'post__not_in'   => array( get_the_ID() ),
		'orderby'        => 'date',
		'order'          => 'DESC',
		'no_found_rows'  => true,
		'tax_query'      => array(
			array(
				'taxonomy' => 'gallery_category',
				'field'    => 'term_id',
				'terms'    => $roha_gallery_more_term_id,
			),
		),
	) );
}

if ( ! $roha_more_gallery || ! $roha_more_gallery->have_posts() ) {
	$roha_more_gallery = new WP_Query( array(
		'post_type'      => 'gallery_item',
		'posts_per_page' => 4,
		'post__not_in'   => array( get_the_ID() ),
		'orderby'        => 'date',
		'order'          => 'DESC',
		'no_found_rows'  => true,
	) );
}

if ( $roha_more_gallery->have_posts() ) :
?>
<!-- MORE GALLERY ITEMS -->
<section class="gallery-item-more">
    <div class="gallery-item-more-inner">
        <div class="gallery-item-more-label">More from the Gallery</div>
        <div class="gallery-item-more-list">

            <?php while ( $roha_more_gallery->have_posts() ) : $roha_more_gallery->the_post(); ?>
            <a href="<?php the_permalink(); ?>" class="gallery-item-more-item">
                <span class="gallery-item-more-title"><?php the_title(); ?></span>
                <span class="gallery-item-more-date"><?php echo esc_html( get_the_date() ); ?> →</span>
            </a>
            <?php endwhile; wp_reset_postdata(); ?>

        </div>
    </div>
</section>
<?php endif; ?>
