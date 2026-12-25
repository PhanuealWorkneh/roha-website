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
 * Default sender when SMTP is off: the live GoDaddy cPanel server's own
 * noreply address. Editable in Form Settings ("From Email (when SMTP is
 * off)") since it changes if GoDaddy moves the account to another server.
 */
const ROHA_DEFAULT_FROM_EMAIL = 'noreply@p3plzcpnl503512.prod.phx3.secureserver.net';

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
			'edit_item'     => 'View Submission',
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
		// No editable fields — the edit screen is a read-only view built from
		// the meta boxes in roha_form_entry_meta_boxes(). The title is still
		// stored (and shown in the list) via wp_insert_post().
		'supports'      => false,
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
	$columns['roha_form_sent']  = 'Notification';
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
	if ( 'roha_form_sent' === $column ) {
		echo roha_form_delivery_badge( get_post_meta( $post_id, '_roha_form_delivery', true ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- Static markup.
	}
}
add_action( 'manage_roha_form_entry_posts_custom_column', 'roha_form_entry_column_content', 10, 2 );

/**
 * List table row actions: entries are read-only, so "Edit" becomes "View"
 * and Quick Edit is dropped (it would let the title/status be changed).
 */
function roha_form_entry_row_actions( $actions, $post ) {
	if ( 'roha_form_entry' !== $post->post_type ) {
		return $actions;
	}
	unset( $actions['inline hide-if-no-js'] );
	if ( isset( $actions['edit'] ) ) {
		$actions['edit'] = sprintf( '<a href="%s">View</a>', esc_url( get_edit_post_link( $post->ID ) ) );
	}
	return $actions;
}
add_filter( 'post_row_actions', 'roha_form_entry_row_actions', 10, 2 );

/**
 * Replaces the default edit screen (Publish box, slug box) with a read-only
 * view: the submitted fields in the main column, and form/date/actions in
 * the sidebar.
 */
function roha_form_entry_meta_boxes() {
	remove_meta_box( 'submitdiv', 'roha_form_entry', 'side' );
	remove_meta_box( 'slugdiv', 'roha_form_entry', 'normal' );

	add_meta_box( 'roha_form_entry_fields', 'Submission Details', 'roha_render_form_entry_fields_box', 'roha_form_entry', 'normal', 'high' );
	add_meta_box( 'roha_form_entry_delivery', 'Email Notification', 'roha_render_form_entry_delivery_box', 'roha_form_entry', 'normal', 'default' );
	add_meta_box( 'roha_form_entry_info', 'Submission', 'roha_render_form_entry_info_box', 'roha_form_entry', 'side', 'high' );
	add_meta_box( 'roha_form_entry_visitor', 'Submitted By', 'roha_render_form_entry_visitor_box', 'roha_form_entry', 'side', 'default' );
}

/** Green "Delivered" / red "Failed" / grey "Not recorded" badge. */
function roha_form_delivery_badge( $delivery ) {
	if ( 'none' === $delivery ) {
		// Registrations made on the portal's own form (inc/portal-sync.php): the portal emailed staff.
		return '<span style="display:inline-block;padding:2px 8px;border-radius:10px;background:#e6f2f1;color:#007e76;font-size:12px;">From the portal</span>';
	}
	if ( ! is_array( $delivery ) ) {
		return '<span style="display:inline-block;padding:2px 8px;border-radius:10px;background:#f0f0f1;color:#50575e;font-size:12px;">Not recorded</span>';
	}
	return $delivery['sent']
		? '<span style="display:inline-block;padding:2px 8px;border-radius:10px;background:#edfaef;color:#00701a;font-size:12px;font-weight:600;">&#10003; Sent</span>'
		: '<span style="display:inline-block;padding:2px 8px;border-radius:10px;background:#fcf0f1;color:#b32d2e;font-size:12px;font-weight:600;">&#10007; Failed</span>';
}

/** Two-column label/value table used by the delivery and visitor boxes. */
function roha_render_form_entry_table( $rows ) {
	echo '<table class="widefat striped" style="border:0;"><tbody>';
	foreach ( $rows as $label => $html ) {
		printf(
			'<tr><th scope="row" style="width:180px;font-weight:600;vertical-align:top;">%1$s</th><td style="word-break:break-word;">%2$s</td></tr>',
			esc_html( $label ),
			'' === (string) $html ? '<span style="color:#8c8f94;">—</span>' : $html
		);
	}
	echo '</tbody></table>';
}

function roha_render_form_entry_delivery_box( $post ) {
	$delivery = get_post_meta( $post->ID, '_roha_form_delivery', true );

	if ( 'none' === $delivery ) {
		echo '<p>' . roha_form_delivery_badge( $delivery ) . '</p>';
		echo '<p style="color:#646970;">Made on the Roha Health Portal\'s form: the portal emailed HR, so the website sent no email.</p>';
		return;
	}
	if ( ! is_array( $delivery ) ) {
		echo '<p>' . roha_form_delivery_badge( $delivery ) . '</p>';
		echo '<p style="color:#646970;">Delivery details weren\'t recorded for this submission (it was submitted before delivery tracking was added).</p>';
		return;
	}

	$from = $delivery['from_name']
		? esc_html( $delivery['from_name'] ) . ' &lt;' . esc_html( $delivery['from'] ) . '&gt;'
		: esc_html( $delivery['from'] );

	$rows = array(
		'Status'   => roha_form_delivery_badge( $delivery ),
		'Sent To'  => roha_format_form_entry_value( '', $delivery['to'] ),
		'Sent From' => $from,
		'Reply-To' => $delivery['reply_to'] ? roha_format_form_entry_value( '', $delivery['reply_to'] ) : '',
		'BCC'      => esc_html( $delivery['bcc'] ?? '' ),
		'Subject'  => esc_html( $delivery['subject'] ),
		'Sent Via' => esc_html( $delivery['transport'] ),
		'Attempted' => esc_html( mysql2date( 'F j, Y \a\t g:i:s a', $delivery['time'] ) ),
	);
	if ( ! $delivery['sent'] ) {
		$rows['Error'] = '<code style="color:#b32d2e;white-space:pre-wrap;">' . esc_html( $delivery['error'] ) . '</code>';
	}

	roha_render_form_entry_table( $rows );

	echo '<p class="description" style="margin-top:10px;">"Sent" means the mail server accepted the message. It doesn\'t confirm it reached the inbox — if it\'s missing, check spam.</p>';
}

function roha_render_form_entry_visitor_box( $post ) {
	$visitor = get_post_meta( $post->ID, '_roha_form_visitor', true );
	if ( ! is_array( $visitor ) ) {
		echo '<p style="color:#646970;">Not recorded for this submission.</p>';
		return;
	}

	echo '<p><strong>IP Address:</strong><br>' . ( $visitor['ip'] ? '<code>' . esc_html( $visitor['ip'] ) . '</code>' : '—' ) . '</p>';

	if ( $visitor['page'] ) {
		$path = wp_parse_url( $visitor['page'], PHP_URL_PATH ) ?: '/';
		printf( '<p><strong>Page:</strong><br><a href="%1$s" target="_blank" rel="noopener noreferrer">%2$s</a></p>', esc_url( $visitor['page'] ), esc_html( $path ) );
	}

	if ( $visitor['user_id'] ) {
		$user = get_userdata( $visitor['user_id'] );
		echo '<p><strong>Logged-in User:</strong><br>' . ( $user ? esc_html( $user->display_name . ' (' . $user->user_login . ')' ) : '#' . (int) $visitor['user_id'] ) . '</p>';
	}

	if ( $visitor['user_agent'] ) {
		echo '<p><strong>Browser:</strong><br><span style="font-size:12px;color:#50575e;word-break:break-word;">' . esc_html( $visitor['user_agent'] ) . '</span></p>';
	}
}
add_action( 'add_meta_boxes_roha_form_entry', 'roha_form_entry_meta_boxes' );

/** One field value as safe HTML — emails, phones, and URLs become links. */
function roha_format_form_entry_value( $label, $value ) {
	$value = (string) $value;
	if ( is_email( $value ) ) {
		return sprintf( '<a href="mailto:%1$s">%2$s</a>', esc_attr( $value ), esc_html( $value ) );
	}
	if ( 'Phone' === $label ) {
		return sprintf( '<a href="tel:%1$s">%2$s</a>', esc_attr( preg_replace( '/[^0-9+]/', '', $value ) ), esc_html( $value ) );
	}
	if ( filter_var( $value, FILTER_VALIDATE_URL ) ) {
		return sprintf( '<a href="%1$s" target="_blank" rel="noopener noreferrer">%2$s</a>', esc_url( $value ), esc_html( $value ) );
	}
	return nl2br( esc_html( $value ) );
}

function roha_render_form_entry_fields_box( $post ) {
	$fields = get_post_meta( $post->ID, '_roha_form_fields', true );

	echo '<h2 style="padding:0 0 12px;font-size:1.3em;">' . esc_html( get_the_title( $post ) ) . '</h2>';

	if ( ! is_array( $fields ) || ! $fields ) {
		// Fallback for entries without stored field meta.
		echo $post->post_content ? '<p>' . nl2br( esc_html( $post->post_content ) ) . '</p>' : '<p><em>No data was stored for this submission.</em></p>';
		return;
	}

	echo '<table class="widefat striped" style="border:0;"><tbody>';
	foreach ( $fields as $label => $value ) {
		printf(
			'<tr><th scope="row" style="width:180px;font-weight:600;vertical-align:top;">%1$s</th><td>%2$s</td></tr>',
			esc_html( $label ),
			'' === (string) $value ? '<span style="color:#8c8f94;">—</span>' : roha_format_form_entry_value( $label, $value )
		);
	}
	echo '</tbody></table>';
}

function roha_render_form_entry_info_box( $post ) {
	$type  = get_post_meta( $post->ID, '_roha_form_type', true );
	$email = get_post_meta( $post->ID, '_roha_form_email', true );

	echo '<p><strong>Form:</strong> ' . esc_html( $type ? ucfirst( $type ) : '—' ) . '</p>';
	echo '<p><strong>Submitted:</strong> ' . esc_html( get_the_date( 'F j, Y \a\t g:i a', $post ) ) . '</p>';
	echo '<p><strong>Entry ID:</strong> #' . (int) $post->ID . '</p>';

	echo '<div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;border-top:1px solid #dcdcde;margin:12px -12px -12px;padding:12px;background:#f6f7f7;">';
	if ( $email && is_email( $email ) ) {
		printf( '<a class="button button-primary" href="mailto:%s">Reply by Email</a>', esc_attr( $email ) );
	}
	printf( '<a class="button" href="%s">Back to List</a>', esc_url( admin_url( 'edit.php?post_type=roha_form_entry' ) ) );
	if ( current_user_can( 'delete_post', $post->ID ) ) {
		printf( '<a href="%s" style="color:#b32d2e;margin-left:auto;">Move to Trash</a>', esc_url( get_delete_post_link( $post->ID ) ) );
	}
	echo '</div>';
}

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
	fputcsv( $out, array_merge( array( 'Form', 'Submitted' ), $columns, array( 'Notification', 'Notified Address', 'IP Address', 'Page' ) ) );

	foreach ( $entries as $entry ) {
		$fields   = get_post_meta( $entry->ID, '_roha_form_fields', true );
		$delivery = get_post_meta( $entry->ID, '_roha_form_delivery', true );
		$visitor  = get_post_meta( $entry->ID, '_roha_form_visitor', true );
		$row      = array(
			ucfirst( get_post_meta( $entry->ID, '_roha_form_type', true ) ),
			get_the_date( 'Y-m-d H:i', $entry ),
		);
		foreach ( $columns as $label ) {
			$row[] = ( is_array( $fields ) && isset( $fields[ $label ] ) ) ? $fields[ $label ] : '';
		}
		$row[] = is_array( $delivery ) ? ( $delivery['sent'] ? 'Sent' : 'Failed: ' . $delivery['error'] ) : ( 'none' === $delivery ? 'From the portal' : '' );
		$row[] = is_array( $delivery ) ? $delivery['to'] : '';
		$row[] = is_array( $visitor ) ? $visitor['ip'] : '';
		$row[] = is_array( $visitor ) ? $visitor['page'] : '';
		fputcsv( $out, array_map( 'roha_csv_safe_cell', $row ) );
	}

	fclose( $out );
	exit;
}
add_action( 'admin_post_roha_export_form_entries', 'roha_handle_form_entries_export' );

