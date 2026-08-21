<?php
/**
 * ========== ESG / THE COMMITMENT ==========
 * Content editable on the front page's edit screen, ESG & Commitment tab.
 */

$roha_esg = wp_parse_args(
	array_filter(
		array(
			'chapter_number'    => get_field( 'esg_chapter_number' ),
			'chapter_title'     => get_field( 'esg_chapter_title' ),
			'chapter_label'     => get_field( 'esg_chapter_label' ),
			'eyebrow'           => get_field( 'esg_eyebrow' ),
			'heading'           => get_field( 'esg_heading' ),
			'lead_text'         => get_field( 'esg_lead_text' ),
			'forest_badge'      => get_field( 'esg_forest_badge' ),
			'forest_title'      => get_field( 'esg_forest_title' ),
			'forest_text'       => get_field( 'esg_forest_text' ),
			'forest_link_label' => get_field( 'esg_forest_link_label' ),
			'forest_link_url'   => get_field( 'esg_forest_link_url' ),
		)
	),
	array(
		'chapter_number'    => '03',
		'chapter_title'     => 'Environmental, Social &amp; Governance <em style="color: var(--roha-accent-yellow);">(ESG)</em>',
		'chapter_label'     => 'Healthcare that creates lasting positive impact.',
		'eyebrow'           => '',
		'heading'           => 'A hospital that cares for <em class="text-yellow-cream">patients and community.</em>',
		'lead_text'         => 'Roha is dedicated to being a leading responsible healthcare provider, operating as a steward of people, nature, and systems to create a surplus of good for our patients, our communities, and the environment.',
		'forest_badge'      => 'EDGE',
		'forest_title'      => "Ethiopia's First Green Hospital",
		'forest_text'       => "Roha Health Ethiopia's Advanced Multispecialty Hospital has been awarded IFC's EDGE Design Certificate. Its environment-first design reduces energy consumption by 35%, embodied material energy by 24%, and water usage by 21% compared with conventional hospitals.",
		'forest_link_label' => 'IFC EDGE Design Certified',
		'forest_link_url'   => 'https://www.ifc.org',
	)
);

$roha_pillars = get_field( 'esg_pillars' );

if ( ! $roha_pillars ) {
	$roha_pillars = array(
		array(
			'letter'      => 'E',
			'title'       => 'Environmental',
			'description' => "We're working toward a net-zero facility by integrating water and energy-efficient technologies, advanced waste management, and biodiversity preservation through our native Miyawaki forest.",
		),
		array(
			'letter'      => 'S',
			'title'       => 'Social',
			'description' => 'We prioritize human rights and inclusion by providing safe, fair, and inclusive working conditions while fostering a diverse workforce and healthier communities.',
		),
		array(
			'letter'      => 'G',
			'title'       => 'Governance',
			'description' => 'We uphold ethical governance through transparent leadership, rigorous internal controls, and a zero-tolerance approach to fraud, bribery, and corruption.',
		),
	);
}
?>
<!-- ========== CHAPTER BREAK 3 ========== -->
<div class="chapter-break" style="background:var(--forest); border-color:rgba(255,255,255,0.06);">
  <div class="chapter-break-number" style="color:rgba(255,255,255,0.3);"><?php echo esc_html( $roha_esg['chapter_number'] ); ?></div>

  <div class="chapter-break-text">
    <div class="chapter-break-title" style="color:white;"><?php echo wp_kses_post( $roha_esg['chapter_title'] ); ?></div>
    <div class="chapter-break-label text-white opacity-75"><?php echo wp_kses_post( $roha_esg['chapter_label'] ); ?></div>
  </div>
</div>

<!-- ========== ESG ========== -->
<section class="esg" id="esg">

  <div class="esg-inner">

    <div>
      <?php if ( ! empty( $roha_esg['eyebrow'] ) ) : ?>
      <div class="section-eyebrow fade-up"><?php echo esc_html( $roha_esg['eyebrow'] ); ?></div>
      <?php endif; ?>

      <h2 class="fade-up" style="color:white;"><?php echo wp_kses_post( $roha_esg['heading'] ); ?></h2>

      <p class="lead fade-up text-white"><?php echo esc_html( $roha_esg['lead_text'] ); ?></p>

    </div>

    <div class="fade-up">
      <div class="esg-forest-card">

        <span class="tree-count"><?php echo esc_html( $roha_esg['forest_badge'] ); ?></span>

        <h3><?php echo esc_html( $roha_esg['forest_title'] ); ?></h3>

        <p class="text-white"><?php echo esc_html( $roha_esg['forest_text'] ); ?></p>

        <?php if ( ! empty( $roha_esg['forest_link_url'] ) ) : ?>
        <span class="esg-badge"><a href="<?php echo esc_url( $roha_esg['forest_link_url'] ); ?>" target="_blank"><?php echo esc_html( $roha_esg['forest_link_label'] ); ?></a></span>
        <?php endif; ?>

      </div>
    </div>

  </div>

  <div class="esg-pillars fade-up">

    <div class="d-flex">
      <?php foreach ( $roha_pillars as $roha_pillar ) : ?>
      <div class="esg-pillar">
        <span class="pillar-num"><?php echo esc_html( $roha_pillar['letter'] ); ?></span>
        <div>
          <h4><?php echo esc_html( $roha_pillar['title'] ); ?></h4>
          <p><?php echo esc_html( $roha_pillar['description'] ); ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

  </div>

</section>
