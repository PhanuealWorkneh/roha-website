<?php
/**
 * ========== HERO ==========
 * Content editable on this page's edit screen, Hero tab.
 */

$roha_hospital_hero_tag     = get_field( 'hospital_hero_tag' ) ?: 'The Hospital';
$roha_hospital_hero_heading = get_field( 'hospital_hero_heading' ) ?: 'Ethiopia\'s Next-Generation <em>Hospital</em>';
$roha_hospital_hero_sub     = get_field( 'hospital_hero_sub' ) ?: '300-bed Advanced Multispecialty Hospital, under construction in the heart of Addis Ababa.';

$roha_hospital_hero_slides = get_field( 'hospital_hero_slides' );
if ( ! $roha_hospital_hero_slides ) {
	$roha_hospital_hero_slides = array(
		array( 'image' => array( 'url' => ROHA_THEME_URI . '/assets/roha-images/roha_health_hero (1).jpg' ), 'caption' => 'The Hospital' ),
		array( 'image' => array( 'url' => ROHA_THEME_URI . '/assets/roha-images/roha_health_hero (2).jpg' ), 'caption' => 'The Hospital' ),
	);
}
?>
<header class="hero">
    <div class="wrap hero-grid">
        <div>
            <div class="hero-tag"><?php echo esc_html( $roha_hospital_hero_tag ); ?></div>
            <h1><?php echo wp_kses_post( $roha_hospital_hero_heading ); ?></h1>
            <p class="hero-sub"><?php echo esc_html( $roha_hospital_hero_sub ); ?></p>
        </div>
        <div class="hero-visual" style="aspect-ratio: 5 / 3;">
            <div class="hero-slider" id="heroSlider">
                <?php foreach ( $roha_hospital_hero_slides as $roha_slide_index => $roha_slide ) :
                    $roha_slide_url     = ! empty( $roha_slide['image']['url'] ) ? $roha_slide['image']['url'] : '';
                    $roha_slide_caption = $roha_slide['caption'] ?? '';
                    if ( ! $roha_slide_url ) {
                        continue;
                    }
                    ?>
                <div class="hero-slide<?php echo 0 === $roha_slide_index ? ' active' : ''; ?>" data-caption="<?php echo esc_attr( $roha_slide_caption ); ?>">
                    <img src="<?php echo esc_url( $roha_slide_url ); ?>" alt="<?php echo esc_attr( $roha_slide_caption ?: 'The hospital building' ); ?>">
                </div>
                <?php endforeach; ?>
            </div>
            <span class="cap" id="heroCap"><?php echo esc_html( $roha_hospital_hero_slides[0]['caption'] ?? '' ); ?></span>
        </div>
    </div>
</header>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const slider = document.getElementById('heroSlider');
    if (!slider) return;
    const slides = slider.querySelectorAll('.hero-slide');
    if (slides.length < 2) return;
    const cap = document.getElementById('heroCap');

    let current = 0;
    const intervalMs = 2000;

    setInterval(function() {
        slides[current].classList.remove('active');
        current = (current + 1) % slides.length;
        slides[current].classList.add('active');
        if (cap) {
            cap.textContent = slides[current].getAttribute('data-caption') || '';
        }
    }, intervalMs);
});
</script>
