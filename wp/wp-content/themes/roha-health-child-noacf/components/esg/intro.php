<?php
/**
 * ========== INTRODUCTION ==========
 * Content editable on this page's edit screen, Intro tab.
 */

$roha_esgpage_intro_eyebrow = get_field( 'esgpage_intro_eyebrow' ) ?: 'Introduction';
$roha_esgpage_intro_heading = get_field( 'esgpage_intro_heading' ) ?: 'Our commitment to <em>people, place, and planet</em>';

$roha_esgpage_intro_paragraphs = get_field( 'esgpage_intro_paragraphs' );
if ( ! $roha_esgpage_intro_paragraphs ) {
	$roha_esgpage_intro_paragraphs = array(
		array( 'text' => 'At Roha Health Ethiopia, our foremost mission is to deliver affordable, high-quality healthcare, guided by an ESG philosophy that holds us accountable to the environment, our communities, and the people who make this hospital run.' ),
		array( 'text' => 'Our sustainable campus is anchored by a thriving urban forest of 12,000 trees, providing a vital public asset and an elevated experience for all. By future-proofing our infrastructure to deliver long-term value to our stakeholders, we ensure an efficient, deeply restorative healing environment for our patients, visitors, and staff.' ),
	);
}
?>
<!-- INTRODUCTION -->
<section class="esg-section esg-intro">
    <div class="esg-wrap">
        <div class="esg-intro-inner">
            <h2><?php echo wp_kses_post( $roha_esgpage_intro_eyebrow ); ?></h2>
            <div class="esg-eyebrow"><?php echo wp_kses_post( $roha_esgpage_intro_heading ); ?></div>
            <?php foreach ( $roha_esgpage_intro_paragraphs as $roha_paragraph ) : ?>
            <p><?php echo esc_html( $roha_paragraph['text'] ); ?></p>
            <?php endforeach; ?>
        </div>
    </div>
</section>
