<?php
/**
 * Shared backend for the theme's front-end forms (Contact, Newsletter,
 * Career — see inc/contact-form.php, inc/newsletter-form.php,
 * inc/career-form.php). Every submission is stored as a private
 * "roha_form_entry" post (so nothing is lost if a notification email
 * bounces or lands in spam) and optionally emailed to an address set on
 * the "Form Settings" options page (one for Contact & Newsletter, one for
 * Career).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Private CPT that holds every form submission. Not public and not meant
 * to be authored by hand — entries are only ever created by the admin-post
 * handlers in the sibling inc/*-form.php files.
 */
function roha_register_form_entry_post_type() {
	register_post_type( 'roha_form_entry', array(
		'labels'        => array(
			'name'          => 'Form Submissions',
			'singular_name' => 'Form Submission',
			'all_items'     => 'Form Submissions',
			'search_items'  => 'Search Submissions',
			'not_found'     => 'No submissions found',
		),
		'public'        => false,
		'show_ui'       => true,
		'show_in_menu'  => true,
		'menu_icon'     => 'dashicons-email-alt',
		'menu_position' => 26,
		'capabilities'  => array(
			'create_posts' => 'do_not_allow',
		),
		'map_meta_cap'  => true,
		'supports'      => array( 'title' ),
	) );
}
add_action( 'init', 'roha_register_form_entry_post_type' );

/**
 * Admin list table columns: swap the default "Date" position for Type and
 * Email so entries are scannable without opening each one.
 */
function roha_form_entry_columns( $columns ) {
	unset( $columns['date'] );
	$columns['roha_form_type']  = 'Form';
	$columns['roha_form_email'] = 'Email';
	$columns['date']            = 'Submitted';
	return $columns;
}
add_filter( 'manage_roha_form_entry_posts_columns', 'roha_form_entry_columns' );

function roha_form_entry_column_content( $column, $post_id ) {
	if ( 'roha_form_type' === $column ) {
		echo esc_html( ucfirst( get_post_meta( $post_id, '_roha_form_type', true ) ) );
	}
	if ( 'roha_form_email' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_roha_form_email', true ) );
	}
}
add_action( 'manage_roha_form_entry_posts_custom_column', 'roha_form_entry_column_content', 10, 2 );

/**
 * A "Form" filter dropdown and a "Download CSV" button above the Form
 * Submissions list, next to the default post filters.
 */
function roha_form_entry_list_controls() {
	global $typenow;
	if ( 'roha_form_entry' !== $typenow ) {
		return;
	}

	$types   = array(
		'contact'    => 'Contact',
		'newsletter' => 'Newsletter',
		'career'     => 'Career',
	);
	$current = isset( $_GET['roha_form_type'] ) ? sanitize_key( $_GET['roha_form_type'] ) : '';

	echo '<select name="roha_form_type"><option value="">All Forms</option>';
	foreach ( $types as $value => $label ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $value ), selected( $current, $value, false ), esc_html( $label ) );
	}
	echo '</select>';

	$export_url = wp_nonce_url(
		add_query_arg(
			array(
				'action'         => 'roha_export_form_entries',
				'roha_form_type' => $current,
			),
			admin_url( 'admin-post.php' )
		),
		'roha_export_form_entries'
	);
	printf( ' <a href="%s" class="button">Download CSV</a>', esc_url( $export_url ) );
}
add_action( 'restrict_manage_posts', 'roha_form_entry_list_controls' );

/**
 * Applies the "Form" dropdown above to the list table query.
 */
function roha_filter_form_entries_by_type( $query ) {
	global $pagenow, $typenow;
	if ( ! is_admin() || 'edit.php' !== $pagenow || 'roha_form_entry' !== $typenow || ! $query->is_main_query() ) {
		return;
	}
	if ( ! empty( $_GET['roha_form_type'] ) ) {
		$query->set( 'meta_key', '_roha_form_type' );
		$query->set( 'meta_value', sanitize_key( $_GET['roha_form_type'] ) );
	}
}
add_action( 'pre_get_posts', 'roha_filter_form_entries_by_type' );

/**
 * Streams every Form Submission (or just one type, matching the list's
 * filter dropdown) as a CSV file, which Excel opens directly. Contact,
 * Newsletter, and Career entries each have different fields, so the columns
 * are the union of every field label seen across the exported entries —
 * an entry missing a given column just gets a blank cell.
 */