/**
 * Stops visitor-typed values running as Excel formulas ("CSV injection"):
 * a cell starting with = + - @ tab or CR gets a leading apostrophe, which
 * Excel treats as "this is text". Phone numbers like "+251 91 234 5678" are
 * left alone so they still read normally.
 */
function roha_csv_safe_cell( $value ) {
	$value = (string) $value;
	if ( '' === $value || ! in_array( $value[0], array( '=', '+', '-', '@', "\t", "\r" ), true ) ) {
		return $value;
	}
	if ( preg_match( '/^[+-]?[\d\s().-]+$/', $value ) ) {
		return $value;
	}
	return "'" . $value;
}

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
				'key'          => 'field_roha_debug_bcc',
				'name'         => 'debug_bcc',
				'label'        => 'Debug BCC',
				'type'         => 'text',
				'placeholder'  => 'you@example.com',
				'instructions' => 'Optional. Every form notification is also BCC\'d here (separate several addresses with commas). Useful while testing — clear it when you\'re done. Gmail shows only one copy if this is the same address as the notification email above.',
			),
			array(
				'key'           => 'field_roha_default_from_email',
				'name'          => 'default_from_email',
				'label'         => 'From Email (hosting server)',
				'type'          => 'text',
				'default_value' => ROHA_DEFAULT_FROM_EMAIL,
				'instructions'  => 'The sender address used when "Send Emails Using" is set to Hosting server, so the server sends the email itself. Use an address that belongs to the server (on GoDaddy cPanel, the server\'s noreply@… address) so it isn\'t flagged as spam. Replies still go to the visitor, since their email is set as Reply-To.',
			),
			array(
				'key'          => 'field_roha_smtp_message',
				'type'         => 'message',
				'label'        => 'Outgoing Mail',
				'message'      => 'Stored in the database, not in a file that gets committed to git — safe to fill in here. "Hosting server" keeps using this server\'s default mail sending.',
			),
			array(
				'key'           => 'field_roha_mail_method',
				'name'          => 'mail_method',
				'label'         => 'Send Emails Using',
				'type'          => 'select',
				'choices'       => array(
					'server'    => 'Hosting server (default)',
					'smtp'      => 'SMTP (username & password)',
					'microsoft' => 'Microsoft 365 shared mailbox (Graph API)',
				),
				// Sites that had the old "Use SMTP" switch on keep SMTP selected.
				'default_value' => get_option( 'options_smtp_enabled' ) ? 'smtp' : 'server',
				'allow_null'    => 0,
			),
			array(
				'key'               => 'field_roha_ms_tenant_id',
				'name'              => 'ms_tenant_id',
				'label'             => 'Directory (tenant) ID',
				'type'              => 'text',
				'placeholder'       => '00000000-0000-0000-0000-000000000000',
				'instructions'      => 'From the app registration\'s Overview page in Microsoft Entra.',
				'wrapper'           => array( 'width' => '50' ),
				'conditional_logic' => array( array( array( 'field' => 'field_roha_mail_method', 'operator' => '==', 'value' => 'microsoft' ) ) ),
			),
			array(
				'key'               => 'field_roha_ms_client_id',
				'name'              => 'ms_client_id',
				'label'             => 'Application (client) ID',
				'type'              => 'text',
				'placeholder'       => '00000000-0000-0000-0000-000000000000',
				'instructions'      => 'Also on the Overview page. The "Object ID" is not needed.',
				'wrapper'           => array( 'width' => '50' ),
				'conditional_logic' => array( array( array( 'field' => 'field_roha_mail_method', 'operator' => '==', 'value' => 'microsoft' ) ) ),
			),
			array(
				'key'               => 'field_roha_ms_client_secret',
				'name'              => 'ms_client_secret',
				'label'             => 'Client Secret (Value)',
				'type'              => 'password',
				'instructions'      => 'Certificates & secrets → New client secret. Paste the secret\'s "Value", not its "Secret ID". Stored encrypted and never shown again — leave blank to keep the saved one. Secrets expire, so note the expiry date and replace it before then.',
				'wrapper'           => array( 'width' => '50' ),
				'conditional_logic' => array( array( array( 'field' => 'field_roha_mail_method', 'operator' => '==', 'value' => 'microsoft' ) ) ),
			),
			array(
				'key'               => 'field_roha_ms_mailbox',
				'name'              => 'ms_mailbox',
				'label'             => 'Shared Mailbox Address',
				'type'              => 'email',
				'placeholder'       => 'website@yourdomain.com',
				'instructions'      => 'Emails are sent from this mailbox and a copy is kept in its Sent Items. The sender name recipients see is the mailbox\'s display name in Microsoft 365 (changed there, not here). The app needs the Microsoft Graph "Mail.Send" application permission, with admin consent granted.',
				'wrapper'           => array( 'width' => '50' ),
				'conditional_logic' => array( array( array( 'field' => 'field_roha_mail_method', 'operator' => '==', 'value' => 'microsoft' ) ) ),
			),
			array(
				'key'               => 'field_roha_smtp_host',
				'name'              => 'smtp_host',
				'label'             => 'SMTP Host',
				'type'              => 'text',
				'placeholder'       => 'smtp.zoho.com',
				'conditional_logic' => array( array( array( 'field' => 'field_roha_mail_method', 'operator' => '==', 'value' => 'smtp' ) ) ),
			),
			array(
				'key'               => 'field_roha_smtp_port',
				'name'              => 'smtp_port',
				'label'             => 'SMTP Port',
				'type'              => 'number',
				'default_value'     => 587,
				'wrapper'           => array( 'width' => '50' ),
				'conditional_logic' => array( array( array( 'field' => 'field_roha_mail_method', 'operator' => '==', 'value' => 'smtp' ) ) ),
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
				'conditional_logic' => array( array( array( 'field' => 'field_roha_mail_method', 'operator' => '==', 'value' => 'smtp' ) ) ),
			),
			array(
				'key'               => 'field_roha_smtp_username',
				'name'              => 'smtp_username',
				'label'             => 'SMTP Username',
				'type'              => 'text',
				'wrapper'           => array( 'width' => '50' ),
				'conditional_logic' => array( array( array( 'field' => 'field_roha_mail_method', 'operator' => '==', 'value' => 'smtp' ) ) ),
			),
			array(
				'key'               => 'field_roha_smtp_password',
				'name'              => 'smtp_password',
				'label'             => 'SMTP Password',
				'type'              => 'password',
				'instructions'      => 'For Zoho, this is usually an app-specific password, not your regular login password.',
				'wrapper'           => array( 'width' => '50' ),
				'conditional_logic' => array( array( array( 'field' => 'field_roha_mail_method', 'operator' => '==', 'value' => 'smtp' ) ) ),
			),
			array(
				'key'               => 'field_roha_smtp_from_email',
				'name'              => 'smtp_from_email',
				'label'             => 'From Email',
				'type'              => 'email',
				'wrapper'           => array( 'width' => '50' ),
				'conditional_logic' => array( array( array( 'field' => 'field_roha_mail_method', 'operator' => '==', 'value' => 'smtp' ) ) ),
			),
			array(
				'key'               => 'field_roha_smtp_from_name',
				'name'              => 'smtp_from_name',
				'label'             => 'From Name',
				'type'              => 'text',
				'default_value'     => 'Roha Medical Campus',
				'wrapper'           => array( 'width' => '50' ),
				'conditional_logic' => array( array( array( 'field' => 'field_roha_mail_method', 'operator' => '==', 'value' => 'smtp' ) ) ),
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
 * something set later in roha_configure_smtp_mailer().
 *
 * Microsoft: the shared mailbox (Graph always sends as that mailbox).
 * SMTP: the SMTP "From Email" field. Hosting server: the "From Email (when
 * SMTP is off)" field — the hosting server's own address, since sending as
 * another domain (e.g. malefia.net) from the server fails spam checks.
 * Falls back to the site's (always-valid) admin email.
 */
