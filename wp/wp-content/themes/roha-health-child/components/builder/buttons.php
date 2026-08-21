<?php
/**
 * Shared button renderer for Page Builder components (Hero, CTA, ...).
 * Expects an ACF repeater value: rows of { link: [title,url,target], style }.
 */

if ( ! function_exists( 'roha_render_builder_buttons' ) ) {
	function roha_render_builder_buttons( $roha_buttons ) {
		if ( empty( $roha_buttons ) || ! is_array( $roha_buttons ) ) {
			return;
		}
		?>
		<div class="rb-buttons">
			<?php foreach ( $roha_buttons as $roha_button ) :
				$roha_link = ! empty( $roha_button['link'] ) ? $roha_button['link'] : array();
				if ( empty( $roha_link['url'] ) ) {
					continue;
				}
				$roha_style = ! empty( $roha_button['style'] ) ? $roha_button['style'] : 'primary';
				?>
				<a class="rb-btn rb-btn--<?php echo esc_attr( $roha_style ); ?>"
					href="<?php echo esc_url( $roha_link['url'] ); ?>"
					<?php echo '_blank' === ( $roha_link['target'] ?? '' ) ? 'target="_blank" rel="noopener"' : ''; ?>>
					<?php echo esc_html( $roha_link['title'] ?? '' ); ?>
				</a>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
