<?php
/**
 * ========== HERO ==========
 * Content editable on this page's edit screen, Hero tab.
 */

$roha_career_hero_tag     = get_field( 'career_hero_tag' ) ?: 'Join the team';
$roha_career_hero_heading = get_field( 'career_hero_heading' ) ?: 'Be part of building <em>something historic.</em>';

$roha_career_hero_paragraphs = get_field( 'career_hero_paragraphs' );
if ( ! $roha_career_hero_paragraphs ) {
	$roha_career_hero_paragraphs = array(
		array( 'text' => 'Roha Medical Campus is assembling the team that will staff one of Africa\'s most advanced integrated health facilities. We are looking for <strong>medical professionals, researchers, educators, and operations leaders</strong> who want to do the most meaningful work of their careers — here in Addis Ababa, on this continent.' ),
		array( 'text' => 'Whether you are a specialist considering a return to Ethiopia, a clinician ready for a new challenge, or an administrator who wants to build something from the ground up, we want to hear from you.' ),
	);
}

$roha_career_hero_cta_primary   = get_field( 'career_hero_cta_primary_label' ) ?: 'Register your interest';
$roha_career_hero_cta_secondary = get_field( 'career_hero_cta_secondary_label' ) ?: 'View open positions';
?>
<!-- HERO -->
<header class="career-hero">
    <div class="career-hero-inner">
        <div class="career-hero-tag"><?php echo esc_html( $roha_career_hero_tag ); ?></div>
        <h1><?php echo wp_kses_post( $roha_career_hero_heading ); ?></h1>
        <?php foreach ( $roha_career_hero_paragraphs as $roha_career_hero_paragraph ) : ?>
        <p class="career-hero-lead"><?php echo wp_kses_post( $roha_career_hero_paragraph['text'] ); ?></p>
        <?php endforeach; ?>
        <div class="career-hero-actions">
            <a href="#register" class="career-btn career-btn-accent"><?php echo esc_html( $roha_career_hero_cta_primary ); ?></a>
            <a href="#positions" class="career-btn career-btn-outline"><?php echo esc_html( $roha_career_hero_cta_secondary ); ?></a>
        </div>
    </div>
</header>
