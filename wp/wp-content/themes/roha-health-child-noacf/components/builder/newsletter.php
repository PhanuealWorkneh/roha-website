<?php
/**
 * ========== PAGE BUILDER: NEWSLETTER SIGNUP ==========
 * One row of the page builder flexible content field, layout "newsletter".
 * Rendered by roha_render_page_builder() in render.php.
 */

$roha_pb_nl_heading     = get_sub_field( 'heading' ) ?: 'Stay part of <em>the story</em>';
$roha_pb_nl_text        = get_sub_field( 'text' );
$roha_pb_nl_placeholder = get_sub_field( 'placeholder' ) ?: 'Your email address';
$roha_pb_nl_button      = get_sub_field( 'button_label' ) ?: 'Subscribe';
$roha_pb_nl_action_url  = get_sub_field( 'action_url' );
?>
<section class="rb-newsletter">
	<div class="rb-newsletter-inner">
		<h2><?php echo wp_kses_post( $roha_pb_nl_heading ); ?></h2>
		<?php if ( $roha_pb_nl_text ) : ?>
			<p><?php echo esc_html( $roha_pb_nl_text ); ?></p>
		<?php endif; ?>
		<form class="rb-newsletter-form" action="<?php echo esc_url( $roha_pb_nl_action_url ?: '#' ); ?>" method="post">
			<input type="email" name="email" placeholder="<?php echo esc_attr( $roha_pb_nl_placeholder ); ?>" required>
			<button type="submit"><?php echo esc_html( $roha_pb_nl_button ); ?></button>
		</form>
		<?php if ( ! $roha_pb_nl_action_url ) : ?>
			<p class="rb-newsletter-note">This form isn't connected to an endpoint yet — set the Form Submit Endpoint field to make it live.</p>
		<?php endif; ?>
	</div>
</section>
