<?php
/**
 * Renders one Gallery Category section: the category's taxonomy
 * description (set on Gallery > Categories in wp-admin) and a grid of its
 * Gallery Items. Required once per term, for that term's own tab pane, by
 * page-gallery.php, which sets $roha_gallery_section_term (WP_Term) and
 * $roha_gallery_section_soft (bool, alternates the section background)
 * before requiring this file. The "All" tab pane uses all-grid.php
 * instead, so every category's items appear together in one grid rather
 * than under separate per-category sections.
 */
$roha_section_term = $roha_gallery_section_term;
$roha_section_soft  = ! empty( $roha_gallery_section_soft );

$roha_section_query = new WP_Query( array(
	'post_type'      => 'gallery_item',
	'posts_per_page' => -1,
	'orderby'        => 'date',
	'order'          => 'DESC',
	'no_found_rows'  => true,
	'tax_query'      => array(
		array(
			'taxonomy' => 'gallery_category',
			'field'    => 'term_id',
			'terms'    => $roha_section_term->term_id,
		),
	),
) );
?>
<!-- GALLERY CATEGORY: <?php echo esc_html( $roha_section_term->name ); ?> -->
<section id="<?php echo esc_attr( $roha_section_term->slug ); ?>" class="gallery-section<?php echo $roha_section_soft ? ' gallery-section-soft' : ''; ?>">
    <div class="gallery-wrap">
        <div class="gallery-section-label"><?php echo esc_html( $roha_section_term->name ); ?></div>
        <?php if ( $roha_section_term->description ) : ?>
            <p class="gallery-section-desc"><?php echo esc_html( $roha_section_term->description ); ?></p>
        <?php endif; ?>
        <?php if ( $roha_section_query->have_posts() ) : ?>
        <div class="gallery-grid">
            <?php while ( $roha_section_query->have_posts() ) : $roha_section_query->the_post();
                require ROHA_THEME_DIR . '/components/gallery/tile.php';
            endwhile; wp_reset_postdata(); ?>
        </div>
        <?php else : ?>
        <p class="gallery-empty">No <?php echo esc_html( strtolower( $roha_section_term->name ) ); ?> uploaded yet</p>
        <?php endif; ?>
    </div>
</section>
