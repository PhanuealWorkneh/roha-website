<?php
/**
 * ========== HEALTH AND SAFETY ==========
 * Content editable on this page's edit screen, Safety tab.
 */

$roha_esgpage_safety_eyebrow = get_field( 'esgpage_safety_eyebrow' ) ?: 'Health &amp; Safety';
$roha_esgpage_safety_heading = get_field( 'esgpage_safety_heading' ) ?: 'Governance built on <em>proactive prevention</em>';
$roha_esgpage_safety_label   = get_field( 'esgpage_safety_button_label' ) ?: 'Download Health &amp; Safety Policy';

$roha_esgpage_safety_paragraphs = get_field( 'esgpage_safety_paragraphs' );
if ( ! $roha_esgpage_safety_paragraphs ) {
	$roha_esgpage_safety_paragraphs = array(
		array( 'text' => 'At Roha, occupational health and safety are actively managed through a dedicated Health and Safety Committee. Comprising management, site supervisors, and worker representatives, this committee ensures risks are identified early and addressed through a structured governance process.' ),
		array( 'text' => 'We proactively mitigate site-level hazards through routine inspections, targeted controls for high-risk activities, and rigorous contractor monitoring. Supported by comprehensive safety inductions, clear incident reporting channels, and continuous performance tracking, our approach ensures we continuously strengthen prevention measures as the hospital transitions from construction into full operations.' ),
	);
}

$roha_esgpage_safety_pdf     = get_field( 'esgpage_safety_pdf' );
$roha_esgpage_safety_pdf_url = ! empty( $roha_esgpage_safety_pdf['url'] ) ? $roha_esgpage_safety_pdf['url'] : '#';

$roha_esgpage_safety_image     = get_field( 'esgpage_safety_image' );
$roha_esgpage_safety_image_url = ! empty( $roha_esgpage_safety_image['url'] ) ? $roha_esgpage_safety_image['url'] : ROHA_THEME_URI . '/assets/roha-images/roha-health-and-safety-comittee.jpg';
$roha_esgpage_safety_caption   = get_field( 'esgpage_safety_image_caption' ) ?: 'Health &amp; Safety on Site';
?>
<!-- HEALTH AND SAFETY -->
<section class="esg-section esg-safety">
    <div class="esg-wrap">
        <div class="esg-split-grid">
            <div class="esg-split-text">
                <div class="esg-eyebrow"><?php echo wp_kses_post( $roha_esgpage_safety_eyebrow ); ?></div>
                <h2><?php echo wp_kses_post( $roha_esgpage_safety_heading ); ?></h2>
                <?php foreach ( $roha_esgpage_safety_paragraphs as $roha_paragraph ) : ?>
                <p><?php echo esc_html( $roha_paragraph['text'] ); ?></p>
                <?php endforeach; ?>
                <a href="<?php echo esc_url( $roha_esgpage_safety_pdf_url ); ?>" class="esg-btn esg-btn-secondary"<?php echo '#' !== $roha_esgpage_safety_pdf_url ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo wp_kses_post( $roha_esgpage_safety_label ); ?></a>
            </div>
            <div class="esg-split-media">
                <div class="esg-img-ph">
                    <img src="<?php echo esc_url( $roha_esgpage_safety_image_url ); ?>" alt="<?php echo esc_attr( wp_strip_all_tags( $roha_esgpage_safety_caption ) ); ?>">
                    <span><?php echo wp_kses_post( $roha_esgpage_safety_caption ); ?></span>
                </div>
            </div>

        </div>
    </div>
</section>
