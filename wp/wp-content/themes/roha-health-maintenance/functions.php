<?php
/**
 * Roha Health Maintenance theme.
 *
 * Deliberately minimal: no ACF, no custom post types, no menu/widget
 * dependencies, so it keeps working even when the plugin or theme that
 * caused the fallback is what's broken.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rhm_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
}
add_action( 'after_setup_theme', 'rhm_setup' );

function rhm_enqueue_assets() {
	// Fonts are self-hosted via @font-face in style.css and icons are inline
	// SVG, so this is the only asset the page needs — no external CDN calls.
	wp_enqueue_style( 'rhm-style', get_stylesheet_uri(), array(), '1.0.0' );
}
add_action( 'wp_enqueue_scripts', 'rhm_enqueue_assets' );

/**
 * Force the document <title>. Without this, title-tag support still lets
 * an SEO plugin (Yoast/RankMath/etc.) supply its own text, which produced
 * two conflicting <title> tags in testing — this always wins because it
 * runs last.
 */
function rhm_document_title() {
	return get_bloginfo( 'name' ) . ' — Site Maintenance';
}
add_filter( 'pre_get_document_title', 'rhm_document_title', PHP_INT_MAX );

/**
 * Fold noindex/nofollow into core's wp_robots array instead of printing a
 * second <meta name="robots"> tag — core already outputs one by default
 * (e.g. max-image-preview:large), and two robots tags is invalid HTML.
 */
function rhm_wp_robots( $robots ) {
	$robots['noindex']  = true;
	$robots['nofollow'] = true;
	return $robots;
}
add_filter( 'wp_robots', 'rhm_wp_robots' );

/**
 * Send a real 503 so search engines don't index the holding page as
 * permanent content while the main site is being fixed.
 */
function rhm_maintenance_status_header() {
	if ( ! is_admin() ) {
		status_header( 503 );
		header( 'Retry-After: 3600' );
	}
}
add_action( 'send_headers', 'rhm_maintenance_status_header' );
