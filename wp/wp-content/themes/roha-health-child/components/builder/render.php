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

/**
 * Renders a single row (by position) of a Page Builder flexible content
 * field, instead of the whole thing — used so a page's own "Section Order"
 * field (see roha_register_page_builder_row_picker() below) can slot one
 * specific component in among its fixed sections, rather than always
 * dropping in the entire Page Components block at once.
 *
 * $roha_target_index is 0-based, matching the row's position in the field
 * as saved — the same order shown in the Page Components panel and the one
 * roha_page_builder_layout_labels() numbers choices against. An
 * out-of-range index (e.g. the referenced component was later deleted)
 * simply renders nothing.
 */
if ( ! function_exists( 'roha_render_page_builder_row' ) ) {
	function roha_render_page_builder_row( $roha_field_name, $roha_target_index ) {
		if ( ! have_rows( $roha_field_name ) ) {
			return;
		}
		// Deliberately runs the loop to its natural end (every row gets
		// the_row()'d) rather than break-ing once the target is found:
		// have_rows()/the_row() keep an internal loop stack per field that
		// only gets popped when have_rows() is allowed to return false on
		// its own. Breaking early leaves that stack entry open, so a second
		// call to this function for the same field later in the same
		// request (e.g. two different Page Components picked into one
		// page's Section Order) silently fails to render.
		$roha_index = 0;
		while ( have_rows( $roha_field_name ) ) {
			the_row();
			if ( $roha_index === $roha_target_index ) {
				$roha_layout  = get_row_layout();
				$roha_partial = ROHA_THEME_DIR . '/components/builder/' . $roha_layout . '.php';
				if ( $roha_layout && file_exists( $roha_partial ) ) {
					require $roha_partial;
				}
			}
			$roha_index++;
		}
	}
}

/**
 * Renders a page's fixed sections in whatever order (and on/off state) its
 * own "Section Order" repeater specifies, with "builder" / "builder_<N>"
 * rows dispatching into that page's Page Builder Components field instead
 * of a static partial. Shared by every page template that offers this
 * pattern, so the dispatch logic (and any future fix to it) lives in one
 * place rather than being copy-pasted per page.
 *
 * $roha_order_field_name : the page's own order repeater field name, e.g.
 *                           "services_sections_order".
 * $roha_partials         : [ section_value => partial path relative to the
 *                           theme root ], e.g.
 *                           [ 'hero' => '/components/services/hero.php' ].
 * $roha_defaults         : fallback order used before the field's ever been
 *                           saved — same shape as the field's rows, e.g.
 *                           [ [ 'section' => 'hero', 'enabled' => true ], ... ].
 * $roha_builder_field    : the page's own Page Builder Components field
 *                           name (defaults to "page_builder_v2").
 */
if ( ! function_exists( 'roha_render_ordered_sections' ) ) {
	function roha_render_ordered_sections( $roha_order_field_name, array $roha_partials, array $roha_defaults = array(), $roha_builder_field = 'page_builder_v2' ) {
		$roha_sections = get_field( $roha_order_field_name );
		if ( ! $roha_sections ) {
			$roha_sections = $roha_defaults;
		}

		foreach ( $roha_sections as $roha_section ) {
			if ( empty( $roha_section['enabled'] ) || empty( $roha_section['section'] ) ) {
				continue;
			}
			$roha_section_key = $roha_section['section'];

			if ( 'builder' === $roha_section_key ) {
				roha_render_page_builder( $roha_builder_field );
				continue;
			}

			if ( preg_match( '/^builder_(\d+)$/', $roha_section_key, $roha_builder_match ) ) {
				roha_render_page_builder_row( $roha_builder_field, (int) $roha_builder_match[1] );
				continue;
			}

			if ( ! empty( $roha_partials[ $roha_section_key ] ) ) {
				require ROHA_THEME_DIR . $roha_partials[ $roha_section_key ];
			}
		}
	}
}

/**
 * Layout name => label map for a Page Builder flexible content field (e.g.
 * "hero" => "Hero"), read straight from the field's own ACF definition so
 * it never drifts out of sync with the real layout list. Cached per field
 * key for the request.
 */
if ( ! function_exists( 'roha_page_builder_layout_labels' ) ) {
	function roha_page_builder_layout_labels( $roha_field_key = 'field_roha_pbv2' ) {
		static $roha_cache = array();
		if ( isset( $roha_cache[ $roha_field_key ] ) ) {
			return $roha_cache[ $roha_field_key ];
		}
		$roha_labels = array();
		if ( function_exists( 'acf_get_field' ) ) {
			$roha_field = acf_get_field( $roha_field_key );
			if ( $roha_field && ! empty( $roha_field['layouts'] ) ) {
				foreach ( $roha_field['layouts'] as $roha_layout ) {
					$roha_labels[ $roha_layout['name'] ] = $roha_layout['label'];
				}
			}
		}
		$roha_cache[ $roha_field_key ] = $roha_labels;
		return $roha_labels;
	}
}

/**
 * Lets a page's own "Section Order" select field (e.g. Services'
 * field_roha_services_section_key) offer each component already added to
 * that page's Page Builder field as its own choice — "1. Hero", "2. Stats",
 * etc. — alongside that page's fixed sections, so editors can slot a single
 * custom component in anywhere among them instead of only inserting the
 * whole Page Components block at once.
 *
 * Choices are read from the saved field value, so a component only shows up
 * here after it's been added under Page Components and the page has been
 * saved once. Call this from functions.php, once per select field that
 * should offer it:
 *   roha_register_page_builder_row_picker( 'field_roha_services_section_key' );
 *
 * The page template then dispatches the chosen value (see page-services.php)
 * — a plain "builder" choice still renders the whole field via
 * roha_render_page_builder(), while a "builder_<index>" choice renders just
 * that row via roha_render_page_builder_row().
 */
if ( ! function_exists( 'roha_register_page_builder_row_picker' ) ) {
	function roha_register_page_builder_row_picker( $roha_select_field_key, $roha_pb_field_name = 'page_builder_v2', $roha_pb_field_key = 'field_roha_pbv2' ) {
		add_filter(
			'acf/load_field/key=' . $roha_select_field_key,
			function ( $roha_field ) use ( $roha_pb_field_name, $roha_pb_field_key ) {
				$roha_post_id = function_exists( 'acf_get_valid_post_id' ) ? acf_get_valid_post_id() : 0;
				if ( ! $roha_post_id ) {
					return $roha_field;
				}
				$roha_rows = get_field( $roha_pb_field_name, $roha_post_id );
				if ( ! $roha_rows ) {
					return $roha_field;
				}
				$roha_labels = roha_page_builder_layout_labels( $roha_pb_field_key );
				foreach ( $roha_rows as $roha_index => $roha_row ) {
					$roha_layout_name  = $roha_row['acf_fc_layout'] ?? '';
					$roha_layout_label = $roha_labels[ $roha_layout_name ] ?? ucfirst( str_replace( '_', ' ', $roha_layout_name ) );
					$roha_field['choices'][ 'builder_' . $roha_index ] = sprintf( '%d. %s (Page Component)', $roha_index + 1, $roha_layout_label );
				}
				return $roha_field;
			}
		);
	}
}
