<?php
/**
 * Footer content (logo, brand copy, contact details, social links) is
 * editable from its own "Footer Settings" admin page instead of the
 * Customizer or a widget area. One options page + one local ACF field
 * group, used by the single unified footer.php for every page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function roha_register_footer_options_page() {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}

	acf_add_options_page( array(
		'page_title' => 'Footer Settings',
		'menu_title' => 'Footer Settings',
		'menu_slug'  => 'roha-footer-settings',
		'capability' => 'edit_theme_options',
		'icon_url'   => 'dashicons-align-center',
		'position'   => 61,
		'redirect'   => false,
	) );
}
add_action( 'acf/init', 'roha_register_footer_options_page' );

function roha_register_footer_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
		'key'      => 'group_roha_footer_settings',
		'title'    => 'Footer Settings',
		'fields'   => array(
			array(
				'key'           => 'field_roha_footer_logo',
				'name'          => 'footer_logo',
				'label'         => 'Logo',
				'type'          => 'image',
				'return_format' => 'url',
				'preview_size'  => 'medium',
			),
			array(
				'key'           => 'field_roha_footer_brand_title',
				'name'          => 'footer_brand_title',
				'label'         => 'Brand Title',
				'type'          => 'text',
				'default_value' => 'Roha Medical Campus',
			),
			array(
				'key'           => 'field_roha_footer_tagline',
				'name'          => 'footer_tagline',
				'label'         => 'Tagline',
				'type'          => 'textarea',
				'rows'          => 3,
				'default_value' => 'An integrated health campus under development in Addis Ababa, Ethiopia — built for the continent.',
			),
			array(
				'key'          => 'field_roha_footer_contact_details',
				'name'         => 'footer_contact_details',
				'label'        => 'Contact Details',
				'type'         => 'repeater',
				'instructions' => 'Add as many addresses, phone numbers, or email addresses as needed. Each renders on its own line; Phone and Email automatically become tel:/mailto: links.',
				'layout'       => 'table',
				'button_label' => 'Add Contact Detail',
				'sub_fields'   => array(
					array(
						'key'           => 'field_roha_footer_contact_type',
						'name'          => 'type',
						'label'         => 'Type',
						'type'          => 'select',
						'choices'       => array(
							'address' => 'Address',
							'phone'   => 'Phone',
							'email'   => 'Email',
						),
						'default_value' => 'address',
						'allow_null'    => 0,
						'wrapper'       => array( 'width' => '25' ),
					),
					array(
						'key'     => 'field_roha_footer_contact_value',
						'name'    => 'value',
						'label'   => 'Value',
						'type'    => 'text',
						'wrapper' => array( 'width' => '75' ),
					),
				),
			),
			array(
				'key'           => 'field_roha_footer_copyright',
				'name'          => 'footer_copyright',
				'label'         => 'Copyright Name',
				'type'          => 'text',
				'instructions'  => 'Shown as "© {year} {this}. All rights reserved." at the bottom of the footer.',
				'default_value' => 'Roha Health',
			),
			array(
				'key'          => 'field_roha_footer_social_links',
				'name'         => 'footer_social_links',
				'label'        => 'Social Media Links',
				'type'         => 'repeater',
				'instructions' => 'Add, remove, and reorder social icons freely. "Icon Class" is a Font Awesome class, e.g. fa-brands fa-tiktok.',
				'layout'       => 'table',
				'button_label' => 'Add Social Link',
				'sub_fields'   => array(
					array(
						'key'         => 'field_roha_footer_social_icon',
						'name'        => 'icon_class',
						'label'       => 'Icon Class',
						'type'        => 'text',
						'placeholder' => 'fa-brands fa-tiktok',
						'wrapper'     => array( 'width' => '40' ),
					),
					array(
						'key'          => 'field_roha_footer_social_label',
						'name'         => 'label',
						'label'        => 'Label',
						'type'         => 'text',
						'instructions' => 'For accessibility, e.g. TikTok.',
						'placeholder'  => 'TikTok',
						'wrapper'      => array( 'width' => '30' ),
					),
					array(
						'key'     => 'field_roha_footer_social_url',
						'name'    => 'url',
						'label'   => 'URL',
						'type'    => 'url',
						'wrapper' => array( 'width' => '30' ),
					),
				),
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'options_page',
					'operator' => '==',
					'value'    => 'roha-footer-settings',
				),
			),
		),
	) );
}
add_action( 'acf/init', 'roha_register_footer_acf_fields' );

/**
 * A Contact Details row's href: tel:/mailto: for Phone/Email, no link for
 * Address (or any other type).
 */
function roha_footer_contact_href( $type, $value ) {
	if ( 'phone' === $type ) {
		return 'tel:' . preg_replace( '/[^0-9+]/', '', $value );
	}
	if ( 'email' === $type ) {
		return 'mailto:' . $value;
	}
	return '';
}
