<?php
/**
 * ACF fields for the "gallery_item" post type. Editors first pick a
 * "Gallery Type" (Photos Only / Photos and Videos / Videos Only), which
 * shows only the matching field below via conditional_logic:
 *  - Photos Only  -> "Photos" repeater (named photo sections)
 *  - Videos Only  -> "Videos" repeater (named video sections)
 *  - Photos and Videos -> "Gallery Content" flexible content field, so
 *    photo and video sections can be freely mixed and drag-reordered
 *    together (a plain repeater can't reorder across two separate fields).
 * Registered in code (local field group) so it ships with the theme instead
 * of living only in the DB. Rendered in components/common/gallery-item-media.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function roha_gallery_item_size_choices() {
	return array(
		'square' => 'Square',
		'wide'   => 'Wide (2 cols)',
		'tall'   => 'Tall (2 rows)',
	);
}

/**
 * Shared sub-field definitions for a "photo section" (used by both the
 * standalone Photos repeater and the Photo Section flexible content layout).
 * $key_prefix must be unique per usage since ACF field keys are global.
 */
function roha_gallery_photo_section_fields( $key_prefix ) {
	return array(
		array(
			'key'   => $key_prefix . '_name',
			'name'  => 'section_name',
			'label' => 'Section Name',
			'type'  => 'text',
		),
		array(
			'key'   => $key_prefix . '_description',
			'name'  => 'section_description',
			'label' => 'Description',
			'type'  => 'textarea',
			'rows'  => 3,
		),
		array(
			'key'           => $key_prefix . '_columns',
			'name'          => 'section_columns',
			'label'         => 'Columns',
			'type'          => 'select',
			'instructions'  => 'Grid width. Give individual photos a Square/Wide/Tall size below to mix shapes within it.',
			'choices'       => array(
				'2' => '2',
				'3' => '3',
				'4' => '4',
			),
			'default_value' => '3',
			'allow_null'    => 0,
		),
		array(
			'key'          => $key_prefix . '_photos',
			'name'         => 'photos',
			'label'        => 'Photos',
			'type'         => 'repeater',
			'layout'       => 'table',
			'button_label' => 'Add Photo',
			'sub_fields'   => array(
				array(
					'key'   => $key_prefix . '_photo_image',
					'name'  => 'image',
					'label' => 'Image',
					'type'  => 'image',
				),
				array(
					'key'           => $key_prefix . '_photo_size',
					'name'          => 'size',
					'label'         => 'Size',
					'type'          => 'select',
					'choices'       => roha_gallery_item_size_choices(),
					'default_value' => 'square',
					'allow_null'    => 0,
				),
			),
		),
	);
}

/**
 * Shared sub-field definitions for a "video section" (used by both the
 * standalone Videos repeater and the Video Section flexible content layout).
 * $key_prefix must be unique per usage since ACF field keys are global.
 */
function roha_gallery_video_section_fields( $key_prefix ) {
	return array(
		array(
			'key'   => $key_prefix . '_name',
			'name'  => 'section_name',
			'label' => 'Section Name',
			'type'  => 'text',
		),
		array(
			'key'   => $key_prefix . '_description',
			'name'  => 'section_description',
			'label' => 'Description',
			'type'  => 'textarea',
			'rows'  => 3,
		),
		array(
			'key'          => $key_prefix . '_videos',
			'name'         => 'videos',
			'label'        => 'Videos',
			'type'         => 'repeater',
			'layout'       => 'table',
			'button_label' => 'Add Video',
			'sub_fields'   => array(
				array(
					'key'   => $key_prefix . '_video_url',
					'name'  => 'video_url',
					'label' => 'Video URL',
					'type'  => 'oembed',
				),
				array(
					'key'           => $key_prefix . '_video_size',
					'name'          => 'size',
					'label'         => 'Aspect Ratio',
					'type'          => 'select',
					'instructions'  => 'Sets the player\'s height for this video.',
					'choices'       => array(
						'wide'   => 'Wide (16:9)',
						'square' => 'Square (1:1)',
						'tall'   => 'Tall (9:16, e.g. Reels/Shorts)',
					),
					'default_value' => 'wide',
					'allow_null'    => 0,
				),
			),
		),
	);
}

/**
 * Renders one photo section (name, description, bento photo grid) for the
 * current ACF row — works whether that row belongs to the "Photos" repeater
 * or a "Photo Section" layout inside the "Gallery Content" flexible field,
 * since both share the same sub-field names.
 */
