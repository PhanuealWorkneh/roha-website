<?php
/**
 * ========== ESG OBJECTIVES ==========
 * Content editable on this page's edit screen, Objectives tab.
 */

$roha_esgpage_objectives_eyebrow = get_field( 'esgpage_objectives_eyebrow' ) ?: 'Our ESG objectives';
$roha_esgpage_objectives_heading = get_field( 'esgpage_objectives_heading' ) ?: 'Five commitments guiding <em>every decision</em>';

$roha_esgpage_objectives = get_field( 'esgpage_objectives_items' );
if ( ! $roha_esgpage_objectives ) {
	$roha_esgpage_objectives = array(
		array( 'title' => 'Green Campus', 'description' => 'Develop a green campus that enhances biodiversity, improves air quality, and conserves indigenous trees.' ),
		array( 'title' => 'Equitable Workforce', 'description' => 'Recruit diverse talent, paying close attention to gender equity, language, age, and ability, and foster a supportive environment to maintain diversity.' ),
		array( 'title' => 'Ethical Governance', 'description' => 'Engage employees in fraud, anti-corruption, and anti-bribery training.' ),
		array( 'title' => 'Accessible Care', 'description' => 'Provision of needs-based, no-cost medical service to bridge the healthcare gap for those who can\'t afford it.' ),
		array( 'title' => 'Community Investment', 'description' => 'Support the wider campus community through Roha\'s charitable foundation — knowledge and skills transfer, job creation, food security, and health education.' ),
	);
}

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
<!-- ESG OBJECTIVES -->
<section class="esg-section esg-objectives">
    <div class="esg-wrap">
        <div class="esg-sec-head">
            
            <div>
                <h2><?php echo wp_kses_post( $roha_esgpage_objectives_eyebrow ); ?></h2>
                <div class="esg-eyebrow esg-eyebrow-light"><?php echo wp_kses_post( $roha_esgpage_objectives_heading ); ?></div>
            </div>
        </div>
        <div class="esg-objective-grid">
            <?php foreach ( $roha_esgpage_objectives as $roha_objective_index => $roha_objective ) : ?>
            <div class="esg-objective" data-aos="fade-up" data-aos-delay="<?php echo esc_attr( 100 * ( $roha_objective_index + 1 ) ); ?>">
                <div class="esg-objective-num"><?php printf( '%02d', $roha_objective_index + 1 ); ?></div>
                <p><strong><?php echo esc_html( $roha_objective['title'] ); ?>:</strong> <?php echo esc_html( $roha_objective['description'] ); ?></p>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="esg-policy-inline">
             <a href="<?php echo esc_url( $roha_esgpage_policy_pdf_url ?: '#' ); ?>" class="esg-btn esg-btn-download bg-yellow text-primary-action"<?php echo $roha_esgpage_policy_pdf_url ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
                <span class="esg-download-icon text-primary-action"></span>
                <?php echo esc_html( $roha_esgpage_policy_label ); ?>
            </a>
        <div>
                <h2><?php echo wp_kses_post( $roha_esgpage_policy_eyebrow ); ?></h2>
                <div class="esg-eyebrow esg-eyebrow-light"><?php echo esc_html( $roha_esgpage_policy_heading ); ?></div>
            </div>
           
        </div>
        <?php if ( ! $roha_esgpage_policy_pdf_url ) : ?>
        <div class="esg-placeholder-box esg-placeholder-box-dark">
            <p></p>
        </div>
        <?php endif; ?>
    </div>
</section>
