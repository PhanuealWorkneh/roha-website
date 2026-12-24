<?php
/**
 * The Roha Health Portal (careers.roha.health): where the Careers page sends jobseekers.
 *
 * The portal's address is set in wp-content/roha-portal.php (not in the theme, not committed):
 *
 *     <?php define( 'ROHA_PORTAL_URL', 'https://careers.roha.health' );
 *
 * Without it the site behaves as before: "Register your interest" is the WordPress form below the
 * Careers hero. With it, that section links to the portal's registration form, which takes CVs and
 * the brief's questions (portal/docs/ROADMAP.md, decision R5). The WordPress form handler
 * (inc/career-form.php) stays, so forms already open in visitors' browsers still arrive.
 *
 * Job vacancies: "Apply Now" opens the vacancy's own form on the portal, unless the vacancy has an
 * Apply Link (that wins, R4). The portal reads the vacancies from GET /wp-json/roha/v1/openings
 * (contract: portal/docs/OPENINGS.md). The feed is public: it holds only what the vacancy pages show.
 */

if ( ! defined( 'ROHA_PORTAL_URL' ) && is_readable( WP_CONTENT_DIR . '/roha-portal.php' ) ) {
	require_once WP_CONTENT_DIR . '/roha-portal.php';
}

/** The portal's address without a trailing slash, or '' when it is not set. */
function roha_portal_url() {
	return defined( 'ROHA_PORTAL_URL' ) ? untrailingslashit( (string) ROHA_PORTAL_URL ) : '';
}

/**
 * The jobseeker registration form. $src is a tracking code HR made in the portal
 * (Talent pool → Codes, posters and form choices); an unknown code is ignored there.
 */
function roha_portal_register_url( $src = '' ) {
	$base = roha_portal_url();
	if ( '' === $base ) {
		return '';
	}

	return $base . '/register' . ( '' !== $src ? '?src=' . rawurlencode( $src ) : '' );
}

/** Where "Register your interest" goes: the portal form, or the WordPress form on the Careers page. */
function roha_career_register_url( $src = 'roha-careers-page' ) {
	return roha_portal_register_url( $src ) ?: roha_page_url( 'career' ) . '#register';
}

/** The vacancy's apply form on the portal, or '' when the portal is not set. */
function roha_portal_apply_url( $slug ) {
	$base = roha_portal_url();

	return '' === $base ? '' : $base . '/apply/job/' . rawurlencode( $slug );
}

/**
 * Where a vacancy's "Apply Now" goes: its Apply Link when one is filled in, else its form on the
 * portal, else "Register your interest".
 */
function roha_vacancy_apply_url( $post_id ) {
	$link = trim( (string) get_field( 'apply_link', $post_id ) );
	if ( '' !== $link ) {
		return $link;
	}

	return roha_portal_apply_url( get_post_field( 'post_name', $post_id ) ) ?: roha_career_register_url( 'roha-vacancy-page' );
}

add_action( 'rest_api_init', function () {
	register_rest_route( 'roha/v1', '/openings', array(
		'methods'             => 'GET',
		'callback'            => 'roha_portal_openings',
		'permission_callback' => '__return_true',
	) );
} );

/**
 * Every published vacancy shown on the Careers page, open or closed: the portal closes its form when
 * a vacancy is Closed, past its deadline or gone from this list.
 */
function roha_portal_openings() {
	$types = array(
		'full_time'  => 'Full-time',
		'part_time'  => 'Part-time',
		'contract'   => 'Contract',
		'internship' => 'Internship',
		'locum'      => 'Locum',
	);
	$query = new WP_Query( array(
		'post_type'      => 'job_vacancy',
		'post_status'    => 'publish',
		'posts_per_page' => 200,
		'no_found_rows'  => true,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
		'meta_query'     => array(
			'relation' => 'OR',
			array( 'key' => 'show_on_careers_page', 'value' => '0', 'compare' => '!=' ),
			array( 'key' => 'show_on_careers_page', 'compare' => 'NOT EXISTS' ),
		),
	) );

	$jobs = array();
	foreach ( $query->posts as $post ) {
		$id       = $post->ID;
		$terms    = get_the_terms( $id, 'job_department' );
		$type     = get_field( 'employment_type', $id );
		$deadline = (string) get_field( 'application_deadline', $id, false );
		$pdf      = get_field( 'job_pdf', $id );
		$apply    = trim( (string) get_field( 'apply_link', $id ) );

		$jobs[] = array(
			'id'          => $id,
			'slug'        => $post->post_name,
			'title'       => html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' ),
			'department'  => ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : null,
			'type'        => isset( $types[ $type ] ) ? $types[ $type ] : null,
			'location'    => get_field( 'location', $id ) ?: null,
			'status'      => 'closed' === get_field( 'vacancy_status', $id ) ? 'closed' : 'open',
			'deadline'    => preg_match( '/^\d{8}$/', $deadline ) ? substr( $deadline, 0, 4 ) . '-' . substr( $deadline, 4, 2 ) . '-' . substr( $deadline, 6, 2 ) : null,
			'salary'      => get_field( 'salary_range', $id ) ?: null,
			'summary'     => has_excerpt( $post ) ? wp_strip_all_tags( get_the_excerpt( $post ) ) : null,
			'description' => apply_filters( 'the_content', $post->post_content ),
			'pdf'         => ( get_field( 'has_pdf', $id ) && is_array( $pdf ) && ! empty( $pdf['url'] ) ) ? $pdf['url'] : null,
			'url'         => get_permalink( $post ),
			'apply_link'  => '' !== $apply ? $apply : null,
		);
	}

	$response = new WP_REST_Response( array( 'jobs' => $jobs ) );
	$response->header( 'Cache-Control', 'no-store' );

	return $response;
}