function roha_handle_form_entries_export() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( 'You do not have permission to export form submissions.' );
	}
	check_admin_referer( 'roha_export_form_entries' );

	$type_filter = isset( $_GET['roha_form_type'] ) ? sanitize_key( $_GET['roha_form_type'] ) : '';

	$query_args = array(
		'post_type'      => 'roha_form_entry',
		'post_status'    => 'private',
		'posts_per_page' => -1,
		'orderby'        => 'date',
		'order'          => 'DESC',
	);
	if ( $type_filter ) {
		$query_args['meta_key']   = '_roha_form_type';
		$query_args['meta_value'] = $type_filter;
	}

	$entries = get_posts( $query_args );

	$columns = array();
	foreach ( $entries as $entry ) {
		$fields = get_post_meta( $entry->ID, '_roha_form_fields', true );
		if ( is_array( $fields ) ) {
			foreach ( array_keys( $fields ) as $label ) {
				if ( ! in_array( $label, $columns, true ) ) {
					$columns[] = $label;
				}
			}
		}
	}

	$filename = 'roha-form-submissions' . ( $type_filter ? '-' . $type_filter : '' ) . '-' . gmdate( 'Y-m-d' ) . '.csv';

	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=' . $filename );

	$out = fopen( 'php://output', 'w' );
	fwrite( $out, "\xEF\xBB\xBF" ); // UTF-8 BOM so Excel doesn't mangle accented characters.
	fputcsv( $out, array_merge( array( 'Form', 'Submitted' ), $columns ) );

	foreach ( $entries as $entry ) {
		$fields = get_post_meta( $entry->ID, '_roha_form_fields', true );
		$row    = array(
			ucfirst( get_post_meta( $entry->ID, '_roha_form_type', true ) ),
			get_the_date( 'Y-m-d H:i', $entry ),
		);
		foreach ( $columns as $label ) {
			$row[] = ( is_array( $fields ) && isset( $fields[ $label ] ) ) ? $fields[ $label ] : '';
		}
		fputcsv( $out, $row );
	}

	fclose( $out );
	exit;
}
add_action( 'admin_post_roha_export_form_entries', 'roha_handle_form_entries_export' );

/**
 * "Form Settings" options page — one place to point every form's
 * notification email, instead of hardcoding it in each handler.
 */
function roha_register_form_settings_options_page() {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}

	acf_add_options_page( array(
		'page_title' => 'Form Settings',
		'menu_title' => 'Form Settings',
		'menu_slug'  => 'roha-form-settings',
		'capability' => 'edit_theme_options',
		'icon_url'   => 'dashicons-email-alt',
		'position'   => 62,
		'redirect'   => false,
	) );
}
add_action( 'acf/init', 'roha_register_form_settings_options_page' );

