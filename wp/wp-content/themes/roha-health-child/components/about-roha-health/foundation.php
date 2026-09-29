<?php
/**
 * ========== 04: ROHA HEALTH FOUNDATION ==========
 * Content editable on this page's edit screen, Foundation tab.
 */

$roha_about_foundation_num     = get_field( 'about_foundation_num' ) ?: '04';
$roha_about_foundation_heading = get_field( 'about_foundation_heading' ) ?: 'The Roha Health Foundation';
$roha_about_foundation_lead    = get_field( 'about_foundation_lead' ) ?: 'Care extends beyond our hospital walls — into the community.';
$roha_about_foundation_desc    = get_field( 'about_foundation_desc' ) ?: 'The Roha Health Foundation is the social impact arm of Roha Health, established to advance healthier, more resilient communities through sustainable healthcare, education, and environmental initiatives. Founded in 2021, the Foundation works alongside Roha Medical Campus and a network of partners to create meaningful, long-term impact across Ethiopia.';

$roha_about_foundation_cards = get_field( 'about_foundation_cards' );
if ( ! $roha_about_foundation_cards ) {
	$roha_about_foundation_cards = array(
		array( 'title' => 'Healthcare &amp; Community Wellbeing', 'description' => 'We support health promotion campaigns, medical education, and community initiatives that improve health literacy, strengthen healthcare delivery, and promote healthier lives across Ethiopia.' ),
		array( 'title' => 'Environmental Sustainability', 'description' => 'From urban green spaces to climate-conscious initiatives, we invest in projects that promote environmental stewardship, sustainable development, and healthier communities.' ),
		array( 'title' => 'Education &amp; Capacity Building', 'description' => 'We invest in professional development, youth engagement, innovation, and skills-building programs that strengthen the next generation of healthcare leaders and community changemakers.' ),
		array( 'title' => 'Social Impact &amp; Partnerships', 'description' => 'Working alongside Roha Health and strategic partners, we deliver corporate social responsibility initiatives that address community needs and create sustainable social impact.' ),
	);
}

$roha_about_gallery = get_field( 'about_foundation_gallery' );
if ( ! $roha_about_gallery ) {
	$roha_about_gallery = array(
		array( 'image' => array( 'url' => ROHA_THEME_URI . '/assets/roha-images/roha_health_hero (1).jpg' ), 'caption' => 'Campus Render', 'dark' => false ),
		array( 'image' => array( 'url' => ROHA_THEME_URI . '/assets/roha-images/roha_health_hero (2).jpg' ), 'caption' => 'Construction Progress', 'dark' => false ),
		array( 'image' => array( 'url' => ROHA_THEME_URI . '/assets/roha-images/roha_health_hero (3).jpg' ), 'caption' => 'Site Visit', 'dark' => true ),
		array( 'image' => array( 'url' => ROHA_THEME_URI . '/assets/roha-images/roha_health_hero (4).jpg' ), 'caption' => 'Leadership Visit', 'dark' => false ),
	);
}
?>
<!-- 04: ROHA HEALTH FOUNDATION -->
<section class="arh-foundation">
    <div class="arh-foundation-blob"></div>
    <div class="arh-foundation-inner">
        <div class="arh-foundation-head">
            <div class="arh-foundation-head-top">
                <span class="arh-eyebrow-num"><?php echo esc_html( $roha_about_foundation_num ); ?></span>
                <h2><?php echo esc_html( $roha_about_foundation_heading ); ?></h2>
            </div>
            <p class="arh-foundation-lead"><?php echo esc_html( $roha_about_foundation_lead ); ?></p>
            <p class="arh-foundation-desc"><?php echo esc_html( $roha_about_foundation_desc ); ?></p>
        </div>

        <div class="arh-foundation-grid">
            <?php foreach ( $roha_about_foundation_cards as $roha_card_index => $roha_card ) : ?>
            <div class="arh-foundation-card">
                <div class="arh-foundation-card-num"><?php printf( '%02d', $roha_card_index + 1 ); ?></div>
                <div class="arh-foundation-card-title"><?php echo wp_kses_post( $roha_card['title'] ); ?></div>
                <p><?php echo esc_html( $roha_card['description'] ); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- IMAGE SLIDER -->
    <section class="arh-gallery">
        <div class="arh-wrap">
            <div class="arh-gallery-scroll" id="foundationGalleryTrack">
                <?php foreach ( $roha_about_gallery as $roha_gallery_item ) :
                    $roha_gallery_image_url = ! empty( $roha_gallery_item['image']['url'] ) ? $roha_gallery_item['image']['url'] : '';
                    $roha_gallery_class     = 'arh-gallery-item' . ( ! empty( $roha_gallery_item['dark'] ) ? ' arh-gallery-item-dark' : '' );
                    ?>
                <div class="<?php echo esc_attr( $roha_gallery_class ); ?>">
                    <?php if ( $roha_gallery_image_url ) : ?>
                    <img src="<?php echo esc_url( $roha_gallery_image_url ); ?>" alt="<?php echo esc_attr( $roha_gallery_item['caption'] ); ?>">
                    <?php endif; ?>
                    <span class="arh-gallery-caption"><?php echo esc_html( $roha_gallery_item['caption'] ); ?></span>
                </div>
                <?php endforeach; ?>
            </div>
            <?php if ( count( $roha_about_gallery ) > 1 ) : ?>
            <div class="arh-gallery-dots" id="foundationGalleryDots">
                <?php foreach ( $roha_about_gallery as $roha_dot_index => $roha_dot ) : ?>
                <button type="button" class="arh-gallery-dot<?php echo 0 === $roha_dot_index ? ' active' : ''; ?>" aria-label="<?php echo esc_attr( sprintf( 'Go to slide %d', $roha_dot_index + 1 ) ); ?>" data-slide-index="<?php echo esc_attr( $roha_dot_index ); ?>"></button>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
</section>

<?php if ( count( $roha_about_gallery ) > 1 ) : ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const track = document.getElementById('foundationGalleryTrack');
    if (!track) return;
    const slides = track.children;
    if (slides.length < 2) return;

    const dotsWrap = document.getElementById('foundationGalleryDots');
    const dots = dotsWrap ? dotsWrap.querySelectorAll('.arh-gallery-dot') : [];

    const intervalMs = 2600;
    let current = 0;
    let autoplay;

    function slideLeft(index) {
        return slides[index].offsetLeft;
    }

    function updateDots() {
        dots.forEach(function( dot, index ) {
            dot.classList.toggle('active', index === current);
        });
    }

    function goToSlide(index) {
        current = ( index + slides.length ) % slides.length;
        track.scrollTo({ left: slideLeft(current), behavior: 'smooth' });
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
        let closest = 0;
        let closestDist = Infinity;
        for (let i = 0; i < slides.length; i++) {
            const dist = Math.abs(slideLeft(i) - track.scrollLeft);
            if (dist < closestDist) {
                closestDist = dist;
                closest = i;
            }
        }
        current = closest;
        updateDots();
    }

    track.addEventListener('scroll', function() {
        window.requestAnimationFrame(syncCurrentFromScroll);
    }, { passive: true });

    track.addEventListener('mouseenter', stopAutoplay);
    track.addEventListener('touchstart', stopAutoplay, { passive: true });
    track.addEventListener('mouseleave', startAutoplay);
    track.addEventListener('touchend', startAutoplay);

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