function roha_render_gallery_photo_section() {
	$roha_section_name    = get_sub_field( 'section_name' );
	$roha_section_desc    = get_sub_field( 'section_description' );
	$roha_section_columns = get_sub_field( 'section_columns' ) ?: '3';
	$roha_section_photos  = get_sub_field( 'photos' );
	if ( ! $roha_section_photos ) {
		return;
	}
	?>
	<div class="gallery-item-media-section">
		<?php if ( $roha_section_name ) : ?>
			<h3 class="gallery-item-media-section-title"><?php echo esc_html( $roha_section_name ); ?></h3>
		<?php endif; ?>
		<?php if ( $roha_section_desc ) : ?>
			<p class="gallery-item-media-section-desc"><?php echo esc_html( $roha_section_desc ); ?></p>
		<?php endif; ?>
		<div class="gallery-item-media-grid" style="--gallery-cols: <?php echo esc_attr( $roha_section_columns ); ?>;">
			<?php foreach ( $roha_section_photos as $roha_photo ) :
				if ( empty( $roha_photo['image'] ) ) {
					continue;
				}
				$roha_photo_size = ! empty( $roha_photo['size'] ) ? $roha_photo['size'] : 'square';
			?>
				<div class="gallery-item-media-cell gallery-item-media-cell-<?php echo esc_attr( $roha_photo_size ); ?>">
					<img src="<?php echo esc_url( $roha_photo['image']['sizes']['large'] ); ?>" alt="<?php echo esc_attr( $roha_photo['image']['alt'] ); ?>" />
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
}

/**
 * Renders one video section (name, description, stacked video players) for
 * the current ACF row — works whether that row belongs to the "Videos"
 * repeater or a "Video Section" layout inside the "Gallery Content"
 * flexible field, since both share the same sub-field names.
 */
function roha_render_gallery_video_section() {
	$roha_section_name   = get_sub_field( 'section_name' );
	$roha_section_desc   = get_sub_field( 'section_description' );
	$roha_section_videos = get_sub_field( 'videos' );
	if ( ! $roha_section_videos ) {
		return;
	}
	?>
	<div class="gallery-item-media-section">
		<?php if ( $roha_section_name ) : ?>
			<h3 class="gallery-item-media-section-title"><?php echo esc_html( $roha_section_name ); ?></h3>
		<?php endif; ?>
		<?php if ( $roha_section_desc ) : ?>
			<p class="gallery-item-media-section-desc"><?php echo esc_html( $roha_section_desc ); ?></p>
		<?php endif; ?>
		<div class="gallery-item-video-list">
			<?php foreach ( $roha_section_videos as $roha_video ) :
				if ( empty( $roha_video['video_url'] ) ) {
					continue;
				}
				$roha_video_size = ! empty( $roha_video['size'] ) ? $roha_video['size'] : 'wide';
			?>
				<div class="gallery-item-video gallery-item-video-<?php echo esc_attr( $roha_video_size ); ?>">
					<?php echo $roha_video['video_url']; // phpcs:ignore WordPress.Security.EscapeOutput -- ACF oEmbed field returns trusted embed markup. ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
}

