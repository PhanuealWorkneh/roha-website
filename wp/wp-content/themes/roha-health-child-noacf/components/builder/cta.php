<?php
/**
 * ========== PAGE BUILDER: CTA ==========
 * One row of the "Page Builder" flexible content field, layout "cta".
 * Rendered by roha_render_page_builder() in render.php.
 */

$roha_pb_cta_theme   = get_sub_field( 'cta_theme' ) ?: 'dark';
$roha_pb_cta_tag     = get_sub_field( 'cta_tag' );
$roha_pb_cta_heading = get_sub_field( 'cta_heading' );
$roha_pb_cta_sub     = get_sub_field( 'cta_sub' );
$roha_pb_cta_buttons = get_sub_field( 'cta_buttons' );
?>
<section class="rb-cta rb-cta--<?php echo esc_attr( $roha_pb_cta_theme ); ?>">
	<div class="rb-cta-inner">
		<?php if ( $roha_pb_cta_tag ) : ?>
			<div class="rb-tag"><?php echo esc_html( $roha_pb_cta_tag ); ?></div>
		<?php endif; ?>
		<?php if ( $roha_pb_cta_heading ) : ?>
			<h2><?php echo wp_kses_post( $roha_pb_cta_heading ); ?></h2>
		<?php endif; ?>
		<?php if ( $roha_pb_cta_sub ) : ?>
			<p class="rb-cta-sub"><?php echo wp_kses_post( $roha_pb_cta_sub ); ?></p>
		<?php endif; ?>
		<?php roha_render_builder_buttons( $roha_pb_cta_buttons ); ?>
	</div>
</section>
