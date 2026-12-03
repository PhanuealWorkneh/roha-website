<?php
/**
 * ========== HEALTH AND SAFETY ==========
 * Content editable on this page's edit screen, Safety tab.
 */

$roha_esgpage_safety_eyebrow = get_field( 'esgpage_safety_eyebrow' ) ?: 'Health &amp; Safety';
$roha_esgpage_safety_heading = get_field( 'esgpage_safety_heading' ) ?: 'Governance built on <em>proactive prevention</em>';
$roha_esgpage_safety_label   = get_field( 'esgpage_safety_button_label' ) ?: 'Download Health &amp; Safety Policy';

$roha_esgpage_safety_paragraphs = get_field( 'esgpage_safety_paragraphs' );
if ( ! $roha_esgpage_safety_paragraphs ) {
	$roha_esgpage_safety_paragraphs = array(
		array( 'text' => 'At Roha, occupational health and safety are actively managed through a dedicated Health and Safety Committee. Comprising management, site supervisors, and worker representatives, this committee ensures risks are identified early and addressed through a structured governance process.' ),
		array( 'text' => 'We proactively mitigate site-level hazards through routine inspections, targeted controls for high-risk activities, and rigorous contractor monitoring. Supported by comprehensive safety inductions, clear incident reporting channels, and continuous performance tracking, our approach ensures we continuously strengthen prevention measures as the hospital transitions from construction into full operations.' ),
	);
}

$roha_esgpage_safety_pdf     = get_field( 'esgpage_safety_pdf' );
$roha_esgpage_safety_pdf_url = ! empty( $roha_esgpage_safety_pdf['url'] ) ? $roha_esgpage_safety_pdf['url'] : '#';

$roha_esgpage_safety_gallery = get_field( 'esgpage_safety_gallery' );
if ( ! $roha_esgpage_safety_gallery ) {
	$roha_esgpage_safety_gallery = array(
		array(
			'image'         => array( 'url' => ROHA_THEME_URI . '/assets/roha-images/roha-health-and-safety-comittee.jpg' ),
			'caption_title' => 'Health &amp; Safety on Site',
			'caption_text'  => '',
		),
	);
}
?>
<!-- HEALTH AND SAFETY -->
<section class="esg-section esg-safety">
    <div class="esg-wrap">
        <div class="esg-split-grid">
            <div class="esg-split-text">
                <h2><?php echo wp_kses_post( $roha_esgpage_safety_eyebrow ); ?></h2>
                <div class="esg-eyebrow"><?php echo wp_kses_post( $roha_esgpage_safety_heading ); ?></div>
                <?php foreach ( $roha_esgpage_safety_paragraphs as $roha_paragraph ) : ?>
                <p><?php echo esc_html( $roha_paragraph['text'] ); ?></p>
                <?php endforeach; ?>
                <a href="<?php echo esc_url( $roha_esgpage_safety_pdf_url ); ?>" class="esg-btn esg-btn-secondary"<?php echo '#' !== $roha_esgpage_safety_pdf_url ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo wp_kses_post( $roha_esgpage_safety_label ); ?></a>
            </div>
            <div class="esg-split-media">
                <!-- Native CSS Carousel -->
                <div id="safetyCarouselTrack" class="esg-carousel-track" style="display: flex; gap: 15px; overflow-x: auto; scroll-snap-type: x mandatory; padding-bottom: 10px;">
                    <?php foreach ( $roha_esgpage_safety_gallery as $roha_slide ) :
                        $roha_slide_image_url = ! empty( $roha_slide['image']['url'] ) ? $roha_slide['image']['url'] : '';
                        ?>
                    <div style="flex: 0 0 100%; scroll-snap-align: center;">
                        <div class="esg-img-ph">
                            <?php if ( $roha_slide_image_url ) : ?>
                            <img src="<?php echo esc_url( $roha_slide_image_url ); ?>" alt="<?php echo esc_attr( wp_strip_all_tags( $roha_slide['caption_title'] ) ); ?>">
                            <?php endif; ?>
                            <span><?php echo wp_kses_post( $roha_slide['caption_title'] ); ?></span>
                        </div>
                        <?php if ( ! empty( $roha_slide['caption_text'] ) ) : ?>
                        <p style="margin-top: 8px; font-size: 0.9rem; color: var(--roha-secondary-text);"><?php echo esc_html( $roha_slide['caption_text'] ); ?></p>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php if ( count( $roha_esgpage_safety_gallery ) > 1 ) : ?>
                <div class="esg-carousel-dots" id="safetyCarouselDots">
                    <?php foreach ( $roha_esgpage_safety_gallery as $roha_dot_index => $roha_dot ) : ?>
                    <button type="button" class="esg-carousel-dot<?php echo 0 === $roha_dot_index ? ' active' : ''; ?>" aria-label="<?php echo esc_attr( sprintf( 'Go to slide %d', $roha_dot_index + 1 ) ); ?>" data-slide-index="<?php echo esc_attr( $roha_dot_index ); ?>"></button>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</section>

<?php if ( count( $roha_esgpage_safety_gallery ) > 1 ) : ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const track = document.getElementById('safetyCarouselTrack');
    if (!track) return;
    const slides = track.children;
    if (slides.length < 2) return;

    const dotsWrap = document.getElementById('safetyCarouselDots');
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
