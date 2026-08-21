<?php
/**
 * Loops the "Page Builder" flexible content field (see
 * acf-fields/page-builder-import.json) and renders each row with the
 * component partial in components/builder/ matching its layout name.
 *
 * Usage, from a page template after get_header():
 *   roha_render_page_builder();
 *
 * To add a new section type (e.g. Stats, Card Grid, Media Gallery): add a
 * layout to the "page_builder" flexible content field whose Name matches a
 * new components/builder/{name}.php partial — no changes needed here.
 */

require_once ROHA_THEME_DIR . '/components/builder/buttons.php';

if ( ! function_exists( 'roha_render_page_builder' ) ) {
	function roha_render_page_builder( $roha_field_name = 'page_builder' ) {
		if ( ! have_rows( $roha_field_name ) ) {
			return;
		}
		while ( have_rows( $roha_field_name ) ) {
			the_row();
			$roha_layout  = get_row_layout();
			$roha_partial = ROHA_THEME_DIR . '/components/builder/' . $roha_layout . '.php';
			if ( $roha_layout && file_exists( $roha_partial ) ) {
				require $roha_partial;
			}
		}
	}
}
