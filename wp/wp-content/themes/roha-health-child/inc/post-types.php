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

	register_taxonomy( 'press_release_category', 'press_release', array(
		'labels'       => array(
			'name'          => 'Press Release Categories',
			'singular_name' => 'Press Release Category',
			'menu_name'     => 'Categories',
		),
		'hierarchical' => true,
		'public'       => false,
		'show_ui'      => true,
		'show_in_menu' => true,
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'roha_register_press_release_post_type' );

/**
 * "Media Feature" post type — coverage of Roha in outside press, laid out
 * exactly like Press Releases. Listed on the Media Features page
 * (page-media-features.php) and the News & Media page's Media Features
 * section, with each one at /media-feature/{slug}/ (see
 * single-media-features.php). The post type key keeps the dash so WP picks
 * up single-media-features.php on its own.
 */
function roha_register_media_features_post_type() {
	register_post_type( 'media-features', array(
		'labels'        => array(
			'name'               => 'Media Features',
			'singular_name'      => 'Media Feature',
			'add_new_item'       => 'Add New Media Feature',
			'edit_item'          => 'Edit Media Feature',
			'new_item'           => 'New Media Feature',
			'view_item'          => 'View Media Feature',
			'view_items'         => 'View Media Features',
			'search_items'       => 'Search Media Features',
			'not_found'          => 'No media features found',
			'not_found_in_trash' => 'No media features found in Trash',
			'all_items'          => 'All Media Features',
			'menu_name'          => 'Media Features',
			'name_admin_bar'     => 'Media Feature',
		),
		'public'        => true,
		'show_in_rest'  => true,
		'menu_icon'     => 'dashicons-megaphone',
		'menu_position' => 6,
		'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
		'has_archive'   => false,
		'rewrite'       => array( 'slug' => 'media-feature', 'with_front' => false ),
	) );

	register_taxonomy( 'media_feature_category', 'media-features', array(
		'labels'       => array(
			'name'          => 'Media Feature Categories',
			'singular_name' => 'Media Feature Category',
			'menu_name'     => 'Categories',
		),
		'hierarchical' => true,
		'public'       => false,
		'show_ui'      => true,
		'show_in_menu' => true,
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'roha_register_media_features_post_type' );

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
		// Flat (no subcategories) and single-select — see the radio meta box
		// below, which replaces WP's default checkbox list.
		'hierarchical' => false,
		'public'       => false,
		'show_ui'      => true,
		'show_in_menu' => true,
		'show_in_rest' => true,
		'meta_box_cb'  => 'roha_gallery_category_radio_meta_box',
	) );
}
add_action( 'init', 'roha_register_gallery_item_post_type' );

/**
 * Replaces the default taxonomy meta box (checkboxes, multi-select) with a
 * radio-button list so a post can only belong to one term — reads the
 * taxonomy from $box['args'] rather than being hardcoded, so it's shared by
 * any single-select taxonomy that sets it as 'meta_box_cb' (currently
 * "gallery_category" on Gallery Items, matching the Photos/Videos/Events/
 * Construction tabs on the front-end Gallery page; and "job_department" on
 * Job Vacancies).
 */
function roha_gallery_category_radio_meta_box( $post, $box ) {
	$taxonomy = $box['args']['taxonomy'];
	$terms    = get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => false ) );
	$selected = wp_get_object_terms( $post->ID, $taxonomy, array( 'fields' => 'ids' ) );
	$selected_id = ! empty( $selected ) && ! is_wp_error( $selected ) ? (int) $selected[0] : 0;

	wp_nonce_field( 'roha_save_' . $taxonomy, $taxonomy . '_nonce' );
	?>
	<div id="taxonomy-<?php echo esc_attr( $taxonomy ); ?>">
		<?php if ( empty( $terms ) || is_wp_error( $terms ) ) : ?>
			<p><?php esc_html_e( 'No categories found.', 'roha-health-child' ); ?></p>
		<?php else : ?>
			<ul style="max-height: 200px; overflow-y: auto; margin: 0;">
				<?php foreach ( $terms as $term ) : ?>
				<li>
					<label>
						<input type="radio" name="roha_<?php echo esc_attr( $taxonomy ); ?>" value="<?php echo esc_attr( $term->term_id ); ?>" <?php checked( $selected_id, $term->term_id ); ?> />
						<?php echo esc_html( $term->name ); ?>
					</label>
				</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
	<?php
}

