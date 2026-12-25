<?php
/**
 * Roha Health theme bootstrap.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ROHA_THEME_DIR', get_stylesheet_directory() );
define( 'ROHA_THEME_URI', get_stylesheet_directory_uri() );

require_once ROHA_THEME_DIR . '/inc/post-types.php';
require_once ROHA_THEME_DIR . '/inc/gallery-fields.php';
require_once ROHA_THEME_DIR . '/inc/vacancy-fields.php';
require_once ROHA_THEME_DIR . '/inc/footer-fields.php';
require_once ROHA_THEME_DIR . '/inc/form-entries.php';
require_once ROHA_THEME_DIR . '/inc/form-email.php';
require_once ROHA_THEME_DIR . '/inc/contact-form.php';
require_once ROHA_THEME_DIR . '/inc/newsletter-form.php';
require_once ROHA_THEME_DIR . '/inc/career-form.php';
require_once ROHA_THEME_DIR . '/inc/portal.php';
require_once ROHA_THEME_DIR . '/inc/portal-sync.php';
require_once ROHA_THEME_DIR . '/components/builder/render.php';

/**
 * Lets each page's own "Section Order" field offer every component already
 * added to that page's Page Builder Components (page_builder_v2) as its own
 * choice, so a single custom component can be slotted in among the fixed
 * sections rather than only inserting the whole block. See
 * roha_register_page_builder_row_picker() in components/builder/render.php.
 */
foreach (
	array(
		'field_roha_services_section_key',
		'field_roha_about_section_key',
		'field_roha_hospital_section_key',
		'field_roha_esgpage_section_key',
		'field_roha_career_section_key',
		'field_roha_contact_section_key',
		'field_roha_resources_section_key',
		'field_roha_news_section_key',
		'field_roha_progress_section_key',
		'field_roha_home_section_key',
		'field_roha_gallery_section_key',
		'field_roha_milestone_section_key',
		'field_roha_resource_section_key',
	) as $roha_section_field_key
) {
	roha_register_page_builder_row_picker( $roha_section_field_key );
}

/**
 * Theme setup.
 */
function roha_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'automatic-feed-links' );

	register_nav_menus( array(
		'primary'          => __( 'Primary Navigation (horizontal bar)', 'roha' ),
		'sidebar'          => __( 'Sidebar Navigation (side menu)', 'roha' ),
		'footer_explore'   => __( 'Footer - Explore Links', 'roha' ),
		'footer_resources' => __( 'Footer - Resources Links', 'roha' ),
		'footer_progress'  => __( 'Footer - Progress Page Quick Links', 'roha' ),
	) );
}
add_action( 'after_setup_theme', 'roha_setup' );

/**
 * This theme's menus render flat ('depth' => 1 in header.php), so a nested
 * item would just vanish from the front end instead of showing as a
 * dropdown. Force every item back to top-level on save so the menu builder
 * can't produce that mismatch.
 */
function roha_flatten_nav_menu_item( $menu_id, $menu_item_db_id ) {
	update_post_meta( $menu_item_db_id, '_menu_item_menu_item_parent', 0 );
}
add_action( 'wp_update_nav_menu_item', 'roha_flatten_nav_menu_item', 10, 2 );

/**
 * Strip the indent styling in Appearance > Menus so the list reads as flat
 * even before saving (the drag-to-indent handle itself is a WP core
 * behaviour and can't be disabled without overriding its JS).
 */
function roha_hide_nav_menu_hierarchy_ui() {
	echo '<style>.menu-item-depth-1,.menu-item-depth-2,.menu-item-depth-3,.menu-item-depth-4{margin-left:0 !important;}</style>';
}
add_action( 'admin_head-nav-menus.php', 'roha_hide_nav_menu_hierarchy_ui' );

/**
 * Nav items shared by both menu locations' fallbacks, so the horizontal bar
 * and side menu still work before an admin assigns menus under Appearance >
 * Menus.
 */
function roha_nav_menu_fallback_items() {
	$links = array(
		'about-roha-health'  => 'About Roha',
		'the-hospital'       => 'The Hospital',
		'services'           => 'Services',
		'esg-sustainability' => 'ESG & Sustainability',
		'news-media'         => 'News & Media',
		'contact-us'         => 'Contact Us',
	);

	$items = '';
	foreach ( $links as $slug => $label ) {
		$items .= sprintf( '<li><a href="%s">%s</a></li>', esc_url( roha_page_url( $slug ) ), esc_html( $label ) );
	}
	return $items;
}

