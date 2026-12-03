<?php
/**
 * ========== PAGE BUILDER: RICH TEXT ==========
 * One row of the page builder flexible content field, layout "rich_text".
 * Rendered by roha_render_page_builder() in render.php.
 */

$roha_pb_rt_eyebrow    = get_sub_field( 'eyebrow' );
$roha_pb_rt_align      = get_sub_field( 'align' ) ?: 'left';
$roha_pb_rt_heading    = get_sub_field( 'heading' );
$roha_pb_rt_paragraphs = get_sub_field( 'paragraphs' );
?>
<section class="rb-richtext rb-richtext--<?php echo esc_attr( $roha_pb_rt_align ); ?>">
	<div class="rb-richtext-inner">
		<?php if ( $roha_pb_rt_eyebrow ) : ?>
			<div class="rb-tag"><?php echo esc_html( $roha_pb_rt_eyebrow ); ?></div>
		<?php endif; ?>
		<?php if ( $roha_pb_rt_heading ) : ?>
			<h2><?php echo wp_kses_post( $roha_pb_rt_heading ); ?></h2>
		<?php endif; ?>
		<?php if ( $roha_pb_rt_paragraphs ) : ?>
			<div class="rb-richtext-body">
				<?php foreach ( $roha_pb_rt_paragraphs as $roha_paragraph ) : ?>
					<p><?php echo wp_kses_post( $roha_paragraph['text'] ); ?></p>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
