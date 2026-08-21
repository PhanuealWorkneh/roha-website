<?php
/**
 * Plugin Name: Disable Comments
 * Description: Fully disables the commenting system site-wide (posts, pages, media).
 */

// Close comments/pings on the front end.
add_filter( 'comments_open', '__return_false', 20, 2 );
add_filter( 'pings_open', '__return_false', 20, 2 );

// Hide existing comments instead of showing them.
add_filter( 'comments_array', '__return_empty_array', 10, 2 );

// Remove comment support from all post types.
add_action( 'admin_init', function () {
	foreach ( get_post_types() as $post_type ) {
		if ( post_type_supports( $post_type, 'comments' ) ) {
			remove_post_type_support( $post_type, 'comments' );
			remove_post_type_support( $post_type, 'trackbacks' );
		}
	}
} );

// Remove comments-related admin menu pages.
add_action( 'admin_menu', function () {
	remove_menu_page( 'edit-comments.php' );
} );

// Remove comments from the admin bar / dashboard.
add_action( 'wp_before_admin_bar_render', function () {
	global $wp_admin_bar;
	$wp_admin_bar->remove_menu( 'comments' );
} );
add_action( 'admin_init', function () {
	remove_meta_box( 'dashboard_recent_comments', 'dashboard', 'normal' );
} );

// Redirect any direct request to the comments POST handler.
add_action( 'init', function () {
	if ( isset( $_SERVER['SCRIPT_NAME'] ) && false !== strpos( $_SERVER['SCRIPT_NAME'], 'wp-comments-post.php' ) ) {
		wp_die( esc_html__( 'Comments are closed.' ), '', array( 'response' => 403 ) );
	}
} );

// Remove comment-reply script and comment feed links.
add_action( 'wp_enqueue_scripts', function () {
	wp_deregister_script( 'comment-reply' );
} );
remove_action( 'wp_head', 'feed_links_extra', 3 );

// Redirect admin comments page to the dashboard.
add_action( 'admin_init', function () {
	global $pagenow;
	if ( 'edit-comments.php' === $pagenow ) {
		wp_safe_redirect( admin_url() );
		exit;
	}
} );

// Remove comment column from post/page list tables.
add_filter( 'manage_posts_columns', function ( $columns ) {
	unset( $columns['comments'] );
	return $columns;
} );
add_filter( 'manage_pages_columns', function ( $columns ) {
	unset( $columns['comments'] );
	return $columns;
} );