function roha_register_gallery_item_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
		'key'      => 'group_roha_gallery_item_media',
		'title'    => 'Gallery Item Media',
		'fields'   => array(
			array(
				'key'          => 'field_roha_gallery_cover_video',
				'name'         => 'cover_video',
				'label'        => 'Cover Video',
				'type'         => 'oembed',
				'instructions' => 'Optional. Used as this item\'s thumbnail across the Gallery page when no Featured Image is set (paste a YouTube/Vimeo link).',
			),
			array(
				'key'           => 'field_roha_gallery_layout',
				'name'          => 'gallery_layout',
				'label'         => 'Gallery Type',
				'type'          => 'select',
				'instructions'  => 'What this item displays. "Photos and Videos" lets you mix and drag-reorder sections of both kinds together.',
				'choices'       => array(
					'photos'        => 'Photos Only',
					'photos_videos' => 'Photos and Videos',
					'videos'        => 'Videos Only',
				),
				'default_value' => 'photos_videos',
				'allow_null'    => 0,
			),
			array(
				'key'               => 'field_roha_gallery_media_sections',
				'name'              => 'media_sections',
				'label'             => 'Photos',
				'type'              => 'repeater',
				'instructions'      => 'Group this item\'s photos under named sections (e.g. "Interior", "Construction Progress"). Add as many as you need.',
				'layout'            => 'block',
				'button_label'      => 'Add Section',
				'sub_fields'        => roha_gallery_photo_section_fields( 'field_roha_gallery_ms' ),
				'conditional_logic' => array(
					array(
						array(
							'field'    => 'field_roha_gallery_layout',
							'operator' => '==',
							'value'    => 'photos',
						),
					),
				),
			),
			array(
				'key'               => 'field_roha_gallery_video_links',
				'name'              => 'video_links',
				'label'             => 'Videos',
				'type'              => 'repeater',
				'instructions'      => 'Group videos (YouTube/Vimeo links) under named sections.',
				'layout'            => 'block',
				'button_label'      => 'Add Video Section',
				'sub_fields'        => roha_gallery_video_section_fields( 'field_roha_gallery_vl' ),
				'conditional_logic' => array(
					array(
						array(
							'field'    => 'field_roha_gallery_layout',
							'operator' => '==',
							'value'    => 'videos',
						),
					),
				),
			),
			array(
				'key'               => 'field_roha_gallery_content',
				'name'              => 'gallery_content',
				'label'             => 'Gallery Content',
				'type'              => 'flexible_content',
				'instructions'      => 'Add photo and video sections in any order and drag to reorder them.',
				'button_label'      => 'Add Section',
				'layouts'           => array(
					'layout_roha_gallery_photo_section' => array(
						'key'        => 'layout_roha_gallery_photo_section',
						'name'       => 'photo_section',
						'label'      => 'Photo Section',
						'display'    => 'block',
						'sub_fields' => roha_gallery_photo_section_fields( 'field_roha_gallery_fx_photo' ),
					),
					'layout_roha_gallery_video_section' => array(
						'key'        => 'layout_roha_gallery_video_section',
						'name'       => 'video_section',
						'label'      => 'Video Section',
						'display'    => 'block',
						'sub_fields' => roha_gallery_video_section_fields( 'field_roha_gallery_fx_video' ),
					),
				),
				'conditional_logic' => array(
					array(
						array(
							'field'    => 'field_roha_gallery_layout',
							'operator' => '==',
							'value'    => 'photos_videos',
						),
					),
				),
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'gallery_item',
				),
			),
		),
	) );
}
add_action( 'acf/init', 'roha_register_gallery_item_acf_fields' );

/**
 * Cover Video is stored as a raw URL (like any ACF oEmbed field), but the
 * Gallery listing tiles need a static image, not an embeddable player. Since
 * fetching that from the video provider is a network call, do it once here
 * (whenever the field is saved) and cache the result as post meta, instead
 * of hitting the provider on every front-end page load.
 */
function roha_save_gallery_item_cover_video_thumbnail( $post_id ) {
	if ( 'gallery_item' !== get_post_type( $post_id ) ) {
		return;
	}

	$url = get_field( 'cover_video', $post_id, false );
	if ( ! $url ) {
		delete_post_meta( $post_id, '_roha_cover_video_thumbnail' );
		return;
	}

	require_once ABSPATH . WPINC . '/class-wp-oembed.php';
	$data = _wp_oembed_get_object()->get_data( $url );

	if ( $data && ! empty( $data->thumbnail_url ) ) {
		update_post_meta( $post_id, '_roha_cover_video_thumbnail', esc_url_raw( $data->thumbnail_url ) );
	} else {
		delete_post_meta( $post_id, '_roha_cover_video_thumbnail' );
	}
}
add_action( 'acf/save_post', 'roha_save_gallery_item_cover_video_thumbnail', 20 );

/**
 * A Gallery Item's cover image: the Featured Image if one is set, otherwise
 * the Cover Video's thumbnail (fetched from the provider and cached at save
 * time, see above). Used everywhere the Gallery listing renders a tile.
 */
function roha_get_gallery_item_cover_url( $post_id, $size = 'medium' ) {
	$thumb_id = get_post_thumbnail_id( $post_id );
	if ( $thumb_id ) {
		return wp_get_attachment_image_url( $thumb_id, $size );
	}

	$video_thumb = get_post_meta( $post_id, '_roha_cover_video_thumbnail', true );
	return $video_thumb ?: '';
}

/**
 * True when a Gallery Item's cover (see above) is coming from its Cover
 * Video rather than a Featured Image — used to show a play badge on tiles
 * so it's clear the item opens a video, not a photo.
 */
function roha_gallery_item_cover_is_video( $post_id ) {
	return ! get_post_thumbnail_id( $post_id ) && (bool) get_post_meta( $post_id, '_roha_cover_video_thumbnail', true );
}
