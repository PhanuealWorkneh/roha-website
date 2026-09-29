<?php
/**
 * ========== HERO ==========
 * Content editable on the front page's edit screen, Hero tab.
 */

$roha_hero_slides = get_field( 'hero_slides' );

if ( ! $roha_hero_slides ) {
	$roha_hero_slides = array(
		array(
			'chapter_label'     => 'Introduction',
			'heading'           => 'Roha Advanced Multi-Specialty Hospital: <em>a new chapter for healthcare in Africa.</em>',
			'subtext'           => 'Addis Ababa, Ethiopia',
			'slide_image'       => array( 'url' => ROHA_THEME_URI . '/assets/roha-images/roha_health_hero (1).jpg' ),
			'show_scroll_hint'  => true,
		),
		array(
			'chapter_label'     => 'World-Class Care',
			'heading'           => 'Setting a new benchmark for <em>specialized &amp; comprehensive care</em> in Ethiopia and beyond.',
			'subtext'           => 'Advanced care in a state-of-the-art multispecialty hospital',
			'slide_image'       => array( 'url' => ROHA_THEME_URI . '/assets/roha-images/roha_health_hero (2).jpg' ),
			'show_scroll_hint'  => false,
		),
		array(
			'chapter_label'     => 'Technology-Enabled Precision',
			'heading'           => 'Clinical excellence<br>through evidence-based practice, powered by <em class="text-yellow">advanced technology.</em>',
			'subtext'           => 'Championing advanced technology &nbsp;·&nbsp; Continuous quality enhancement',
			'slide_image'       => array( 'url' => ROHA_THEME_URI . '/assets/roha-images/roha_health_hero (3).jpg' ),
			'show_scroll_hint'  => false,
		),
		array(
			'chapter_label'     => 'Principled Healthcare',
			'heading'           => 'Delivering <br><em>trusted, compassionate, and inclusive care</em> — for every patient, every community.',
			'subtext'           => 'A holistic approach to patient care',
			'slide_image'       => array( 'url' => ROHA_THEME_URI . '/assets/roha-images/roha_health_hero (4).jpg' ),
			'show_scroll_hint'  => false,
		),
	);
}

$roha_hero_total = count( $roha_hero_slides );
?>
<div class="h-hero-wrapper" id="heroSection">
  <div class="h-hero-slider">
    <div class="h-hero-track" id="heroTrack">

      <?php foreach ( $roha_hero_slides as $roha_hero_index => $roha_slide ) :
        $roha_image_url = ! empty( $roha_slide['slide_image']['url'] ) ? $roha_slide['slide_image']['url'] : '';
        ?>
      <div class="h-hero-slide slide-bg-<?php echo (int) $roha_hero_index; ?><?php echo 0 === $roha_hero_index ? ' active' : ''; ?>" data-index="<?php echo (int) $roha_hero_index; ?>" data-label="<?php echo esc_attr( $roha_slide['chapter_label'] ); ?>">
        <div class="hero-slide-content">
          <div class="hero-chapter hero-s-in">
            <span class="hero-chapter-line"></span>
            <span class="hero-chapter-badge"><?php printf( '%02d / %02d', $roha_hero_index + 1, $roha_hero_total ); ?> &nbsp;·&nbsp; <?php echo esc_html( $roha_slide['chapter_label'] ); ?></span>
          </div>

          <h1 class="hero-s-in d1"><?php echo wp_kses_post( $roha_slide['heading'] ); ?></h1>

          <p class="hero-sub hero-s-in d2"><?php echo esc_html( $roha_slide['subtext'] ); ?></p>
        </div>

        <?php if ( $roha_image_url ) : ?>
        <div class="hero-slide-image">
          <img src="<?php echo esc_url( $roha_image_url ); ?>" alt="<?php echo esc_attr( $roha_slide['chapter_label'] ); ?>">
        </div>
        <?php endif; ?>

        <?php if ( ! empty( $roha_slide['show_scroll_hint'] ) ) : ?>
        <div class="hero-scroll-arrow hero-s-in d3">
          <div class="arr-row">
            <span></span><span></span><span></span>
          </div>
          <span>Scroll to explore</span>
        </div>
        <?php endif; ?>

        <div class="hero-deco-num"><?php printf( '%02d', $roha_hero_index + 1 ); ?></div>
      </div>
      <?php endforeach; ?>

    </div>
  </div>

  <div class="hero-down-hint" id="heroDownHint" style="opacity:0.4;">
    <div class="arr-down">
      <span></span><span></span><span></span>
    </div>
    <span>Discover More</span>
  </div>
</div>

<div class="hero-timeline" id="heroTimeline">
  <div class="hero-tl-track">
    <div class="hero-tl-fill" id="heroTlFill" style="width:0%"></div>
    <div class="hero-tl-dots" id="heroTlDots"></div>
  </div>
</div>
