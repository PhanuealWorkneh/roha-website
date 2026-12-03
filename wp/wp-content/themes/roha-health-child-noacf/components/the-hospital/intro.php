<?php
/**
 * ========== INTRO ==========
 * Content editable on this page's edit screen, Intro tab.
 */

$roha_hospital_intro_lede    = get_field( 'hospital_intro_lede' ) ?: 'Introduction';
$roha_hospital_intro_heading = get_field( 'hospital_intro_heading' ) ?: 'A landmark hospital, engineered by a <em class="text-premium-accent">global team</em>';

$roha_hospital_intro_paragraphs = get_field( 'hospital_intro_paragraphs' );
if ( ! $roha_hospital_intro_paragraphs ) {
	$roha_hospital_intro_paragraphs = array(
		array( 'text' => 'Every part of Roha Advanced Multispecialty Hospital has been engineered as a single, integrated facility, built from the ground up around how patients, clinicians, and care teams actually move through a hospital day.' ),
		array( 'text' => 'Bringing this to life is a multinational team of architecture, engineering, and construction firms spanning South Africa, Ethiopia, and beyond — pairing international best practice in hospital design and construction with deep local expertise, resulting in a facility built to global standards.' ),
	);
}
?>
<section class="intro section">
    <div class="wrap">
        <div class="intro-inner">
            <h2><?php echo wp_kses_post( $roha_hospital_intro_lede ); ?></h2>
            <div class="intro-lede"><?php echo wp_kses_post( $roha_hospital_intro_heading ); ?></div>
            <?php foreach ( $roha_hospital_intro_paragraphs as $roha_paragraph ) : ?>
            <p><?php echo esc_html( $roha_paragraph['text'] ); ?></p>
            <?php endforeach; ?>
        </div>
    </div>
</section>
