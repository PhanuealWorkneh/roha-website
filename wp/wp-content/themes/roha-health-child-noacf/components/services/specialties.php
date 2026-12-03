<?php
/**
 * ========== CLINICAL SPECIALTIES ==========
 * Content editable on this page's edit screen, Specialties tab.
 * The list below is the fallback used when the Specialty Groups repeater is empty.
 */

$roha_services_specialties_eyebrow = get_field( 'services_specialties_eyebrow' ) ?: 'Clinical Specialties';
$roha_services_specialties_heading = get_field( 'services_specialties_heading' ) ?: 'Broad specialist expertise across the continuum of care';
$roha_services_specialties_desc    = get_field( 'services_specialties_desc' ) ?: "Roha will offer more than 40 specialties, from medicine and surgery to women's and children's health, emergency care, diagnostics and rehabilitation. Nine operating theaters will support our surgical specialties, with procedures ranging from minimally invasive to complex open surgery. Working as one multidisciplinary team, our specialists will diagnose, treat and care for patients in one place.";

// 'span' is the card width on the 6-column desktop grid.
$roha_services_specialties_groups = array(
	array(
		'title' => 'Medical specialties',
		'span'  => 3,
		'items' => array(
			'Internal Medicine', 'Cardiology', 'Interventional Cardiology', 'Dermatology', 'Endocrinology',
			'Gastroenterology', 'Hematology', 'Infectious Disease', 'Nephrology', 'Neurology', 'Oncology',
			'Radiation Oncology', 'Psychiatry', 'Pulmonology', 'Rheumatology',
		),
	),
	array(
		'title' => 'Surgical specialties',
		'span'  => 3,
		'items' => array(
			'General Surgery', 'Gastrointestinal Surgery', 'Hepatobiliary (HPB) Surgery', 'Colorectal Surgery',
			'Bariatric Surgery', 'Breast Surgery', 'Endocrine Surgery', 'Head and Neck Surgery',
			'Cardiothoracic Surgery', 'Open-Heart Surgery', 'Vascular Surgery', 'Neurosurgery', 'Spine Surgery',
			'Orthopedic Surgery and Arthroplasty', 'Trauma Surgery', 'Plastic and Reconstructive Surgery',
			'Urology', 'Transplant Surgery', 'Surgical Oncology', 'Ophthalmology', 'ENT',
		),
	),
	array(
		'title' => "Women's health",
		'span'  => 2,
		'items' => array( 'Obstetrics and Gynecology', 'Gynecologic Oncology', 'Urogynecology' ),
	),
	array(
		'title'     => "Children's health",
		'span'      => 4,
		'items'     => array( 'Neonatology', 'General Pediatrics', 'Pediatric Surgery' ),
		'sub_title' => 'Pediatric subspecialties',
		'sub_items' => array(
			'Cardiology', 'Endocrinology', 'Gastroenterology', 'Hemato-oncology', 'Nephrology', 'ENT',
			'Infectious Disease', 'Neurology',
		),
	),
	array(
		'title' => 'Critical care and support',
		'span'  => 2,
		'items' => array( 'Emergency and Critical Care Medicine', 'Anesthesiology', 'Physical Therapy and Rehabilitation' ),
	),
	array(
		'title' => 'Diagnostics and imaging',
		'span'  => 2,
		'items' => array( 'Radiology', 'Interventional Radiology', 'Nuclear Medicine', 'Pathology', 'Laboratory' ),
	),
	array(
		'title' => 'Dental and oral health',
		'span'  => 2,
		'items' => array( 'Dental', 'Oral and Maxillofacial Surgery' ),
	),
);

// ACF rows store specialties as [ 'label' => ... ] sub-rows; flatten them to match the fallback shape.
$roha_services_specialties_acf_groups = get_field( 'services_specialties_groups' );
if ( is_array( $roha_services_specialties_acf_groups ) && $roha_services_specialties_acf_groups ) {
	$roha_services_specialties_groups = array_map(
		function ( $roha_row ) {
			$roha_labels = function ( $roha_rows ) {
				return array_values( array_filter( wp_list_pluck( (array) $roha_rows, 'label' ) ) );
			};
			return array(
				'title'     => $roha_row['title'],
				'span'      => $roha_row['span'] ?: 2,
				'items'     => $roha_labels( $roha_row['items'] ),
				'sub_title' => $roha_row['sub_title'],
				'sub_items' => $roha_labels( $roha_row['sub_items'] ),
			);
		},
		$roha_services_specialties_acf_groups
	);
}
?>
<!-- CLINICAL SPECIALTIES -->
<section class="services-section services-section-dark">
    <div class="wrap">
        <div class="services-sec-top">
            <h2 class="services-h2"><?php echo wp_kses_post( $roha_services_specialties_eyebrow ); ?></h2>
            <div class="services-eyebrow"><?php echo esc_html( $roha_services_specialties_heading ); ?></div>
            <p class="services-sec-desc"><?php echo esc_html( $roha_services_specialties_desc ); ?></p>
        </div>
        <div class="services-spec-grid">
            <?php foreach ( $roha_services_specialties_groups as $roha_group ) :
                $roha_sub_items = isset( $roha_group['sub_items'] ) ? $roha_group['sub_items'] : array();
                $roha_count     = count( $roha_group['items'] ) + count( $roha_sub_items );
            ?>
            <div class="services-spec-card services-spec-span-<?php echo (int) $roha_group['span']; ?>">
                <div class="services-spec-head">
                    <h3 class="services-spec-title"><?php echo esc_html( $roha_group['title'] ); ?></h3>
                    <span class="services-spec-count"><?php echo (int) $roha_count; ?></span>
                </div>
                <div class="services-tag-grid">
                    <?php foreach ( $roha_group['items'] as $roha_item ) : ?>
                    <span class="services-tag"><?php echo esc_html( $roha_item ); ?></span>
                    <?php endforeach; ?>
                </div>
                <?php if ( $roha_sub_items ) : ?>
                <div class="services-spec-sub">
                    <?php if ( ! empty( $roha_group['sub_title'] ) ) : ?>
                    <div class="services-spec-sub-title"><?php echo esc_html( $roha_group['sub_title'] ); ?></div>
                    <?php endif; ?>
                    <div class="services-tag-grid">
                        <?php foreach ( $roha_sub_items as $roha_item ) : ?>
                        <span class="services-tag services-tag-sm"><?php echo esc_html( $roha_item ); ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
