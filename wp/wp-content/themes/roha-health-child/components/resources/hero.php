<?php
/**
 * ========== HERO ==========
 * Content editable on this page's edit screen, Hero tab.
 */

$roha_resources_hero_tag     = get_field( 'resources_hero_tag' ) ?: 'Resources';
$roha_resources_hero_heading = get_field( 'resources_hero_heading' ) ?: 'Resources';
$roha_resources_hero_sub     = get_field( 'resources_hero_sub' ) ?: 'Brand assets, policies, and fact sheets for press, partners, and the public.';
$roha_resources_back_label   = get_field( 'resources_back_label' ) ?: '← Back to News & Media';
$roha_resources_back_slug    = get_field( 'resources_back_slug' ) ?: 'news-media';
?>
<!-- HERO -->
<header class="resources-hero">
    <div class="resources-hero-inner">
        <a href="<?php echo esc_url( roha_page_url( $roha_resources_back_slug ) ); ?>" class="resources-back-link"><?php echo esc_html( $roha_resources_back_label ); ?></a>
        <div class="resources-hero-tag"><?php echo esc_html( $roha_resources_hero_tag ); ?></div>
        <h1><?php echo wp_kses_post( $roha_resources_hero_heading ); ?></h1>
        <p class="resources-hero-sub"><?php echo esc_html( $roha_resources_hero_sub ); ?></p>
    </div>
</header>
