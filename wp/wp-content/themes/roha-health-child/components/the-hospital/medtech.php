<?php
/**
 * ========== MEDICAL TECHNOLOGY ==========
 * Content editable on this page's edit screen, Medical Technology tab.
 */

$roha_hospital_medtech_lede    = get_field( 'hospital_medtech_lede' ) ?: 'Medical technology';
$roha_hospital_medtech_heading = get_field( 'hospital_medtech_heading' ) ?: 'A seamless, <em>data-driven</em> health system';
$roha_hospital_medtech_text    = get_field( 'hospital_medtech_text' ) ?: 'The hospital will be equipped with a state-of-the-art medical technology infrastructure that integrates cutting-edge diagnostic and laboratory capabilities with next-generation surgical and therapeutic platforms. Alongside advanced patient monitoring systems, these critical components will all be connected by a seamless, centralized health information system to ensure coordinated, data-driven care across every department.';

$roha_hospital_medtech_images = get_field( 'hospital_medtech_images' );
if ( ! $roha_hospital_medtech_images ) {
	$roha_hospital_medtech_images = array(
		array( 'image' => array( 'url' => ROHA_THEME_URI . '/assets/roha-images/placeholders/ph-4x3-light.jpg' ), 'caption' => 'Medical Technology' ),
	);
}
?>
<section class="medtech section">
    <div class="wrap">
        <div class="sec-head">
            <div class="sec-num">03</div>
            <div>
                <h2><?php echo wp_kses_post( $roha_hospital_medtech_lede ); ?></h2>
                <div class="sec-lede"><?php echo wp_kses_post( $roha_hospital_medtech_heading ); ?></div>
            </div>
        </div>
        <div class="split-grid reverse">
            <div class="split-text">
                <p><?php echo esc_html( $roha_hospital_medtech_text ); ?></p>
            </div>
            <div class="split-media">
                <div class="img-ph">
                    <div class="medtech-slider" id="medtechSlider">
                        <?php foreach ( $roha_hospital_medtech_images as $roha_medtech_index => $roha_medtech_slide ) :
                            $roha_medtech_slide_url     = ! empty( $roha_medtech_slide['image']['url'] ) ? $roha_medtech_slide['image']['url'] : '';
                            $roha_medtech_slide_caption = $roha_medtech_slide['caption'] ?? '';
                            if ( ! $roha_medtech_slide_url ) {
                                continue;
                            }
                            ?>
                        <div class="medtech-slide<?php echo 0 === $roha_medtech_index ? ' active' : ''; ?>" data-caption="<?php echo esc_attr( $roha_medtech_slide_caption ); ?>">
                            <img src="<?php echo esc_url( $roha_medtech_slide_url ); ?>" alt="<?php echo esc_attr( $roha_medtech_slide_caption ?: 'Medical Technology' ); ?>">
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <span class="cap" id="medtechCap"><?php echo esc_html( $roha_hospital_medtech_images[0]['caption'] ?? '' ); ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if ( count( $roha_hospital_medtech_images ) > 1 ) : ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const slider = document.getElementById('medtechSlider');
    if (!slider) return;
    const slides = slider.querySelectorAll('.medtech-slide');
    if (slides.length < 2) return;
    const cap = document.getElementById('medtechCap');

    let current = 0;
    const intervalMs = 3000;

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
<?php endif; ?>
