<?php
/**
 * ========== 02: ABOUT ROHA GROUP ==========
 * Content editable on this page's edit screen, About Roha Group tab.
 */
$roha_about_group_section_title = get_field( 'about_roha_group_section_header' ) ?: 'About Roha Group';
$roha_about_group_num  = get_field( 'about_group_num' ) ?: '02';
$roha_about_group_lead = get_field( 'about_group_lead' ) ?: 'Responsible investment. Lasting impact.';

$roha_about_group_paragraphs = get_field( 'about_group_paragraphs' );
if ( ! $roha_about_group_paragraphs ) {
	$roha_about_group_paragraphs = array(
		array( 'text' => 'Roha Group has invested over US$500 million across Africa, including US$200 million in Ethiopia. Roha Health is its fourth Ethiopian venture, joining major investments like Juniper Glass Industries, Raxio Data Centre, and Ethio Lease. Operating globally and as a UNPRI signatory, the firm is dedicated to creating jobs, strengthening local industries, and driving lasting economic value.' ),
	);
}

$roha_about_group_quote_text = get_field( 'about_group_quote_text' ) ?: 'Ethiopia is the right place for transformative African healthcare investment. Ethiopian Airlines\' global connectivity strengthens the case for medical tourism. This is complemented by a fast-growing local population in need of better care and the government\'s support of environmentally sustainable and impactful projects.';
$roha_about_group_quote_name = get_field( 'about_group_quote_name' ) ?: 'Brooks Washington';
$roha_about_group_quote_role = get_field( 'about_group_quote_role' ) ?: 'Executive Chairman, Roha Medical Campus; Partner, Roha Group';
?>
<!-- 02: ABOUT ROHA GROUP -->
<section class="arh-section-dark">
    <div class="arh-section-grid">
        <div class="arh-section-num-col">
            <div class="arh-section-num"><?php echo esc_html( $roha_about_group_num ); ?></div>
        </div>
        <div class="arh-section-body">
            <div class="arh-section-head">
                  <h2 class="arh-section-title">
                    <?php echo esc_html($roha_about_group_section_title); ?>
                </h2>
            </div>
            <p class="arh-section-lead"><?php echo esc_html( $roha_about_group_lead ); ?></p>
            <div class="arh-section-content">
                <div class="arh-section-copy">
                    <?php foreach ( $roha_about_group_paragraphs as $roha_paragraph ) : ?>
                    <p><?php echo esc_html( $roha_paragraph['text'] ); ?></p>
                    <?php endforeach; ?>
                </div>
                <div class="arh-quote-card">
                    <div class="arh-quote-text">"<?php echo esc_html( $roha_about_group_quote_text ); ?>"</div>
                    <div class="arh-quote-name"><?php echo esc_html( $roha_about_group_quote_name ); ?></div>
                    <div class="arh-quote-role"><?php echo esc_html( $roha_about_group_quote_role ); ?></div>
                </div>
            </div>
        </div>
    </div>
</section>
