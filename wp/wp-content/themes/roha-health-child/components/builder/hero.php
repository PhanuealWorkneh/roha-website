<?php
/**
 * ========== PAGE BUILDER: HERO ==========
 * One row of the "Page Builder" flexible content field, layout "hero".
 * Rendered by roha_render_page_builder() in render.php.
 */

$roha_pb_hero_style   = get_sub_field( 'hero_style' ) ?: 'centered';
$roha_pb_hero_tag     = get_sub_field( 'hero_tag' );
$roha_pb_hero_heading = get_sub_field( 'hero_heading' );
$roha_pb_hero_sub     = get_sub_field( 'hero_sub' );
$roha_pb_hero_image   = get_sub_field( 'hero_image' );
$roha_pb_hero_buttons = get_sub_field( 'hero_buttons' );
?>
<header class="rb-hero rb-hero--<?php echo esc_attr( $roha_pb_hero_style ); ?>">
	<div class="rb-hero-inner">
		<div class="rb-hero-text">
			<?php if ( $roha_pb_hero_tag ) : ?>
				<div class="rb-tag"><?php echo esc_html( $roha_pb_hero_tag ); ?></div>
			<?php endif; ?>
			<?php if ( $roha_pb_hero_heading ) : ?>
				<h1><?php echo wp_kses_post( $roha_pb_hero_heading ); ?></h1>
			<?php endif; ?>
			<?php if ( $roha_pb_hero_sub ) : ?>
				<p class="rb-hero-sub"><?php echo wp_kses_post( $roha_pb_hero_sub ); ?></p>
			<?php endif; ?>
			<?php roha_render_builder_buttons( $roha_pb_hero_buttons ); ?>
		</div>
		<?php if ( 'split' === $roha_pb_hero_style && ! empty( $roha_pb_hero_image['url'] ) ) : ?>
			<div class="rb-hero-visual">
				<img src="<?php echo esc_url( $roha_pb_hero_image['url'] ); ?>" alt="<?php echo esc_attr( $roha_pb_hero_image['alt'] ); ?>">
			</div>
		<?php endif; ?>
	</div>
</header>