function roha_mail_from_email( $original_email ) {
	$from = '';
	if ( function_exists( 'get_field' ) ) {
		switch ( roha_mail_method() ) {
			case 'microsoft':
				$from = get_field( 'ms_mailbox', 'option' );
				break;
			case 'smtp':
				$from = get_field( 'smtp_from_email', 'option' );
				break;
			default:
				$from = get_field( 'default_from_email', 'option' ) ?: ROHA_DEFAULT_FROM_EMAIL;
		}
		$from = trim( (string) $from );
	}
	return is_email( $from ) ? $from : get_bloginfo( 'admin_email' );
}

/**
 * How outgoing mail is sent: 'server', 'smtp' or 'microsoft'. Before the
 * "Send Emails Using" select existed there was only a "Use SMTP" switch, so
 * a site that never saved the select falls back to that.
 */
function roha_mail_method() {
	if ( ! function_exists( 'get_field' ) ) {
		return 'server';
	}
	$method = get_field( 'mail_method', 'option' );
	if ( in_array( $method, array( 'server', 'smtp', 'microsoft' ), true ) ) {
		return $method;
	}
	return get_field( 'smtp_enabled', 'option' ) ? 'smtp' : 'server';
}

/**
 * Valid addresses from the "Debug BCC" field (comma/space/semicolon
 * separated), or an empty array when it's blank.
 */
