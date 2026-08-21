<?php
/**
 * "Gallery Media" meta box for the gallery_item post type — lets editors
 * attach multiple photos (or videos) a gallery item displays, separate from
 * the Featured Image (used as the grid thumbnail/poster). The "editor"
 * support added in post-types.php provides the WYSIWYG for the item's
 * details/description.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function roha_get_gallery_media_ids( $post_id ) {
	$raw = get_post_meta( $post_id, '_roha_gallery_media_ids', true );
	return is_array( $raw ) ? array_map( 'absint', $raw ) : array();
}

function roha_gallery_media_thumb_markup( $attachment_id ) {
	$attachment_id = (int) $attachment_id;
	if ( ! $attachment_id ) {
		return '';
	}

	$is_video = wp_attachment_is( 'video', $attachment_id );
	$src      = $is_video ? wp_get_attachment_url( $attachment_id ) : wp_get_attachment_image_url( $attachment_id, 'thumbnail' );
	$tag      = $is_video
		? '<video src="' . esc_url( $src ) . '" muted></video>'
		: '<img src="' . esc_url( $src ) . '" alt="" />';

	return '<div class="roha-gallery-media-item" data-id="' . esc_attr( $attachment_id ) . '">' . $tag . '<span class="roha-gallery-media-remove" title="Remove">&times;</span></div>';
}

function roha_add_gallery_media_meta_box() {
	add_meta_box(
		'roha_gallery_media',
		'Gallery Media',
		'roha_render_gallery_media_meta_box',
		'gallery_item',
		'side',
		'high'
	);
}
add_action( 'add_meta_boxes', 'roha_add_gallery_media_meta_box' );

function roha_render_gallery_media_meta_box( $post ) {
	wp_nonce_field( 'roha_save_gallery_media', 'roha_gallery_media_nonce' );

	$attachment_ids = roha_get_gallery_media_ids( $post->ID );
	?>
	<p>Attach the photos (or a video) this item displays on the Gallery page. The Featured Image below is used as its grid thumbnail.</p>
	<div id="roha-gallery-media-preview" class="roha-gallery-media-grid">
		<?php foreach ( $attachment_ids as $attachment_id ) : ?>
			<?php echo roha_gallery_media_thumb_markup( $attachment_id ); // phpcs:ignore WordPress.Security.EscapeOutput -- already escaped in helper. ?>
		<?php endforeach; ?>
	</div>
	<input type="hidden" name="roha_gallery_media_ids" id="roha_gallery_media_ids" value="<?php echo esc_attr( implode( ',', $attachment_ids ) ); ?>" />
	<p>
		<button type="button" class="button" id="roha-gallery-media-select">Add Media</button>
	</p>
	<style>
		.roha-gallery-media-grid { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 10px; }
		.roha-gallery-media-grid:empty { display: none; }
		.roha-gallery-media-item { position: relative; width: 72px; height: 72px; }
		.roha-gallery-media-item img,
		.roha-gallery-media-item video { width: 100%; height: 100%; object-fit: cover; display: block; border-radius: 2px; border: 1px solid #dcdcde; }
		.roha-gallery-media-remove { position: absolute; top: -6px; right: -6px; width: 18px; height: 18px; line-height: 16px; text-align: center; border-radius: 50%; background: #a00; color: #fff; font-size: 12px; cursor: pointer; border: 2px solid #fff; }
	</style>
	<?php
}

function roha_save_gallery_media_meta_box( $post_id ) {
	if ( ! isset( $_POST['roha_gallery_media_nonce'] ) || ! wp_verify_nonce( wp_unslash( $_POST['roha_gallery_media_nonce'] ), 'roha_save_gallery_media' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$ids = array();
	if ( ! empty( $_POST['roha_gallery_media_ids'] ) ) {
		$ids = array_filter( array_map( 'absint', explode( ',', wp_unslash( $_POST['roha_gallery_media_ids'] ) ) ) );
	}
	update_post_meta( $post_id, '_roha_gallery_media_ids', array_values( $ids ) );
}
add_action( 'save_post_gallery_item', 'roha_save_gallery_media_meta_box' );

function roha_enqueue_gallery_media_picker( $hook ) {
	global $post_type;
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) || 'gallery_item' !== $post_type ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_script(
		'roha-gallery-media-picker',
		ROHA_THEME_URI . '/assets/js/admin/gallery-media-picker.js',
		array( 'jquery' ),
		roha_asset_version( '/assets/js/admin/gallery-media-picker.js' ),
		true
	);
}
add_action( 'admin_enqueue_scripts', 'roha_enqueue_gallery_media_picker' );
