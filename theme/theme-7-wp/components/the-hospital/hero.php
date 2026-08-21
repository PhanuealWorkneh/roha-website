<header class="hero">
    <div class="wrap hero-grid">
        <div>
            <div class="hero-tag">The Hospital</div>
            <h1>Ethiopia's Next-Generation <em>Hospital</em></h1>
            <p class="hero-sub">300-bed Advanced Multispecialty Hospital, under construction in the heart of Addis Ababa.</p>
        </div>
        <div class="hero-visual" style="aspect-ratio: 5 / 3;">
            <div class="hero-slider" id="heroSlider">
                <div class="hero-slide active">
                    <img src="assets/roha-images/roha_health_hero (1).jpg" alt="Full-width image or render of the hospital building">
                </div>
                <!-- To add more slides, duplicate this block inside #heroSlider: -->
                <div class="hero-slide">
                    <img src="assets/roha-images/roha_health_hero (2).jpg" alt="Description">
                </div>
               
            </div>
        </div>
    </div>
</header>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const slider = document.getElementById('heroSlider');
    if (!slider) return;
    const slides = slider.querySelectorAll('.hero-slide');
    if (slides.length < 2) return;

    let current = 0;
    const intervalMs = 8000;

    setInterval(function() {
        slides[current].classList.remove('active');
        current = (current + 1) % slides.length;
        slides[current].classList.add('active');
    }, intervalMs);
});
</script>