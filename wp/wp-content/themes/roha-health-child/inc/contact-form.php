<?php
/**
 * Submission handler for the Contact page form (components/contact/form.php).
 * Stores the submission via inc/form-entries.php and emails the address set
 * on Form Settings. The template isn't pointed at this yet — see that
 * file's header comment.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function roha_handle_contact_form_submit() {
	if ( ! isset( $_POST['roha_contact_form_nonce'] ) || ! wp_verify_nonce( $_POST['roha_contact_form_nonce'], 'roha_contact_form' ) ) {
		roha_form_redirect( 'contact', 'error', 'invalid_nonce' );
	}

	// Honeypot: a hidden field real visitors never fill in. A bot that
	// fills every input trips this; pretend success so it doesn't retry.
	if ( ! empty( $_POST['roha_contact_hp'] ) ) {
		roha_form_redirect( 'contact', 'success' );
	}

	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$subject = isset( $_POST['subject'] ) ? sanitize_text_field( wp_unslash( $_POST['subject'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( ! $name || ! $subject || ! $message || ! is_email( $email ) ) {
		roha_form_redirect( 'contact', 'error', 'missing_fields' );
	}

	$fields = array(
		'Name'    => $name,
		'Email'   => $email,
		'Subject' => $subject,
		'Message' => $message,
	);

	roha_save_form_entry( 'contact', 'Contact — ' . $name, $fields );
	roha_send_form_notification( 'contact', 'New contact form message: ' . $subject, $fields, $email );

	roha_form_redirect( 'contact', 'success' );
}
add_action( 'admin_post_roha_contact_submit', 'roha_handle_contact_form_submit' );
add_action( 'admin_post_nopriv_roha_contact_submit', 'roha_handle_contact_form_submit' );
