<?php
/**
 * ========== CENTERS OF EXCELLENCE ==========
 * Content editable on this page's edit screen, Centers tab.
 * Each center can optionally upload its own icon image (WebP/PNG); when
 * none is uploaded, a built-in icon is used and cycles by position.
 */

$roha_services_centers_eyebrow = get_field( 'services_centers_eyebrow' ) ?: 'Centers of Excellence';
$roha_services_centers_heading = get_field( 'services_centers_heading' ) ?: 'Five centers built around the patient';
$roha_services_centers_desc    = get_field( 'services_centers_desc' ) ?: 'Each center brings together the specialists, technology, and dedicated spaces needed to treat one area of care end to end, under one roof.';

$roha_services_centers_items = get_field( 'services_centers_items' );
if ( ! $roha_services_centers_items ) {
	$roha_services_centers_items = array(
		array(
			'title'   => 'Oncology',
			'lede'    => 'A full continuum of cancer care, from early screening to complex surgical oncology.',
			'bullets' => array(
				array( 'text' => 'Routine and high-risk cancer screening to catch disease at its most treatable stage' ),
				array( 'text' => 'Nuclear medicine imaging and advanced lab &amp; pathology for fast, accurate diagnosis' ),
				array( 'text' => 'Surgical oncology and radiation therapy with LINAC (linear accelerator) &amp; targeted brachytherapy' ),
				array( 'text' => 'A dedicated chemotherapy unit with a compounding area for personalized dosing' ),
			),
		),
		array(
			'title'   => 'Cardiology',
			'lede'    => 'A regional powerhouse for both routine and life-threatening cardiac events.',
			'bullets' => array(
				array( 'text' => 'Two catheterization labs (Cath Labs) with monoplane &amp; biplane imaging for precise cardiac assessment' ),
				array( 'text' => 'Minimally invasive cardiac procedures and electrophysiology (EP) studies for diagnosing and treating irregular heart rhythms' ),
				array( 'text' => 'A Cardiac Operating Theater directly linked to the Coronary Care Unit (CCU)' ),
				array( 'text' => 'A seamless transition from surgery to intensive, specialized recovery care' ),
			),
		),
		array(
			'title'   => 'Neurology &amp; Neurosurgery',
			'lede'    => 'Advanced imaging and state-of-the-art surgical technology for the diagnosis and treatment of disorders affecting the brain, spine, and nervous system.',
			'bullets' => array(
				array( 'text' => 'A biplane cath lab for time-sensitive neuro-interventions, built around a "time is brain" model for stroke and other emergencies' ),
				array( 'text' => 'A neurosurgery theater equipped with advanced neuro-navigation tools' ),
				array( 'text' => 'Treatment for complex brain, spine &amp; nervous system conditions, including stroke, tumors &amp; chronic neurological disease' ),
				array( 'text' => 'Physical therapy and neurological rehabilitation to support long-term recovery' ),
			),
		),
		array(
			'title'   => 'Maternal &amp; Child Health',
			'lede'    => 'A dedicated floor built for safety and comfort, from routine births to advanced pediatric care.',
			'bullets' => array(
				array( 'text' => 'Advanced obstetrics &amp; high-risk pregnancy management' ),
				array( 'text' => 'Comfortable labor &amp; delivery suites with leading-edge monitoring' ),
				array( 'text' => 'General &amp; sub-specialty pediatric services in one cohesive space' ),
				array( 'text' => 'Rapid escalation to specialized clinical interventions when needed' ),
			),
		),
		array(
			'title'   => 'Orthopedics',
			'lede'    => 'Restoring mobility and relieving pain, from sports injuries to complex trauma.',
			'bullets' => array(
				array( 'text' => 'World-class care for musculoskeletal injuries &amp; degenerative conditions' ),
				array( 'text' => 'Minimally invasive arthroscopic surgery' ),
				array( 'text' => 'Joint implant &amp; replacement procedures' ),
				array( 'text' => 'Physical therapy and rehabilitation for faster recovery and long-term function' ),
			),
		),
	);
}

