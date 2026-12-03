<?php
/**
 * Template Name: Progress & Milestones
 *
 * Previously had no Template Name header, so WordPress could only reach
 * this file via its default page-{slug}.php auto-match — meaning the page
 * never had this template explicitly assigned via Page Attributes, so its
 * _wp_page_template postmeta was never actually set to
 * "page-progress-milestones.php". ACF's page_template location rule reads
 * that same postmeta, so the "Progress & Milestones" ACF group (Sections /
 * Hero / Newsletter) could never match and silently never appeared in
 * wp-admin. Adding this header makes the template selectable like every
 * other page template in this theme — go to Page Attributes on this page
 * and explicitly (re)select "Progress & Milestones" once to set that
 * postmeta and make the ACF fields appear.
 */
get_header();
?>

<style>
<?php require ROHA_THEME_DIR . '/components/progress/progress.css'; ?>
<?php require ROHA_THEME_DIR . '/components/builder/builder.css'; ?>
</style>

<?php
// Order & visibility editable on this page's edit screen, Sections tab.
roha_render_ordered_sections(
	'progress_sections_order',
	array(
		'hero'           => '/components/progress/hero.php',
		'scrollytelling' => '/components/progress/scrollytelling.php',
		'newsletter'     => '/components/progress/newsletter.php',
	),
	array(
		array( 'section' => 'hero', 'enabled' => true ),
		array( 'section' => 'scrollytelling', 'enabled' => true ),
		array( 'section' => 'newsletter', 'enabled' => true ),
	)
);
?>

<!-- Sync the sticky media panel to the active step as the visitor scrolls -->
<script>
(function() {
    'use strict';

    function init() {
        var steps = document.querySelectorAll('.progress-step');
        var slides = document.querySelectorAll('.progress-media-slide');
        var textSteps = document.querySelector('.progress-text-steps');
        var mediaPanel = document.querySelector('.progress-media-panel');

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

            // Pin the media panel for the duration of the text column.
            // CSS `position: sticky` (see progress.css) can't be relied on here: browsers
            // without `overflow-x: clip` (Safari < 16) still get the fallback
            // `overflow-x: hidden` on <body> (assets/css/roha-custom.css), and a
            // non-visible overflow-x with an unset overflow-y makes overflow-y
            // compute to `auto` — that turns <body>/<html> into a scroll container
            // that breaks native sticky positioning in the browsers we tested.
            // ScrollTrigger's pin uses `position: fixed` instead, which isn't
            // affected by an ancestor's `overflow`, only by `transform`/`filter` —
            // and nothing in this page's ancestor chain sets those.
            if (mediaPanel && textSteps) {
                ScrollTrigger.matchMedia({
                    '(min-width: 861px)': function() {
                        ScrollTrigger.create({
                            trigger: textSteps,
                            start: 'top top+=96',
                            end: 'bottom bottom',
                            pin: mediaPanel,
                            pinSpacing: false
                        });
                    }
                });
            }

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

<?php get_footer(); ?>
