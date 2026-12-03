<?php
/**
 * Submission handler for the Careers "Register your interest" form
 * (components/career/form.php). That template currently only fakes success
 * client-side and its inputs have no name attributes yet — this handler is
 * ready for it, but the template still needs those names, a real action
 * URL, and the nonce/honeypot fields added before it's actually wired up.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reads a dropdown list for the career form from the CSV file uploaded to the
 * given ACF File field on the Careers page, falling back to the theme's
 * default copy in assets/data/ when nothing (or an empty file) is uploaded.
 * Returns one array of cells per row, with blank rows and the title row
 * (first cell matching $header_pattern) removed.
 *
 * The CSV is expected to be edited in Excel, so this tolerates what Excel
 * does on save: a UTF-8 byte order mark, Windows-1252 encoding for
 * "CSV (Comma delimited)", and ; as the separator in some regional settings.
 */
function roha_career_form_csv_rows( $field_name, $default_file, $header_pattern ) {
	$path = '';
	$file = get_field( $field_name );
	if ( $file ) {
		$path = get_attached_file( is_array( $file ) ? $file['ID'] : (int) $file );
	}

	foreach ( array( $path, ROHA_THEME_DIR . '/assets/data/' . $default_file ) as $candidate ) {
		if ( ! $candidate || ! is_readable( $candidate ) ) {
			continue;
		}

		$text = preg_replace( '/^\xEF\xBB\xBF/', '', (string) file_get_contents( $candidate ) );
		if ( function_exists( 'mb_check_encoding' ) && ! mb_check_encoding( $text, 'UTF-8' ) ) {
			$text = mb_convert_encoding( $text, 'UTF-8', 'Windows-1252' );
		}

		$lines     = preg_split( '/\r\n|\r|\n/', $text );
		$separator = ( false === strpos( $lines[0], ',' ) && false !== strpos( $lines[0], ';' ) ) ? ';' : ',';

		$rows = array();
		foreach ( $lines as $line ) {
			if ( '' === trim( $line ) ) {
				continue;
			}
			$cells = array_map( 'trim', str_getcsv( $line, $separator, '"', '' ) );
			if ( '' === implode( '', $cells ) ) {
				continue;
			}
			if ( ! $rows && preg_match( $header_pattern, $cells[0] ) ) {
				continue;
			}
			$rows[] = $cells;
		}

		if ( $rows ) {
			return $rows;
		}
	}
	return array();
}

function roha_handle_career_form_submit() {
	if ( ! isset( $_POST['roha_career_form_nonce'] ) || ! wp_verify_nonce( $_POST['roha_career_form_nonce'], 'roha_career_form' ) ) {
		roha_form_redirect( 'career', 'error', 'invalid_nonce' );
	}

	// Honeypot: a hidden field real visitors never fill in.
	if ( ! empty( $_POST['roha_career_hp'] ) ) {
		roha_form_redirect( 'career', 'success' );
	}

	$first_name = isset( $_POST['first_name'] ) ? sanitize_text_field( wp_unslash( $_POST['first_name'] ) ) : '';
	$last_name  = isset( $_POST['last_name'] ) ? sanitize_text_field( wp_unslash( $_POST['last_name'] ) ) : '';
	$email      = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone      = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$specialty  = isset( $_POST['specialty'] ) ? sanitize_text_field( wp_unslash( $_POST['specialty'] ) ) : '';
	$location   = isset( $_POST['location'] ) ? sanitize_text_field( wp_unslash( $_POST['location'] ) ) : '';
	$message    = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	// Phone comes in as a separate country code dropdown + local number.
	$phone_code = isset( $_POST['phone_code'] ) ? sanitize_text_field( wp_unslash( $_POST['phone_code'] ) ) : '';
	if ( $phone && preg_match( '/^\+\d{1,4}$/', $phone_code ) && 0 !== strpos( $phone, '+' ) ) {
		$phone = $phone_code . ' ' . $phone;
	}

	// "Other (please specify)" in the Specialty dropdown uses the free-text field.
	if ( '__other' === $specialty ) {
		$specialty = isset( $_POST['specialty_other'] ) ? sanitize_text_field( wp_unslash( $_POST['specialty_other'] ) ) : '';
	}

	if ( ! $first_name || ! $last_name || ! $specialty || ! is_email( $email ) ) {
		roha_form_redirect( 'career', 'error', 'missing_fields' );
	}

	$fields = array(
		'First Name' => $first_name,
		'Last Name'  => $last_name,
		'Email'      => $email,
		'Phone'      => $phone,
		'Specialty'  => $specialty,
		'Location'   => $location,
		'Message'    => $message,
	);

	roha_save_form_entry( 'career', 'Career — ' . $first_name . ' ' . $last_name, $fields );
	roha_send_form_notification( 'career', 'New career interest: ' . $first_name . ' ' . $last_name, $fields, $email );

	roha_form_redirect( 'career', 'success' );
}
add_action( 'admin_post_roha_career_submit', 'roha_handle_career_form_submit' );
add_action( 'admin_post_nopriv_roha_career_submit', 'roha_handle_career_form_submit' );