function roha_form_debug_bcc() {
	$raw = function_exists( 'get_field' ) ? (string) get_field( 'debug_bcc', 'option' ) : '';
	return array_values( array_filter( array_map( 'trim', preg_split( '/[\s,;]+/', $raw ) ), 'is_email' ) );
}
add_filter( 'wp_mail_from', 'roha_mail_from_email' );

function roha_mail_from_name( $original_name ) {
	$name = function_exists( 'get_field' ) ? get_field( 'smtp_from_name', 'option' ) : '';
	return $name ?: get_bloginfo( 'name' );
}
add_filter( 'wp_mail_from_name', 'roha_mail_from_name' );

/**
 * Routes wp_mail() through SMTP when "Send Emails Using" is set to SMTP in
 * Form Settings — no plugin needed, since WordPress already ships PHPMailer.
 * Skipped entirely (falls back to the server's default mail sending) unless
 * SMTP is selected with a host and username filled in.
 */
function roha_configure_smtp_mailer( $phpmailer ) {
	if ( 'smtp' !== roha_mail_method() ) {
		return;
	}

	// Trimmed because a stray space pasted into these fields makes the SMTP
	// server reject the login ("535 authentication failed"). The password is
	// left as-is since spaces can be part of a real password.
	$host     = trim( (string) get_field( 'smtp_host', 'option' ) );
	$username = trim( (string) get_field( 'smtp_username', 'option' ) );
	if ( ! $host || ! $username ) {
		return;
	}

	$encryption = get_field( 'smtp_encryption', 'option' ) ?: 'tls';

	$phpmailer->isSMTP();
	$phpmailer->Host        = $host;
	$phpmailer->Port        = get_field( 'smtp_port', 'option' ) ?: 587;
	$phpmailer->SMTPAuth    = true;
	$phpmailer->Username    = $username;
	$phpmailer->Password    = roha_get_secret( 'field_roha_smtp_password' );
	$phpmailer->SMTPSecure  = 'none' === $encryption ? '' : $encryption;
	$phpmailer->SMTPAutoTLS = 'none' !== $encryption;
}
add_action( 'phpmailer_init', 'roha_configure_smtp_mailer' );

