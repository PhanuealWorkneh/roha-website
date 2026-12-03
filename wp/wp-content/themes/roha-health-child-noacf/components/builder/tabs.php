<?php
/**
 * ========== PAGE BUILDER: TABS ==========
 * One row of the page builder flexible content field, layout "tabs".
 * Rendered by roha_render_page_builder() in render.php.
 */

$roha_pb_tabs_eyebrow = get_sub_field( 'eyebrow' );
$roha_pb_tabs_heading = get_sub_field( 'heading' );
$roha_pb_tabs_items   = get_sub_field( 'items' );
$roha_pb_tabs_uid     = 'rbTabs' . wp_unique_id();
?>
<?php if ( $roha_pb_tabs_items ) : ?>
<section class="rb-tabs" id="<?php echo esc_attr( $roha_pb_tabs_uid ); ?>">
	<div class="rb-tabs-inner">
		<?php if ( $roha_pb_tabs_eyebrow || $roha_pb_tabs_heading ) : ?>
			<div class="rb-tabs-head">
				<?php if ( $roha_pb_tabs_eyebrow ) : ?><div class="rb-tag"><?php echo esc_html( $roha_pb_tabs_eyebrow ); ?></div><?php endif; ?>
				<?php if ( $roha_pb_tabs_heading ) : ?><h2><?php echo esc_html( $roha_pb_tabs_heading ); ?></h2><?php endif; ?>
			</div>
		<?php endif; ?>
		<div class="rb-tabs-nav" role="tablist">
			<?php foreach ( $roha_pb_tabs_items as $roha_tab_index => $roha_tab ) : ?>
				<button type="button" class="rb-tabs-nav-btn<?php echo 0 === $roha_tab_index ? ' active' : ''; ?>" role="tab" aria-selected="<?php echo 0 === $roha_tab_index ? 'true' : 'false'; ?>" data-tab-target="<?php echo esc_attr( $roha_pb_tabs_uid . '-panel-' . $roha_tab_index ); ?>"><?php echo esc_html( $roha_tab['tab_title'] ); ?></button>
			<?php endforeach; ?>
		</div>
		<div class="rb-tabs-panels">
			<?php foreach ( $roha_pb_tabs_items as $roha_tab_index => $roha_tab ) : ?>
				<div class="rb-tabs-panel<?php echo 0 === $roha_tab_index ? ' active' : ''; ?>" id="<?php echo esc_attr( $roha_pb_tabs_uid . '-panel-' . $roha_tab_index ); ?>" role="tabpanel">
					<?php echo wp_kses_post( wpautop( $roha_tab['tab_content'] ) ); ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<script>
(function () {
	var root = document.getElementById('<?php echo esc_js( $roha_pb_tabs_uid ); ?>');
	if ( ! root ) return;
	var buttons = root.querySelectorAll('.rb-tabs-nav-btn');
	var panels = root.querySelectorAll('.rb-tabs-panel');
	buttons.forEach(function (button) {
		button.addEventListener('click', function () {
			buttons.forEach(function (b) { b.classList.remove('active'); b.setAttribute('aria-selected', 'false'); });
			panels.forEach(function (p) { p.classList.remove('active'); });
			button.classList.add('active');
			button.setAttribute('aria-selected', 'true');
			var target = document.getElementById(button.getAttribute('data-tab-target'));
			if ( target ) target.classList.add('active');
		});
	});
})();
</script>
<?php endif; ?>
