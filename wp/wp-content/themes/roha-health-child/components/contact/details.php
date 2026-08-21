<?php
/**
 * ========== CONTACT DETAILS + MAP ==========
 * Content editable on this page's edit screen, Details tab.
 */

$roha_contact_details_eyebrow = get_field( 'contact_details_eyebrow' ) ?: 'Visit Us';
$roha_contact_details_heading = get_field( 'contact_details_heading' ) ?: 'Roha Medical <em>Campus</em>';
$roha_contact_details_address = get_field( 'contact_details_address' ) ?: '379 Cape Verde Street, A4 Building, 6th Floor, Addis Ababa, Ethiopia';

$roha_contact_phone_label = get_field( 'contact_details_phone_label' ) ?: 'Tel';
$roha_contact_phone       = get_field( 'contact_details_phone' ) ?: '+251 1163 93 910';
$roha_contact_phone_href  = 'tel:' . preg_replace( '/[^0-9+]/', '', $roha_contact_phone );

$roha_contact_email_label = get_field( 'contact_details_email_label' ) ?: 'Mail';
$roha_contact_email       = get_field( 'contact_details_email' ) ?: 'info@rohahealth.com';

$roha_contact_social_links = get_field( 'contact_details_social_links' );
if ( ! $roha_contact_social_links ) {
	$roha_contact_social_links = array(
		array( 'label' => 'in', 'aria_label' => 'LinkedIn', 'url' => 'https://et.linkedin.com/company/roha-medical-campus' ),
		array( 'label' => 'X', 'aria_label' => 'X', 'url' => 'https://twitter.com/RohaMedCampus' ),
		array( 'label' => 'IG', 'aria_label' => 'Instagram', 'url' => 'https://www.instagram.com/rohamedicalcampus/' ),
		array( 'label' => 'FB', 'aria_label' => 'Facebook', 'url' => 'https://www.facebook.com/RohaMedicalCampus/' ),
		array( 'label' => 'TG', 'aria_label' => 'Telegram', 'url' => 'https://t.me/Rohamedicalcampus' ),
	);
}

$roha_contact_map_url = get_field( 'contact_details_map_embed_url' ) ?: 'https://maps.google.com/maps?q=2Q2H%2BFW7%2C%20Cape%20Verde%20St%2C%20Addis%20Ababa&t=m&z=15&output=embed&iwloc=near';
?>
<!-- CONTACT DETAILS + MAP -->
<section class="contact-section contact-details">
    <div class="contact-wrap">
        <div class="contact-details-grid">
            <div class="contact-details-info">
                <div class="contact-eyebrow"><?php echo esc_html( $roha_contact_details_eyebrow ); ?></div>
                <h2><?php echo wp_kses_post( $roha_contact_details_heading ); ?></h2>
                <p class="contact-address"><?php echo esc_html( $roha_contact_details_address ); ?></p>

                <div class="contact-info-items">
                    <div class="contact-info-item">
                        <div class="contact-info-label"><?php echo esc_html( $roha_contact_phone_label ); ?></div>
                        <a href="<?php echo esc_attr( $roha_contact_phone_href ); ?>" class="contact-info-value"><?php echo esc_html( $roha_contact_phone ); ?></a>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-info-label"><?php echo esc_html( $roha_contact_email_label ); ?></div>
                        <a href="mailto:<?php echo esc_attr( $roha_contact_email ); ?>" class="contact-info-value"><?php echo esc_html( $roha_contact_email ); ?></a>
                    </div>
                </div>

                <div class="contact-social">
                    <?php foreach ( $roha_contact_social_links as $roha_social ) :
                        if ( empty( $roha_social['url'] ) ) {
                            continue;
                        }
                        ?>
                    <a href="<?php echo esc_url( $roha_social['url'] ); ?>" class="contact-social-link" aria-label="<?php echo esc_attr( $roha_social['aria_label'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $roha_social['label'] ); ?></a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="contact-map">
                <iframe
                    title="Roha Medical Campus location"
                    src="<?php echo esc_url( $roha_contact_map_url ); ?>"
                    allowfullscreen>
                </iframe>
            </div>
        </div>
    </div>
</section>