/* -------------------------------------------------------------------------
 * Microsoft 365 shared mailbox (Microsoft Graph API)
 *
 * Microsoft has switched off username/password SMTP for Exchange Online, so
 * a Microsoft 365 mailbox is sent from through Graph instead: the Entra app
 * registration gets an access token with its client ID + secret (OAuth
 * client-credentials flow) and calls /users/{mailbox}/sendMail. Requires the
 * "Mail.Send" application permission with admin consent. Hooked on
 * pre_wp_mail, so every wp_mail() on the site (forms, password resets, …)
 * goes this way while "Microsoft 365" is selected.
 * ---------------------------------------------------------------------- */

/** The Graph settings, trimmed (a pasted space breaks the token request). */
function roha_graph_settings() {
	$settings = array();
	foreach ( array( 'tenant_id', 'client_id', 'mailbox' ) as $key ) {
		$settings[ $key ] = trim( (string) get_field( 'ms_' . $key, 'option' ) );
	}
	$settings['client_secret'] = trim( roha_get_secret( 'field_roha_ms_client_secret' ) );
	return $settings;
}

/* -------------------------------------------------------------------------
 * Mail secrets (Microsoft client secret, SMTP password)
 *
 * - Never sent back to the browser: the admin field always renders empty,
 *   and leaving it blank on save keeps the stored value.
 * - Encrypted in the database (AES-256-GCM, key derived from the WordPress
 *   security keys in wp-config.php), so a database leak, SQL injection or a
 *   backup/migration export doesn't reveal it on its own.
 * - Or kept out of the database entirely: define ROHA_MS_CLIENT_SECRET /
 *   ROHA_SMTP_PASSWORD in wp-config.php and the admin field is locked.
 *
 * If the WordPress security keys are ever changed, the stored value can't be
 * decrypted any more and simply needs to be entered again.
 * ---------------------------------------------------------------------- */

const ROHA_SECRET_FIELDS = array(
	'field_roha_ms_client_secret' => 'ROHA_MS_CLIENT_SECRET',
	'field_roha_smtp_password'    => 'ROHA_SMTP_PASSWORD',
);
const ROHA_SECRET_PREFIX = 'enc:v1:';

function roha_secret_key() {
	return hash( 'sha256', wp_salt( 'auth' ) . '|roha-mail-secret', true );
}

function roha_encrypt_secret( $plain ) {
	$iv     = random_bytes( 12 );
	$tag    = '';
	$cipher = openssl_encrypt( (string) $plain, 'aes-256-gcm', roha_secret_key(), OPENSSL_RAW_DATA, $iv, $tag );
	return ROHA_SECRET_PREFIX . base64_encode( $iv . $tag . $cipher );
}

/** Plaintext from a stored value; values saved before encryption pass through. */
function roha_decrypt_secret( $stored ) {
	$stored = (string) $stored;
	if ( 0 !== strpos( $stored, ROHA_SECRET_PREFIX ) ) {
		return $stored;
	}
	$raw = base64_decode( substr( $stored, strlen( ROHA_SECRET_PREFIX ) ), true );
	if ( false === $raw || strlen( $raw ) < 29 ) {
		return '';
	}
	$plain = openssl_decrypt( substr( $raw, 28 ), 'aes-256-gcm', roha_secret_key(), OPENSSL_RAW_DATA, substr( $raw, 0, 12 ), substr( $raw, 12, 16 ) );
	return false === $plain ? '' : $plain;
}

/** A secret's plaintext: the wp-config.php constant if defined, else the stored value. */
function roha_get_secret( $field_key ) {
	$constant = ROHA_SECRET_FIELDS[ $field_key ] ?? '';
	if ( $constant && defined( $constant ) && constant( $constant ) ) {
		return (string) constant( $constant );
	}
	return function_exists( 'get_field' ) ? roha_decrypt_secret( get_field( $field_key, 'option', false ) ) : '';
}

/** Encrypt on save; a blank submission keeps what's already stored. */
function roha_secret_update_value( $value, $post_id, $field ) {
	$value = (string) $value;
	if ( '' === $value ) {
		return get_field( $field['key'], $post_id, false );
	}
	return 0 === strpos( $value, ROHA_SECRET_PREFIX ) ? $value : roha_encrypt_secret( $value );
}

/** Render the field empty, saying whether a value is saved (or set in wp-config.php). */
function roha_secret_prepare_field( $field ) {
	$constant    = ROHA_SECRET_FIELDS[ $field['key'] ] ?? '';
	$has_value   = '' !== (string) $field['value'];
	$field['value'] = '';

	if ( $constant && defined( $constant ) && constant( $constant ) ) {
		$field['disabled']     = 1;
		$field['placeholder']  = 'Set in wp-config.php';
		$field['instructions'] = 'Read from the ' . $constant . ' constant in wp-config.php, so it isn\'t stored in the database. Change it there.';
	} elseif ( $has_value ) {
		$field['placeholder'] = '•••••••••• saved (hidden) — leave blank to keep it';
	}
	return $field;
}

foreach ( array_keys( ROHA_SECRET_FIELDS ) as $roha_secret_field_key ) {
	add_filter( 'acf/update_value/key=' . $roha_secret_field_key, 'roha_secret_update_value', 10, 3 );
	add_filter( 'acf/prepare_field/key=' . $roha_secret_field_key, 'roha_secret_prepare_field' );
}
unset( $roha_secret_field_key );

/**
 * An access token for Microsoft Graph, cached until 5 minutes before it
 * expires (tokens last about an hour). Returns a WP_Error on failure.
 */