function roha_register_form_settings_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
		'key'      => 'group_roha_form_settings',
		'title'    => 'Form Settings',
		'fields'   => array(
			array(
				'key'          => 'field_roha_form_notification_email',
				'name'         => 'form_notification_email',
				'label'        => 'Contact & Newsletter Notification Email',
				'type'         => 'email',
				'instructions' => 'Where Contact and Newsletter form submissions are sent. Leave blank to use the site\'s admin email (' . get_bloginfo( 'admin_email' ) . ').',
			),
			array(
				'key'          => 'field_roha_career_notification_email',
				'name'         => 'career_notification_email',
				'label'        => 'Career Notification Email',
				'type'         => 'email',
				'instructions' => 'Where Career form submissions are sent. Leave blank to use the Contact & Newsletter address above.',
			),
			array(
				'key'          => 'field_roha_smtp_message',
				'type'         => 'message',
				'label'        => 'Outgoing Mail (SMTP)',
				'message'      => 'Stored in the database, not in a file that gets committed to git — safe to fill in here. Leave "Use SMTP" off to keep using this server\'s default mail sending.',
			),
			array(
				'key'   => 'field_roha_smtp_enabled',
				'name'  => 'smtp_enabled',
				'label' => 'Use SMTP',
				'type'  => 'true_false',
				'ui'    => 1,
			),
			array(
				'key'               => 'field_roha_smtp_host',
				'name'              => 'smtp_host',
				'label'             => 'SMTP Host',
				'type'              => 'text',
				'placeholder'       => 'smtp.zoho.com',
				'conditional_logic' => array( array( array( 'field' => 'field_roha_smtp_enabled', 'operator' => '==', 'value' => '1' ) ) ),
			),
			array(
				'key'               => 'field_roha_smtp_port',
				'name'              => 'smtp_port',
				'label'             => 'SMTP Port',
				'type'              => 'number',
				'default_value'     => 587,
				'wrapper'           => array( 'width' => '50' ),
				'conditional_logic' => array( array( array( 'field' => 'field_roha_smtp_enabled', 'operator' => '==', 'value' => '1' ) ) ),
			),
			array(
				'key'               => 'field_roha_smtp_encryption',
				'name'              => 'smtp_encryption',
				'label'             => 'Encryption',
				'type'              => 'select',
				'choices'           => array(
					'tls'  => 'TLS',
					'ssl'  => 'SSL',
					'none' => 'None',
				),
				'default_value'     => 'tls',
				'allow_null'        => 0,
				'wrapper'           => array( 'width' => '50' ),
				'conditional_logic' => array( array( array( 'field' => 'field_roha_smtp_enabled', 'operator' => '==', 'value' => '1' ) ) ),
			),
			array(
				'key'               => 'field_roha_smtp_username',
				'name'              => 'smtp_username',
				'label'             => 'SMTP Username',
				'type'              => 'text',
				'wrapper'           => array( 'width' => '50' ),
				'conditional_logic' => array( array( array( 'field' => 'field_roha_smtp_enabled', 'operator' => '==', 'value' => '1' ) ) ),
			),
			array(
				'key'               => 'field_roha_smtp_password',
				'name'              => 'smtp_password',
				'label'             => 'SMTP Password',
				'type'              => 'password',
				'instructions'      => 'For Zoho, this is usually an app-specific password, not your regular login password.',
				'wrapper'           => array( 'width' => '50' ),
				'conditional_logic' => array( array( array( 'field' => 'field_roha_smtp_enabled', 'operator' => '==', 'value' => '1' ) ) ),
			),
			array(
				'key'               => 'field_roha_smtp_from_email',
				'name'              => 'smtp_from_email',
				'label'             => 'From Email',
				'type'              => 'email',
				'wrapper'           => array( 'width' => '50' ),
				'conditional_logic' => array( array( array( 'field' => 'field_roha_smtp_enabled', 'operator' => '==', 'value' => '1' ) ) ),
			),
			array(
				'key'               => 'field_roha_smtp_from_name',
				'name'              => 'smtp_from_name',
				'label'             => 'From Name',
				'type'              => 'text',
				'default_value'     => 'Roha Medical Campus',
				'wrapper'           => array( 'width' => '50' ),
				'conditional_logic' => array( array( array( 'field' => 'field_roha_smtp_enabled', 'operator' => '==', 'value' => '1' ) ) ),
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'options_page',
					'operator' => '==',
					'value'    => 'roha-form-settings',
				),
			),
		),
	) );
}
add_action( 'acf/init', 'roha_register_form_settings_acf_fields' );

/**
 * The configured notification address for a form type. Career submissions
 * use their own field when set; everything else (and a blank Career field)
 * uses the Contact & Newsletter field, falling back to the site's admin email.
 */
function roha_form_notification_email( $type = '' ) {
	if ( ! function_exists( 'get_field' ) ) {
		return get_bloginfo( 'admin_email' );
	}

	if ( 'career' === $type ) {
		$career_email = get_field( 'career_notification_email', 'option' );
		if ( $career_email ) {
			return $career_email;
		}
	}

	return get_field( 'form_notification_email', 'option' ) ?: get_bloginfo( 'admin_email' );
}

/**
 * WordPress's default "From" address is wordpress@{site host}. On a local
 * dev host with no dot in it (e.g. this box's "services"), PHPMailer
 * rejects that as an invalid address and wp_mail() fails before
 * phpmailer_init even runs — so this has to be a wp_mail_from filter, not
 * something set later in roha_configure_smtp_mailer(). Uses the SMTP "From
 * Email" field when set, otherwise the site's (always-valid) admin email.
 */
function roha_mail_from_email( $original_email ) {
	$from = function_exists( 'get_field' ) ? get_field( 'smtp_from_email', 'option' ) : '';
	return $from ?: get_bloginfo( 'admin_email' );
}
add_filter( 'wp_mail_from', 'roha_mail_from_email' );

function roha_mail_from_name( $original_name ) {
	$name = function_exists( 'get_field' ) ? get_field( 'smtp_from_name', 'option' ) : '';
	return $name ?: get_bloginfo( 'name' );
}
add_filter( 'wp_mail_from_name', 'roha_mail_from_name' );

/**
 * Routes wp_mail() through SMTP when "Use SMTP" is switched on in Form
 * Settings — no plugin needed, since WordPress already ships PHPMailer.
 * Skipped entirely (falls back to the server's default mail sending) unless
 * SMTP is enabled with a host and username filled in.
 */
