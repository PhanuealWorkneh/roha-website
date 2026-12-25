<?php
/**
 * The branded HTML email for the website's form notifications (Careers, Contact, Newsletter), the same
 * design as the Roha Health Portal's emails: logo on top, a white card with a teal top edge, the
 * answers as a table, a line saying it came from the WordPress website and from which page, and a
 * navy footer with the social icons and the company line.
 *
 * Styles are inline (email apps ignore <style> in many cases). Images are hosted on the portal (the
 * email signature's images), because email apps fetch them from a public address.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Brand details shared by the form emails. */
function roha_form_email_brand() {
	$images = 'https://portal.roha.health/images/brand/signature';

	return apply_filters(
		'roha_form_email_brand',
		array(
			'name'    => 'Roha Health Ethiopia',
			'website' => 'https://roha.health',
			'web'     => 'roha.health',
			'phone'   => '+251 116 393 910',
			'address' => '379 Cape Verde Street, A4 Building, 6th Floor, Addis Ababa, Ethiopia',
			'logo'    => $images . '/logo.png',
			'social'  => array(
				array( 'https://www.linkedin.com/company/roha-medical-campus', $images . '/linkedin.png', 'LinkedIn' ),
				array( 'https://x.com/RohaMedCampus', $images . '/x.png', 'X' ),
				array( 'https://www.facebook.com/RohaMedicalCampus', $images . '/facebook.png', 'Facebook' ),
				array( 'https://www.instagram.com/rohamedicalcampus', $images . '/instagram.png', 'Instagram' ),
				array( 'https://roha.health', $images . '/website.png', 'roha.health' ),
			),
		)
	);
}

/** Heading, intro line and form name for each form type. */
function roha_form_email_kind( $type ) {
	$kinds = array(
		'career'     => array( 'New career interest', 'Someone registered their interest in working at Roha Health.', 'Careers: Register your interest' ),
		'contact'    => array( 'New contact form message', 'Someone sent a message through the website\'s contact form.', 'Contact us' ),
		'newsletter' => array( 'New newsletter signup', 'Someone signed up for the newsletter.', 'Newsletter signup' ),
	);

	return $kinds[ $type ] ?? array( 'New form submission', 'Someone filled in a form on the website.', ucfirst( (string) $type ) );
}

/**
 * The email's HTML.
 *
 * @param string $type     career, contact or newsletter.
 * @param array  $fields   label => value, as saved on the entry ('' values are left out).
 * @param string $reply_to The visitor's email (Reply goes to them).
 * @param array  $context  page (URL or path the form was on), entry_id, time (Unix timestamp; default now).
 */
