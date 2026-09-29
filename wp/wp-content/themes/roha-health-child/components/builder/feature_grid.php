<?php
/**
 * ========== PAGE BUILDER: FEATURE / CARD GRID ==========
 * One row of the page builder flexible content field, layout "feature_grid".
 * Rendered by roha_render_page_builder() in render.php.
 */

$roha_pb_fg_columns     = get_sub_field( 'columns' ) ?: '3';
$roha_pb_fg_numbered    = get_sub_field( 'numbered' );
$roha_pb_fg_theme       = get_sub_field( 'theme' ) ?: 'light';
$roha_pb_fg_eyebrow     = get_sub_field( 'eyebrow' );
$roha_pb_fg_heading     = get_sub_field( 'heading' );
$roha_pb_fg_description = get_sub_field( 'description' );
$roha_pb_fg_items       = get_sub_field( 'items' );
?>
<section class="rb-feature-grid rb-feature-grid--<?php echo esc_attr( $roha_pb_fg_theme ); ?>">
	<div class="rb-feature-grid-inner">
		<?php if ( $roha_pb_fg_eyebrow || $roha_pb_fg_heading || $roha_pb_fg_description ) : ?>
			<div class="rb-feature-grid-head">
				<?php if ( $roha_pb_fg_eyebrow ) : ?><div class="rb-tag"><?php echo esc_html( $roha_pb_fg_eyebrow ); ?></div><?php endif; ?>
				<?php if ( $roha_pb_fg_heading ) : ?><h2><?php echo wp_kses_post( $roha_pb_fg_heading ); ?></h2><?php endif; ?>
				<?php if ( $roha_pb_fg_description ) : ?><p class="rb-feature-grid-desc"><?php echo esc_html( $roha_pb_fg_description ); ?></p><?php endif; ?>
			</div>
		<?php endif; ?>
		<?php if ( $roha_pb_fg_items ) : ?>
			<div class="rb-feature-grid-items rb-feature-grid-cols-<?php echo esc_attr( $roha_pb_fg_columns ); ?>">
				<?php foreach ( $roha_pb_fg_items as $roha_item_index => $roha_item ) : ?>
					<div class="rb-feature-card">
						<?php if ( $roha_pb_fg_numbered ) : ?>
							<div class="rb-feature-num"><?php printf( '%02d', $roha_item_index + 1 ); ?></div>
						<?php elseif ( ! empty( $roha_item['icon_class'] ) ) : ?>
							<div class="rb-feature-icon"><i class="<?php echo esc_attr( $roha_item['icon_class'] ); ?>"></i></div>
						<?php endif; ?>
						<h3><?php echo wp_kses_post( $roha_item['title'] ); ?></h3>
						<?php if ( ! empty( $roha_item['description'] ) ) : ?>
							<p><?php echo esc_html( $roha_item['description'] ); ?></p>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
