<?php
/**
 * ========== PAGE BUILDER: QUOTE ==========
 * One row of the page builder flexible content field, layout "quote".
 * Rendered by roha_render_page_builder() in render.php.
 */

$roha_pb_quote_style = get_sub_field( 'style' ) ?: 'card';
$roha_pb_quote_text  = get_sub_field( 'quote_text' );
$roha_pb_quote_photo = get_sub_field( 'photo' );
$roha_pb_quote_name  = get_sub_field( 'name' );
$roha_pb_quote_role  = get_sub_field( 'role' );
?>
<section class="rb-quote rb-quote--<?php echo esc_attr( $roha_pb_quote_style ); ?>">
	<div class="rb-quote-inner">
		<?php if ( ! empty( $roha_pb_quote_photo['url'] ) ) : ?>
			<img class="rb-quote-photo" src="<?php echo esc_url( $roha_pb_quote_photo['url'] ); ?>" alt="<?php echo esc_attr( $roha_pb_quote_name ); ?>">
		<?php endif; ?>
		<?php if ( $roha_pb_quote_text ) : ?>
			<blockquote class="rb-quote-text">&ldquo;<?php echo esc_html( $roha_pb_quote_text ); ?>&rdquo;</blockquote>
		<?php endif; ?>
		<?php if ( $roha_pb_quote_name || $roha_pb_quote_role ) : ?>
			<div class="rb-quote-attribution">
				<?php if ( $roha_pb_quote_name ) : ?><span class="rb-quote-name"><?php echo esc_html( $roha_pb_quote_name ); ?></span><?php endif; ?>
				<?php if ( $roha_pb_quote_role ) : ?><span class="rb-quote-role"><?php echo esc_html( $roha_pb_quote_role ); ?></span><?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
