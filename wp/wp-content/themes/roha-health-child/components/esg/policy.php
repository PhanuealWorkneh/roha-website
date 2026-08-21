<?php
/**
 * ========== ESG POLICY ==========
 * Content editable on this page's edit screen, Policy tab.
 */

$roha_esgpage_policy_eyebrow = get_field( 'esgpage_policy_eyebrow' ) ?: 'ESG Policy';
$roha_esgpage_policy_heading = get_field( 'esgpage_policy_heading' ) ?: 'Read our full ESG policy';
$roha_esgpage_policy_label   = get_field( 'esgpage_policy_button_label' ) ?: 'Download PDF';

$roha_esgpage_policy_pdf     = get_field( 'esgpage_policy_pdf' );
$roha_esgpage_policy_pdf_url = ! empty( $roha_esgpage_policy_pdf['url'] ) ? $roha_esgpage_policy_pdf['url'] : '';
?>
<!-- ESG POLICY -->
<section class="esg-section esg-policy">
    <div class="esg-wrap">
        <div class="esg-policy-inner">
            <div>
                <div class="esg-eyebrow"><?php echo esc_html( $roha_esgpage_policy_eyebrow ); ?></div>
                <h2><?php echo esc_html( $roha_esgpage_policy_heading ); ?></h2>
            </div>
            <a href="<?php echo esc_url( $roha_esgpage_policy_pdf_url ?: '#' ); ?>" class="esg-btn esg-btn-download"<?php echo $roha_esgpage_policy_pdf_url ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
                <span class="esg-download-icon"></span>
                <?php echo esc_html( $roha_esgpage_policy_label ); ?>
            </a>
        </div>
        <?php if ( ! $roha_esgpage_policy_pdf_url ) : ?>
        <div class="esg-placeholder-box">
            <p>Placeholder — link this button to the ESG Policy PDF once supplied.</p>
        </div>
        <?php endif; ?>
    </div>
</section>
