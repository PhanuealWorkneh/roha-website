<?php
/**
 * ========== GREEN HOSPITAL / STANDARDS ==========
 * Content editable on this page's edit screen, Standards tab.
 */

$roha_hospital_standards_lede    = get_field( 'hospital_standards_lede' ) ?: 'Green hospital ecosystem';
$roha_hospital_standards_heading = get_field( 'hospital_standards_heading' ) ?: 'Ethiopia\'s first <em class="text-yellow">EDGE-certified</em> hospital design';

$roha_hospital_standards_paragraphs = get_field( 'hospital_standards_intro_paragraphs' );
if ( ! $roha_hospital_standards_paragraphs ) {
	$roha_hospital_standards_paragraphs = array(
		array( 'text' => 'EDGE — Excellence in Design for Greater Efficiencies — is a green building standard from the World Bank Group\'s IFC, awarded only after independent verification of a building\'s projected energy, water, and material savings.' ),
		array( 'text' => 'In late 2024, Roha earned preliminary EDGE certification for its hospital design: the first time this recognition has gone to a healthcare facility in Ethiopia.' ),
	);
}

$roha_hospital_standards_certificate = get_field( 'hospital_standards_certificate_image' );
$roha_hospital_standards_cert_url    = ! empty( $roha_hospital_standards_certificate['url'] ) ? $roha_hospital_standards_certificate['url'] : 'https://rohamedicalcampus.com/wp-content/uploads/2024/11/EDGE-certificate-1536x1097.jpg';

$roha_hospital_standards_stats = get_field( 'hospital_standards_stats' );
if ( ! $roha_hospital_standards_stats ) {
	$roha_hospital_standards_stats = array(
		array( 'target' => 35, 'suffix' => '%', 'label' => 'Energy Consumption Reduction', 'description' => 'in overall operational energy use.' ),
		array( 'target' => 24, 'suffix' => '%', 'label' => 'Embodied Energy Reduction', 'description' => 'in energy tied to building materials.' ),
		array( 'target' => 21, 'suffix' => '%', 'label' => 'Water Usage Reduction', 'description' => 'in daily facility water consumption.' ),
	);
}

$roha_hospital_standards_features = get_field( 'hospital_standards_features' );
if ( ! $roha_hospital_standards_features ) {
	$roha_hospital_standards_features = array(
		array( 'icon_class' => 'fa-solid fa-temperature-arrow-down', 'title' => 'Thermally Activated Building System (TABS)', 'description' => 'Chilled water runs through pipes embedded in the building\'s own concrete structure, turning it into an efficient, low-energy cooling reservoir — the first large-scale use of this system in Ethiopia.' ),
		array( 'icon_class' => 'fa-solid fa-solar-panel', 'title' => '1MW Solar Power Array', 'description' => 'A 1MW solar installation paired with battery storage will offset the hospital\'s reliance on the grid and lower its long-term operating costs.' ),
		array( 'icon_class' => 'fa-solid fa-tree', 'title' => 'Miyawaki Forest', 'description' => 'A 12,000-tree native forest surrounds the campus, acting as a natural carbon sink while creating a calm, biodiverse setting for patients and staff.' ),
		array( 'icon_class' => 'fa-solid fa-faucet-drip', 'title' => 'Water-Efficient Fixtures', 'description' => 'Low-flow taps and showers, together with dual-flush toilets, are designed to meaningfully cut water consumption across the campus.' ),
		array( 'icon_class' => 'fa-solid fa-recycle', 'title' => 'Responsible Waste Management', 'description' => 'A compact, leak-proof sewage treatment plant, along with low-emission systems for hospital waste, protects the surrounding environment.' ),
		array( 'icon_class' => 'fa-solid fa-lightbulb', 'title' => 'Daylighting &amp; Smart Lighting', 'description' => 'Natural light is maximized throughout the building, supported by occupancy-sensor and zoned lighting that automatically adjusts to reduce electricity use.' ),
	);
}
?>
<section class="standards section">
    <div class="wrap">
        <div class="sec-head">
            <div class="sec-num">02</div>
            <div>
                <h2 style="color:#fff;"><?php echo wp_kses_post( $roha_hospital_standards_lede ); ?></h2>
                <div class="sec-lede"><?php echo wp_kses_post( $roha_hospital_standards_heading ); ?></div>
            </div>
        </div>

        <!-- Intro & Certificate -->
        <div class="split-grid" style="margin-bottom: 4rem;">
            <div class="split-text">
                <?php foreach ( $roha_hospital_standards_paragraphs as $roha_paragraph ) : ?>
                <p><?php echo esc_html( $roha_paragraph['text'] ); ?></p>
                <?php endforeach; ?>
            </div>
            <div class="split-media img-pair">
                <div class="img-ph dark bright img-zoomable" style="aspect-ratio: 1536/1097; background: none;" data-modal-img="<?php echo esc_url( $roha_hospital_standards_cert_url ); ?>" data-modal-caption="EDGE Certificate">
                    <img src="<?php echo esc_url( $roha_hospital_standards_cert_url ); ?>" alt="EDGE Certificate" style="width:100%; height:100%; object-fit:cover;">
                    <span class="cap" style="position: absolute; bottom: 10px; left: 10px; background: rgba(0,0,0,0.5); padding: 5px;">EDGE Certificate</span>
                    <button type="button" class="img-zoom-btn" aria-label="View full EDGE Certificate image">
                        <i class="fa-solid fa-expand" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Animated Stats -->
        <div class="animated-stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; margin-bottom: 4rem;">
            <?php foreach ( $roha_hospital_standards_stats as $roha_stat_index => $roha_stat ) : ?>
            <div class="stat-box" data-aos="fade-up" data-aos-delay="<?php echo esc_attr( 100 * ( $roha_stat_index + 1 ) ); ?>">
                <h3 style="font-size: 3rem; color: var(--roha-accent-yellow); margin-bottom: 0.5rem;"><span class="odometer" data-target="<?php echo esc_attr( $roha_stat['target'] ); ?>">0</span><?php echo esc_html( $roha_stat['suffix'] ); ?></h3>
                <h4 style="font-size: 1.1rem; color: #fff;"><?php echo esc_html( $roha_stat['label'] ); ?></h4>
                <p style="font-size: 0.9rem;"><?php echo esc_html( $roha_stat['description'] ); ?></p>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Green Features Grid -->
        <div class="pillar-grid green-features-grid" style="grid-template-columns: repeat(3, 1fr);">
            <?php foreach ( $roha_hospital_standards_features as $roha_feature_index => $roha_feature ) : ?>
            <div class="pillar" data-aos="fade-up" data-aos-delay="<?php echo esc_attr( 100 * ( $roha_feature_index + 1 ) ); ?>">
                <div class="tag"><?php printf( '%02d', $roha_feature_index + 1 ); ?></div>
                <?php if ( ! empty( $roha_feature['icon_class'] ) ) : ?>
                <div class="pillar-icon"><i class="<?php echo esc_attr( $roha_feature['icon_class'] ); ?>"></i></div>
                <?php endif; ?>
                <h3 style="font-size: 1.25rem;"><?php echo wp_kses_post( $roha_feature['title'] ); ?></h3>
                <p class="text-body"><?php echo esc_html( $roha_feature['description'] ); ?></p>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<!-- Image zoom modal -->
