<?php get_header(); ?>

<style>
<?php require ROHA_THEME_DIR . '/components/progress/progress.css'; ?>
</style>

<?php
require ROHA_THEME_DIR . '/components/progress/hero.php';
require ROHA_THEME_DIR . '/components/progress/scrollytelling.php';
require ROHA_THEME_DIR . '/components/progress/newsletter.php';
?>

<!-- Sync the sticky media panel to the active step as the visitor scrolls -->
<script>
(function() {
    'use strict';

    function init() {
        var steps = document.querySelectorAll('.progress-step');
        var slides = document.querySelectorAll('.progress-media-slide');

        if (steps.length === 0) return;

        function updateActive(index) {
            steps.forEach(function(s) { s.classList.remove('active'); });
            if (steps[index]) steps[index].classList.add('active');

            slides.forEach(function(s) { s.classList.remove('active'); });
            if (slides[index]) {
                slides[index].classList.add('active');
            } else if (slides.length > 0) {
                slides[0].classList.add('active');
            }
        }

        if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
            gsap.registerPlugin(ScrollTrigger);

            updateActive(0);

            steps.forEach(function(step, index) {
                ScrollTrigger.create({
                    trigger: step,
                    start: 'top center',
                    end: 'bottom center',
                    onEnter: function() { updateActive(index); },
                    onEnterBack: function() { updateActive(index); }
                });
            });

            setTimeout(function() { ScrollTrigger.refresh(); }, 100);
            return;
        }

        // Fallback: plain IntersectionObserver if GSAP failed to load
        updateActive(0);

        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    var index = parseInt(entry.target.getAttribute('data-step'), 10);
                    updateActive(index);
                }
            });
        }, {
            threshold: 0.3,
            rootMargin: '0px 0px -50px 0px'
        });

        steps.forEach(function(step) { observer.observe(step); });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
</script>

<?php get_footer( 'progress' ); ?>
