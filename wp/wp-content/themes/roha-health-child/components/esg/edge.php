<?php
/**
 * ========== EDGE CERTIFICATION ==========
 * Content editable on this page's edit screen, EDGE Certification tab.
 */

$roha_esgpage_edge_eyebrow = get_field( 'esgpage_edge_eyebrow' ) ?: 'EDGE Certification';
$roha_esgpage_edge_heading = get_field( 'esgpage_edge_heading' ) ?: 'Ethiopia\'s first <em>IFC EDGE-certified</em> hospital';

$roha_esgpage_edge_paragraphs = get_field( 'esgpage_edge_paragraphs' );
if ( ! $roha_esgpage_edge_paragraphs ) {
	$roha_esgpage_edge_paragraphs = array(
		array( 'text' => 'Recognizing that a hospital\'s long-term environmental profile is determined during the pre-operations phase, Roha has actively mitigated environmental risks by designing Ethiopia\'s first IFC EDGE-certified green hospital building. Our hospital building replaces traditional, resource-heavy infrastructure with innovative engineering solutions.' ),
		array( 'text' => 'Key features include an integrated 1MW solar energy network to reduce grid reliance, smart water-saving fixtures, and a Thermally Activated Building Structures (TABS) system that leverages the pipes embedded in the concrete slabs for natural climate control. By optimizing energy, water, and materials from the ground up, we ensure a highly efficient foundation for sustainable operations.' ),
	);
}

$roha_esgpage_edge_image         = get_field( 'esgpage_edge_image' );
$roha_esgpage_edge_image_url     = ! empty( $roha_esgpage_edge_image['url'] ) ? $roha_esgpage_edge_image['url'] : '';
$roha_esgpage_edge_image_caption = get_field( 'esgpage_edge_image_caption' ) ?: 'EDGE-Certified Building';
?>
<!-- EDGE CERTIFICATION -->
<section class="esg-section esg-edge">
    <div class="esg-wrap">
        <div class="esg-split-grid">
            <div class="esg-split-text">
                <div class="esg-eyebrow"><?php echo esc_html( $roha_esgpage_edge_eyebrow ); ?></div>
                <h2><?php echo wp_kses_post( $roha_esgpage_edge_heading ); ?></h2>
                <?php foreach ( $roha_esgpage_edge_paragraphs as $roha_paragraph ) : ?>
                <p><?php echo esc_html( $roha_paragraph['text'] ); ?></p>
                <?php endforeach; ?>
            </div>
            <div class="esg-split-media">
                <div class="esg-img-ph">
                    <?php if ( $roha_esgpage_edge_image_url ) : ?>
                    <img src="<?php echo esc_url( $roha_esgpage_edge_image_url ); ?>" alt="<?php echo esc_attr( $roha_esgpage_edge_image_caption ); ?>">
                    <?php endif; ?>
                    <span><?php echo esc_html( $roha_esgpage_edge_image_caption ); ?></span>
                </div>
            </div>
        </div>
    </div>
</section>
