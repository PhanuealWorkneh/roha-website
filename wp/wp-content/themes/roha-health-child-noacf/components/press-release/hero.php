<?php
/**
 * ========== HERO ==========
 * Content editable on this page's edit screen, Hero tab.
 */

$roha_press_hero_tag     = get_field( 'press_release_hero_tag' ) ?: 'Press Releases';
$roha_press_hero_heading = get_field( 'press_release_hero_heading' ) ?: 'Official <em>announcements</em>';
$roha_press_hero_sub     = get_field( 'press_release_hero_sub' ) ?: 'Statements, milestones, and news from Roha Medical Campus, straight from the source.';
$roha_press_back_label   = get_field( 'press_release_back_label' ) ?: '← Back to News & Media';
$roha_press_back_slug    = get_field( 'press_release_back_slug' ) ?: 'news-media';
?>
<!-- HERO -->
<header class="press-release-hero">
    <div class="press-release-hero-inner">
        <a href="<?php echo esc_url( roha_page_url( $roha_press_back_slug ) ); ?>" class="press-release-back-link"><?php echo esc_html( $roha_press_back_label ); ?></a>
        <div class="press-release-hero-tag"><?php echo esc_html( $roha_press_hero_tag ); ?></div>
        <h1><?php echo wp_kses_post( $roha_press_hero_heading ); ?></h1>
        <p class="press-release-hero-sub"><?php echo esc_html( $roha_press_hero_sub ); ?></p>
    </div>
</header>
