<?php
/**
 * Plugin Name: Roha Portal Links
 * Description: Old staff addresses that now live on the Roha Health Portal. /sign-roha/ says the signature has moved; /vcard/{name}/ opens the person's card on the portal.
 *
 * Both old tools are static folders on the server (sign-roha/ and vcard/{name}/), and the web
 * server serves a folder that exists before WordPress runs. So nothing changes until a folder is
 * deleted; from then on its address is answered here:
 *
 *   /sign-roha/          a short page: "Your email signature has moved", ask HR for your link.
 *                        Delete sign-roha/ once everyone has their portal link (portal P4).
 *   /vcard/{name}/       forwarded to {ROHA_STAFF_PORTAL_URL}/card/{name} (with a badge's ?b= code),
 *                        so printed badges and shared links keep working. Delete a vcard/{name}/ folder once that person's
 *                        portal card is checked (portal P5). Without ROHA_STAFF_PORTAL_URL the
 *                        address stays "page not found", as today.
 *
 * The addresses are set in wp-content/roha-portal.php (not in the theme, not committed):
 *
 *     <?php
 *     define( 'ROHA_PORTAL_URL', 'https://careers.roha.health' );
 *     define( 'ROHA_STAFF_PORTAL_URL', 'https://portal.roha.health' );
 *
 * Lives in mu-plugins so it works whichever theme is active.
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'ROHA_PORTAL_URL' ) && is_readable( WP_CONTENT_DIR . '/roha-portal.php' ) ) {
	require_once WP_CONTENT_DIR . '/roha-portal.php';
}

add_action( 'init', 'roha_portal_links_route', 0 );

/** The request path below the site's home, without slashes at either end ("vcard/name"). */
function roha_portal_links_path() {
	$path = (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH );
	$home = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	if ( '' !== $home && 0 === strpos( $path, $home ) ) {
		$path = substr( $path, strlen( $home ) );
	}

	return trim( rawurldecode( $path ), '/' );
}

function roha_portal_links_route() {
	if ( is_admin() || wp_doing_ajax() || wp_doing_cron() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}
	$path = roha_portal_links_path();

	if ( preg_match( '~^vcard/([a-z0-9-]+)(?:/.*)?$~', $path, $m ) ) {
		$staff = defined( 'ROHA_STAFF_PORTAL_URL' ) ? untrailingslashit( (string) ROHA_STAFF_PORTAL_URL ) : '';
		if ( '' !== $staff ) {
			// A badge's QR code adds ?b={token}: the card then shows whether that badge is valid.
			$badge = isset( $_GET['b'] ) ? (string) wp_unslash( $_GET['b'] ) : '';
			$query = preg_match( '/^[a-z0-9-]{6,40}$/', $badge ) ? '?b=' . $badge : '';
			// 302, not 301: browsers must not remember it, in case the portal address changes.
			nocache_headers();
			wp_redirect( $staff . '/card/' . $m[1] . $query, 302, 'Roha Health' );
			exit;
		}

		return;
	}

	if ( 'sign-roha' === $path || 0 === strpos( $path, 'sign-roha/' ) ) {
		roha_portal_links_moved_page();
	}
}

/** The page shown at /sign-roha/ (the old key in the address is ignored, never stored). */
function roha_portal_links_moved_page() {
	nocache_headers();
	status_header( 410 );
	header( 'Content-Type: text/html; charset=utf-8' );
	header( 'X-Robots-Tag: noindex, nofollow' );
	header( 'Referrer-Policy: no-referrer' );
	$home = home_url( '/' );
	?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Your email signature has moved · Roha Health</title>
<style>
	body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #f4f8f9; font-family: Poppins, Arial, sans-serif; color: #003854; }
	main { max-width: 460px; margin: 24px; padding: 36px 32px; background: #fff; border-radius: 16px; box-shadow: 0 10px 30px rgba(0, 56, 84, .08); }
	h1 { margin: 0 0 12px; font-size: 22px; color: #007e76; }
	p { margin: 0 0 12px; line-height: 1.6; font-size: 15px; }
	a { color: #007e76; }
	.muted { color: #5b7280; font-size: 13px; }
</style>
</head>
<body>
<main>
	<h1>Your email signature has moved</h1>
	<p>Roha Health email signatures are now made on the Roha Health Portal, from your details in the staff directory.</p>
	<p>Sign in to the portal and open <strong>Tools → Email signature</strong>, or ask HR for your personal signature link.</p>
	<p class="muted">This page replaces the old signature tool. <a href="<?php echo esc_url( $home ); ?>">Go to roha.health</a></p>
</main>
</body>
</html>
	<?php
	exit;
}
