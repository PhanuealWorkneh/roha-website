<?php
/**
 * ========== THE HOSPITAL / OUR PRINCIPLES ==========
 * Content editable on the front page's edit screen, Hospital Principles tab.
 */

$roha_principles_chapter_number = get_field( 'principles_chapter_number' ) ?: '02';
$roha_principles_chapter_title  = get_field( 'principles_chapter_title' ) ?: 'Our Principles';
$roha_principles_chapter_label  = get_field( 'principles_chapter_label' ) ?: 'Planned and designed in every dimension for <em>complete healing</em>';

$roha_principles = get_field( 'principles_items' );

if ( ! $roha_principles ) {
	$roha_principles = array(
		array(
			'title'       => 'Patient-Centered Design',
			'description' => "Every space, system, and touchpoint is designed around the patient's comfort, dignity, and journey — from arrival to recovery.",
		),
		array(
			'title'       => 'Clinical Excellence',
			'description' => 'Pursuing rigorous, evidence-based medicine and international accreditation, so every diagnosis and procedure meets global standards of quality and safety.',
		),
		array(
			'title'       => 'Compassionate Care',
			'description' => "Delivering respectful, personalized care that puts every patient's safety, comfort, and wellbeing first, at every stage of treatment.",
		),
		array(
			'title'       => 'Sustainable Infrastructure',
			'description' => 'Advanced waste management and clean-energy systems engineered for local impact and global green standards.',
		),
		array(
			'title'       => 'Gender-Transformative Care',
			'description' => 'Building an equitable environment for staff and patients alike, and addressing gender-related disparities in health outcomes.',
		),
		array(
			'title'       => 'Integrity &amp; Trust',
			'description' => 'Upholding the highest ethical standards in every practice, to build lasting trust with our patients, partners, and community.',
		),
	);
}

$roha_fade_delays = array( '', ' fade-up-delay-1', ' fade-up-delay-2' );
?>
<!-- ========== CHAPTER BREAK 2 ========== -->
<div class="chapter-break pb-1" style="border-bottom: 0px !important;">
  <div class="chapter-break-number"><?php echo esc_html( $roha_principles_chapter_number ); ?></div>

  <div class="chapter-break-text">
    <div class="chapter-break-title"><?php echo esc_html( $roha_principles_chapter_title ); ?></div>
    <div class="chapter-break-label"><?php echo wp_kses_post( $roha_principles_chapter_label ); ?></div>
  </div>
</div>

<!-- ========== THE HOSPITAL / OUR PRINCIPLES ========== -->
<section class="building bg-cream pt-5" id="building">
  <div class="features-grid">
    <?php foreach ( $roha_principles as $roha_principle_index => $roha_principle ) : ?>
    <div class="feature-cell fade-up<?php echo esc_attr( $roha_fade_delays[ $roha_principle_index % 3 ] ); ?>">
      <div class="feature-icon">
       <i class="<?php echo esc_html( $roha_principle['icon'] ); ?>"></i>
      </div>
        
      <h3><?php echo wp_kses_post( $roha_principle['title'] ); ?></h3>

      <p><?php echo esc_html( $roha_principle['description'] ); ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</section>