function roha_configure_smtp_mailer( $phpmailer ) {
	if ( ! function_exists( 'get_field' ) || ! get_field( 'smtp_enabled', 'option' ) ) {
		return;
	}

	$host     = get_field( 'smtp_host', 'option' );
	$username = get_field( 'smtp_username', 'option' );
	if ( ! $host || ! $username ) {
		return;
	}

	$encryption = get_field( 'smtp_encryption', 'option' ) ?: 'tls';

	$phpmailer->isSMTP();
	$phpmailer->Host        = $host;
	$phpmailer->Port        = get_field( 'smtp_port', 'option' ) ?: 587;
	$phpmailer->SMTPAuth    = true;
	$phpmailer->Username    = $username;
	$phpmailer->Password    = get_field( 'smtp_password', 'option' );
	$phpmailer->SMTPSecure  = 'none' === $encryption ? '' : $encryption;
	$phpmailer->SMTPAutoTLS = 'none' !== $encryption;
}
add_action( 'phpmailer_init', 'roha_configure_smtp_mailer' );

/**
 * SMTP auth/connection failures otherwise fail silently from the visitor's
 * point of view (the form still redirects to "success" since the entry was
 * saved). Logged so a failure shows up somewhere other than a missing email.
 */
function roha_log_mail_failure( $error ) {
	error_log( 'Roha mail error: ' . $error->get_error_message() );
}
add_action( 'wp_mail_failed', 'roha_log_mail_failure' );

/**
 * Stores one submission. $fields is an associative array of label => value,
 * shown as-is in the entry's content and in the notification email — every
 * value passed in must already be sanitized by the calling handler.
 */
function roha_save_form_entry( $type, $title, $fields ) {
	$lines = array();
	foreach ( $fields as $label => $value ) {
		if ( '' === $value ) {
			continue;
		}
		$lines[] = $label . ': ' . $value;
	}

	$post_id = wp_insert_post( array(
		'post_type'   => 'roha_form_entry',
		'post_title'  => $title,
		'post_content' => implode( "\n", $lines ),
		'post_status' => 'private',
	) );

	if ( is_wp_error( $post_id ) ) {
		return 0;
	}

	update_post_meta( $post_id, '_roha_form_type', $type );
	update_post_meta( $post_id, '_roha_form_fields', $fields );
	if ( ! empty( $fields['Email'] ) ) {
		update_post_meta( $post_id, '_roha_form_email', $fields['Email'] );
	}

	return $post_id;
}

/**
 * Emails the notification address configured for $type (see
 * roha_form_notification_email()). $reply_to lets the recipient hit "Reply"
 * and land directly in the submitter's inbox.
 */
function roha_send_form_notification( $type, $subject, $fields, $reply_to = '' ) {
	$lines = array();
	foreach ( $fields as $label => $value ) {
		if ( '' === $value ) {
			continue;
		}
		$lines[] = $label . ': ' . $value;
	}

	$headers = array();
	if ( $reply_to && is_email( $reply_to ) ) {
		$headers[] = 'Reply-To: ' . $reply_to;
	}

	wp_mail( roha_form_notification_email( $type ), $subject, implode( "\n", $lines ), $headers );
}

/**
 * Sends the visitor back to the page they submitted from, with a status
 * query arg the front end reads (via roha_form_status()) to show a
 * success/error message. $code is a fixed string from our own code (e.g.
 * "missing_fields"), never raw user input.
 */
function roha_form_redirect( $form, $status, $code = '' ) {
	$args = array(
		'roha_form'        => $form,
		'roha_form_status' => $status,
	);
	if ( $code ) {
		$args['roha_form_code'] = $code;
	}

	$redirect = wp_get_referer() ?: home_url( '/' );
	wp_safe_redirect( add_query_arg( $args, $redirect ) . '#' . $form . '-form' );
	exit;
}

/**
 * 'success', 'error', or '' — whether the current request is a
 * redirect-back from submitting the given form (matched by the same name
 * passed to roha_form_redirect(), e.g. "contact", "newsletter", "career").
 */
function roha_form_status( $form ) {
	if ( ! isset( $_GET['roha_form'] ) || $_GET['roha_form'] !== $form ) {
		return '';
	}
	$status = isset( $_GET['roha_form_status'] ) ? sanitize_key( wp_unslash( $_GET['roha_form_status'] ) ) : '';
	return in_array( $status, array( 'success', 'error' ), true ) ? $status : '';
}

/**
 * Human-readable text for the current request's roha_form_code (set by
 * roha_form_redirect()). Falls back to a generic message for codes it
 * doesn't recognise.
 */
function roha_form_error_message() {
	$code = isset( $_GET['roha_form_code'] ) ? sanitize_key( wp_unslash( $_GET['roha_form_code'] ) ) : '';
	if ( 'invalid_nonce' === $code ) {
		return 'This form expired — please try again.';
	}
	if ( 'missing_fields' === $code ) {
		return 'Please fill in all required fields with a valid email address.';
	}
	return 'Something went wrong — please try again.';
}
