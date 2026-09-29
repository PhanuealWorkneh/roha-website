<?php
/**
 * ========== PAGE BUILDER: FAQ / ACCORDION ==========
 * One row of the page builder flexible content field, layout "faq".
 * Rendered by roha_render_page_builder() in render.php.
 */

$roha_pb_faq_eyebrow = get_sub_field( 'eyebrow' );
$roha_pb_faq_heading = get_sub_field( 'heading' );
$roha_pb_faq_image   = get_sub_field( 'image' );
$roha_pb_faq_items   = get_sub_field( 'items' );
$roha_pb_faq_uid     = 'rbFaq' . wp_unique_id();
?>
<?php if ( $roha_pb_faq_items ) : ?>
<section class="rb-faq<?php echo ! empty( $roha_pb_faq_image['url'] ) ? ' rb-faq--with-image' : ''; ?>" id="<?php echo esc_attr( $roha_pb_faq_uid ); ?>">
	<div class="rb-faq-inner">
		<?php if ( ! empty( $roha_pb_faq_image['url'] ) ) : ?>
			<div class="rb-faq-visual">
				<img src="<?php echo esc_url( $roha_pb_faq_image['url'] ); ?>" alt="<?php echo esc_attr( $roha_pb_faq_image['alt'] ?? '' ); ?>">
			</div>
		<?php endif; ?>
		<div class="rb-faq-content">
			<?php if ( $roha_pb_faq_eyebrow ) : ?><div class="rb-tag"><?php echo esc_html( $roha_pb_faq_eyebrow ); ?></div><?php endif; ?>
			<?php if ( $roha_pb_faq_heading ) : ?><h2><?php echo esc_html( $roha_pb_faq_heading ); ?></h2><?php endif; ?>
			<div class="rb-faq-list">
				<?php foreach ( $roha_pb_faq_items as $roha_faq_index => $roha_faq ) : ?>
					<div class="rb-faq-item">
						<button type="button" class="rb-faq-question" aria-expanded="false">
							<span><?php echo esc_html( $roha_faq['question'] ); ?></span>
							<span class="rb-faq-toggle" aria-hidden="true"></span>
						</button>
						<div class="rb-faq-answer">
							<p><?php echo wp_kses_post( $roha_faq['answer'] ); ?></p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
<script>
(function () {
	var root = document.getElementById('<?php echo esc_js( $roha_pb_faq_uid ); ?>');
	if ( ! root ) return;
	root.querySelectorAll('.rb-faq-question').forEach(function (button) {
		button.addEventListener('click', function () {
			var item = button.closest('.rb-faq-item');
			var isOpen = item.classList.contains('rb-faq-item--open');
			root.querySelectorAll('.rb-faq-item--open').forEach(function (openItem) {
				openItem.classList.remove('rb-faq-item--open');
				openItem.querySelector('.rb-faq-question').setAttribute('aria-expanded', 'false');
			});
			if ( ! isOpen ) {
				item.classList.add('rb-faq-item--open');
				button.setAttribute('aria-expanded', 'true');
			}
		});
	});
})();
</script>
<?php endif; ?>
