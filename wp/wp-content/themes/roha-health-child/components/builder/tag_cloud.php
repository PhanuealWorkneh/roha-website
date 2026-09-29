<?php
/**
 * ========== PAGE BUILDER: TAG CLOUD ==========
 * One row of the page builder flexible content field, layout "tag_cloud".
 * Rendered by roha_render_page_builder() in render.php.
 */

$roha_pb_tc_theme       = get_sub_field( 'theme' ) ?: 'light';
$roha_pb_tc_eyebrow     = get_sub_field( 'eyebrow' );
$roha_pb_tc_heading     = get_sub_field( 'heading' );
$roha_pb_tc_description = get_sub_field( 'description' );
$roha_pb_tc_tags        = get_sub_field( 'tags' );
?>
<section class="rb-tag-cloud rb-tag-cloud--<?php echo esc_attr( $roha_pb_tc_theme ); ?>">
	<div class="rb-tag-cloud-inner">
		<?php if ( $roha_pb_tc_eyebrow || $roha_pb_tc_heading || $roha_pb_tc_description ) : ?>
			<div class="rb-tag-cloud-head">
				<?php if ( $roha_pb_tc_eyebrow ) : ?><div class="rb-tag"><?php echo esc_html( $roha_pb_tc_eyebrow ); ?></div><?php endif; ?>
				<?php if ( $roha_pb_tc_heading ) : ?><h2><?php echo esc_html( $roha_pb_tc_heading ); ?></h2><?php endif; ?>
				<?php if ( $roha_pb_tc_description ) : ?><p><?php echo esc_html( $roha_pb_tc_description ); ?></p><?php endif; ?>
			</div>
		<?php endif; ?>
		<?php if ( $roha_pb_tc_tags ) : ?>
			<div class="rb-tag-cloud-items">
				<?php foreach ( $roha_pb_tc_tags as $roha_tag ) : ?>
					<span class="rb-tag-pill"><?php echo esc_html( $roha_tag['label'] ); ?></span>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
