<?php
/**
 * ========== OPEN POSITIONS ==========
 * Backed by the "job_vacancy" post type (see inc/post-types.php and
 * inc/vacancy-fields.php) instead of the old "career_positions_items"
 * repeater. Shows published vacancies that are open — via
 * roha_vacancy_is_open_now(), so a vacancy past its Application Deadline
 * drops off automatically even if Status is still set to "Open" — and whose
 * "Show on Careers Page" toggle is on. Editors can also just hide an open
 * role without closing it, or move a post to Draft to pull it from this list.
 */

$roha_career_positions_eyebrow = get_field( 'career_positions_eyebrow' ) ?: 'Opportunities';
$roha_career_positions_heading = get_field( 'career_positions_heading' ) ?: 'Currently open positions';
$roha_career_positions_note    = get_field( 'career_positions_note' ) ?: 'More positions will be advertised here as the campus approaches opening. Register your interest below to be notified first.';

$roha_career_positions_empty_title = get_field( 'career_positions_empty_title' ) ?: 'No positions currently open';
$roha_career_positions_empty_text  = get_field( 'career_positions_empty_text' ) ?: 'We are still in the pre-opening phase. Register your interest below and we will reach out as soon as roles matching your profile are advertised — often before any external posting.';

$roha_career_positions_query = new WP_Query( array(
	'post_type'      => 'job_vacancy',
	'post_status'    => 'publish',
	'posts_per_page' => -1,
	'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
	'meta_query'     => array(
		'relation' => 'OR',
		array(
			'key'     => 'show_on_careers_page',
			'value'   => '0',
			'compare' => '!=',
		),
		array(
			'key'     => 'show_on_careers_page',
			'compare' => 'NOT EXISTS',
		),
	),
) );

$roha_career_positions_posts = array_filter( $roha_career_positions_query->posts, function( $roha_p ) {
	return roha_vacancy_is_open_now( $roha_p->ID );
} );

$roha_vacancy_type_choices = array(
	'full_time'  => 'Full-time',
	'part_time'  => 'Part-time',
	'contract'   => 'Contract',
	'internship' => 'Internship',
	'locum'      => 'Locum',
);
?>
<!-- OPEN POSITIONS -->
<section class="career-section career-section-dark" id="positions">
    <div class="career-wrap">
        <div class="career-section-head">
            <div class="career-eyebrow career-eyebrow-light"><?php echo esc_html( $roha_career_positions_eyebrow ); ?></div>
            <h2><?php echo esc_html( $roha_career_positions_heading ); ?></h2>
        </div>
        <div class="career-positions-wrap">
            <?php if ( $roha_career_positions_posts ) : ?>
                <?php global $post; ?>
                <?php foreach ( $roha_career_positions_posts as $post ) : setup_postdata( $post );
                    $roha_position_terms = get_the_terms( get_the_ID(), 'job_department' );
                    $roha_position_dept  = ( $roha_position_terms && ! is_wp_error( $roha_position_terms ) ) ? $roha_position_terms[0]->name : '';
                    $roha_position_type_key = get_field( 'employment_type' );
                    $roha_position_type = isset( $roha_vacancy_type_choices[ $roha_position_type_key ] ) ? $roha_vacancy_type_choices[ $roha_position_type_key ] : '';
                    $roha_position_location = get_field( 'location' );
                ?>
                <a href="<?php the_permalink(); ?>" class="career-position-card">
                    <div>
                        <p class="career-position-title"><?php the_title(); ?></p>
                        <div class="career-position-meta">
                            <?php if ( $roha_position_dept ) : ?>
                            <span class="career-position-tag career-tag-dept"><?php echo esc_html( $roha_position_dept ); ?></span>
                            <?php endif; ?>
                            <?php if ( $roha_position_type ) : ?>
                            <span class="career-position-tag career-tag-type"><?php echo esc_html( $roha_position_type ); ?></span>
                            <?php endif; ?>
                            <?php if ( $roha_position_location ) : ?>
                            <span class="career-position-tag career-tag-loc"><?php echo esc_html( $roha_position_location ); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <span class="career-btn-apply">View &amp; Apply</span>
                </a>
                <?php endforeach; wp_reset_postdata(); ?>
                <p class="career-positions-note"><?php echo esc_html( $roha_career_positions_note ); ?></p>
            <?php else : ?>
                <div class="career-positions-empty">
                    <strong><?php echo esc_html( $roha_career_positions_empty_title ); ?></strong>
                    <p><?php echo esc_html( $roha_career_positions_empty_text ); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
