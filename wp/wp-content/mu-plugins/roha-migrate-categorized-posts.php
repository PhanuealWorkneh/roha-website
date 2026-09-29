<?php
/**
 * One-off migration:
 *  - Posts categorized "News"          -> post_type "news"          + news_category
 *  - Posts categorized "Press Release" -> post_type "press_release" + press_release_category
 *  - Old "category" taxonomy relationships are removed from every post touched,
 *    so the built-in Posts category taxonomy ends up empty.
 *
 * Run once, then delete this file.
 */
function roha_migrate_categorized_posts() {
	$map = array(
		'news'          => array( 'post_type' => 'news', 'taxonomy' => 'news_category' ),
		'press-release' => array( 'post_type' => 'press_release', 'taxonomy' => 'press_release_category' ),
	);

	$log = array();

	foreach ( $map as $category_slug => $target ) {
		$post_ids = get_posts( array(
			'post_type'      => 'post',
			'post_status'    => array( 'publish', 'draft', 'pending', 'future', 'private' ),
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'category_name'  => $category_slug,
		) );

		foreach ( $post_ids as $post_id ) {
			$category_names = wp_get_post_categories( $post_id, array( 'fields' => 'names' ) );

			// Move to the new post type.
			wp_update_post( array(
				'ID'        => $post_id,
				'post_type' => $target['post_type'],
			) );

			// Map each old category name onto the new taxonomy (create the term if missing).
			$term_ids = array();
			foreach ( $category_names as $name ) {
				$term = term_exists( $name, $target['taxonomy'] );
				if ( ! $term ) {
					$term = wp_insert_term( $name, $target['taxonomy'] );
				}
				if ( ! is_wp_error( $term ) ) {
					$term_ids[] = (int) $term['term_id'];
				}
			}
			wp_set_object_terms( $post_id, $term_ids, $target['taxonomy'] );

			// Empty the default "category" taxonomy for this post — direct
			// wp_set_object_terms() call, so WP's "no categories -> refill
			// with Uncategorized" fallback in wp_set_post_categories() never kicks in.
			wp_set_object_terms( $post_id, array(), 'category' );

			$log[] = sprintf(
				'#%d "%s" -> %s (%s)',
				$post_id,
				get_the_title( $post_id ) ?: '(untitled)',
				$target['post_type'],
				implode( ', ', $category_names )
			);
		}
	}

	return $log;
}

// --- Trigger A: WP-CLI ------------------------------------------------
// Run:  wp roha migrate-categorized-posts
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command( 'roha migrate-categorized-posts', function () {
		$log = roha_migrate_categorized_posts();
		foreach ( $log as $line ) {
			WP_CLI::line( $line );
		}
		WP_CLI::success( count( $log ) . ' post(s) migrated.' );
	} );
}

// --- Trigger B: no WP-CLI? visit /wp-admin/?run_category_migration=1 as an admin
add_action( 'admin_init', function () {
	if ( ! isset( $_GET['run_category_migration'] ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$log = roha_migrate_categorized_posts();
	wp_die( '<pre>' . esc_html( implode( "\n", $log ) ) . "\n\n" . count( $log ) . ' post(s) migrated.</pre>' );
} );
