<?php
/**
 * Submission handler for the Careers "Register your interest" form
 * (components/career/form.php): saves a Career form entry, emails the Form
 * Settings address (never with the CV), then sends the entry and the CV to the
 * Roha Health Portal's talent pool (inc/portal-sync.php). The CV is optional,
 * PDF or Word only, checked by content (roha_career_cv_problem()) and kept in a
 * locked folder until the portal has it.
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

/** The consent sentence, the same as the portal's form (Settings → consent there). */
function roha_career_consent_text() {
	return 'I agree that Roha Health may keep my details and CV to consider me for career opportunities and contact me about them. They are deleted 24 months after my last update, unless I ask to keep them.';
}

function roha_handle_career_form_submit() {
	// A file larger than PHP's post_max_size empties $_POST, which would otherwise read as an
	// expired form.
	if ( empty( $_POST ) && ! empty( $_SERVER['CONTENT_LENGTH'] ) && (int) $_SERVER['CONTENT_LENGTH'] > wp_convert_hr_to_bytes( (string) ini_get( 'post_max_size' ) ) ) {
		roha_form_redirect( 'career', 'error', 'cv_too_large' );
	}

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
	$message    = function_exists( 'mb_substr' ) ? mb_substr( $message, 0, 2000 ) : substr( $message, 0, 2000 );
	$years_raw  = isset( $_POST['years'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['years'] ) ) ) : '';
	$source     = isset( $_POST['source'] ) ? sanitize_text_field( wp_unslash( $_POST['source'] ) ) : '';
	$consent    = ! empty( $_POST['consent'] );

	// Phone comes in as a separate country code dropdown + local number.
	$phone_code = isset( $_POST['phone_code'] ) ? sanitize_text_field( wp_unslash( $_POST['phone_code'] ) ) : '';
	if ( $phone && preg_match( '/^\+\d{1,4}$/', $phone_code ) && 0 !== strpos( $phone, '+' ) ) {
		$phone = $phone_code . ' ' . $phone;
	}

	// "Other (please specify)" in the Specialty dropdown uses the free-text field.
	if ( '__other' === $specialty ) {
		$specialty = isset( $_POST['specialty_other'] ) ? sanitize_text_field( wp_unslash( $_POST['specialty_other'] ) ) : '';
	}

	$sources = array();
	foreach ( roha_career_form_csv_rows( 'career_form_sources_file', 'career-sources.csv', '/^how did you hear/i' ) as $row ) {
		$sources[] = $row[0];
	}

	if ( ! $first_name || ! $last_name || ! $specialty || ! is_email( $email ) || ! preg_match( '/^\d{1,2}$/', $years_raw ) || (int) $years_raw > 60 || ! in_array( $source, $sources, true ) ) {
		roha_form_redirect( 'career', 'error', 'missing_fields' );
	}
	if ( ! $consent ) {
		roha_form_redirect( 'career', 'error', 'consent' );
	}

	// The CV (optional): PDF or Word only, checked by its content, at most ROHA_CAREER_CV_MAX_BYTES.
	$cv_upload = isset( $_FILES['cv'] ) && is_array( $_FILES['cv'] ) ? $_FILES['cv'] : null;
	$cv_error  = $cv_upload ? (int) $cv_upload['error'] : UPLOAD_ERR_NO_FILE;
	$cv        = null;
	if ( UPLOAD_ERR_INI_SIZE === $cv_error || UPLOAD_ERR_FORM_SIZE === $cv_error ) {
		roha_form_redirect( 'career', 'error', 'cv_too_large' );
	}
	if ( UPLOAD_ERR_NO_FILE !== $cv_error ) {
		if ( UPLOAD_ERR_OK !== $cv_error || ! is_uploaded_file( $cv_upload['tmp_name'] ) ) {
			roha_form_redirect( 'career', 'error', 'cv_invalid' );
		}
		$cv_name = (string) $cv_upload['name'];
		$cv_size = (int) filesize( $cv_upload['tmp_name'] );
		if ( $cv_size > ROHA_CAREER_CV_MAX_BYTES ) {
			roha_form_redirect( 'career', 'error', 'cv_too_large' );
		}
		if ( '' !== roha_career_cv_problem( $cv_upload['tmp_name'], $cv_name, $cv_size ) ) {
			roha_form_redirect( 'career', 'error', 'cv_invalid' );
		}
		$cv = roha_career_store_cv( $cv_upload['tmp_name'], $cv_name );
		if ( ! $cv ) {
			roha_form_redirect( 'career', 'error', 'cv_invalid' );
		}
	}

	$fields = array(
		'First Name'          => $first_name,
		'Last Name'           => $last_name,
		'Email'               => $email,
		'Phone'               => $phone,
		'Specialty'           => $specialty,
		'Location'            => $location,
		'Years of experience' => (string) (int) $years_raw,
		'How they heard'      => $source,
		'Message'             => $message,
		'CV'                  => $cv ? $cv['name'] : 'None',
	);

	$post_id = roha_save_form_entry( 'career', 'Career — ' . $first_name . ' ' . $last_name, $fields );
	if ( $post_id ) {
		update_post_meta( $post_id, '_roha_career', array(
			'years'        => (int) $years_raw,
			'source'       => $source,
			'consent_text' => roha_career_consent_text(),
		) );
		if ( $cv ) {
			update_post_meta( $post_id, '_roha_cv', $cv );
		}
	} elseif ( $cv ) {
		// Nowhere to keep it: don't leave an orphan CV behind.
		wp_delete_file( roha_career_private_dir() . '/' . $cv['file'] );
	}

	// The email never carries the CV: only its name; it is downloaded from the entry or the portal.
	roha_send_form_notification( 'career', 'New career interest: ' . $first_name . ' ' . $last_name, $fields, $email );

	if ( $post_id ) {
		roha_portal_mark_waiting( $post_id );
		roha_portal_sync_entry( $post_id );
	}

	roha_form_redirect( 'career', 'success' );
}
add_action( 'admin_post_roha_career_submit', 'roha_handle_career_form_submit' );
add_action( 'admin_post_nopriv_roha_career_submit', 'roha_handle_career_form_submit' );
