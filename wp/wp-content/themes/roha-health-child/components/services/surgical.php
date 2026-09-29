<?php
/**
 * ========== SURGICAL SPECIALTIES ==========
 * Content editable on this page's edit screen, Surgical tab.
 */

$roha_services_surgical_eyebrow = get_field( 'services_surgical_eyebrow' ) ?: 'Surgical Specialties';
$roha_services_surgical_heading = get_field( 'services_surgical_heading' ) ?: 'Nine operating theaters. One integrated surgical program.';
$roha_services_surgical_desc    = get_field( 'services_surgical_desc' ) ?: 'From minimally invasive procedures to complex open surgeries, our 14 operating theaters support a full spectrum of surgical specialties.';

$roha_services_surgical_tags = get_field( 'services_surgical_tags' );
if ( ! $roha_services_surgical_tags ) {
	$roha_services_surgical_labels = array(
		'Bariatric Surgery', 'Breast Surgery', 'Cardiothoracic Surgery', 'Colorectal Surgery', 'Endocrine Surgery',
		'ENT (Otolaryngology)', 'General Surgery', 'Gynecologic Oncology', 'Head &amp; Neck Surgery',
		'Hepatobiliary (HPB) Surgery', 'Neurosurgery', 'Obstetrics and Gynecology', 'Open Heart Surgery',
		'Ophthalmology', 'Oral and Maxillofacial Surgery', 'Orthopedic Surgery', 'Plastic and Reconstructive Surgery',
		'Spine Surgery', 'Surgical Oncology', 'Transplant Surgery', 'Trauma Surgery', 'Urology', 'Urogynecology',
		'Vascular Surgery',
	);
	$roha_services_surgical_tags   = array_map(
		function ( $roha_label ) {
			return array( 'label' => $roha_label );
		},
		$roha_services_surgical_labels
	);
}
?>
<!-- SURGICAL SPECIALTIES -->
<section class="services-section services-section-soft">
    <div class="wrap">
        <div class="services-sec-top">
            <h2 class="services-h2"><?php echo wp_kses_post( $roha_services_surgical_eyebrow ); ?></h2>
            <div class="services-eyebrow"><?php echo esc_html( $roha_services_surgical_heading ); ?></div>
            <p class="services-sec-desc"><?php echo esc_html( $roha_services_surgical_desc ); ?></p>
        </div>
        <div class="services-tag-grid">
            <?php foreach ( $roha_services_surgical_tags as $roha_tag ) : ?>
            <span class="services-tag services-tag-alt"><?php echo wp_kses_post( $roha_tag['label'] ); ?></span>
            <?php endforeach; ?>
        </div>
    </div>
</section>
