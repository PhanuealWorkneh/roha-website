<?php
/**
 * ========== CTA BANNER ==========
 * Content editable on this page's edit screen, CTA tab.
 */

$roha_services_cta_eyebrow      = get_field( 'services_cta_eyebrow' ) ?: 'Get in touch';
$roha_services_cta_heading      = get_field( 'services_cta_heading' ) ?: 'Comprehensive care starts with a conversation';
$roha_services_cta_desc         = get_field( 'services_cta_desc' ) ?: 'Our team is ready to help you find the right specialist and schedule your appointment.';
$roha_services_cta_button_label = get_field( 'services_cta_button_label' ) ?: 'Book an Appointment';
$roha_services_cta_button_url   = get_field( 'services_cta_button_url' ) ?: '#';
?>
<!-- CTA BANNER -->
<section class="services-cta-banner">
    <div class="wrap services-cta-wrap">
        <div>
            <h2 class="services-cta-title"><?php echo wp_kses_post( $roha_services_cta_eyebrow ); ?></h2>
            <div class="services-eyebrow services-eyebrow-light"><?php echo esc_html( $roha_services_cta_heading ); ?></div>
            <p class="services-cta-desc"><?php echo esc_html( $roha_services_cta_desc ); ?></p>
        </div>
        <a class="services-btn services-btn-accent" href="<?php echo esc_url( $roha_services_cta_button_url ); ?>"><?php echo esc_html( $roha_services_cta_button_label ); ?></a>
    </div>
</section>
