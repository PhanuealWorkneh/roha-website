<?php
/**
 * Submission handler shared by all three newsletter signup forms —
 * components/contact/newsletter.php, components/news-media/newsletter.php,
 * and components/progress/newsletter.php. They're the same form repeated
 * on three pages, so one action handles all of them; a hidden "source"
 * field records which page a signup came from. Templates aren't pointed at
 * this yet — see inc/form-entries.php's header comment.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function roha_handle_newsletter_form_submit() {
	if ( ! isset( $_POST['roha_newsletter_form_nonce'] ) || ! wp_verify_nonce( $_POST['roha_newsletter_form_nonce'], 'roha_newsletter_form' ) ) {
		roha_form_redirect( 'newsletter', 'error', 'invalid_nonce' );
	}

	// Honeypot: a hidden field real visitors never fill in.
	if ( ! empty( $_POST['roha_newsletter_hp'] ) ) {
		roha_form_redirect( 'newsletter', 'success' );
	}

	$email  = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$source = isset( $_POST['source'] ) ? sanitize_text_field( wp_unslash( $_POST['source'] ) ) : 'unknown';

	if ( ! is_email( $email ) ) {
		roha_form_redirect( 'newsletter', 'error', 'missing_fields' );
	}

	$fields = array(
		'Email'  => $email,
		'Source' => $source,
	);

	roha_save_form_entry( 'newsletter', 'Newsletter — ' . $email, $fields );
	roha_send_form_notification( 'newsletter', 'New newsletter signup', $fields );

	roha_form_redirect( 'newsletter', 'success' );
}
add_action( 'admin_post_roha_newsletter_submit', 'roha_handle_newsletter_form_submit' );
add_action( 'admin_post_nopriv_roha_newsletter_submit', 'roha_handle_newsletter_form_submit' );
