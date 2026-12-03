<?php
/**
 * ========== MISSION ==========
 * Content editable on the front page's edit screen, Mission tab.
 */

$roha_mission_defaults = array(
	'chapter_number'         => '01',
	'chapter_title'          => 'The Story <em>Begins</em>',
	'chapter_label'          => 'Where vision meets <em>purpose</em>',
	'eyebrow'                => 'Our Mission',
	'heading'                => 'Redefining healthcare <br>in <em class="text-yellow">Africa</em>',
	'body_text_1'            => "Roha Health's Advanced Multispecialty Hospital is an integrated health facility in the heart of Addis Ababa. We are setting a new benchmark for healthcare in Africa — delivering global standards in patient care through exceptional medical expertise, world-class facilities, and a commitment to continuous improvement.",
	'pull_quote'             => 'A hospital that heals the patient, the community, and the planet.',
	'pull_quote_name'        => '',
	'pull_quote_role'        => '',
	'body_text_2'            => 'When complete, our hospital will advance healthcare in Africa by providing compassionate, accessible, and efficient care while strengthening medical expertise and creating lasting impact through innovation, mutual respect, and community investment.',
	'cta_label'              => 'Explore the hospital →',
	'cta_link'               => '#building',
	'visual_quote'           => "Bringing global standards of medicine to Addis Ababa, rooted in a deep understanding of our community's needs",
	'visual_quote_name'      => '',
	'visual_quote_role'      => '',
	'visual_accent_heading'  => '3 International accreditations targeted at opening',
);

$roha_mission = wp_parse_args(
	array_filter(
		array(
			'chapter_number'        => get_field( 'mission_chapter_number' ),
			'chapter_title'         => get_field( 'mission_chapter_title' ),
			'chapter_label'         => get_field( 'mission_chapter_label' ),
			'eyebrow'               => get_field( 'mission_eyebrow' ),
			'heading'               => get_field( 'mission_heading' ),
			'body_text_1'           => get_field( 'mission_body_text_1' ),
			'pull_quote'            => get_field( 'mission_pull_quote' ),
			'pull_quote_name'       => get_field( 'mission_pull_quote_name' ),
			'pull_quote_role'       => get_field( 'mission_pull_quote_role' ),
			'body_text_2'           => get_field( 'mission_body_text_2' ),
			'cta_label'             => get_field( 'mission_cta_label' ),
			'cta_link'              => get_field( 'mission_cta_link' ),
			'visual_quote'          => get_field( 'mission_visual_quote' ),
			'visual_quote_name'     => get_field( 'mission_visual_quote_name' ),
			'visual_quote_role'     => get_field( 'mission_visual_quote_role' ),
			'visual_accent_heading' => get_field( 'mission_visual_accent_heading' ),
		)
	),
	$roha_mission_defaults
);
?>
<!-- ========== CHAPTER BREAK 1 ========== -->
<div class="chapter-break">
  <div class="chapter-break-number"><?php echo esc_html( $roha_mission['chapter_number'] ); ?></div>
  <div class="chapter-break-text">
    <div class="chapter-break-title"><?php echo wp_kses_post( $roha_mission['chapter_title'] ); ?></div>
    <div class="chapter-break-label"><?php echo wp_kses_post( $roha_mission['chapter_label'] ); ?></div>
  </div>
</div>

<!-- ========== MISSION ========== -->
<section class="mission" id="mission">
  <div class="mission-inner">
    <div>
      <div class="section-eyebrow fade-up"><?php echo esc_html( $roha_mission['eyebrow'] ); ?></div>
      <h2 class="fade-up"><?php echo wp_kses_post( $roha_mission['heading'] ); ?></h2>
      <p class="mission-text-body fade-up"><?php echo esc_html( $roha_mission['body_text_1'] ); ?></p>
      <blockquote class="pull-quote fade-up">
        "<?php echo esc_html( $roha_mission['pull_quote'] ); ?>"
        <?php if ( $roha_mission['pull_quote_name'] || $roha_mission['pull_quote_role'] ) : ?>
          <div class="pull-quote-attribution">
            <?php if ( $roha_mission['pull_quote_name'] ) : ?><span class="pull-quote-name"><?php echo esc_html( $roha_mission['pull_quote_name'] ); ?></span><?php endif; ?>
            <?php if ( $roha_mission['pull_quote_role'] ) : ?><span class="pull-quote-role"><?php echo esc_html( $roha_mission['pull_quote_role'] ); ?></span><?php endif; ?>
          </div>
        <?php endif; ?>
      </blockquote>
      <p class="mission-text-body fade-up"><?php echo esc_html( $roha_mission['body_text_2'] ); ?></p>
      <a href="<?php echo esc_url( $roha_mission['cta_link'] ); ?>" class="btn-primary fade-up"><?php echo esc_html( $roha_mission['cta_label'] ); ?></a>
    </div>
    <div class="mission-visual fade-up">
      <div class="mission-card large">
        <div>
          <blockquote>"<?php echo esc_html( $roha_mission['visual_quote'] ); ?>"</blockquote>
          <?php if ( $roha_mission['visual_quote_name'] || $roha_mission['visual_quote_role'] ) : ?>
            <div class="mission-quote-attribution">
              <?php if ( $roha_mission['visual_quote_name'] ) : ?><span class="mission-quote-name text-yellow"><?php echo esc_html( $roha_mission['visual_quote_name'] ); ?></span><?php endif; ?>
              <?php if ( $roha_mission['visual_quote_role'] ) : ?><span class="mission-quote-role"><?php echo esc_html( $roha_mission['visual_quote_role'] ); ?></span><?php endif; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
      <div class="mission-card accent d-none">
        <h4><?php echo esc_html( $roha_mission['visual_accent_heading'] ); ?></h4>
      </div>
    </div>
  </div>
</section>
