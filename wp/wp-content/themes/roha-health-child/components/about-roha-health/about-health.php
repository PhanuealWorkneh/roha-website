<?php
/**
 * ========== 01: ABOUT ROHA HEALTH ==========
 * Content editable on this page's edit screen, About Roha Health tab.
 */
$roha_about_health_section_title = get_field( 'about_roha_health_section_header' ) ?: 'About Roha Health';
$roha_about_health_num  = get_field( 'about_health_num' ) ?: '01';
$roha_about_health_lead = get_field( 'about_health_lead' ) ?: '';

$roha_about_health_paragraphs = get_field( 'about_health_paragraphs' );
if ( ! $roha_about_health_paragraphs ) {
	$roha_about_health_paragraphs = array(
		array( 'text' => 'Roha Health is a pan-African healthcare company with a single, defining purpose: to ensure that Africa has access to world-class, dignified care. We invest in building the healthcare infrastructure that the continent has long needed, and which existing systems have not been able to provide. Our flagship facility, Roha Advanced Multispecialty Hospital, is currently under construction in Addis Ababa, Ethiopia.' ),
		array( 'text' => 'We were established in response to a gap that is too large and too consequential to ignore. Across Africa, specialized care is largely inaccessible to the people who need it most. In Ethiopia alone, hospitals currently provide just 6% of the beds the country requires, and patients who need advanced treatment frequently travel abroad at enormous personal cost. This is not right, and it is not equitable. Roha Health was built to change it.' ),
	);
}

$roha_about_health_quote_text = get_field( 'about_health_quote_text' ) ?: 'It is critical for us to ensure that treatment is widely available across all communities. Living in Ethiopia, you hear too often of people who suffer without access to treatment. This is not right. It\'s not equitable. This hospital will change lives and save lives.';
$roha_about_health_quote_name = get_field( 'about_health_quote_name' ) ?: 'Welela Haileselassie';
$roha_about_health_quote_role = get_field( 'about_health_quote_role' ) ?: 'General Manager, Roha Health';
?>
<!-- 01: ABOUT ROHA HEALTH -->
<section class="">
    <div class="arh-section-grid">
        <div class="arh-section-num-col">
            <div class="arh-section-num"><?php echo esc_html( $roha_about_health_num ); ?></div>
        </div>
        <div class="arh-section-body">
            <div class="arh-section-head">
                <h2 class="arh-section-title">
                    <?php echo esc_html($roha_about_health_section_title); ?>
                </h2>
            </div>
            <p class="arh-section-lead"><?php echo esc_html( $roha_about_health_lead ); ?></p>
            <div class="arh-section-content">
                <div class="arh-section-copy">
                    <?php foreach ( $roha_about_health_paragraphs as $roha_paragraph ) : ?>
                    <p><?php echo esc_html( $roha_paragraph['text'] ); ?></p>
                    <?php endforeach; ?>
                </div>
                <div class="arh-quote-card">
                    <div class="arh-quote-text">"<?php echo esc_html( $roha_about_health_quote_text ); ?>"</div>
                    <div class="arh-quote-name"><?php echo esc_html( $roha_about_health_quote_name ); ?></div>
                    <div class="arh-quote-role"><?php echo esc_html( $roha_about_health_quote_role ); ?></div>
                </div>
            </div>
        </div>
    </div>
</section>
