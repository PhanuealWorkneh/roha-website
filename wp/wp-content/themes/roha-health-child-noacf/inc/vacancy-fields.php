<?php
/**
 * ACF fields for the "job_vacancy" post type. Title + Editor (the role
 * description) come from core post fields; this group adds the structured
 * details shown as tags/meta on the Careers page list and single vacancy
 * page — see components/career/positions.php and single-job_vacancy.php.
 * Registered in code (local field group) so it ships with the theme instead
 * of living only in the DB.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function roha_register_vacancy_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
		'key'      => 'group_roha_vacancy_details',
		'title'    => 'Vacancy Details',
		'fields'   => array(
			array(
				'key'           => 'field_roha_vacancy_employment_type',
				'name'          => 'employment_type',
				'label'         => 'Employment Type',
				'type'          => 'select',
				'choices'       => array(
					'full_time' => 'Full-time',
					'part_time' => 'Part-time',
					'contract'  => 'Contract',
					'internship' => 'Internship',
					'locum'     => 'Locum',
				),
				'default_value' => 'full_time',
				'allow_null'    => 0,
			),
			array(
				'key'           => 'field_roha_vacancy_location',
				'name'          => 'location',
				'label'         => 'Location',
				'type'          => 'text',
				'default_value' => 'Addis Ababa, Ethiopia',
			),
			array(
				'key'           => 'field_roha_vacancy_deadline',
				'name'          => 'application_deadline',
				'label'         => 'Application Deadline',
				'type'          => 'date_picker',
				'instructions'  => 'Optional. Leave blank if open until filled.',
				'display_format' => 'd/m/Y',
				'return_format' => 'd F Y',
			),
			array(
				'key'           => 'field_roha_vacancy_status',
				'name'          => 'vacancy_status',
				'label'         => 'Status',
				'type'          => 'select',
				'instructions'  => 'Controls the Open/Closed badge. Only Open vacancies show on the Careers page by default.',
				'choices'       => array(
					'open'   => 'Open',
					'closed' => 'Closed',
				),
				'default_value' => 'open',
				'allow_null'    => 0,
			),
			array(
				'key'           => 'field_roha_vacancy_visible',
				'name'          => 'show_on_careers_page',
				'label'         => 'Show on Careers Page',
				'type'          => 'true_false',
				'instructions'  => 'Uncheck to hide this vacancy from the public listing without deleting or closing it — e.g. to prepare a posting ahead of time.',
				'default_value' => 1,
				'ui'            => 1,
			),
			array(
				'key'          => 'field_roha_vacancy_apply_link',
				'name'         => 'apply_link',
				'label'        => 'Apply Link',
				'type'         => 'url',
				'instructions' => 'Optional external application URL (job board, form, etc). If left empty, the Apply button sends applicants to the Register Your Interest form on the Careers page.',
			),
			array(
				'key'          => 'field_roha_vacancy_salary',
				'name'         => 'salary_range',
				'label'        => 'Salary Range',
				'type'         => 'text',
				'instructions' => 'Optional. Leave blank to keep salary confidential.',
			),
			array(
				'key'           => 'field_roha_vacancy_pdf_enabled',
				'name'          => 'has_pdf',
				'label'         => 'Enable PDF Download',
				'type'          => 'true_false',
				'instructions'  => 'Show a Download PDF button on this vacancy\'s page.',
				'default_value' => 0,
				'ui'            => 1,
			),
			array(
				'key'               => 'field_roha_vacancy_pdf_file',
				'name'              => 'job_pdf',
				'label'             => 'Job Vacancy PDF',
				'type'              => 'file',
				'instructions'      => 'The PDF to offer for download (full job description, application form, etc).',
				'return_format'     => 'array',
				'mime_types'        => 'pdf',
				'conditional_logic' => array(
					array(
						array(
							'field'    => 'field_roha_vacancy_pdf_enabled',
							'operator' => '==',
							'value'    => '1',
						),
					),
				),
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'job_vacancy',
				),
			),
		),
	) );
}
add_action( 'acf/init', 'roha_register_vacancy_acf_fields' );

/**
 * A vacancy counts as open only while its Status is "Open" AND (it has no
 * Application Deadline, or that deadline hasn't passed yet). Checked live on
 * every read instead of relying on an editor to flip Status by hand once the
 * date passes. Used by components/career/positions.php and
 * single-job_vacancy.php wherever "is this vacancy open" is decided.
 */
function roha_vacancy_is_open_now( $post_id ) {
	if ( 'closed' === get_field( 'vacancy_status', $post_id ) ) {
		return false;
	}

	// Raw (unformatted) value is the ACF date_picker save format, "Ymd" —
	// a fixed-width digit string that sorts/compares correctly as a string.
	$deadline = get_field( 'application_deadline', $post_id, false );
	if ( $deadline && $deadline < date( 'Ymd' ) ) {
		return false;
	}

	return true;
}