// Fixed icon set, cycled by card position (index % count).
$roha_services_center_icons = array(
	array(
		'bg'  => 'rgba(169,39,36,.10)',
		'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="#A92724" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="2.4"/><ellipse cx="12" cy="12" rx="9" ry="3.6"/><ellipse cx="12" cy="12" rx="9" ry="3.6" transform="rotate(60 12 12)"/><ellipse cx="12" cy="12" rx="9" ry="3.6" transform="rotate(120 12 12)"/></svg>',
	),
	array(
		'bg'  => 'rgba(255,135,57,.12)',
		'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="#FF8739" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20.5s-7.6-4.6-9.8-9C.9 8 2 4.5 5.2 3.6 7.6 3 9.9 4 12 6.5 14.1 4 16.4 3 18.8 3.6 22 4.5 23.1 8 21.8 11.5c-2.2 4.4-9.8 9-9.8 9z"/><path d="M3.5 12h3l2-3 2.5 5 2-4h3.5"/></svg>',
	),
	array(
		'bg'  => 'rgba(80,17,149,.10)',
		'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="#501195" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 4.5c-2.6 0-4.5 2-4.5 4.3 0 1-.4 1.6-1 2.2-.7.7-1 1.4-.6 2.4.4 1 1.3 1.3 1.3 2.3 0 1.4 1.1 2.3 2.4 2.3.3 1.2 1.4 2 2.7 2 .9 0 1.6-.4 2.1-1"/><path d="M15 4.5c2.6 0 4.5 2 4.5 4.3 0 1 .4 1.6 1 2.2.7.7 1 1.4.6 2.4-.4 1-1.3 1.3-1.3 2.3 0 1.4-1.1 2.3-2.4 2.3-.3 1.2-1.4 2-2.7 2-.9 0-1.6-.4-2.1-1"/><path d="M12 4.5v14"/></svg>',
	),
	array(
		'bg'  => 'rgba(0,126,118,.10)',
		'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="#007E76" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21s-6-3.7-6-8.4C3 9.8 4.8 8 7 8c1.6 0 2.5.9 3 1.7"/><circle cx="16.5" cy="6.5" r="2.5"/><path d="M13 15.5c1 .8 2.2 1.2 3.5 1.2 2.8 0 5-2.1 5-4.7 0-1.3-.5-2.4-1.4-3.3"/></svg>',
	),
	array(
		'bg'  => 'rgba(0,56,84,.10)',
		'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="#003854" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6.5 4.5a2 2 0 112.6 3l-.4.4L17 16.2l.4-.4a2 2 0 112.6 3 2 2 0 01-3-2.6l-.4.4L8.3 8.3l-.4.4a2 2 0 01-3-2.6 2 2 0 011.6-1.6z"/></svg>',
	),
);
$roha_services_icon_count = count( $roha_services_center_icons );
?>
<!-- CENTERS OF EXCELLENCE -->
<section class="services-section services-section-soft">
    <div class="wrap">
        <div class="services-sec-top">
            <h2 class="services-h2"><?php echo wp_kses_post( $roha_services_centers_eyebrow ); ?></h2>
            <div class="services-eyebrow"><?php echo esc_html( $roha_services_centers_heading ); ?></div>
            <p class="services-sec-desc"><?php echo esc_html( $roha_services_centers_desc ); ?></p>
        </div>

        <div class="services-center-grid">
            <?php foreach ( $roha_services_centers_items as $roha_center_index => $roha_center ) :
                $roha_center_icon = $roha_services_center_icons[ $roha_center_index % $roha_services_icon_count ];
                ?>
            <div class="services-center-card">
                <div class="services-center-icon" style="background:<?php echo esc_attr( $roha_center_icon['bg'] ); ?>;">
                    <?php if ( ! empty( $roha_center['icon']['url'] ) ) : ?>
                        <img src="<?php echo esc_url( $roha_center['icon']['url'] ); ?>" alt="" width="24" height="24" loading="lazy" />
                    <?php else : ?>
                        <?php echo $roha_center_icon['svg']; ?>
                    <?php endif; ?>
                </div>
                <h3 class="services-h3"><?php echo wp_kses_post( $roha_center['title'] ); ?></h3>
                <p class="services-center-lede"><?php echo esc_html( $roha_center['lede'] ); ?></p>
                <?php if ( ! empty( $roha_center['bullets'] ) ) : ?>
                <ul class="services-center-bullets">
                    <?php foreach ( $roha_center['bullets'] as $roha_bullet ) : ?>
                    <li><?php echo wp_kses_post( $roha_bullet['text'] ); ?></li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
