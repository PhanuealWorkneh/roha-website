<?php
/**
 * ========== HERO ==========
 * Content editable on this page's edit screen, Hero tab.
 */

$roha_esgpage_hero_tag      = get_field( 'esgpage_hero_tag' ) ?: 'ESG &amp; Sustainability';
$roha_esgpage_hero_heading  = get_field( 'esgpage_hero_heading' ) ?: 'Healing Lives, Sustaining Futures: Ethiopia\'s <em>First Green Hospital Ecosystem</em>.';
$roha_esgpage_hero_image    = get_field( 'esgpage_hero_image' );
$roha_esgpage_hero_image_url = ! empty( $roha_esgpage_hero_image['url'] ) ? $roha_esgpage_hero_image['url'] : ROHA_THEME_URI . '/assets/roha-images/roha_health_hero (4).jpg';
$roha_esgpage_hero_visual   = get_field( 'esgpage_hero_visual_text' ) ?: 'Miyawaki forest &amp; campus render';
?>
<!-- HERO -->
<header class="esg-hero">
    <div class="esg-hero-grid">
        <div>
            <div class="esg-hero-tag"><?php echo wp_kses_post( $roha_esgpage_hero_tag ); ?></div>
            <h1><?php echo wp_kses_post( $roha_esgpage_hero_heading ); ?></h1>
        </div>
        <div class="esg-hero-visual">
            <img src="<?php echo esc_url( $roha_esgpage_hero_image_url ); ?>" alt="<?php echo esc_attr( ! empty( $roha_esgpage_hero_image['alt'] ) ? $roha_esgpage_hero_image['alt'] : 'Roha Medical Campus exterior render' ); ?>">
            <span><?php echo wp_kses_post( $roha_esgpage_hero_visual ); ?></span>
        </div>
    </div>
</header>
