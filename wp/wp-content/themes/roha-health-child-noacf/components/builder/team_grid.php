<?php
/**
 * ========== PAGE BUILDER: TEAM / LEADERSHIP GRID ==========
 * One row of the page builder flexible content field, layout "team_grid".
 * Rendered by roha_render_page_builder() in render.php.
 */

$roha_pb_tg_eyebrow     = get_sub_field( 'eyebrow' );
$roha_pb_tg_heading     = get_sub_field( 'heading' );
$roha_pb_tg_description = get_sub_field( 'description' );
$roha_pb_tg_groups      = get_sub_field( 'groups' );
?>
<section class="rb-team-grid">
	<div class="rb-team-grid-inner">
		<?php if ( $roha_pb_tg_eyebrow || $roha_pb_tg_heading || $roha_pb_tg_description ) : ?>
			<div class="rb-team-grid-head">
				<?php if ( $roha_pb_tg_eyebrow ) : ?><div class="rb-tag"><?php echo esc_html( $roha_pb_tg_eyebrow ); ?></div><?php endif; ?>
				<?php if ( $roha_pb_tg_heading ) : ?><h2><?php echo esc_html( $roha_pb_tg_heading ); ?></h2><?php endif; ?>
				<?php if ( $roha_pb_tg_description ) : ?><p><?php echo esc_html( $roha_pb_tg_description ); ?></p><?php endif; ?>
			</div>
		<?php endif; ?>
		<?php foreach ( (array) $roha_pb_tg_groups as $roha_group ) :
			$roha_group_layout = ! empty( $roha_group['layout'] ) ? $roha_group['layout'] : 'grid';
			?>
			<div class="rb-team-group">
				<?php if ( ! empty( $roha_group['group_label'] ) ) : ?>
					<div class="rb-team-group-label"><?php echo esc_html( $roha_group['group_label'] ); ?></div>
				<?php endif; ?>
				<div class="rb-team-members rb-team-members--<?php echo esc_attr( $roha_group_layout ); ?>">
					<?php foreach ( (array) $roha_group['members'] as $roha_member ) :
						$roha_member_photo = ! empty( $roha_member['photo']['url'] ) ? $roha_member['photo']['url'] : '';
						?>
						<div class="rb-team-member">
							<div class="rb-team-member-photo"<?php echo $roha_member_photo ? ' style="background-image:url(' . esc_url( $roha_member_photo ) . ');background-size:cover;background-position:center;"' : ''; ?>></div>
							<div class="rb-team-member-name"><?php echo esc_html( $roha_member['name'] ); ?></div>
							<?php if ( ! empty( $roha_member['role'] ) ) : ?>
								<div class="rb-team-member-role"><?php echo esc_html( $roha_member['role'] ); ?></div>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
