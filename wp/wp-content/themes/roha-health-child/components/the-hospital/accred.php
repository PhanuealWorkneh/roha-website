<?php
/**
 * ========== ACCREDITATION ==========
 * Content editable on this page's edit screen, Accreditation tab.
 */

$roha_hospital_accred_lede    = get_field( 'hospital_accred_lede' ) ?: 'Accreditation aspirations';
$roha_hospital_accred_heading = get_field( 'hospital_accred_heading' ) ?: 'Held to the world\'s most <em class="text-yellow">rigorous</em> benchmarks';

$roha_hospital_accred_paragraphs = get_field( 'hospital_accred_paragraphs' );
if ( ! $roha_hospital_accred_paragraphs ) {
	$roha_hospital_accred_paragraphs = array(
		array( 'text' => 'Roha has been designed and built to comply with the world\'s most rigorous benchmarks and aspires to achieve major international accreditations.' ),
		array( 'text' => 'With our sustainable facility design already recognized by a preliminary IFC EDGE certification, we are committed to achieving further global standards, including JCI accreditation upon opening.' ),
	);
}

$roha_hospital_accred_images = get_field( 'hospital_accred_images' );
if ( ! $roha_hospital_accred_images ) {
	$roha_hospital_accred_images = array(
		array( 'image' => array( 'url' => ROHA_THEME_URI . '/assets/roha-images/placeholders/ph-4x3-dark.jpg' ), 'caption' => 'Accreditation Aspirations' ),
	);
}
?>
<section class="accred section">
    <div class="wrap">
        <div class="split-grid reverse">
            <div class="split-text">
                <div class="sec-num">04</div>
                <h2><?php echo wp_kses_post( $roha_hospital_accred_lede ); ?></h2>
                <div class="intro-lede" style="color:var(--gold-soft);"><?php echo wp_kses_post( $roha_hospital_accred_heading ); ?></div>
                <?php foreach ( $roha_hospital_accred_paragraphs as $roha_paragraph ) : ?>
                <p><?php echo esc_html( $roha_paragraph['text'] ); ?></p>
                <?php endforeach; ?>
            </div>
            <div class="split-media">
                <div class="img-ph dark">
                    <div class="accred-slider" id="accredSlider">
                        <?php foreach ( $roha_hospital_accred_images as $roha_accred_index => $roha_accred_slide ) :
                            $roha_accred_slide_url     = ! empty( $roha_accred_slide['image']['url'] ) ? $roha_accred_slide['image']['url'] : '';
                            $roha_accred_slide_caption = $roha_accred_slide['caption'] ?? '';
                            if ( ! $roha_accred_slide_url ) {
                                continue;
                            }
                            ?>
                        <div class="accred-slide<?php echo 0 === $roha_accred_index ? ' active' : ''; ?>" data-caption="<?php echo esc_attr( $roha_accred_slide_caption ); ?>">
                            <img src="<?php echo esc_url( $roha_accred_slide_url ); ?>" alt="<?php echo esc_attr( $roha_accred_slide_caption ?: 'Accreditation Aspirations' ); ?>">
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <span class="cap" id="accredCap"><?php echo esc_html( $roha_hospital_accred_images[0]['caption'] ?? '' ); ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if ( count( $roha_hospital_accred_images ) > 1 ) : ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const slider = document.getElementById('accredSlider');
    if (!slider) return;
    const slides = slider.querySelectorAll('.accred-slide');
    if (slides.length < 2) return;
    const cap = document.getElementById('accredCap');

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