function roha_save_gallery_category_meta_box( $post_id ) {
	$taxonomy = 'gallery_category';
	if ( ! isset( $_POST[ $taxonomy . '_nonce' ] ) || ! wp_verify_nonce( wp_unslash( $_POST[ $taxonomy . '_nonce' ] ), 'roha_save_' . $taxonomy ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$term_id = isset( $_POST[ 'roha_' . $taxonomy ] ) ? absint( $_POST[ 'roha_' . $taxonomy ] ) : 0;
	wp_set_object_terms( $post_id, $term_id ? array( $term_id ) : array(), $taxonomy, false );
}
add_action( 'save_post_gallery_item', 'roha_save_gallery_category_meta_box' );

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
 * acf-fields/progress-milestones-import-20260820-182328.json via Custom Fields > Tools > Import.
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
 * "Job Vacancy" post type backing the Open Positions list on the Careers
 * page (see components/career/positions.php), replacing the old
 * "career_positions_items" repeater. Each vacancy also gets its own page at
 * /vacancy/{slug}/ (see single-job_vacancy.php) with full role details and
 * an Apply CTA. Details (employment type, location, deadline, status, etc.)
 * live in the "Vacancy Details" ACF group, registered in inc/vacancy-fields.php.
 */
function roha_register_job_vacancy_post_type() {
	register_post_type( 'job_vacancy', array(
		'labels'        => array(
			'name'               => 'Job Vacancies',
			'singular_name'      => 'Job Vacancy',
			'add_new_item'       => 'Add New Vacancy',
			'edit_item'          => 'Edit Vacancy',
			'new_item'           => 'New Vacancy',
			'view_item'          => 'View Vacancy',
			'view_items'         => 'View Vacancies',
			'search_items'       => 'Search Vacancies',
			'not_found'          => 'No vacancies found',
			'not_found_in_trash' => 'No vacancies found in Trash',
			'all_items'          => 'All Vacancies',
			'menu_name'          => 'Job Vacancies',
			'name_admin_bar'     => 'Job Vacancy',
		),
		'public'             => true,
		'publicly_queryable' => true,
		'show_in_rest'       => true,
		'menu_icon'          => 'dashicons-businessman',
		'menu_position'      => 10,
		'supports'           => array( 'title', 'editor', 'excerpt', 'page-attributes', 'revisions' ),
		'has_archive'        => false,
		'rewrite'            => array( 'slug' => 'vacancy', 'with_front' => false ),
	) );

	register_taxonomy( 'job_department', 'job_vacancy', array(
		'labels'       => array(
			'name'          => 'Departments',
			'singular_name' => 'Department',
			'menu_name'     => 'Departments',
		),
		// Flat (no subcategories) and single-select — see the radio meta box
		// below, which replaces WP's default checkbox list. A vacancy
		// belongs to exactly one Department.
		'hierarchical' => false,
		'public'       => false,
		'show_ui'      => true,
		'show_in_menu' => true,
		'show_in_rest' => true,
		'meta_box_cb'  => 'roha_gallery_category_radio_meta_box',
	) );
}
add_action( 'init', 'roha_register_job_vacancy_post_type' );

/**
 * Saves the single Department term picked via the radio meta box above
 * (roha_gallery_category_radio_meta_box() is shared with "gallery_category",
 * since it reads the taxonomy from $box['args'] rather than being hardcoded).
 */
function roha_save_job_department_meta_box( $post_id ) {
	$taxonomy = 'job_department';
	if ( ! isset( $_POST[ $taxonomy . '_nonce' ] ) || ! wp_verify_nonce( wp_unslash( $_POST[ $taxonomy . '_nonce' ] ), 'roha_save_' . $taxonomy ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$term_id = isset( $_POST[ 'roha_' . $taxonomy ] ) ? absint( $_POST[ 'roha_' . $taxonomy ] ) : 0;
	wp_set_object_terms( $post_id, $term_id ? array( $term_id ) : array(), $taxonomy, false );
}
add_action( 'save_post_job_vacancy', 'roha_save_job_department_meta_box' );

/**
 * Seed the taxonomy terms the Gallery/Resources/Milestones sections group
 * by, so editors have somewhere to land without a trip to wp-admin's
 * taxonomy screens first. Runs only once (guarded by the option below) —
 * running it on every load would silently recreate any of these terms an
 * editor deletes, since wp_insert_term() can't tell "never existed" apart
 * from "existed and was deleted".
 */
function roha_seed_gallery_resource_terms() {
	if ( get_option( 'roha_taxonomy_terms_seeded' ) ) {
		return;
	}

	$roha_terms = array(
		'gallery_category'  => array( 'Photos', 'Videos', 'Events', 'Construction Updates', 'Logo Files' ),
		'resource_category' => array( 'Brand Assets', 'Policies & Certifications', 'Press Kit' ),
		'milestone_category' => array( 'Construction & Development', 'Certifications & Awards', 'Investment & Funding', 'Corporate Milestones' ),
		'press_release_category' => array( 'Press Release' ),
	);

	foreach ( $roha_terms as $roha_taxonomy => $roha_term_names ) {
		foreach ( $roha_term_names as $roha_term_name ) {
			if ( ! term_exists( $roha_term_name, $roha_taxonomy ) ) {
				wp_insert_term( $roha_term_name, $roha_taxonomy );
			}
		}
	}

	update_option( 'roha_taxonomy_terms_seeded', 1 );
}
add_action( 'init', 'roha_seed_gallery_resource_terms', 20 );

/**
 * Seed Department terms for the "job_vacancy" post type. Kept as its own
 * one-time pass (own option guard) rather than folded into
 * roha_seed_gallery_resource_terms() above, since that function's guard was
 * already flipped on for sites that predate job_department — reusing it
 * would silently skip seeding these terms on those sites.
 */
function roha_seed_job_department_terms() {
	if ( get_option( 'roha_job_department_terms_seeded' ) ) {
		return;
	}

	$roha_job_department_terms = array( 'Nursing & Allied Health', 'Medical & Clinical', 'Operations & Administration', 'Finance', 'IT & Digital Health', 'Facilities & Engineering', 'Executive & Leadership' );

	foreach ( $roha_job_department_terms as $roha_term_name ) {
		if ( ! term_exists( $roha_term_name, 'job_department' ) ) {
			wp_insert_term( $roha_term_name, 'job_department' );
		}
	}

	update_option( 'roha_job_department_terms_seeded', 1 );
}
add_action( 'init', 'roha_seed_job_department_terms', 20 );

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

function roha_maybe_flush_media_features_rewrite_rules() {
	if ( ! get_option( 'roha_media_features_rewrite_flushed' ) ) {
		flush_rewrite_rules();
		update_option( 'roha_media_features_rewrite_flushed', 1 );
	}
}
add_action( 'init', 'roha_maybe_flush_media_features_rewrite_rules', 30 );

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

function roha_maybe_flush_vacancy_rewrite_rules() {
	if ( ! get_option( 'roha_vacancy_rewrite_flushed' ) ) {
		flush_rewrite_rules();
		update_option( 'roha_vacancy_rewrite_flushed', 1 );
	}
}
add_action( 'init', 'roha_maybe_flush_vacancy_rewrite_rules', 30 );