function roha_graph_access_token( $settings, $force_refresh = false ) {
	$cache_key = 'roha_graph_token_' . md5( $settings['tenant_id'] . '|' . $settings['client_id'] . '|' . $settings['client_secret'] );
	if ( ! $force_refresh ) {
		$token = get_transient( $cache_key );
		if ( $token ) {
			return $token;
		}
	}

	$response = wp_remote_post(
		'https://login.microsoftonline.com/' . rawurlencode( $settings['tenant_id'] ) . '/oauth2/v2.0/token',
		array(
			'timeout' => 15,
			'body'    => array(
				'grant_type'    => 'client_credentials',
				'client_id'     => $settings['client_id'],
				'client_secret' => $settings['client_secret'],
				'scope'         => 'https://graph.microsoft.com/.default',
			),
		)
	);
	if ( is_wp_error( $response ) ) {
		return new WP_Error( 'roha_graph_token', 'Could not reach Microsoft login: ' . $response->get_error_message() );
	}

	$body = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( empty( $body['access_token'] ) ) {
		// error_description names the problem (wrong tenant, expired secret,
		// Secret ID pasted instead of the Value, …) and never echoes the secret.
		$reason = $body['error_description'] ?? ( 'HTTP ' . wp_remote_retrieve_response_code( $response ) );
		return new WP_Error( 'roha_graph_token', 'Microsoft login failed: ' . strtok( $reason, "\r\n" ) );
	}

	set_transient( $cache_key, $body['access_token'], max( 60, (int) ( $body['expires_in'] ?? 3600 ) - 300 ) );
	return $body['access_token'];
}

/**
 * Graph recipient objects from a wp_mail()-style list: an array or a
 * comma-separated string of "email" or "Name <email>".
 */
function roha_graph_recipients( $list ) {
	if ( ! is_array( $list ) ) {
		$list = explode( ',', (string) $list );
	}
	$recipients = array();
	foreach ( $list as $entry ) {
		$entry = trim( (string) $entry );
		$name  = '';
		if ( preg_match( '/^(.*)<(.+)>$/', $entry, $m ) ) {
			$name  = trim( $m[1], " \"'" );
			$entry = trim( $m[2] );
		}
		if ( ! is_email( $entry ) ) {
			continue;
		}
		$address = array( 'address' => $entry );
		if ( $name ) {
			$address['name'] = $name;
		}
		$recipients[] = array( 'emailAddress' => $address );
	}
	return $recipients;
}

/**
 * Sends wp_mail() through Microsoft Graph when "Microsoft 365" is selected.
 * Returns null (let WordPress send normally) for any other method. Fires
 * wp_mail_failed / wp_mail_succeeded like wp_mail() itself, so failures are
 * logged and saved on the form entry exactly as with SMTP.
 */
function roha_send_mail_via_graph( $return, $atts ) {
	if ( null !== $return || 'microsoft' !== roha_mail_method() ) {
		return $return;
	}

	$settings = roha_graph_settings();
	$fail     = function ( $message ) use ( $atts ) {
		do_action( 'wp_mail_failed', new WP_Error( 'wp_mail_failed', $message, $atts ) );
		return false;
	};

	if ( in_array( '', $settings, true ) || ! is_email( $settings['mailbox'] ) ) {
		return $fail( 'Microsoft 365 is selected in Form Settings, but the tenant ID, client ID, client secret or shared mailbox address is missing or invalid. If the client secret was saved before, it may need entering again (it can\'t be decrypted after the WordPress security keys change).' );
	}

	// Headers arrive as a string or an array of "Name: value" lines.
	$headers = $atts['headers'] ?? array();
	if ( ! is_array( $headers ) ) {
		$headers = explode( "\n", str_replace( "\r\n", "\n", (string) $headers ) );
	}
	$cc = $bcc = $reply_to = array();
	$content_type = 'Text';
	foreach ( $headers as $header ) {
		if ( false === strpos( (string) $header, ':' ) ) {
			continue;
		}
		list( $name, $value ) = array_map( 'trim', explode( ':', $header, 2 ) );
		switch ( strtolower( $name ) ) {
			case 'cc':
				$cc = array_merge( $cc, roha_graph_recipients( $value ) );
				break;
			case 'bcc':
				$bcc = array_merge( $bcc, roha_graph_recipients( $value ) );
				break;
			case 'reply-to':
				$reply_to = array_merge( $reply_to, roha_graph_recipients( $value ) );
				break;
			case 'content-type':
				if ( false !== stripos( $value, 'text/html' ) ) {
					$content_type = 'HTML';
				}
				break;
		}
	}
	if ( 'HTML' !== $content_type && 'text/html' === apply_filters( 'wp_mail_content_type', 'text/plain' ) ) {
		$content_type = 'HTML';
	}

	$to = roha_graph_recipients( $atts['to'] ?? '' );
	if ( ! $to ) {
		return $fail( 'No valid recipient address.' );
	}

	$message = array(
		'subject'      => (string) ( $atts['subject'] ?? '' ),
		'body'         => array(
			'contentType' => $content_type,
			'content'     => (string) ( $atts['message'] ?? '' ),
		),
		'toRecipients' => $to,
	);
	if ( $cc ) {
		$message['ccRecipients'] = $cc;
	}
	if ( $bcc ) {
		$message['bccRecipients'] = $bcc;
	}
	if ( $reply_to ) {
		$message['replyTo'] = $reply_to;
	}

	// Attachments: a path list, or name => path since WordPress 6.2.
	$attachments = $atts['attachments'] ?? array();
	if ( ! is_array( $attachments ) ) {
		$attachments = array_filter( explode( "\n", str_replace( "\r\n", "\n", (string) $attachments ) ) );
	}
	foreach ( $attachments as $file_name => $path ) {
		if ( ! is_readable( $path ) ) {
			return $fail( 'Attachment not readable: ' . basename( $path ) );
		}
		$message['attachments'][] = array(
			'@odata.type'  => '#microsoft.graph.fileAttachment',
			'name'         => is_string( $file_name ) ? $file_name : basename( $path ),
			'contentType'  => wp_check_filetype( $path )['type'] ?: 'application/octet-stream',
			'contentBytes' => base64_encode( file_get_contents( $path ) ), // phpcs:ignore WordPress.WP.AlternativeFunctions -- Local file.
		);
	}

	$payload = wp_json_encode( array( 'message' => $message, 'saveToSentItems' => true ) );
	$url     = 'https://graph.microsoft.com/v1.0/users/' . rawurlencode( $settings['mailbox'] ) . '/sendMail';

	// One retry with a fresh token, in case the cached one was revoked early.
	foreach ( array( false, true ) as $force_refresh ) {
		$token = roha_graph_access_token( $settings, $force_refresh );
		if ( is_wp_error( $token ) ) {
			return $fail( $token->get_error_message() );
		}

		$response = wp_remote_post( $url, array(
			'timeout' => 20,
			'headers' => array(
				'Authorization' => 'Bearer ' . $token,
				'Content-Type'  => 'application/json',
			),
			'body'    => $payload,
		) );
		if ( is_wp_error( $response ) ) {
			return $fail( 'Could not reach Microsoft Graph: ' . $response->get_error_message() );
		}

		$code = (int) wp_remote_retrieve_response_code( $response );
		if ( 202 === $code ) {
			do_action( 'wp_mail_succeeded', $atts );
			return true;
		}
		if ( 401 !== $code || $force_refresh ) {
			break;
		}
	}

	$body   = json_decode( wp_remote_retrieve_body( $response ), true );
	$reason = $body['error']['message'] ?? wp_remote_retrieve_body( $response );
	$hint   = '';
	if ( 403 === $code ) {
		$hint = ' — check the app has the Microsoft Graph "Mail.Send" application permission with admin consent granted, and is allowed to send as this mailbox.';
	} elseif ( 404 === $code ) {
		$hint = ' — the shared mailbox address was not found in this tenant.';
	}
	return $fail( sprintf( 'Microsoft Graph sendMail failed (HTTP %d): %s%s', $code, $reason, $hint ) );
}
add_filter( 'pre_wp_mail', 'roha_send_mail_via_graph', 10, 2 );

