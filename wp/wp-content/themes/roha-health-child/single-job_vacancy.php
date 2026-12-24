<?php
/**
 * Single template for the "job_vacancy" post type.
 */

get_header( 'home' );

while ( have_posts() ) :
	the_post();

	$roha_vacancy_terms     = get_the_terms( get_the_ID(), 'job_department' );
	$roha_vacancy_dept      = ( $roha_vacancy_terms && ! is_wp_error( $roha_vacancy_terms ) ) ? $roha_vacancy_terms[0]->name : '';

	$roha_vacancy_type_choices = array(
		'full_time'  => 'Full-time',
		'part_time'  => 'Part-time',
		'contract'   => 'Contract',
		'internship' => 'Internship',
		'locum'      => 'Locum',
	);
	$roha_vacancy_type_key = get_field( 'employment_type' );
	$roha_vacancy_type     = isset( $roha_vacancy_type_choices[ $roha_vacancy_type_key ] ) ? $roha_vacancy_type_choices[ $roha_vacancy_type_key ] : '';

	$roha_vacancy_location = get_field( 'location' );
	$roha_vacancy_deadline = get_field( 'application_deadline' );
	$roha_vacancy_is_open  = roha_vacancy_is_open_now( get_the_ID() );
	$roha_vacancy_salary   = get_field( 'salary_range' );
	$roha_vacancy_apply    = get_field( 'apply_link' );

	// Apply Link if filled in, else the vacancy's form on the portal, else Register Interest (inc/portal.php).
	$roha_vacancy_apply_url   = roha_vacancy_apply_url( get_the_ID() );
	$roha_vacancy_apply_blank = (bool) $roha_vacancy_apply;

	$roha_vacancy_pdf_enabled = get_field( 'has_pdf' );
	$roha_vacancy_pdf_file    = get_field( 'job_pdf' );
	$roha_vacancy_pdf_url     = ( $roha_vacancy_pdf_enabled && is_array( $roha_vacancy_pdf_file ) && ! empty( $roha_vacancy_pdf_file['url'] ) ) ? $roha_vacancy_pdf_file['url'] : '';

	$roha_vacancy_related_query = new WP_Query( array(
		'post_type'      => 'job_vacancy',
		'post_status'    => 'publish',
		'post__not_in'   => array( get_the_ID() ),
		'posts_per_page' => 8,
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

	$roha_vacancy_related_posts = array_slice( array_filter( $roha_vacancy_related_query->posts, function( $roha_p ) {
		return roha_vacancy_is_open_now( $roha_p->ID );
	} ), 0, 3 );
	?>

<style>
<?php require ROHA_THEME_DIR . '/components/career/career.css'; ?>
<?php require ROHA_THEME_DIR . '/components/builder/builder.css'; ?>
</style>
<style>
.vacancy-single-header { padding: 130px 0 60px; background: #003854; color: #fff; }
.vacancy-single-header-inner { max-width: 820px; margin: 0 auto; padding: 0 32px; }
.vacancy-single-back { display: inline-flex; color: rgba(255,255,255,0.6); font-family: 'Poppins', Arial, sans-serif; font-size: 12.5px; text-decoration: none; margin-bottom: 24px; }
.vacancy-single-back:hover { color: #fff; }
.vacancy-single-badge { display: inline-flex; align-items: center; gap: 6px; font-family: 'Poppins', Arial, sans-serif; font-size: 11px; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; padding: 5px 12px; border-radius: 20px; margin-bottom: 18px; }
.vacancy-single-badge-open { color: #4EC7BE; background: rgba(78,199,190,0.14); }
.vacancy-single-badge-closed { color: rgba(255,255,255,0.55); background: rgba(255,255,255,0.08); }
.vacancy-single-header h1 { margin: 0 0 20px; font-family: 'Poppins', Arial, sans-serif; font-weight: 600; font-size: clamp(28px,3.6vw,42px); line-height: 1.2; color: #fff; }
.vacancy-single-meta { display: flex; flex-wrap: wrap; gap: 10px; }
.vacancy-single-body { padding: 60px 0 40px; background: #fff; }
.vacancy-single-body-inner { max-width: 820px; margin: 0 auto; padding: 0 32px; }
.vacancy-single-content { font-family: 'Roboto Serif', Georgia, serif; font-size: 15.5px; line-height: 1.85; color: #33454E; }
.vacancy-single-content p { margin: 0 0 20px; }
.vacancy-single-empty { font-style: italic; color: #97A5AC; }
.vacancy-single-apply { padding: 20px 0 100px; background: #fff; }
.vacancy-single-apply-inner { max-width: 820px; margin: 0 auto; padding: 32px; text-align: center; background: #F7FAF9; border: 1px solid rgba(0,56,84,0.1); border-radius: 6px; }
.vacancy-single-apply-inner p { margin: 0 0 20px; font-family: 'Roboto Serif', Georgia, serif; font-size: 14px; color: #566B75; }
.vacancy-single-apply-btn { display: inline-flex; align-items: center; gap: 10px; background: #F6F222; color: #003854; border-radius: 2px; font-family: 'Poppins', Arial, sans-serif; font-weight: 700; font-size: 14px; padding: 14px 28px; text-decoration: none; transition: background 0.25s ease; }
.vacancy-single-apply-btn:hover { background: #E8DE1A; }
.vacancy-single-apply-actions { display: flex; justify-content: center; flex-wrap: wrap; gap: 14px; }
.vacancy-single-pdf-btn { display: inline-flex; align-items: center; gap: 10px; background: transparent; color: #003854; border: 1px solid rgba(0,56,84,0.3); border-radius: 2px; font-family: 'Poppins', Arial, sans-serif; font-weight: 700; font-size: 14px; padding: 13px 27px; text-decoration: none; transition: all 0.25s ease; }
.vacancy-single-pdf-btn:hover { border-color: #003854; background: rgba(0,56,84,0.05); }
.vacancy-related { padding: 20px 0 100px; background: #F7FAF9; }
.vacancy-related-inner { max-width: 820px; margin: 0 auto; padding: 0 32px; }
.vacancy-related-heading { margin: 0 0 24px; font-family: 'Poppins', Arial, sans-serif; font-weight: 600; font-size: 20px; color: #003854; }
.vacancy-related-grid { display: flex; flex-direction: column; gap: 1px; background: rgba(0,56,84,0.1); border: 1px solid rgba(0,56,84,0.1); }
.vacancy-related-card { display: flex; align-items: center; justify-content: space-between; gap: 20px; background: #fff; padding: 20px 24px; text-decoration: none; color: inherit; transition: background 0.25s ease; }
.vacancy-related-card:hover { background: #003854; }
.vacancy-related-card:hover .vacancy-related-title,
.vacancy-related-card:hover .vacancy-related-meta { color: #fff; }
.vacancy-related-title { font-family: 'Poppins', Arial, sans-serif; font-weight: 600; font-size: 14.5px; color: #003854; transition: color 0.25s ease; }
.vacancy-related-meta { font-size: 12.5px; color: #566B75; white-space: nowrap; transition: color 0.25s ease; }
@media (max-width: 640px) {
    .vacancy-single-header { padding: 100px 0 44px; }
    .vacancy-related-card { flex-direction: column; align-items: flex-start; gap: 6px; }
}
</style>

<!-- VACANCY HEADER -->
<header class="vacancy-single-header">
    <div class="vacancy-single-header-inner">
        <a href="<?php echo esc_url( roha_page_url( 'career' ) ); ?>" class="vacancy-single-back">← Back to Careers</a>
        <div class="vacancy-single-badge vacancy-single-badge-<?php echo esc_attr( $roha_vacancy_is_open ? 'open' : 'closed' ); ?>"><?php echo $roha_vacancy_is_open ? 'Open' : 'Closed'; ?></div>
        <h1><?php the_title(); ?></h1>
        <div class="vacancy-single-meta">
            <?php if ( $roha_vacancy_dept ) : ?>
            <span class="career-position-tag career-tag-dept"><?php echo esc_html( $roha_vacancy_dept ); ?></span>
            <?php endif; ?>
            <?php if ( $roha_vacancy_type ) : ?>
            <span class="career-position-tag career-tag-type"><?php echo esc_html( $roha_vacancy_type ); ?></span>
            <?php endif; ?>
            <?php if ( $roha_vacancy_location ) : ?>
            <span class="career-position-tag career-tag-loc"><?php echo esc_html( $roha_vacancy_location ); ?></span>
            <?php endif; ?>
            <?php if ( $roha_vacancy_deadline ) : ?>
            <span class="career-position-tag career-tag-loc"><?php echo $roha_vacancy_is_open ? 'Apply by' : 'Applications closed'; ?> <?php echo esc_html( $roha_vacancy_deadline ); ?></span>
            <?php endif; ?>
            <?php if ( $roha_vacancy_salary ) : ?>
            <span class="career-position-tag career-tag-loc"><?php echo esc_html( $roha_vacancy_salary ); ?></span>
            <?php endif; ?>
        </div>
    </div>
</header>

<!-- VACANCY BODY -->
<section class="vacancy-single-body">
    <div class="vacancy-single-body-inner">
        <div class="vacancy-single-content">
            <?php if ( get_the_content() ) : ?>
                <?php the_content(); ?>
            <?php else : ?>
                <p class="vacancy-single-empty">Full role description coming soon. Get in touch using the button below to register your interest.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- VACANCY APPLY -->
<section class="vacancy-single-apply">
    <div class="vacancy-single-apply-inner">
        <?php if ( ! $roha_vacancy_is_open ) : ?>
            <p>This position is no longer accepting applications. Register your interest below and we'll reach out when a similar role opens.</p>
            <div class="vacancy-single-apply-actions">
                <a href="<?php echo esc_url( roha_career_register_url( 'roha-vacancy-page' ) ); ?>" class="vacancy-single-apply-btn">Register Interest</a>
                <?php if ( $roha_vacancy_pdf_url ) : ?>
                <a href="<?php echo esc_url( $roha_vacancy_pdf_url ); ?>" class="vacancy-single-pdf-btn" target="_blank" rel="noopener noreferrer">Download PDF ↓</a>
                <?php endif; ?>
            </div>
        <?php else : ?>
            <p>Ready to apply? Send us your details and our HR team will be in touch.</p>
            <div class="vacancy-single-apply-actions">
                <a href="<?php echo esc_url( $roha_vacancy_apply_url ); ?>" class="vacancy-single-apply-btn"<?php echo $roha_vacancy_apply_blank ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>Apply Now</a>
                <?php if ( $roha_vacancy_pdf_url ) : ?>
                <a href="<?php echo esc_url( $roha_vacancy_pdf_url ); ?>" class="vacancy-single-pdf-btn" target="_blank" rel="noopener noreferrer">Download PDF ↓</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php
// Custom Page Components (Custom Fields > Page Components) — per-vacancy,
// so this appears only on the specific listing an editor adds them to.
roha_render_page_builder( 'page_builder_v2' );
?>

<?php if ( $roha_vacancy_related_posts ) : ?>
<!-- OTHER OPEN POSITIONS -->
<section class="vacancy-related">
    <div class="vacancy-related-inner">
        <h2 class="vacancy-related-heading">Other Open Positions</h2>
        <div class="vacancy-related-grid">
            <?php global $post; ?>
            <?php foreach ( $roha_vacancy_related_posts as $post ) : setup_postdata( $post );
                $roha_related_terms = get_the_terms( get_the_ID(), 'job_department' );
                $roha_related_dept  = ( $roha_related_terms && ! is_wp_error( $roha_related_terms ) ) ? $roha_related_terms[0]->name : '';
                $roha_related_type_key = get_field( 'employment_type' );
                $roha_related_type = isset( $roha_vacancy_type_choices[ $roha_related_type_key ] ) ? $roha_vacancy_type_choices[ $roha_related_type_key ] : '';
                $roha_related_bits = array_filter( array( $roha_related_dept, $roha_related_type, get_field( 'location' ) ) );
            ?>
            <a href="<?php the_permalink(); ?>" class="vacancy-related-card">
                <span class="vacancy-related-title"><?php the_title(); ?></span>
                <span class="vacancy-related-meta"><?php echo esc_html( implode( ' · ', $roha_related_bits ) ); ?></span>
            </a>
            <?php endforeach; wp_reset_postdata(); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php endwhile; ?>

<?php get_footer(); ?>
