<?php
/**
 * ========== PAGE BUILDER: LINK / PREVIEW CARD GRID ==========
 * One row of the page builder flexible content field, layout "card_grid".
 * Rendered by roha_render_page_builder() in render.php.
 */

$roha_pb_cg_eyebrow     = get_sub_field( 'eyebrow' );
$roha_pb_cg_heading     = get_sub_field( 'heading' );
$roha_pb_cg_description = get_sub_field( 'description' );
$roha_pb_cg_cards       = get_sub_field( 'cards' );
?>
<section class="rb-card-grid">
	<div class="rb-card-grid-inner">
		<?php if ( $roha_pb_cg_eyebrow || $roha_pb_cg_heading || $roha_pb_cg_description ) : ?>
			<div class="rb-card-grid-head">
				<?php if ( $roha_pb_cg_eyebrow ) : ?><div class="rb-tag"><?php echo esc_html( $roha_pb_cg_eyebrow ); ?></div><?php endif; ?>
				<?php if ( $roha_pb_cg_heading ) : ?><h2><?php echo esc_html( $roha_pb_cg_heading ); ?></h2><?php endif; ?>
				<?php if ( $roha_pb_cg_description ) : ?><p><?php echo esc_html( $roha_pb_cg_description ); ?></p><?php endif; ?>
			</div>
		<?php endif; ?>
		<?php if ( $roha_pb_cg_cards ) : ?>
			<div class="rb-card-grid-items">
				<?php foreach ( $roha_pb_cg_cards as $roha_card ) :
					$roha_card_url = ! empty( $roha_card['link']['url'] ) ? $roha_card['link']['url'] : '#';
					?>
					<?php if ( ! empty( $roha_card['is_large'] ) ) : ?>
						<a href="<?php echo esc_url( $roha_card_url ); ?>" class="rb-card rb-card--large">
							<div>
								<h3><?php echo wp_kses_post( $roha_card['title'] ); ?></h3>
								<?php if ( ! empty( $roha_card['description'] ) ) : ?><p><?php echo esc_html( $roha_card['description'] ); ?></p><?php endif; ?>
							</div>
							<?php if ( ! empty( $roha_card['button_label'] ) ) : ?>
								<span class="rb-card-large-btn"><?php echo esc_html( $roha_card['button_label'] ); ?></span>
							<?php endif; ?>
						</a>
					<?php else : ?>
						<a href="<?php echo esc_url( $roha_card_url ); ?>" class="rb-card">
							<?php if ( ! empty( $roha_card['icon_class'] ) ) : ?>
								<div class="rb-card-icon"><i class="<?php echo esc_attr( $roha_card['icon_class'] ); ?>"></i></div>
							<?php endif; ?>
							<h3><?php echo wp_kses_post( $roha_card['title'] ); ?></h3>
							<?php if ( ! empty( $roha_card['description'] ) ) : ?><p><?php echo esc_html( $roha_card['description'] ); ?></p><?php endif; ?>
							<span class="rb-card-arrow">Explore →</span>
						</a>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
