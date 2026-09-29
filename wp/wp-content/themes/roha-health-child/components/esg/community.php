<?php
/**
 * ========== COMMUNITY ENGAGEMENT ==========
 * Content editable on this page's edit screen, Community tab.
 */

$roha_esgpage_community_eyebrow = get_field( 'esgpage_community_eyebrow' ) ?: 'Community Engagement';
$roha_esgpage_community_heading = get_field( 'esgpage_community_heading' ) ?: 'Engaged in our community, from the <em>ground up.</em>';

$roha_esgpage_community_paragraphs = get_field( 'esgpage_community_paragraphs' );
if ( ! $roha_esgpage_community_paragraphs ) {
	$roha_esgpage_community_paragraphs = array(
		array( 'text' => 'Our team regularly steps out of the office to spend time with Ethiopia\'s next generation, sharing career journeys with students, meeting talented graduates at job fairs, and hearing their perspectives in return. We also open our doors the other way, welcoming journalists, researchers, and visiting academics onto our campus to see our progress firsthand and take part in the broader conversation about the future of healthcare in Africa.' ),
		array( 'text' => 'That engagement is grounded in the values we want this hospital to stand for: dignity, education, and inclusion. We partner with local schools and organizations on causes that reflect those values, from health education to equity for underserved groups, forming lasting relationships within our community.' ),
	);
}

$roha_esgpage_community_gallery = get_field( 'esgpage_community_gallery' );
if ( ! $roha_esgpage_community_gallery ) {
	$roha_esgpage_community_gallery = array(
		array( 'image' => null, 'caption_title' => 'Community Engagement - View 1', 'caption_text' => 'Our team sharing career journeys with students.' ),
		array( 'image' => null, 'caption_title' => 'Community Engagement - View 2', 'caption_text' => 'Welcoming visiting academics to our campus.' ),
		array( 'image' => null, 'caption_title' => 'Community Engagement - View 3', 'caption_text' => 'Partnering with local organizations for health education.' ),
	);
}
?>
<!-- COMMUNITY ENGAGEMENT -->
<section class="esg-section esg-community">
    <div class="esg-wrap">
        <div class="esg-split-grid">
            <div class="esg-split-text">
                <h2><?php echo wp_kses_post( $roha_esgpage_community_eyebrow ); ?></h2>
                <div class="esg-eyebrow"><?php echo wp_kses_post( $roha_esgpage_community_heading ); ?></div>
                <?php foreach ( $roha_esgpage_community_paragraphs as $roha_paragraph ) : ?>
                <p><?php echo esc_html( $roha_paragraph['text'] ); ?></p>
                <?php endforeach; ?>
            </div>
            <div class="esg-split-media">
                <!-- Native CSS Carousel -->
                <div id="communityCarouselTrack" class="esg-carousel-track" style="display: flex; gap: 15px; overflow-x: auto; scroll-snap-type: x mandatory; padding-bottom: 10px;">
                    <?php foreach ( $roha_esgpage_community_gallery as $roha_slide ) :
                        $roha_slide_image_url = ! empty( $roha_slide['image']['url'] ) ? $roha_slide['image']['url'] : '';
                        ?>
                    <div style="flex: 0 0 100%; scroll-snap-align: center;">
                        <div class="esg-img-ph">
                            <?php if ( $roha_slide_image_url ) : ?>
                            <img src="<?php echo esc_url( $roha_slide_image_url ); ?>" alt="<?php echo esc_attr( $roha_slide['caption_title'] ); ?>">
                            <?php endif; ?>
                            <span><?php echo esc_html( $roha_slide['caption_title'] ); ?></span>
                        </div>
                        <p style="margin-top: 8px; font-size: 0.9rem; color: var(--roha-secondary-text);"><?php echo esc_html( $roha_slide['caption_text'] ); ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php if ( count( $roha_esgpage_community_gallery ) > 1 ) : ?>
                <div class="esg-carousel-dots" id="communityCarouselDots">
                    <?php foreach ( $roha_esgpage_community_gallery as $roha_dot_index => $roha_dot ) : ?>
                    <button type="button" class="esg-carousel-dot<?php echo 0 === $roha_dot_index ? ' active' : ''; ?>" aria-label="<?php echo esc_attr( sprintf( 'Go to slide %d', $roha_dot_index + 1 ) ); ?>" data-slide-index="<?php echo esc_attr( $roha_dot_index ); ?>"></button>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php if ( count( $roha_esgpage_community_gallery ) > 1 ) : ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const track = document.getElementById('communityCarouselTrack');
    if (!track) return;
    const slides = track.children;
    if (slides.length < 2) return;

    const dotsWrap = document.getElementById('communityCarouselDots');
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