function roha_primary_nav_fallback( $args ) {
	printf( '<ul id="%s" class="%s">%s</ul>', esc_attr( $args['menu_id'] ), esc_attr( $args['menu_class'] ), roha_nav_menu_fallback_items() );
}

function roha_sidebar_nav_fallback( $args ) {
	$items = sprintf( '<li><a href="%s">Home</a></li>', esc_url( home_url( '/' ) ) ) . roha_nav_menu_fallback_items();
	printf( '<ul class="%s">%s</ul>', esc_attr( $args['menu_class'] ), $items );
}

/**
 * Fallbacks for the footer nav locations, matching the links the footers
 * shipped with before the menus were editable from Appearance > Menus.
 */
function roha_footer_nav_fallback_output( $args, $links ) {
	$items = '';
	foreach ( $links as $slug => $label ) {
		$items .= sprintf( '<li><a href="%s">%s</a></li>', esc_url( roha_page_url( $slug ) ), esc_html( $label ) );
	}
	printf( '<ul id="%s" class="%s">%s</ul>', esc_attr( $args['menu_id'] ), esc_attr( $args['menu_class'] ), $items );
}

/**
 * Name of the menu assigned to a nav location, or $default when none is assigned.
 */
function roha_nav_menu_name( $location, $default = '' ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations[ $location ] ) ) {
		return $default;
	}
	$menu = wp_get_nav_menu_object( $locations[ $location ] );
	return $menu ? $menu->name : $default;
}

function roha_footer_explore_nav_fallback( $args ) {
	roha_footer_nav_fallback_output( $args, array(
		'about-roha-health'     => 'About',
		'the-hospital'          => 'The Hospital',
		'esg-sustainability'    => 'ESG',
		'progress-milestones'   => 'Milestones',
	) );
}

function roha_footer_resources_nav_fallback( $args ) {
	roha_footer_nav_fallback_output( $args, array(
		'press-release' => 'Press Releases',
		'news-media'    => 'Newsroom',
		'careers'       => 'Careers',
		'contact-us'    => 'Contact',
	) );
}

function roha_footer_progress_nav_fallback( $args ) {
	$links = array(
		'news-media'    => 'News & Updates',
		'the-hospital'  => 'Partners',
		'press-release' => 'Press Releases',
		'resources'     => 'Privacy Policy',
	);
	echo '<ul id="' . esc_attr( $args['menu_id'] ) . '" class="' . esc_attr( $args['menu_class'] ) . '" style="list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:8px;">';
	foreach ( $links as $slug => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( roha_page_url( $slug ) ), esc_html( $label ) );
	}
	echo '</ul>';
}

/**
 * Version an asset by its file modified time so browsers pick up changes
 * without needing a manual query-string bump.
 */
function roha_asset_version( $relative_path ) {
	$file = ROHA_THEME_DIR . $relative_path;
	return file_exists( $file ) ? filemtime( $file ) : '1.0.0';
}

/**
 * Front-end styles and scripts.
 */