/**
 * SMTP auth/connection failures otherwise fail silently from the visitor's
 * point of view (the form still redirects to "success" since the entry was
 * saved). Logged so a failure shows up somewhere other than a missing email.
 */
function roha_log_mail_failure( $error ) {
	global $roha_last_mail_error;
	$roha_last_mail_error = $error->get_error_message(); // Saved on the entry by roha_send_form_notification().

	error_log( 'Roha mail error: ' . $error->get_error_message() );
	roha_form_debug( 'mail_error', $error->get_error_message() );
}
add_action( 'wp_mail_failed', 'roha_log_mail_failure' );

/* -------------------------------------------------------------------------
 * Form submission debugging (browser console)
 *
 * The forms post to admin-post.php and redirect back, so nothing runs in the
 * browser during the submission itself. Instead, each step records what
 * happened here; roha_form_redirect() stashes it in a 5-minute transient and
 * adds ?roha_form_debug=<token> to the redirect, and the page it lands on
 * prints it with console.log (see roha_print_form_debug()).
 *
 * Only shown to logged-in admins, or to anyone when WP_DEBUG is on — it
 * includes the recipient address and SMTP server replies, which visitors
 * shouldn't see. The SMTP password and login credentials are never recorded.
 * ---------------------------------------------------------------------- */

function roha_form_debug_enabled() {
	return ( defined( 'WP_DEBUG' ) && WP_DEBUG ) || current_user_can( 'manage_options' );
}

/** Records one piece of debug info for the current submission. */
function roha_form_debug( $key, $value ) {
	global $roha_form_debug_log;
	if ( ! is_array( $roha_form_debug_log ) ) {
		$roha_form_debug_log = array();
	}
	$roha_form_debug_log[ $key ] = $value;
}

/**
 * Captures PHPMailer's SMTP conversation while debugging. Server replies are
 * kept in full; client lines are kept only for known commands, which drops
 * the base64 username/password lines sent during AUTH and the message body.
 */
function roha_capture_smtp_transcript( $phpmailer ) {
	if ( 'smtp' !== $phpmailer->Mailer || ! roha_form_debug_enabled() ) {
		return;
	}

	$phpmailer->SMTPDebug   = 2;
	$phpmailer->Debugoutput = function ( $str ) {
		global $roha_form_debug_log;
		$line = trim( $str );
		if ( 0 === strpos( $line, 'CLIENT -> SERVER:' )
			&& ! preg_match( '/^CLIENT -> SERVER: (EHLO|HELO|STARTTLS|AUTH (LOGIN|PLAIN|CRAM-MD5|XOAUTH2)$|MAIL FROM|RCPT TO|DATA$|QUIT)/', $line ) ) {
			return;
		}
		$roha_form_debug_log['smtp_transcript'][] = $line;
	};
}
add_action( 'phpmailer_init', 'roha_capture_smtp_transcript', 99 );

/**
 * Prints the stored debug info for ?roha_form_debug=<token> to the browser
 * console, then deletes it so a refresh doesn't show stale output.
 */
function roha_print_form_debug() {
	if ( empty( $_GET['roha_form_debug'] ) || ! roha_form_debug_enabled() ) {
		return;
	}

	$key  = 'roha_form_debug_' . sanitize_key( wp_unslash( $_GET['roha_form_debug'] ) );
	$data = get_transient( $key );
	if ( ! is_array( $data ) ) {
		echo "<script>console.warn('[Roha form debug] No debug data found (expired after 5 minutes, or already shown).');</script>\n";
		return;
	}
	delete_transient( $key );

	$label = sprintf( '[Roha form debug] %s → %s', $data['form'] ?? '?', $data['status'] ?? '?' );
	$json  = wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_PRETTY_PRINT );
	?>
	<script>
	(function (data) {
		console.group(<?php echo wp_json_encode( $label, JSON_HEX_TAG ); ?>);
		console.log('Full details:', data);
		if (data.code) console.warn('Redirect code:', data.code);
		if (data.mail) console.log('Mail sent:', data.mail.sent, '| to:', data.mail.to, '| bcc:', data.mail.bcc || '(none)', '| from:', data.mail.from, '| via:', data.mail.transport);
		if (data.mail_error) console.error('Mail error:', data.mail_error);
		if (data.smtp_transcript) console.log('SMTP transcript:\n' + data.smtp_transcript.join('\n'));
		console.groupEnd();
	})(<?php echo $json; // phpcs:ignore WordPress.Security.EscapeOutput -- JSON_HEX_TAG-encoded data. ?>);
	</script>
	<?php
}
add_action( 'wp_footer', 'roha_print_form_debug', 100 );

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
		roha_form_debug( 'entry_saved', 'FAILED: ' . $post_id->get_error_message() );
		return 0;
	}
	roha_form_debug( 'entry_saved', 'Form Entry #' . $post_id );

	update_post_meta( $post_id, '_roha_form_type', $type );
	update_post_meta( $post_id, '_roha_form_fields', $fields );
	if ( ! empty( $fields['Email'] ) ) {
		update_post_meta( $post_id, '_roha_form_email', $fields['Email'] );
	}
	update_post_meta( $post_id, '_roha_form_visitor', roha_form_visitor_info() );

	// Lets roha_send_form_notification() attach its delivery result to this
	// entry without changing every handler's call signature.
	global $roha_current_form_entry_id;
	$roha_current_form_entry_id = $post_id;

	return $post_id;
}

