<?php
/**
 * ========== RESOURCE CATEGORIES ==========
 * One section per resource_category term (Brand Assets, Policies &
 * Certifications, Press Kit, and any new ones added in wp-admin), each
 * listing its resource posts in the same row layout. A category with no
 * resources yet is skipped rather than shown empty.
 */

$roha_resource_categories = get_terms( array(
	'taxonomy'   => 'resource_category',
	'hide_empty' => false,
	'orderby'    => 'term_order',
) );

if ( is_wp_error( $roha_resource_categories ) ) {
	$roha_resource_categories = array();
}

$roha_resource_total = 0;

foreach ( $roha_resource_categories as $roha_category ) :
	$roha_resources_query = new WP_Query( array(
		'post_type'      => 'resource',
		'posts_per_page' => 20,
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
		'no_found_rows'  => true,
		'tax_query'      => array(
			array(
				'taxonomy' => 'resource_category',
				'field'    => 'term_id',
				'terms'    => $roha_category->term_id,
			),
		),
	) );

	if ( ! $roha_resources_query->have_posts() ) {
		continue;
	}
	$roha_resource_total += $roha_resources_query->post_count;
	?>
<!-- <?php echo esc_html( strtoupper( $roha_category->name ) ); ?> -->
<section class="resources-section resources-policies">
    <div class="resources-wrap">
        <div class="resources-section-label"><?php echo esc_html( $roha_category->name ); ?></div>
        <div class="resources-policies-list">

            <?php while ( $roha_resources_query->have_posts() ) : $roha_resources_query->the_post();
                $roha_file     = get_field( 'resource_file' );
                $roha_file_url = ! empty( $roha_file['url'] ) ? $roha_file['url'] : '';
                ?>
            <a href="<?php echo esc_url( $roha_file_url ?: '#' ); ?>" class="resources-policy-item"<?php echo $roha_file_url ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
                <div class="resources-policy-left">
                    <span class="resources-policy-dot <?php echo $roha_file_url ? 'resources-policy-dot-red' : 'resources-policy-dot-gray'; ?>"></span>
                    <span class="resources-policy-name<?php echo $roha_file_url ? '' : ' resources-policy-pending'; ?>"><?php the_title(); ?></span>
                </div>
                <?php if ( $roha_file_url ) : ?>
                <span class="resources-policy-download">PDF ↓</span>
                <?php else : ?>
                <span class="resources-policy-status">Pending</span>
                <?php endif; ?>
            </a>
            <?php endwhile; wp_reset_postdata(); ?>

        </div>
    </div>
</section>
<?php
endforeach;

if ( ! $roha_resource_total ) :
	$roha_resources_placeholder_text = get_field( 'resources_placeholder_text' ) ?: "All downloads on this page are placeholders — add resources from the Resources menu in wp-admin and they'll appear here, grouped by category.";
	?>
<section class="resources-section resources-policies">
    <div class="resources-wrap">
        <div class="resources-placeholder">
            <p><?php echo esc_html( $roha_resources_placeholder_text ); ?></p>
        </div>
    </div>
</section>
<?php endif; ?>

