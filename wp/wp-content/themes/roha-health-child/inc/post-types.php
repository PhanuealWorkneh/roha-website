<?php
/**
 * Post types & taxonomies backing the dynamic sections of the Gallery and
 * Resources pages, plus Press Releases. The "news" post type itself is
 * already registered in functions.php — this file only adds what's missing.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * "Press Release" post type, replacing the hardcoded $releases array in the
 * old page-press.php with real posts at /press/{slug}/ (see single-press_release.php).
 */
function roha_register_press_release_post_type() {
	register_post_type( 'press_release', array(
		'labels'        => array(
			'name'               => 'Press Releases',
			'singular_name'      => 'Press Release',
			'add_new_item'       => 'Add New Press Release',
			'edit_item'          => 'Edit Press Release',
			'new_item'           => 'New Press Release',
			'view_item'          => 'View Press Release',
			'view_items'         => 'View Press Releases',
			'search_items'       => 'Search Press Releases',
			'not_found'          => 'No press releases found',
			'not_found_in_trash' => 'No press releases found in Trash',
			'all_items'          => 'All Press Releases',
			'menu_name'          => 'Press Releases',
			'name_admin_bar'     => 'Press Release',
		),
		'public'        => true,
		'show_in_rest'  => true,
		'menu_icon'     => 'dashicons-media-document',
		'menu_position' => 6,
		'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
		'has_archive'   => false,
		'rewrite'       => array( 'slug' => 'press', 'with_front' => false ),
	) );
}
add_action( 'init', 'roha_register_press_release_post_type' );

/**
 * "Gallery Item" post type backing the Photos/Videos/Events/Construction
 * groups on the Gallery page and the News & Media gallery preview. Each item
 * also gets its own page at /gallery/{slug}/ (see single-gallery_item.php)
 * to show its full media set and WYSIWYG details.
 */