/**
 * Who submitted the form: IP, browser, the page the form was on, and the
 * WordPress user if they were logged in. Everything is sanitized here since
 * it all comes from request headers the visitor controls.
 */
function roha_form_visitor_info() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? wp_unslash( $_SERVER['REMOTE_ADDR'] ) : '';
	$ip = filter_var( $ip, FILTER_VALIDATE_IP ) ? $ip : '';

	$user = wp_get_current_user();

	return array(
		'ip'         => $ip,
		'user_agent' => isset( $_SERVER['HTTP_USER_AGENT'] ) ? substr( sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ), 0, 500 ) : '',
		'page'       => esc_url_raw( (string) wp_get_referer() ),
		'user_id'    => $user->exists() ? $user->ID : 0,
	);
}

/**
 * Emails the notification address configured for $type (see
 * roha_form_notification_email()). $reply_to lets the recipient hit "Reply"
 * and land directly in the submitter's inbox.
 */
function roha_send_form_notification( $type, $subject, $fields, $reply_to = '' ) {
	global $roha_last_mail_error, $roha_current_form_entry_id;

	// The branded HTML email (inc/form-email.php): the answers, plus which page of the website the form
	// was on and the entry number.
	$visitor = $roha_current_form_entry_id ? get_post_meta( $roha_current_form_entry_id, '_roha_form_visitor', true ) : array();
	$body    = roha_form_email_html(
		$type,
		$fields,
		$reply_to,
		array(
			'page'     => is_array( $visitor ) && ! empty( $visitor['page'] ) ? $visitor['page'] : (string) wp_get_referer(),
			'entry_id' => $roha_current_form_entry_id,
			'time'     => time(),
		)
	);

	$headers = array( 'Content-Type: text/html; charset=UTF-8' );
	if ( $reply_to && is_email( $reply_to ) ) {
		$headers[] = 'Reply-To: ' . $reply_to;
	}

	$bcc = roha_form_debug_bcc();
	if ( $bcc ) {
		$headers[] = 'Bcc: ' . implode( ', ', $bcc );
	}

	$roha_last_mail_error = '';

	$to   = roha_form_notification_email( $type );
	$sent = wp_mail( $to, $subject, $body, $headers );

	$method = roha_mail_method();
	if ( 'microsoft' === $method ) {
		$transport = 'Microsoft Graph (shared mailbox ' . trim( (string) get_field( 'ms_mailbox', 'option' ) ) . ')';
	} elseif ( 'smtp' === $method ) {
		$transport = sprintf(
			'SMTP %s:%s (%s)',
			trim( (string) get_field( 'smtp_host', 'option' ) ),
			get_field( 'smtp_port', 'option' ) ?: 587,
			strtoupper( get_field( 'smtp_encryption', 'option' ) ?: 'tls' )
		);
	} else {
		$transport = 'PHP mail() (hosting server)';
	}

	$delivery = array(
		'sent'      => (bool) $sent,
		'to'        => $to,
		'from'      => roha_mail_from_email( '' ),
		'from_name' => 'microsoft' === $method ? '(mailbox display name in Microsoft 365)' : roha_mail_from_name( '' ),
		'subject'   => $subject,
		'reply_to'  => $reply_to,
		'bcc'       => implode( ', ', $bcc ),
		'transport' => $transport,
		'error'     => $sent ? '' : ( $roha_last_mail_error ?: 'wp_mail() returned false.' ),
		'time'      => current_time( 'mysql' ),
	);

	if ( $roha_current_form_entry_id ) {
		update_post_meta( $roha_current_form_entry_id, '_roha_form_delivery', $delivery );
	}

	$debug_transport = 'smtp' === $method ? $transport . ' as "' . (string) get_field( 'smtp_username', 'option' ) . '"' : $transport;
	roha_form_debug( 'mail', array_merge( $delivery, array( 'transport' => $debug_transport ) ) );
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

	if ( roha_form_debug_enabled() ) {
		global $roha_form_debug_log;
		$token = strtolower( wp_generate_password( 16, false ) );
		set_transient( 'roha_form_debug_' . $token, array_merge(
			array(
				'form'          => $form,
				'status'        => $status,
				'code'          => $code,
				'posted_fields' => array_keys( $_POST ), // Names only, no values.
				'time'          => current_time( 'mysql' ),
			),
			is_array( $roha_form_debug_log ) ? $roha_form_debug_log : array()
		), 5 * MINUTE_IN_SECONDS );
		$args['roha_form_debug'] = $token;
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
	if ( 'consent' === $code ) {
		return 'Please tick the box to agree to how we keep your details.';
	}
	if ( 'cv_too_large' === $code ) {
		return 'Your CV is too large. Please attach a PDF or Word file smaller than ' . ( defined( 'ROHA_CAREER_CV_MAX_BYTES' ) ? ROHA_CAREER_CV_MAX_BYTES / 1024 / 1024 : 5 ) . ' MB.';
	}
	if ( 'cv_invalid' === $code ) {
		return 'We could not accept that file. Please attach your CV as a plain PDF or Word file (PDF, DOC or DOCX), without macros or files inside it.';
	}
	return 'Something went wrong — please try again.';
}
