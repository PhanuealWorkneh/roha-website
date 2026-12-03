<?php
/**
 * ========== PARTNERS ==========
 * Content editable on this page's edit screen, Partners tab.
 */

$roha_hospital_partners_lede    = get_field( 'hospital_partners_lede' ) ?: 'Partners';
$roha_hospital_partners_heading = get_field( 'hospital_partners_heading' ) ?: 'Built by a <em class="text-yellow">global team</em>';

$roha_hospital_partners = get_field( 'hospital_partners_items' );
if ( ! $roha_hospital_partners ) {
	$roha_hospital_partners = array(
		array( 'name' => 'A3 Architects', 'logo' => array( 'url' => 'https://rohamedicalcampus.com/wp-content/uploads/2023/08/logo-arch-01-1536x1536.png' ), 'role_label' => 'Lead architectural consultant', 'website_url' => 'https://www.a3architects.co.za/', 'description' => 'A South African architecture and design firm providing comprehensive and highly specialized architectural services across Africa. A3 Architects serves as the lead architectural consultant for the project.' ),
		array( 'name' => 'BIGAR', 'logo' => array( 'url' => 'https://rohamedicalcampus.com/wp-content/uploads/2023/08/logo-bigar-0fghm-1536x1536.png' ), 'role_label' => 'Local architectural consultant', 'website_url' => 'https://bigar.net/', 'description' => 'An Ethiopian architecture, engineering, urban design and project management firm serving as the local architectural consultant for the project.' ),
		array( 'name' => 'WSP', 'logo' => array( 'url' => 'https://upload.wikimedia.org/wikipedia/commons/9/92/WSP_logo.svg' ), 'role_label' => 'International — Lead engineering consultant', 'website_url' => 'https://www.wsp.com/en-gb/projects/roha-advanced-multi-specialty-hospital', 'description' => 'A global engineering and professional services firm providing multidisciplinary engineering design and integrated project coordination for the Roha Advanced Multi-Specialty Hospital.' ),
		array( 'name' => 'Mace', 'logo' => array( 'url' => 'https://upload.wikimedia.org/wikipedia/en/2/2e/Mace_Group_logo.svg' ), 'role_label' => 'Mace - Cost Management Consultant', 'website_url' => 'https://www.macegroup.com/', 'description' => 'A global programme, project and cost management consultancy supporting the project through professional cost management, planning and project delivery services.' ),
		array( 'name' => 'Elmi Construction', 'logo' => array( 'url' => 'https://rohamedicalcampus.com/wp-content/uploads/2023/08/logo-elmi-01-1536x1536.png' ), 'role_label' => 'Primary local contractor', 'website_url' => 'http://elmiconstruction.com/', 'description' => 'An Ethiopian full-scale contracting and construction firm serving as the primary local contractor for the project.' ),
		array( 'name' => 'Pure Consulting', 'logo' => array( 'url' => 'https://rohamedicalcampus.com/wp-content/uploads/2025/05/pure_black_final_square-1536x1536.png' ), 'role_label' => 'Pure - Structural and Facade Engineering Consultant', 'website_url' => 'https://www.pureconsulting.co.za/', 'description' => 'A South African structural, civil and façade engineering practice providing integrated and sustainable engineering design solutions for the project.' ),
		array( 'name' => 'Zhongyu Zhixin Construction PLC', 'logo' => array( 'url' => 'http://xiamenzhixin.com/upload/weblogo/2018112616200819.png' ), 'role_label' => 'Zhongyu Zhixin - Facade Contractor', 'website_url' => 'http://xiamenzhixin.com/?lanid=2', 'description' => 'An Ethiopia-based general construction company supporting the delivery of the project as a construction partner.' ),
		array( 'name' => 'Alaap', 'logo' => array( 'url' => 'https://rohamedicalcampus.com/wp-content/uploads/2023/09/Allap-02-1536x1536.png' ), 'role_label' => 'Alaap - Miyawaki Forest Technical Consultant', 'website_url' => '', 'description' => 'Miyawaki forest technical consultant supporting the delivery of the project\'s biodiversity initiatives.' ),
	);
}
?>
<section class="partners section tight">
    <div class="wrap">
        <div class="sec-head">
            <div class="sec-num">05</div>
            <div>
                <h2><?php echo wp_kses_post( $roha_hospital_partners_lede ); ?></h2>
                <div class="sec-lede"><?php echo wp_kses_post( $roha_hospital_partners_heading ); ?></div>
            </div>
        </div>
        <div class="partner-grid visual-logos" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 2rem; align-items: stretch; margin-top: 3rem;">

            <?php foreach ( $roha_hospital_partners as $roha_partner_index => $roha_partner ) :
                $roha_partner_logo_url = ! empty( $roha_partner['logo']['url'] ) ? $roha_partner['logo']['url'] : '';
                $roha_partner_website  = ! empty( $roha_partner['website_url'] ) ? $roha_partner['website_url'] : '';
                ?>
            <div class="partner" data-aos="fade-up" data-aos-delay="<?php echo esc_attr( 100 * ( $roha_partner_index + 1 ) ); ?>" style="text-align: center; display: flex; flex-direction: column; align-items: center;">
                <?php if ( $roha_partner_logo_url && $roha_partner_website ) : ?>
                <a href="<?php echo esc_url( $roha_partner_website ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Visit <?php echo esc_attr( $roha_partner['name'] ); ?> website">
                    <img src="<?php echo esc_url( $roha_partner_logo_url ); ?>" alt="<?php echo esc_attr( $roha_partner['name'] ); ?> Logo" loading="lazy" decoding="async" style="width: 120px; height: 120px; object-fit: contain; opacity: 0.7; filter: grayscale(100%);">
                </a>
                <?php elseif ( $roha_partner_logo_url ) : ?>
                <img src="<?php echo esc_url( $roha_partner_logo_url ); ?>" alt="<?php echo esc_attr( $roha_partner['name'] ); ?> Logo" loading="lazy" decoding="async" style="width: 120px; height: 120px; object-fit: contain; opacity: 0.7; filter: grayscale(100%);">
                <?php endif; ?>

                <div class="prole text-premium-accent" style="font-size: 0.8rem; margin-top: 0.75rem; color: #aaa;">
                    <?php echo esc_html( $roha_partner['role_label'] ); ?>
                </div>

                <p style="font-size: 0.9rem; line-height: 1.6; margin: 1rem 0; display: none;">
                    <?php echo esc_html( $roha_partner['description'] ); ?>
                </p>

                <?php if ( $roha_partner_website ) : ?>
                <a href="<?php echo esc_url( $roha_partner_website ); ?>" target="_blank" rel="noopener noreferrer" class="partner-link" style="font-size: 0.8rem;">
                    View more
                </a>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>

        </div>
    </div>
</section>