function roha_register_gallery_item_post_type() {
	register_post_type( 'gallery_item', array(
		'labels'        => array(
			'name'               => 'Gallery',
			'singular_name'      => 'Gallery Item',
			'add_new_item'       => 'Add New Gallery Item',
			'edit_item'          => 'Edit Gallery Item',
			'new_item'           => 'New Gallery Item',
			'view_item'          => 'View Gallery Item',
			'search_items'       => 'Search Gallery',
			'not_found'          => 'No gallery items found',
			'not_found_in_trash' => 'No gallery items found in Trash',
			'all_items'          => 'All Gallery Items',
			'menu_name'          => 'Gallery',
		),
		'public'             => true,
		'publicly_queryable' => true,
		'show_in_rest'       => true,
		'menu_icon'          => 'dashicons-format-gallery',
		'menu_position'      => 7,
		'supports'           => array( 'title', 'thumbnail', 'editor' ),
		'has_archive'        => false,
		'rewrite'            => array( 'slug' => 'gallery', 'with_front' => false ),
	) );

	register_taxonomy( 'gallery_category', 'gallery_item', array(
		'labels'       => array(
			'name'          => 'Gallery Categories',
			'singular_name' => 'Gallery Category',
			'menu_name'     => 'Categories',
		),
		'hierarchical' => true,
		'public'       => false,
		'show_ui'      => true,
		'show_in_menu' => true,
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'roha_register_gallery_item_post_type' );

/**
 * "Resource" post type backing the Brand Assets / Policies & Certifications /
 * Press Kit lists on the Resources page.
 */
function roha_register_resource_post_type() {
	register_post_type( 'resource', array(
		'labels'        => array(
			'name'               => 'Resources',
			'singular_name'      => 'Resource',
			'add_new_item'       => 'Add New Resource',
			'edit_item'          => 'Edit Resource',
			'new_item'           => 'New Resource',
			'search_items'       => 'Search Resources',
			'not_found'          => 'No resources found',
			'not_found_in_trash' => 'No resources found in Trash',
			'all_items'          => 'All Resources',
			'menu_name'          => 'Resources',
		),
		'public'             => true,
		'publicly_queryable' => true,
		'show_in_rest'       => true,
		'menu_icon'          => 'dashicons-media-default',
		'menu_position'      => 8,
		'supports'           => array( 'title' ),
		'has_archive'        => false,
		'rewrite'            => array( 'slug' => 'resource', 'with_front' => false ),
	) );

	register_taxonomy( 'resource_category', 'resource', array(
		'labels'       => array(
			'name'          => 'Resource Categories',
			'singular_name' => 'Resource Category',
			'menu_name'     => 'Categories',
		),
		'hierarchical' => true,
		'public'       => false,
		'show_ui'      => true,
		'show_in_menu' => true,
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'roha_register_resource_post_type' );

/**
 * "Milestone" post type backing the scrollytelling timeline on the Progress
 * & Milestones page (see components/progress/scrollytelling.php). Ordered by
 * Menu Order (drag to reorder in the admin list) rather than the date field,
 * since entries like "2026 · Target" aren't real dates. Date, short caption,
 * and image live in the "Milestone Details" ACF group — import
 * acf-fields/progress-milestones-import.json via Custom Fields > Tools > Import.
 */
function roha_register_milestone_post_type() {
	register_post_type( 'milestone', array(
		'labels'        => array(
			'name'               => 'Milestones',
			'singular_name'      => 'Milestone',
			'add_new_item'       => 'Add New Milestone',
			'edit_item'          => 'Edit Milestone',
			'new_item'           => 'New Milestone',
			'view_item'          => 'View Milestone',
			'search_items'       => 'Search Milestones',
			'not_found'          => 'No milestones found',
			'not_found_in_trash' => 'No milestones found in Trash',
			'all_items'          => 'All Milestones',
			'menu_name'          => 'Milestones',
		),
		'public'             => true,
		'publicly_queryable' => true,
		'show_in_rest'       => true,
		'menu_icon'          => 'dashicons-flag',
		'menu_position'      => 9,
		'supports'           => array( 'title', 'editor', 'page-attributes' ),
		'has_archive'        => false,
		'rewrite'            => array( 'slug' => 'milestone', 'with_front' => false ),
	) );

	register_taxonomy( 'milestone_category', 'milestone', array(
		'labels'       => array(
			'name'          => 'Milestone Categories',
			'singular_name' => 'Milestone Category',
			'menu_name'     => 'Categories',
		),
		'hierarchical' => true,
		'public'       => false,
		'show_ui'      => true,
		'show_in_menu' => true,
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'roha_register_milestone_post_type' );

/**
 * Seed the taxonomy terms the Gallery/Resources/Milestones sections group
 * by, so editors have somewhere to land without a trip to wp-admin's
 * taxonomy screens first. Safe to run every load — wp_insert_term() no-ops
 * if the term already exists.
 */
function roha_seed_gallery_resource_terms() {
	$roha_terms = array(
		'gallery_category'  => array( 'Photos', 'Videos', 'Events', 'Construction Updates', 'Logo Files', 'Others' ),
		'resource_category' => array( 'Brand Assets', 'Policies & Certifications', 'Press Kit' ),
		'milestone_category' => array( 'Construction & Development', 'Certifications & Awards', 'Investment & Funding', 'Corporate Milestones' ),
	);

	foreach ( $roha_terms as $roha_taxonomy => $roha_term_names ) {
		foreach ( $roha_term_names as $roha_term_name ) {
			if ( ! term_exists( $roha_term_name, $roha_taxonomy ) ) {
				wp_insert_term( $roha_term_name, $roha_taxonomy );
			}
		}
	}
}
add_action( 'init', 'roha_seed_gallery_resource_terms', 20 );

/**
 * These post types add new rewrite rules (press_release, gallery_item);
 * flush once each so their permalinks resolve without a manual visit to
 * Settings > Permalinks. Mirrors roha_maybe_flush_news_rewrite_rules()
 * in functions.php, under their own option keys.
 */
function roha_maybe_flush_press_rewrite_rules() {
	if ( ! get_option( 'roha_press_rewrite_flushed' ) ) {
		flush_rewrite_rules();
		update_option( 'roha_press_rewrite_flushed', 1 );
	}
}
add_action( 'init', 'roha_maybe_flush_press_rewrite_rules', 30 );

function roha_maybe_flush_gallery_rewrite_rules() {
	if ( ! get_option( 'roha_gallery_rewrite_flushed' ) ) {
		flush_rewrite_rules();
		update_option( 'roha_gallery_rewrite_flushed', 1 );
	}
}
add_action( 'init', 'roha_maybe_flush_gallery_rewrite_rules', 30 );

function roha_maybe_flush_resource_rewrite_rules() {
	if ( ! get_option( 'roha_resource_rewrite_flushed' ) ) {
		flush_rewrite_rules();
		update_option( 'roha_resource_rewrite_flushed', 1 );
	}
}
add_action( 'init', 'roha_maybe_flush_resource_rewrite_rules', 30 );

function roha_maybe_flush_milestone_rewrite_rules() {
	if ( ! get_option( 'roha_milestone_rewrite_flushed' ) ) {
		flush_rewrite_rules();
		update_option( 'roha_milestone_rewrite_flushed', 1 );
	}
}
add_action( 'init', 'roha_maybe_flush_milestone_rewrite_rules', 30 );
