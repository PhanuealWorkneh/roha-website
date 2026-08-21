<?php
/**
 * ========== HERO ==========
 * Content editable on this page's edit screen, Hero tab.
 */

$roha_about_hero_heading  = get_field( 'about_hero_heading' ) ?: 'We are<br><span class="arh-hero-highlight">Roha.</span>';
$roha_about_hero_sub      = get_field( 'about_hero_sub' ) ?: 'A pan-African healthcare company, a responsible investment firm, and a community foundation — three institutions sharing one purpose: world-class, dignified care for every patient in Africa.';
$roha_about_hero_image    = get_field( 'about_hero_image' );
$roha_about_hero_image_url = ! empty( $roha_about_hero_image['url'] ) ? $roha_about_hero_image['url'] : ROHA_THEME_URI . '/assets/roha-images/roha_health_hero (1).jpg';
$roha_about_hero_location = get_field( 'about_hero_location' ) ?: 'Addis Ababa, Ethiopia';
?>
<!-- ASYMMETRIC HERO -->
<header class="arh-hero">
    <div class="arh-hero-grid">
        <div class="arh-hero-content">
            <h1><?php echo wp_kses_post( $roha_about_hero_heading ); ?></h1>
            <p class="arh-hero-sub"><?php echo esc_html( $roha_about_hero_sub ); ?></p>
        </div>
        <div class="arh-hero-visual">
            <img class="arh-hero-visual-img" src="<?php echo esc_url( $roha_about_hero_image_url ); ?>" alt="Roha Health Campus">
            <div class="arh-hero-visual-location"><?php echo esc_html( $roha_about_hero_location ); ?></div>
        </div>
    </div>
</header>
