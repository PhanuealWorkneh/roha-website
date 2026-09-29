<?php
/**
 * ========== WHY WORK AT ROHA ==========
 * Content editable on this page's edit screen, Why Roha tab.
 * Icons are fixed in code and cycle by position — only the text is editable.
 */

$roha_career_why_eyebrow = get_field( 'career_why_eyebrow' ) ?: 'Why Roha';
$roha_career_why_heading = get_field( 'career_why_heading' ) ?: 'Why work at Roha Medical Campus';

$roha_career_why_items = get_field( 'career_why_items' );
if ( ! $roha_career_why_items ) {
	$roha_career_why_items = array(
		array(
			'title'       => 'Work in Ethiopia\'s most advanced hospital',
			'description' => 'Roha Advanced Multispecialty Hospital is designed to international standards — state-of-the-art equipment, electronic health records, 12 dedicated centres of excellence, and the infrastructure to handle the most complex cases on the continent. We are targeting three international accreditations at opening and are already Ethiopia\'s first IFC EDGE-certified healthcare facility.',
		),
		array(
			'title'       => 'Stay home. Build your career.',
			'description' => 'For too long, Ethiopian medical professionals have had to leave the continent to access the training, technology, and career growth they deserve. Roha changes that. The procedures, the specialties, the international partnerships, and the professional development you would find abroad — all of it, in Addis Ababa. This is your opportunity to build a world-class career without leaving home.',
		),
		array(
			'title'       => 'Grow without a ceiling',
			'description' => 'Roha is building one of the strongest clinical training environments in Africa — structured mentorship with international partners, a dedicated research and innovation hub, and support for publication and conference participation. Our goal is a predominantly Ethiopian medical leadership team within five years of opening. The team we hire today is the leadership of tomorrow.',
		),
		array(
			'title'       => 'Do work that genuinely matters',
			'description' => 'Up to 20% of our patients will be referred from the public sector and treated at government insurance rates, with further discounts for those who need them most. At Roha you will practise at the intersection of clinical excellence and real social impact — delivering care to patients who have never had access to this standard of treatment before, in a workplace committed to dignity, equity, and sustainability.',
		),
	);
}

// Fixed icon set, cycled by card position (index % count).
$roha_career_why_icons     = array( 'fa-hospital', 'fa-house-chimney-medical', 'fa-arrow-trend-up', 'fa-hand-holding-heart' );
$roha_career_why_icon_count = count( $roha_career_why_icons );
?>
<!-- WHY WORK AT ROHA -->
<section class="career-section career-section-soft">
    <div class="career-wrap">
        <div class="career-section-head">
            <div class="career-eyebrow"><?php echo esc_html( $roha_career_why_eyebrow ); ?></div>
            <h2><?php echo esc_html( $roha_career_why_heading ); ?></h2>
        </div>
        <div class="career-why-grid">
            <?php foreach ( $roha_career_why_items as $roha_why_index => $roha_why_item ) :
                $roha_why_icon = $roha_career_why_icons[ $roha_why_index % $roha_career_why_icon_count ];
                ?>
            <div class="career-why-card">
                <!-- <div class="career-why-icon"><i class="fa-solid <?php // echo esc_attr( $roha_why_icon ); ?>"></i></div> -->
                <h3><?php echo wp_kses_post( $roha_why_item['title'] ); ?></h3>
                <p><?php echo esc_html( $roha_why_item['description'] ); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
