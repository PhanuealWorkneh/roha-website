<?php
/**
 * ========== DISCLOSURE AND CERTIFICATIONS ==========
 * Content editable on this page's edit screen, Disclosure tab.
 */

$roha_esgpage_disclosure_eyebrow = get_field( 'esgpage_disclosure_eyebrow' ) ?: 'Disclosure &amp; Certifications';
$roha_esgpage_disclosure_heading = get_field( 'esgpage_disclosure_heading' ) ?: 'Supporting documentation';

$roha_esgpage_disclosure_documents = get_field( 'esgpage_disclosure_documents' );
?>
<!-- DISCLOSURE AND CERTIFICATIONS -->
<section class="esg-section esg-disclosure">
    <div class="esg-wrap">
        <div class="esg-sec-head">
            <div class="esg-sec-num">02</div>
            <div>
                <h2><?php echo wp_kses_post( $roha_esgpage_disclosure_eyebrow ); ?></h2>
                <div class="esg-eyebrow"><?php echo esc_html( $roha_esgpage_disclosure_heading ); ?></div>
            </div>
        </div>
        <?php if ( $roha_esgpage_disclosure_documents ) : ?>
        <div class="esg-disclosure-flex">
            <?php foreach ( $roha_esgpage_disclosure_documents as $roha_document ) :
                $roha_document_url = ! empty( $roha_document['file']['url'] ) ? $roha_document['file']['url'] : '';
                if ( ! $roha_document_url ) {
                    continue;
                }
                ?>
            <a href="<?php echo esc_url( $roha_document_url ); ?>" target="_blank" rel="noopener noreferrer" class="esg-btn esg-btn-download" style="justify-content: center;">
                <span class="esg-download-icon"></span>
                <?php echo esc_html( $roha_document['title'] ); ?>
            </a>
            <?php endforeach; ?>
        </div>
        <?php else : ?>
        <div class="esg-placeholder-box">
            <p>The Word doc flags additional PDF documents (disclosures, certifications) as needed here but doesn't include the files — send them over and I'll add download tiles for each.</p>
        </div>
        <?php endif; ?>
    </div>
</section>
