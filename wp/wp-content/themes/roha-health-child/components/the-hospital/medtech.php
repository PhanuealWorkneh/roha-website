<?php
/**
 * ========== MEDICAL TECHNOLOGY ==========
 * Content editable on this page's edit screen, Medical Technology tab.
 */

$roha_hospital_medtech_lede    = get_field( 'hospital_medtech_lede' ) ?: 'Medical technology';
$roha_hospital_medtech_heading = get_field( 'hospital_medtech_heading' ) ?: 'A seamless, <em>data-driven</em> health system';
$roha_hospital_medtech_text    = get_field( 'hospital_medtech_text' ) ?: 'The hospital will be equipped with a state-of-the-art medical technology infrastructure that integrates cutting-edge diagnostic and laboratory capabilities with next-generation surgical and therapeutic platforms. Alongside advanced patient monitoring systems, these critical components will all be connected by a seamless, centralized health information system to ensure coordinated, data-driven care across every department.';

$roha_hospital_medtech_image     = get_field( 'hospital_medtech_image' );
$roha_hospital_medtech_image_url = ! empty( $roha_hospital_medtech_image['url'] ) ? $roha_hospital_medtech_image['url'] : ROHA_THEME_URI . '/assets/roha-images/placeholders/ph-4x3-light.jpg';
?>
<section class="medtech section">
    <div class="wrap">
        <div class="sec-head">
            <div class="sec-num">03</div>
            <div>
                <div class="sec-lede"><?php echo esc_html( $roha_hospital_medtech_lede ); ?></div>
                <h2><?php echo wp_kses_post( $roha_hospital_medtech_heading ); ?></h2>
            </div>
        </div>
        <div class="split-grid reverse">
            <div class="split-text">
                <p><?php echo esc_html( $roha_hospital_medtech_text ); ?></p>
            </div>
            <div class="split-media">
                <div class="img-ph">
                    <img src="<?php echo esc_url( $roha_hospital_medtech_image_url ); ?>" alt="Medical Technology">
                    <span class="cap">Medical Technology</span>
                </div>
            </div>
        </div>
    </div>
</section>
