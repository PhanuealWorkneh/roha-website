<?php
/**
 * ========== HERO ==========
 * Content editable on this page's edit screen, Hero tab.
 */

$roha_services_hero_eyebrow = get_field( 'services_hero_eyebrow' ) ?: 'Services';
$roha_services_hero_heading = get_field( 'services_hero_heading' ) ?: 'Every specialty you need,<em>without leaving Ethiopia.</em>';
$roha_services_hero_lede    = get_field( 'services_hero_lede' ) ?: 'From routine checkups to complex surgical interventions, Roha brings together world-class specialists, advanced technology, and compassionate care — all under one roof.';

$roha_services_hero_slides = get_field( 'services_hero_slides' );
if ( ! $roha_services_hero_slides ) {
	$roha_services_hero_slides = array(
		array(
			'image'   => array( 'url' => ROHA_THEME_URI . '/assets/roha-images/placeholders/ph-1x1-dark.jpg' ),
			'caption' => 'Comprehensive Care for Every Patient',
		),
	);
}
?>
<!-- HERO -->
<header class="services-hero">
    <div class="wrap services-hero-grid">
        <div>
            <div class="services-eyebrow"><?php echo esc_html( $roha_services_hero_eyebrow ); ?></div>
            <h1 class="services-h1"><?php echo wp_kses_post( $roha_services_hero_heading ); ?></h1>
            <p class="services-lede"><?php echo esc_html( $roha_services_hero_lede ); ?></p>
        </div>
        <div class="services-hero-visual">
            <div class="services-hero-slider" id="servicesHeroSlider">
                <?php foreach ( $roha_services_hero_slides as $roha_slide_index => $roha_slide ) :
                    $roha_slide_url     = ! empty( $roha_slide['image']['url'] ) ? $roha_slide['image']['url'] : '';
                    $roha_slide_caption = $roha_slide['caption'] ?? '';
                    if ( ! $roha_slide_url ) {
                        continue;
                    }
                    ?>
                <div class="services-hero-slide<?php echo 0 === $roha_slide_index ? ' active' : ''; ?>" data-caption="<?php echo esc_attr( $roha_slide_caption ); ?>">
                    <img src="<?php echo esc_url( $roha_slide_url ); ?>" alt="<?php echo esc_attr( $roha_slide_caption ); ?>">
                </div>
                <?php endforeach; ?>
            </div>
            <span class="cap" id="servicesHeroCap"><?php echo esc_html( $roha_services_hero_slides[0]['caption'] ?? '' ); ?></span>
        </div>
    </div>
</header>

<?php if ( count( $roha_services_hero_slides ) > 1 ) : ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var slider = document.getElementById('servicesHeroSlider');
    if ( ! slider ) return;
    var slides = slider.querySelectorAll('.services-hero-slide');
    if ( slides.length < 2 ) return;
    var cap = document.getElementById('servicesHeroCap');
    var current = 0;
    var intervalMs = 4000;

    setInterval( function () {
        slides[ current ].classList.remove('active');
        current = ( current + 1 ) % slides.length;
        slides[ current ].classList.add('active');
        if ( cap ) {
            cap.textContent = slides[ current ].getAttribute('data-caption') || '';
        }
    }, intervalMs );
});
</script>
<?php endif; ?>
