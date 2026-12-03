<?php
/**
 * Renders every Gallery Item from every category in a single continuous
 * grid, ordered by date — used for the "All" tab pane in page-gallery.php
 * so items from different categories are interleaved together (in upload
 * order) instead of grouped under separate per-category sections.
 */
$roha_all_query = new WP_Query( array(
	'post_type'      => 'gallery_item',
	'posts_per_page' => -1,
	'orderby'        => 'date',
	'order'          => 'DESC',
	'no_found_rows'  => true,
) );
?>
<!-- GALLERY: ALL CATEGORIES -->
<section class="gallery-section">
    <div class="gallery-wrap">
        <?php if ( $roha_all_query->have_posts() ) : ?>
        <div class="gallery-grid">
            <?php while ( $roha_all_query->have_posts() ) : $roha_all_query->the_post();
                require ROHA_THEME_DIR . '/components/gallery/tile.php';
            endwhile; wp_reset_postdata(); ?>
        </div>
        <?php else : ?>
        <p class="gallery-empty">No gallery items uploaded yet — add some from the Gallery menu in wp-admin.</p>
        <?php endif; ?>
    </div>
</section>
