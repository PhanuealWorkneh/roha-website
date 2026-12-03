<?php
/**
 * ========== PAGE BUILDER: CONTACT DETAILS + MAP ==========
 * One row of the page builder flexible content field, layout "contact_block".
 * Rendered by roha_render_page_builder() in render.php.
 */

$roha_pb_cb_eyebrow      = get_sub_field( 'eyebrow' );
$roha_pb_cb_heading      = get_sub_field( 'heading' );
$roha_pb_cb_address      = get_sub_field( 'address' );
$roha_pb_cb_phone_label  = get_sub_field( 'phone_label' ) ?: 'Tel';
$roha_pb_cb_phone        = get_sub_field( 'phone' );
$roha_pb_cb_phone_href   = 'tel:' . preg_replace( '/[^0-9+]/', '', (string) $roha_pb_cb_phone );
$roha_pb_cb_email_label  = get_sub_field( 'email_label' ) ?: 'Mail';
$roha_pb_cb_email        = get_sub_field( 'email' );
$roha_pb_cb_social_links = get_sub_field( 'social_links' );
$roha_pb_cb_map_url      = get_sub_field( 'map_embed_url' );
?>
<section class="rb-contact-block">
	<div class="rb-contact-block-inner">
		<div class="rb-contact-block-info">
			<?php if ( $roha_pb_cb_eyebrow ) : ?><div class="rb-tag"><?php echo esc_html( $roha_pb_cb_eyebrow ); ?></div><?php endif; ?>
			<?php if ( $roha_pb_cb_heading ) : ?><h2><?php echo esc_html( $roha_pb_cb_heading ); ?></h2><?php endif; ?>
			<?php if ( $roha_pb_cb_address ) : ?><p class="rb-contact-address"><?php echo esc_html( $roha_pb_cb_address ); ?></p><?php endif; ?>

			<?php if ( $roha_pb_cb_phone || $roha_pb_cb_email ) : ?>
				<div class="rb-contact-items">
					<?php if ( $roha_pb_cb_phone ) : ?>
						<div class="rb-contact-item">
							<div class="rb-contact-label"><?php echo esc_html( $roha_pb_cb_phone_label ); ?></div>
							<a href="<?php echo esc_attr( $roha_pb_cb_phone_href ); ?>" class="rb-contact-value"><?php echo esc_html( $roha_pb_cb_phone ); ?></a>
						</div>
					<?php endif; ?>
					<?php if ( $roha_pb_cb_email ) : ?>
						<div class="rb-contact-item">
							<div class="rb-contact-label"><?php echo esc_html( $roha_pb_cb_email_label ); ?></div>
							<a href="mailto:<?php echo esc_attr( $roha_pb_cb_email ); ?>" class="rb-contact-value"><?php echo esc_html( $roha_pb_cb_email ); ?></a>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( $roha_pb_cb_social_links ) : ?>
				<div class="rb-contact-social">
					<?php foreach ( $roha_pb_cb_social_links as $roha_social ) :
						if ( empty( $roha_social['url'] ) ) {
							continue;
						}
						?>
						<a href="<?php echo esc_url( $roha_social['url'] ); ?>" class="rb-contact-social-link" aria-label="<?php echo esc_attr( $roha_social['aria_label'] ?? '' ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $roha_social['label'] ?? '' ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( $roha_pb_cb_map_url ) : ?>
			<div class="rb-contact-map">
				<iframe title="<?php echo esc_attr( $roha_pb_cb_heading ?: 'Location' ); ?>" src="<?php echo esc_url( $roha_pb_cb_map_url ); ?>" allowfullscreen></iframe>
			</div>
		<?php endif; ?>
	</div>
</section>
