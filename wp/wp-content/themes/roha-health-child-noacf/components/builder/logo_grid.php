<?php
/**
 * ========== PAGE BUILDER: LOGO GRID ==========
 * One row of the page builder flexible content field, layout "logo_grid".
 * Rendered by roha_render_page_builder() in render.php.
 */

$roha_pb_lg_eyebrow = get_sub_field( 'eyebrow' );
$roha_pb_lg_heading = get_sub_field( 'heading' );
$roha_pb_lg_logos   = get_sub_field( 'logos' );
?>
<section class="rb-logo-grid">
	<div class="rb-logo-grid-inner">
		<?php if ( $roha_pb_lg_eyebrow || $roha_pb_lg_heading ) : ?>
			<div class="rb-logo-grid-head">
				<?php if ( $roha_pb_lg_eyebrow ) : ?><div class="rb-tag"><?php echo esc_html( $roha_pb_lg_eyebrow ); ?></div><?php endif; ?>
				<?php if ( $roha_pb_lg_heading ) : ?><h2><?php echo wp_kses_post( $roha_pb_lg_heading ); ?></h2><?php endif; ?>
			</div>
		<?php endif; ?>
		<?php if ( $roha_pb_lg_logos ) : ?>
			<div class="rb-logo-grid-items">
				<?php foreach ( $roha_pb_lg_logos as $roha_logo ) :
					$roha_logo_url = ! empty( $roha_logo['logo']['url'] ) ? $roha_logo['logo']['url'] : '';
					if ( ! $roha_logo_url ) {
						continue;
					}
					$roha_logo_website = ! empty( $roha_logo['website_url'] ) ? $roha_logo['website_url'] : '';
					$roha_logo_img     = sprintf( '<img src="%s" alt="%s Logo" loading="lazy" decoding="async">', esc_url( $roha_logo_url ), esc_attr( $roha_logo['name'] ?? '' ) );
					?>
					<div class="rb-logo-item">
						<?php if ( $roha_logo_website ) : ?>
							<a href="<?php echo esc_url( $roha_logo_website ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( sprintf( 'Visit %s website', $roha_logo['name'] ?? '' ) ); ?>"><?php echo wp_kses_post( $roha_logo_img ); ?></a>
						<?php else : ?>
							<?php echo wp_kses_post( $roha_logo_img ); ?>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
