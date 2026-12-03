<?php
/**
 * ========== PILLARS ==========
 * Content editable on this page's edit screen, Pillars tab.
 */

$roha_hospital_pillars_lede    = get_field( 'hospital_pillars_lede' ) ?: 'Design philosophy';
$roha_hospital_pillars_heading = get_field( 'hospital_pillars_heading' ) ?: 'Five pillars shaping the <em class="text-yellow">hospital</em>';

$roha_hospital_pillars = get_field( 'hospital_pillars_items' );
if ( ! $roha_hospital_pillars ) {
	$roha_hospital_pillars = array(
		array( 'icon_class' => 'fa-solid fa-seedling', 'title' => 'Spacious Atmosphere', 'description' => 'A healing environment with vast open areas and green elements for patient comfort and outcomes.' ),
		array( 'icon_class' => 'fa-solid fa-sun', 'title' => 'Natural Light &amp; Airflows', 'description' => 'A circadian rhythm lighting system mimicking natural light patterns.' ),
		array( 'icon_class' => 'fa-solid fa-map-location-dot', 'title' => 'Easy Wayfinding', 'description' => 'Accessible, coordinated navigation for patients of all mobility levels.' ),
		array( 'icon_class' => 'fa-solid fa-network-wired', 'title' => 'Functional Layout', 'description' => 'Optimized patient, physician, visitor, and supply movement.' ),
		array( 'icon_class' => 'fa-solid fa-arrow-trend-up', 'title' => 'Flexible &amp; Expandable', 'description' => 'Future-oriented design for growth and changing needs.' ),
	);
}
?>
<section class="pillars section">
    <div class="wrap">
        <div class="sec-head">
            <div class="sec-num">01</div>
            <div>
                <h2><?php echo wp_kses_post( $roha_hospital_pillars_lede ); ?></h2>
                <div class="sec-lede"><?php echo wp_kses_post( $roha_hospital_pillars_heading ); ?></div>
            </div>
        </div>
        <div class="pillar-grid">
            <?php foreach ( $roha_hospital_pillars as $roha_pillar_index => $roha_pillar ) : ?>
            <div class="pillar" data-aos="fade-up" data-aos-delay="<?php echo esc_attr( 100 * ( $roha_pillar_index + 1 ) ); ?>">
                <div class="tag"><?php printf( '%02d', $roha_pillar_index + 1 ); ?></div>
                <?php if ( ! empty( $roha_pillar['icon_class'] ) ) : ?>
                <div class="pillar-icon"><i class="<?php echo esc_attr( $roha_pillar['icon_class'] ); ?>"></i></div>
                <?php endif; ?>
                <h3><?php echo wp_kses_post( $roha_pillar['title'] ); ?></h3>
                <p><?php echo esc_html( $roha_pillar['description'] ); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