<div class="img-modal-overlay" id="imgModalOverlay">
    <div class="img-modal-inner">
        <button type="button" class="img-modal-close" id="imgModalClose" aria-label="Close image">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
        <img src="" alt="" id="imgModalImage">
        <div class="img-modal-caption" id="imgModalCaption"></div>
    </div>
</div>

<!-- Simple script for animated stats (Odometer effect) -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    const odometers = document.querySelectorAll('.odometer');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                let target = entry.target;
                let finalVal = parseInt(target.getAttribute('data-target'));
                let currentVal = 0;
                let step = finalVal / 40; // frames

                let counter = setInterval(() => {
                    currentVal += step;
                    if (currentVal >= finalVal) {
                        target.innerText = finalVal;
                        clearInterval(counter);
                    } else {
                        target.innerText = Math.floor(currentVal);
                    }
                }, 40);

                observer.unobserve(target);
            }
        });
    }, { threshold: 0.5 });

    odometers.forEach(odo => observer.observe(odo));

    // Image zoom modal
    const modalOverlay = document.getElementById('imgModalOverlay');
    const modalImage = document.getElementById('imgModalImage');
    const modalCaption = document.getElementById('imgModalCaption');
    const modalClose = document.getElementById('imgModalClose');

    function openImgModal(src, caption, alt) {
        modalImage.src = src;
        modalImage.alt = alt || caption || '';
        modalCaption.textContent = caption || '';
        modalOverlay.classList.add('active');
        document.documentElement.style.overflow = 'hidden'; // iOS Safari only honours the lock on <html>
        document.body.style.overflow = 'hidden';
    }

    function closeImgModal() {
        modalOverlay.classList.remove('active');
        document.documentElement.style.overflow = '';
        document.body.style.overflow = '';
        modalImage.src = '';
    }

    document.querySelectorAll('.img-zoomable').forEach(function(el) {
        const src = el.getAttribute('data-modal-img');
        const caption = el.getAttribute('data-modal-caption');
        const img = el.querySelector('img');

        el.addEventListener('click', function() {
            openImgModal(src, caption, img ? img.alt : '');
        });

        el.setAttribute('tabindex', '0');
        el.setAttribute('role', 'button');
        el.setAttribute('aria-label', 'Open ' + (caption || 'image') + ' in full view');
        el.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                openImgModal(src, caption, img ? img.alt : '');
            }
        });
    });

    modalClose.addEventListener('click', closeImgModal);
    modalOverlay.addEventListener('click', function(e) {
        if (e.target === modalOverlay) closeImgModal();
    });
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modalOverlay.classList.contains('active')) closeImgModal();
    });
});
</script>