function roha_form_email_html( $type, $fields, $reply_to = '', $context = array() ) {
	$b                         = roha_form_email_brand();
	list( $title, $intro, $form ) = roha_form_email_kind( $type );

	$font  = "font-family: Poppins, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;";
	$navy  = '#003854';
	$teal  = '#007e76';
	$text  = '#3d5360';
	$muted = '#566b75';
	$link  = '#0075a8';

	// The answers.
	$rows = '';
	foreach ( $fields as $label => $value ) {
		$value = (string) $value;
		if ( '' === $value ) {
			continue;
		}
		if ( 'Email' === $label && is_email( $value ) ) {
			$shown = '<a href="mailto:' . esc_attr( $value ) . '" style="color: ' . $link . ';">' . esc_html( $value ) . '</a>';
		} elseif ( 'Phone' === $label ) {
			$shown = '<a href="tel:' . esc_attr( preg_replace( '/[^\d+]/', '', $value ) ) . '" style="color: ' . $link . ';">' . esc_html( $value ) . '</a>';
		} else {
			$shown = nl2br( esc_html( $value ) );
		}
		$rows .= '<tr>'
			. '<td valign="top" style="' . $font . ' width: 38%; padding: 9px 12px 9px 0; border-bottom: 1px solid #e6eeec; color: ' . $navy . '; font-size: 13px; font-weight: bold;">' . esc_html( $label ) . '</td>'
			. '<td valign="top" style="' . $font . ' padding: 9px 0; border-bottom: 1px solid #e6eeec; color: ' . $text . '; font-size: 14px; line-height: 1.5;">' . $shown . '</td>'
			. '</tr>';
	}

	// Where it came from.
	// The referer is saved as a path from the site's root ("/careers/"): add the site's scheme and host.
	$page = isset( $context['page'] ) ? (string) $context['page'] : '';
	if ( '' !== $page && 0 === strpos( $page, '/' ) ) {
		$home = wp_parse_url( home_url() );
		$page = ( $home['scheme'] ?? 'https' ) . '://' . ( $home['host'] ?? '' ) . ( isset( $home['port'] ) ? ':' . $home['port'] : '' ) . $page;
	}
	$page_label = $page ? preg_replace( '#^https?://(www\.)?#', '', $page ) : '';
	// Shown in Addis Ababa time whatever the site's timezone setting is.
	$when = wp_date( 'j M Y, H:i', isset( $context['time'] ) ? (int) $context['time'] : time(), new DateTimeZone( 'Africa/Addis_Ababa' ) );

	$source  = 'Sent by the Roha Health website (WordPress, ' . esc_html( wp_parse_url( home_url(), PHP_URL_HOST ) ) . ') from the <strong style="color: ' . $navy . ';">' . esc_html( $form ) . '</strong> form';
	$source .= $page ? ' on <a href="' . esc_url( $page ) . '" style="color: ' . $link . ';">' . esc_html( $page_label ) . '</a>' : '';
	$source .= ', ' . esc_html( $when ) . ' (Addis Ababa time).';
	if ( ! empty( $context['entry_id'] ) ) {
		$source .= ' Saved as entry #' . (int) $context['entry_id'] . ' in Form Submissions.';
	}
	$reply = $reply_to && is_email( $reply_to )
		? '<p style="' . $font . ' margin: 18px 0 0; color: ' . $text . '; font-size: 14px; line-height: 1.6;">Press <strong style="color: ' . $navy . ';">Reply</strong> to answer ' . esc_html( $reply_to ) . ' directly.</p>'
		: '';

	$social = '';
	foreach ( $b['social'] as $item ) {
		list( $href, $icon, $label ) = $item;
		$social .= '<a href="' . esc_url( $href ) . '" title="' . esc_attr( $label ) . '" style="display: inline-block; margin: 0 4px;"><img src="' . esc_url( $icon ) . '" width="30" height="30" alt="' . esc_attr( $label ) . '" style="border: 0; display: block;"></a>';
	}

	ob_start();
	?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="color-scheme" content="light">
<title><?php echo esc_html( $title ); ?></title>
</head>
<body style="margin: 0; padding: 0; background-color: #eef4f3; <?php echo $font; ?>">
<table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background-color: #eef4f3;">
<tr><td align="center" style="padding: 28px 12px;">
	<table width="570" cellpadding="0" cellspacing="0" role="presentation" style="width: 570px; max-width: 100%;">
		<tr><td align="center" style="padding: 0 0 22px;">
			<a href="<?php echo esc_url( $b['website'] ); ?>"><img src="<?php echo esc_url( $b['logo'] ); ?>" width="150" height="53" alt="<?php echo esc_attr( $b['name'] ); ?>" style="border: 0; display: block;"></a>
		</td></tr>
		<tr><td style="background-color: #ffffff; border: 1px solid #dbe6e4; border-top: 4px solid <?php echo $teal; ?>; padding: 32px;">
			<h1 style="<?php echo $font; ?> margin: 0 0 8px; color: <?php echo $teal; ?>; font-size: 20px; font-weight: bold;"><?php echo esc_html( $title ); ?></h1>
			<p style="<?php echo $font; ?> margin: 0 0 18px; color: <?php echo $text; ?>; font-size: 15px; line-height: 1.6;"><?php echo esc_html( $intro ); ?></p>
			<table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="border-top: 2px solid <?php echo $teal; ?>;">
				<?php echo $rows; // Escaped above. ?>
			</table>
			<?php echo $reply; // Escaped above. ?>
			<p style="<?php echo $font; ?> margin: 22px 0 0; padding: 12px 14px; background-color: #f2f8f7; border-left: 4px solid <?php echo $teal; ?>; color: <?php echo $muted; ?>; font-size: 12px; line-height: 1.6;"><?php echo $source; // Escaped above. ?></p>
		</td></tr>
		<tr><td align="center" style="background-color: <?php echo $navy; ?>; padding: 22px 32px 18px;">
			<p style="margin: 0 0 14px;"><?php echo $social; // Escaped above. ?></p>
			<p style="<?php echo $font; ?> margin: 0; color: #c3d3db; font-size: 12px; line-height: 1.6;">Copyright &copy; <?php echo esc_html( current_time( 'Y' ) ); ?> <?php echo esc_html( $b['name'] ); ?>. <?php echo esc_html( $b['address'] ); ?>. All rights reserved.</p>
			<p style="<?php echo $font; ?> margin: 6px 0 0; color: #c3d3db; font-size: 12px;"><a href="<?php echo esc_url( $b['website'] ); ?>" style="color: #e9f39e; text-decoration: none;"><?php echo esc_html( $b['web'] ); ?></a> &middot; <?php echo esc_html( $b['phone'] ); ?></p>
		</td></tr>
	</table>
</td></tr>
</table>
</body>
</html>
	<?php
	return (string) ob_get_clean();
}
