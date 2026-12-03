<?php
/**
 * ========== MIYAWAKI FOREST ==========
 * Content editable on this page's edit screen, Forest tab.
 */

$roha_esgpage_forest_eyebrow = get_field( 'esgpage_forest_eyebrow' ) ?: 'Miyawaki Forest';
$roha_esgpage_forest_heading = get_field( 'esgpage_forest_heading' ) ?: 'A 12,000-tree <em>living forest</em>';

$roha_esgpage_forest_paragraphs = get_field( 'esgpage_forest_paragraphs' );
if ( ! $roha_esgpage_forest_paragraphs ) {
	$roha_esgpage_forest_paragraphs = array(
		array( 'text' => 'Our facility features a thriving, 12,000-tree native urban forest cultivated using the specialized Miyawaki method. This pioneering botanical technique involves planting a dense, multi-layered mix of native species close together, stimulating intense natural competition that triggers growth up to ten times faster than traditional reforestation.' ),
		array( 'text' => 'This living infrastructure serves as a powerful carbon sink and a natural shield against regional climate risks like rising temperatures, urban heat island effects, and flash flooding. Landscaped to be patient-accessible, this dense green canopy moves beyond environmental utility to serve as a restorative natural sanctuary — lowering stress, reducing clinical anxiety, and accelerating the healing process.' ),
	);
}

$roha_esgpage_forest_gallery = get_field( 'esgpage_forest_gallery' );
if ( ! $roha_esgpage_forest_gallery ) {
	$roha_esgpage_forest_gallery = array(
		array( 'image' => null, 'caption_title' => 'Miyawaki Forest - View 1', 'caption_text' => 'The thriving green canopy of our campus.' ),
		array( 'image' => null, 'caption_title' => 'Miyawaki Forest - View 2', 'caption_text' => 'Natural sanctuaries for patient healing.' ),
		array( 'image' => null, 'caption_title' => 'Miyawaki Forest - View 3', 'caption_text' => 'Over 12,000 trees planted.' ),
	);
}
?>
<!-- MIYAWAKI FOREST -->
<section class="esg-section esg-forest">
    <div class="esg-wrap">
        <div class="esg-split-grid esg-split-grid-reverse">
            <div class="esg-split-text">
                <h2><?php echo wp_kses_post( $roha_esgpage_forest_eyebrow ); ?></h2>
                <div class="esg-eyebrow esg-eyebrow-light"><?php echo wp_kses_post( $roha_esgpage_forest_heading ); ?></div>
                <?php foreach ( $roha_esgpage_forest_paragraphs as $roha_paragraph ) : ?>
                <p><?php echo esc_html( $roha_paragraph['text'] ); ?></p>
                <?php endforeach; ?>
            </div>
            <div class="esg-split-media">
                <!-- Native CSS Carousel -->
                <div id="forestCarouselTrack" class="esg-carousel-track" style="display: flex; gap: 15px; overflow-x: auto; scroll-snap-type: x mandatory; padding-bottom: 10px;">
                    <?php foreach ( $roha_esgpage_forest_gallery as $roha_slide ) :
                        $roha_slide_image_url = ! empty( $roha_slide['image']['url'] ) ? $roha_slide['image']['url'] : '';
                        ?>
                    <div style="flex: 0 0 100%; scroll-snap-align: center;">
                        <div class="esg-img-ph esg-img-ph-dark">
                            <?php if ( $roha_slide_image_url ) : ?>
                            <img src="<?php echo esc_url( $roha_slide_image_url ); ?>" alt="<?php echo esc_attr( $roha_slide['caption_title'] ); ?>">
                            <?php endif; ?>
                            <span><?php echo esc_html( $roha_slide['caption_title'] ); ?></span>
                        </div>
                        <p style="margin-top: 8px; font-size: 0.9rem; color: var(--roha-secondary-text);"><?php echo esc_html( $roha_slide['caption_text'] ); ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php if ( count( $roha_esgpage_forest_gallery ) > 1 ) : ?>
                <div class="esg-carousel-dots esg-carousel-dots-light" id="forestCarouselDots">
                    <?php foreach ( $roha_esgpage_forest_gallery as $roha_dot_index => $roha_dot ) : ?>
                    <button type="button" class="esg-carousel-dot<?php echo 0 === $roha_dot_index ? ' active' : ''; ?>" aria-label="<?php echo esc_attr( sprintf( 'Go to slide %d', $roha_dot_index + 1 ) ); ?>" data-slide-index="<?php echo esc_attr( $roha_dot_index ); ?>"></button>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php if ( count( $roha_esgpage_forest_gallery ) > 1 ) : ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const track = document.getElementById('forestCarouselTrack');
    if (!track) return;
    const slides = track.children;
    if (slides.length < 2) return;

    const dotsWrap = document.getElementById('forestCarouselDots');
    const dots = dotsWrap ? dotsWrap.querySelectorAll('.esg-carousel-dot') : [];

    const intervalMs = 2000;
    let current = 0;
    let autoplay;

    function updateDots() {
        dots.forEach(function( dot, index ) {
            dot.classList.toggle('active', index === current);
        });
    }

    function goToSlide(index) {
        current = ( index + slides.length ) % slides.length;
        track.scrollTo({ left: current * track.clientWidth, behavior: 'smooth' });
        updateDots();
    }

    function stopAutoplay() {
        clearInterval(autoplay);
    }

    function startAutoplay() {
        stopAutoplay();
        autoplay = setInterval(function() {
            goToSlide(current + 1);
        }, intervalMs);
    }

    function syncCurrentFromScroll() {
        current = Math.round(track.scrollLeft / track.clientWidth);
        updateDots();
    }

    track.addEventListener('mouseenter', stopAutoplay);
    track.addEventListener('touchstart', stopAutoplay, { passive: true });
    track.addEventListener('mouseleave', function() {
        syncCurrentFromScroll();
        startAutoplay();
    });
    track.addEventListener('touchend', function() {
        syncCurrentFromScroll();
        startAutoplay();
    });

    dots.forEach(function( dot, index ) {
        dot.addEventListener('click', function() {
            goToSlide(index);
            startAutoplay();
        });
    });

    startAutoplay();
});
</script>
<?php endif; ?>
