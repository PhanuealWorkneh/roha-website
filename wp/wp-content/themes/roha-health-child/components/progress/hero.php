<?php
/**
 * ========== HERO ==========
 * Content editable on this page's edit screen, Hero tab.
 */
$roha_progress_hero_tag     = get_field( 'progress_hero_tag' ) ?: 'Roha Milestones';
$roha_progress_hero_heading = get_field( 'progress_hero_heading' ) ?: 'Scroll through <em>the journey</em>';
$roha_progress_hero_sub     = get_field( 'progress_hero_sub' ) ?: 'Keep scrolling — the visual on the right follows each milestone as you read.';
?>
<!-- HERO -->
<header class="progress-hero">
    <div class="progress-hero-inner">
        <div class="progress-hero-tag"><?php echo esc_html( $roha_progress_hero_tag ); ?></div>
        <h1><?php echo wp_kses_post( $roha_progress_hero_heading ); ?></h1>
        <p class="progress-hero-sub"><?php echo esc_html( $roha_progress_hero_sub ); ?></p>
    </div>
</header>
