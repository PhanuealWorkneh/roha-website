<?php
/**
 * ========== SPECIALIZED DEPARTMENTS ==========
 * Content editable on this page's edit screen, Specialties tab.
 */

$roha_services_specialties_eyebrow = get_field( 'services_specialties_eyebrow' ) ?: 'Specialized Departments';
$roha_services_specialties_heading = get_field( 'services_specialties_heading' ) ?: 'Depth of expertise across every discipline';
$roha_services_specialties_desc    = get_field( 'services_specialties_desc' ) ?: 'A multidisciplinary team that will deliver expert care across more than 30 specialized departments.';

$roha_services_specialties_tags = get_field( 'services_specialties_tags' );
if ( ! $roha_services_specialties_tags ) {
	$roha_services_specialties_labels = array(
		'Anesthesiology and Intensive Care', 'Cardiology', 'Interventional Cardiology', 'Cardiothoracic Surgery',
		'Dental and Maxillofacial', 'Dermatology', 'Emergency Medicine and Critical Care', 'Endocrinology', 'ENT',
		'Fetomaternal', 'General Surgery', 'Gastroenterology', 'GI Surgery', 'Gynecologic Oncology', 'Hematology',
		'Infectious Disease', 'Internal Medicine', 'Neonatology', 'Nephrology', 'Neurology', 'Neurosurgery',
		'Nuclear Medicine', 'Obstetrics and Gynecology', 'Oncology', 'Ophthalmology', 'Orthopedics and Arthroplasty',
		'Pathology', 'Pediatric Cardiology', 'Pediatric Endocrinology', 'Pediatric Gastroenterology',
		'Pediatric Hemato-oncology', 'Pediatric Nephrology', 'Pediatric ENT', 'Pediatric Infectious Disease',
		'Pediatric Neurology', 'Pediatric Surgery', 'Physical Therapy and Rehabilitation',
		'Plastic and Reconstructive Surgery', 'Psychiatry', 'Pulmonology and Critical Care', 'Radiology',
		'Rheumatology', 'Urology', 'Vascular Surgery',
	);
	$roha_services_specialties_tags   = array_map(
		function ( $roha_label ) {
			return array( 'label' => $roha_label );
		},
		$roha_services_specialties_labels
	);
}
?>
<!-- SPECIALIZED DEPARTMENTS -->
<section class="services-section services-section-dark">
    <div class="wrap">
        <div class="services-sec-top">
            <h2 class="services-h2"><?php echo wp_kses_post( $roha_services_specialties_eyebrow ); ?></h2>
            <div class="services-eyebrow"><?php echo esc_html( $roha_services_specialties_heading ); ?></div>
            <p class="services-sec-desc"><?php echo esc_html( $roha_services_specialties_desc ); ?></p>
        </div>
        <div class="services-tag-grid">
            <?php foreach ( $roha_services_specialties_tags as $roha_tag ) : ?>
            <span class="services-tag"><?php echo esc_html( $roha_tag['label'] ); ?></span>
            <?php endforeach; ?>
        </div>
    </div>
</section>
