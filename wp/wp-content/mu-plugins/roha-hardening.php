<?php
/**
 * Plugin Name: Roha Hardening
 * Description: Closes the doors password-guessing bots use: XML-RPC is off, and visitors who are not signed in cannot list user names (REST /wp/v2/users, ?author=N). The sign-in address itself is hidden by roha-hide-login.php.
 *
 * Lives in mu-plugins so it is always on and cannot be switched off from the dashboard.
 * The root .htaccess also refuses xmlrpc.php, so bots get a 403 before WordPress loads.
 */

defined( 'ABSPATH' ) || exit;

// XML-RPC: nothing on roha.health uses it (no Jetpack, no app publishing). Off, including pingbacks.
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'xmlrpc_methods', '__return_empty_array' );
add_filter(
	'wp_headers',
	function ( $headers ) {
		unset( $headers['X-Pingback'] );
		return $headers;
	}
);

// REST: the user list and single users only for people who may list users (administrators).
add_filter(
	'rest_endpoints',
	function ( $endpoints ) {
		if ( current_user_can( 'list_users' ) ) {
			return $endpoints;
		}
		foreach ( array_keys( $endpoints ) as $route ) {
			if ( 0 === strpos( $route, '/wp/v2/users' ) ) {
				unset( $endpoints[ $route ] );
			}
		}
		return $endpoints;
	}
);

// ?author=1 forwards to /author/{user-name}/ and so gives the name away: send visitors home instead.
add_action(
	'template_redirect',
	function () {
		if ( isset( $_GET['author'] ) && ! is_user_logged_in() ) {
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	},
	0
);

// The WordPress version in the page head and feeds.
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );
