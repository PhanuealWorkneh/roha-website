<?php
/**
 * ========== HERO ==========
 * Content editable on this page's edit screen, Hero tab. Shares the Press
 * Release page's styles (press-release.css).
 */

$roha_media_hero_tag     = get_field( 'media_features_hero_tag' ) ?: 'Media Features';
$roha_media_hero_heading = get_field( 'media_features_hero_heading' ) ?: 'Roha in the <em>media</em>';
$roha_media_hero_sub     = get_field( 'media_features_hero_sub' ) ?: 'Stories, interviews, and coverage of Roha Medical Campus from media outlets around the world.';
$roha_media_back_label   = get_field( 'media_features_back_label' ) ?: '← Back to News & Media';
$roha_media_back_slug    = get_field( 'media_features_back_slug' ) ?: 'news-media';
?>
<!-- HERO -->
<header class="press-release-hero">
    <div class="press-release-hero-inner">
        <a href="<?php echo esc_url( roha_page_url( $roha_media_back_slug ) ); ?>" class="press-release-back-link"><?php echo esc_html( $roha_media_back_label ); ?></a>
        <div class="press-release-hero-tag"><?php echo esc_html( $roha_media_hero_tag ); ?></div>
        <h1><?php echo wp_kses_post( $roha_media_hero_heading ); ?></h1>
        <p class="press-release-hero-sub"><?php echo esc_html( $roha_media_hero_sub ); ?></p>
    </div>
</header>