function roha_enqueue_assets() {
	// Fonts & icon libraries.
	wp_enqueue_style( 'roha-google-fonts', 'https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400&family=Roboto+Serif:ital,opsz,wght@0,8..144,100;0,8..144,300;0,8..144,400;0,8..144,500;0,8..144,600;1,8..144,100;1,8..144,300;1,8..144,400&display=swap', array(), null );
	wp_enqueue_style( 'roha-fontawesome-cdn', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css', array(), '6.5.0' );
	wp_enqueue_style( 'roha-aos', 'https://unpkg.com/aos@2.3.4/dist/aos.css', array(), '2.3.4' );

	// Vendor CSS bundled with the theme.
	wp_enqueue_style( 'roha-bootstrap', ROHA_THEME_URI . '/assets/css/bootstrap.min.css', array(), roha_asset_version( '/assets/css/bootstrap.min.css' ) );
	wp_enqueue_style( 'roha-owl-carousel', ROHA_THEME_URI . '/assets/css/owl.carousel.min.css', array(), roha_asset_version( '/assets/css/owl.carousel.min.css' ) );
	wp_enqueue_style( 'roha-animate', ROHA_THEME_URI . '/assets/css/animate.css', array(), roha_asset_version( '/assets/css/animate.css' ) );
	wp_enqueue_style( 'roha-animated-text', ROHA_THEME_URI . '/assets/css/animated-text.css', array(), roha_asset_version( '/assets/css/animated-text.css' ) );
	wp_enqueue_style( 'roha-fontawesome', ROHA_THEME_URI . '/assets/css/all.min.css', array(), roha_asset_version( '/assets/css/all.min.css' ) );
	wp_enqueue_style( 'roha-theme-default', ROHA_THEME_URI . '/assets/css/theme-default.css', array(), '1.0' );
	wp_enqueue_style( 'roha-meanmenu', ROHA_THEME_URI . '/assets/css/meanmenu.min.css', array(), roha_asset_version( '/assets/css/meanmenu.min.css' ) );
	wp_enqueue_style( 'roha-owl-transitions', ROHA_THEME_URI . '/assets/css/owl.transitions.css', array(), roha_asset_version( '/assets/css/owl.transitions.css' ) );
	wp_enqueue_style( 'roha-venobox', ROHA_THEME_URI . '/venobox/venobox.css', array(), roha_asset_version( '/venobox/venobox.css' ) );
	wp_enqueue_style( 'roha-bootstrap-icons', ROHA_THEME_URI . '/assets/css/bootstrap-icons.css', array(), roha_asset_version( '/assets/css/bootstrap-icons.css' ) );
	wp_enqueue_style( 'roha-flaticon', ROHA_THEME_URI . '/assets/css/flaticon.css', array(), roha_asset_version( '/assets/css/flaticon.css' ) );
	wp_enqueue_style( 'roha-style', ROHA_THEME_URI . '/assets/css/style.css', array(), '1.0' );
	wp_enqueue_style( 'roha-responsive', ROHA_THEME_URI . '/assets/css/responsive.css', array(), roha_asset_version( '/assets/css/responsive.css' ) );
	wp_enqueue_style( 'roha-custom-animation', ROHA_THEME_URI . '/assets/css/coustom-animation.css', array(), roha_asset_version( '/assets/css/coustom-animation.css' ) );
	wp_enqueue_style( 'roha-swiper-bundle', ROHA_THEME_URI . '/assets/css/swiper-bundle.css', array(), roha_asset_version( '/assets/css/swiper-bundle.css' ) );
	wp_enqueue_style( 'roha-odometer', ROHA_THEME_URI . '/assets/css/odometer-theme-default.css', array(), roha_asset_version( '/assets/css/odometer-theme-default.css' ) );
	wp_enqueue_style( 'roha-scroll-up', ROHA_THEME_URI . '/assets/css/scroll-up.css', array(), roha_asset_version( '/assets/css/scroll-up.css' ) );

	// Theme's own design system — loads last so it can override the vendor CSS above.
	wp_enqueue_style( 'roha-custom', ROHA_THEME_URI . '/assets/css/roha-custom.css', array( 'roha-style' ), roha_asset_version( '/assets/css/roha-custom.css' ) );

	// Scripts. GSAP loads eagerly (matches the previous head-blocking behaviour the
	// scroll-driven hero/timeline animations were built against).
	wp_enqueue_script( 'roha-gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js', array(), '3.12.5', false );
	wp_enqueue_script( 'roha-gsap-scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js', array( 'roha-gsap' ), '3.12.5', false );
	wp_enqueue_script( 'roha-aos', 'https://unpkg.com/aos@2.3.4/dist/aos.js', array(), '2.3.4', true );
	wp_add_inline_script( 'roha-aos', 'AOS.init({duration:1000,once:false,offset:120});' );
}
add_action( 'wp_enqueue_scripts', 'roha_enqueue_assets' );

/**
 * Site section slugs used throughout the theme's nav/footer links, kept in
 * one place so the target page for each link only has to be defined once.
 */
function roha_page_url( $slug ) {
	return home_url( '/' . ltrim( $slug, '/' ) . '/' );
}

/**
 * The theme's "Homepage" ACF field group (Hero, Stats, Mission, etc. as
 * tabs) is a database field group targeting the front page, imported from
 * acf-fields/import.json via Custom Fields > Tools > Import. It isn't
 * registered in PHP, so nothing to bootstrap here.
 */

/**
 * The "Page Builder" ACF field group (flexible content: Hero, CTA, ...) is
 * imported the same way, from acf-fields/page-builder-import-20260820-190510.json. It
 * targets the "Page Builder" page template (page-builder.php); rendering is
 * roha_render_page_builder() in components/builder/render.php.
 */

/**
 * The "Page Builder Components" (v2) ACF field group is imported the same
 * way, from acf-fields/page-builder-v2-import-20260906-000000.json. It's a
 * second, larger flexible content field ("page_builder_v2") with ~18
 * component layouts (Hero, CTA, Rich Text, Quote, Split Content + Media,
 * Feature Grid, Stats, Tag Cloud, Logo Grid, Image Gallery/Slider, Photo
 * Mosaic, Document List, Card Grid, Team Grid, Contact Block, FAQ, Tabs,
 * Newsletter). Unlike the v1 group above, it targets any Page using the
 * Default template or the Page Builder template — so any regular Page gets
 * this component library as an optional, appendable section, without
 * showing up (and doing nothing) on the specialty page templates like
 * page-about-roha-health.php. Rendered the same way, via
 * roha_render_page_builder( 'page_builder_v2' ) — see page.php and
 * page-builder.php.
 */

/**
 * The "Gallery" ACF field group (Hero tab) is imported the same way, from
 * acf-fields/gallery-import-20260825-194522.json. It targets the "Gallery" page template
 * (page-gallery.php) — select that template under Page Attributes on the
 * Gallery page for the fields to appear there.
 */

/**
 * "News" post type, replacing the built-in "post" as the source for
 * /news/{slug}/ single articles (see single-news.php).
 */
function roha_register_news_post_type() {
	register_post_type( 'news', array(
		'labels'        => array(
			'name'               => 'News',
			'singular_name'      => 'News Article',
			'add_new_item'       => 'Add New News Article',
			'edit_item'          => 'Edit News Article',
			'new_item'           => 'New News Article',
			'view_item'          => 'View News Article',
			'view_items'         => 'View News',
			'search_items'       => 'Search News',
			'not_found'          => 'No news articles found',
			'not_found_in_trash' => 'No news articles found in Trash',
			'all_items'          => 'All News',
			'menu_name'          => 'News',
			'name_admin_bar'     => 'News Article',
		),
		'public'        => true,
		'show_in_rest'  => true,
		'menu_icon'     => 'dashicons-megaphone',
		'menu_position' => 5,
		'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
		'has_archive'   => false,
		'rewrite'       => array( 'slug' => 'news', 'with_front' => false ),
	) );
}
add_action( 'init', 'roha_register_news_post_type' );

/**
 * News Category taxonomy for the "news" post type (e.g. News, Press Release).
 */
function roha_register_news_taxonomy() {
	register_taxonomy( 'news_category', 'news', array(
		'labels'       => array(
			'name'          => 'News Categories',
			'singular_name' => 'News Category',
			'menu_name'     => 'Categories',
		),
		'hierarchical' => true,
		'public'       => true,
		'show_in_rest' => true,
		'rewrite'      => array( 'slug' => 'news-category', 'with_front' => false ),
	) );
}
add_action( 'init', 'roha_register_news_taxonomy' );

/**
 * Seed the default "News" term so new news articles have somewhere to land
 * without a trip to wp-admin first.
 */
function roha_seed_news_category_term() {
	if ( ! term_exists( 'News', 'news_category' ) ) {
		wp_insert_term( 'News', 'news_category' );
	}
}
add_action( 'init', 'roha_seed_news_category_term', 20 );

/**
 * Registering the "news" post type adds new rewrite rules; flush once so
 * /news/{slug}/ permalinks resolve without a manual visit to
 * Settings > Permalinks.
 */
function roha_maybe_flush_news_rewrite_rules() {
	if ( ! get_option( 'roha_news_rewrite_flushed' ) ) {
		flush_rewrite_rules();
		update_option( 'roha_news_rewrite_flushed', 1 );
	}
}
add_action( 'init', 'roha_maybe_flush_news_rewrite_rules', 30 );

/**
 * This theme publishes articles through the "News" post type above, so hide
 * the built-in Posts screen rather than leaving an unused menu in wp-admin.
 */
function roha_hide_default_posts_menu() {
	remove_menu_page( 'edit.php' );
}
// Temporarily disabled while migrating old "post" entries to News/Press
// Release — re-enable this line once the migration is done.
add_action( 'admin_menu', 'roha_hide_default_posts_menu' );




// Only User IDs 1 and 5 can see the ACF admin section
add_filter('acf/settings/show_admin', function($show) {

    $allowed_users = [1, 3];

    if (!in_array(get_current_user_id(), $allowed_users, true)) {
        return false;
    }

    return $show;
}, 999);

/**
 * Only User IDs 1 and 5 have unrestricted admin access.
 */
function roha_is_restricted_admin_user() {

    $allowed_users = [1, 3];

    return ! in_array(
        get_current_user_id(),
        $allowed_users,
        true
    );
}


/**
 * Hide restricted admin menu items.
 */
add_action('admin_menu', function() {

    if (!roha_is_restricted_admin_user()) {
        return;
    }

    /*
     * APPEARANCE
     * Keep Appearance itself visible.
     * Only allow:
     * - Menus
     * - Customize
     */

    // Hide Themes
    remove_submenu_page('themes.php', 'themes.php');

    // Hide Widgets
    remove_submenu_page('themes.php', 'widgets.php');

    // Hide Theme File Editor
    remove_submenu_page('themes.php', 'theme-editor.php');

    // Hide Site Editor, if available
    remove_submenu_page('themes.php', 'site-editor.php');

    // Hide additional theme-related pages if registered
    remove_submenu_page('themes.php', 'theme-install.php');



    /*
     * OTHER RESTRICTED SECTIONS
     */

    // Plugins
    remove_menu_page('plugins.php');

    // Settings
    remove_menu_page('options-general.php');

    // Tools
    remove_menu_page('tools.php');

    // Comments
    remove_menu_page('edit-comments.php');

    // Dashboard > Updates
    remove_submenu_page('index.php', 'update-core.php');

}, 999);


/**
 * Block direct URL access.
 */
add_action('admin_init', function() {

    if (!roha_is_restricted_admin_user()) {
        return;
    }

    global $pagenow;


    /**
     * Special handling for Appearance > Themes.
     *
     * themes.php is also the parent URL for Appearance,
     * so instead of blocking it completely,
     * redirect restricted users to Menus.
     */
    if ($pagenow === 'themes.php') {

        wp_safe_redirect(admin_url('nav-menus.php'));
        exit;
    }


    /**
     * Block Appearance pages except:
     *
     * nav-menus.php
     * customize.php
     */
    $blocked_appearance_pages = [
        'widgets.php',
        'theme-install.php',
        'theme-editor.php',
        'site-editor.php',
    ];

    if (in_array($pagenow, $blocked_appearance_pages, true)) {

        wp_safe_redirect(admin_url('nav-menus.php'));
        exit;
    }


    /**
     * Block all other restricted admin pages.
     */
    $blocked_pages = [

        // Plugins
        'plugins.php',
        'plugin-install.php',
        'plugin-editor.php',

        // Settings
        'options-general.php',
        'options-writing.php',
        'options-reading.php',
        'options-discussion.php',
        'options-media.php',
        'options-permalink.php',
        'options-privacy.php',

        // Tools
        'tools.php',
        'import.php',
        'export.php',
        'site-health.php',
        'export-personal-data.php',
        'erase-personal-data.php',

        // Comments
        'edit-comments.php',
        'comment.php',

        // Updates
        'update-core.php',
        'update.php',
    ];

    if (in_array($pagenow, $blocked_pages, true)) {

        wp_safe_redirect(admin_url());
        exit;
    }

}, 999);


/**
 * Force the classic editor everywhere except News, Press Releases, and
 * Milestones. Pages are built from the "Page Builder" ACF flexible content
 * fields (see components/builder/render.php), and Job Vacancies, Gallery
 * Items, and Resources are all driven by their own ACF fields / plain title,
 * so the block editor's content area isn't used on any of them and would
 * only invite content to be added where the theme never renders it.
 */
add_filter( 'use_block_editor_for_post_type', function( $use_block_editor, $post_type ) {

    $block_editor_post_types = array( 'news', 'press_release', 'media-features', 'milestone' );

    if ( ! in_array( $post_type, $block_editor_post_types, true ) ) {
        return false;
    }

    return $use_block_editor;

}, 10, 2 );