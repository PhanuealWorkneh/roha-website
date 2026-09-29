<?php
/**
 * ========== PAGE BUILDER: PHOTO MOSAIC ==========
 * One row of the page builder flexible content field, layout "photo_mosaic".
 * Rendered by roha_render_page_builder() in render.php.
 */

$roha_pb_pm_eyebrow     = get_sub_field( 'eyebrow' );
$roha_pb_pm_heading     = get_sub_field( 'heading' );
$roha_pb_pm_description = get_sub_field( 'description' );
$roha_pb_pm_photos      = get_sub_field( 'photos' );
$roha_pb_pm_note        = get_sub_field( 'note' );
?>
<section class="rb-photo-mosaic">
	<div class="rb-photo-mosaic-inner">
		<?php if ( $roha_pb_pm_eyebrow || $roha_pb_pm_heading || $roha_pb_pm_description ) : ?>
			<div class="rb-photo-mosaic-head">
				<?php if ( $roha_pb_pm_eyebrow ) : ?><div class="rb-tag"><?php echo esc_html( $roha_pb_pm_eyebrow ); ?></div><?php endif; ?>
				<?php if ( $roha_pb_pm_heading ) : ?><h2><?php echo esc_html( $roha_pb_pm_heading ); ?></h2><?php endif; ?>
				<?php if ( $roha_pb_pm_description ) : ?><p><?php echo esc_html( $roha_pb_pm_description ); ?></p><?php endif; ?>
			</div>
		<?php endif; ?>
		<?php if ( $roha_pb_pm_photos ) : ?>
			<div class="rb-photo-mosaic-grid">
				<?php foreach ( $roha_pb_pm_photos as $roha_photo ) :
					$roha_photo_url  = ! empty( $roha_photo['image']['url'] ) ? $roha_photo['image']['url'] : '';
					$roha_photo_size = ! empty( $roha_photo['size'] ) ? $roha_photo['size'] : 'square';
					if ( ! $roha_photo_url ) {
						continue;
					}
					?>
					<div class="rb-mosaic-cell<?php echo 'square' !== $roha_photo_size ? ' rb-mosaic-cell--' . esc_attr( $roha_photo_size ) : ''; ?>">
						<img src="<?php echo esc_url( $roha_photo_url ); ?>" alt="<?php echo esc_attr( $roha_photo['caption'] ?? '' ); ?>">
						<?php if ( ! empty( $roha_photo['caption'] ) ) : ?>
							<span class="rb-mosaic-caption"><?php echo esc_html( $roha_photo['caption'] ); ?></span>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<?php if ( $roha_pb_pm_note ) : ?>
			<p class="rb-photo-mosaic-note"><?php echo esc_html( $roha_pb_pm_note ); ?></p>
		<?php endif; ?>
	</div>
</section>
