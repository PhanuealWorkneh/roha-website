<!-- ========== FOOTER ========== -->
<?php
$roha_footer_logo      = get_field( 'footer_logo', 'option' ) ?: ROHA_THEME_URI . '/assets/images/roha logo-01.png';
$roha_footer_title     = get_field( 'footer_brand_title', 'option' ) ?: 'Roha Medical Campus';
$roha_footer_tagline   = get_field( 'footer_tagline', 'option' ) ?: 'An integrated health campus under development in Addis Ababa, Ethiopia — built for the continent.';
$roha_footer_contacts  = get_field( 'footer_contact_details', 'option' );
$roha_footer_copyright = get_field( 'footer_copyright', 'option' ) ?: 'Roha Health';
$roha_footer_socials   = get_field( 'footer_social_links', 'option' );

if ( ! $roha_footer_contacts ) {
	$roha_footer_contacts = array(
		array( 'type' => 'address', 'value' => '379 Cape Verde Street' ),
		array( 'type' => 'phone', 'value' => '+251 1163 93 910' ),
		array( 'type' => 'email', 'value' => 'info@rohahealth.com' ),
	);
}
?>
<footer>
  <div class="footer-grid">
    <div class="footer-brand">
      <img class="footer-logo" src="<?php echo esc_url( $roha_footer_logo ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" height="40">
      <h3><?php echo esc_html( $roha_footer_title ); ?></h3>
      <p><?php echo esc_html( $roha_footer_tagline ); ?></p>
      <address>
        <?php foreach ( $roha_footer_contacts as $roha_i => $roha_contact ) :
          if ( empty( $roha_contact['value'] ) ) {
            continue;
          }
          if ( $roha_i > 0 ) {
            echo '<br>';
          }
          $roha_href = roha_footer_contact_href( $roha_contact['type'], $roha_contact['value'] );
          if ( $roha_href ) :
        ?>
          <a href="<?php echo esc_attr( $roha_href ); ?>"><?php echo esc_html( $roha_contact['value'] ); ?></a>
        <?php else : ?>
          <?php echo esc_html( $roha_contact['value'] ); ?>
        <?php endif; ?>
        <?php endforeach; ?>
      </address>
      <?php if ( $roha_footer_socials ) : ?>
        <div class="footer-social">
          <?php foreach ( $roha_footer_socials as $roha_social ) :
            if ( empty( $roha_social['url'] ) || empty( $roha_social['icon_class'] ) ) {
              continue;
            }
          ?>
            <a href="<?php echo esc_url( $roha_social['url'] ); ?>" class="footer-social-link" aria-label="<?php echo esc_attr( $roha_social['label'] ? $roha_social['label'] : 'Social link' ); ?>" target="_blank" rel="noopener">
              <i class="<?php echo esc_attr( $roha_social['icon_class'] ); ?>"></i>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
    <div class="footer-col">
      <h4><?php echo esc_html( roha_nav_menu_name( 'footer_explore', 'Explore' ) ); ?></h4>
      <?php
      wp_nav_menu( array(
        'theme_location' => 'footer_explore',
        'container'      => false,
        'menu_class'     => 'footer-nav',
        'depth'          => 1,
        'fallback_cb'    => 'roha_footer_explore_nav_fallback',
      ) );
      ?>
    </div>
    <div class="footer-col">
      <h4><?php echo esc_html( roha_nav_menu_name( 'footer_resources', 'Resources' ) ); ?></h4>
      <?php
      wp_nav_menu( array(
        'theme_location' => 'footer_resources',
        'container'      => false,
        'menu_class'     => 'footer-nav',
        'depth'          => 1,
        'fallback_cb'    => 'roha_footer_resources_nav_fallback',
      ) );
      ?>
    </div>
  </div>
  <div class="footer-bottom">© <?php echo esc_html( date( 'Y' ) ); ?> <?php echo esc_html( $roha_footer_copyright ); ?>. All rights reserved.</div>
</footer>
<script>
document.addEventListener('DOMContentLoaded', function() {
  const navbar = document.getElementById('mainNavbar');
  const navLinks = document.getElementById('navLinks');
  const expandMenuBtn = document.getElementById('expandMenuBtn');
  const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
  const sideDrawer = document.getElementById('sideDrawer');
  const overlay = document.getElementById('sidebarOverlay');
  const closeSidebarBtn = document.getElementById('closeSidebarBtn');
  let isMenuExpanded = false;

  if (expandMenuBtn) {
    expandMenuBtn.addEventListener('click', function() {
      isMenuExpanded = !isMenuExpanded;
      navLinks.classList.toggle('active', isMenuExpanded);
      const icon = isMenuExpanded ? 'fa-chevron-circle-up' : 'fa-chevron-circle-down';
      const label = isMenuExpanded ? 'CLOSE' : 'MENU';
      expandMenuBtn.innerHTML = `<i class="fas ${icon}"></i>&nbsp;<span style="font-size:0.65rem;font-family:'Poppins',sans-serif;font-weight:700;letter-spacing:0.12em;">${label}</span>`;
    });
  }

  // Lock both <html> and <body>: iOS Safari only honours the lock on <html>.
  function setPageScrollLock(locked) {
    const value = locked ? 'hidden' : '';
    document.documentElement.style.overflow = value;
    document.body.style.overflow = value;
  }
  function openSidebar() { sideDrawer.classList.add('open'); overlay.classList.add('active'); setPageScrollLock(true); }
  function closeSidebar() { sideDrawer.classList.remove('open'); overlay.classList.remove('active'); setPageScrollLock(false); }
  if (sidebarToggleBtn) sidebarToggleBtn.onclick = openSidebar;
  if (overlay) overlay.onclick = closeSidebar;
  if (closeSidebarBtn) closeSidebarBtn.onclick = closeSidebar;
  document.querySelectorAll('.sidebar-menu a').forEach(link => link.addEventListener('click', closeSidebar));

  if (navbar) {
    const updateNavbar = () => navbar.classList.toggle('scrolled', window.scrollY > 60);
    window.addEventListener('scroll', updateNavbar, { passive: true });
    updateNavbar();
  }
});

/*
 * Wheel-gesture helper shared by the hero slider and milestone track.
 * A Mac trackpad / Magic Mouse (and Safari in particular) sends a long tail
 * of inertial wheel events after every swipe. Treating each event as a new
 * "step" made one swipe skip several slides, and preventDefault() on that
 * tail kept the page from scrolling at all. Here a gesture is one burst of
 * wheel events: it produces one step, and the rest of the burst is swallowed
 * until the wheel goes quiet for GESTURE_GAP ms.
 */
function rohaWheelStepper(onStep) {
  const GESTURE_GAP = 180;   // ms of silence that ends a gesture
  const MIN_DELTA = 4;       // ignore tiny jitter
  let locked = false;
  let quietTimer = null;

  return function (e) {
    // Horizontal-intent gestures (trackpad side swipes) are left to the browser.
    if (Math.abs(e.deltaX) > Math.abs(e.deltaY)) return false;

    if (locked) {
      clearTimeout(quietTimer);
      quietTimer = setTimeout(() => { locked = false; }, GESTURE_GAP);
      e.preventDefault();
      return true;
    }

    if (Math.abs(e.deltaY) < MIN_DELTA) return false;
    if (!onStep(e.deltaY > 0 ? 1 : -1)) return false; // at an edge → let the page scroll

    e.preventDefault();
    locked = true;
    quietTimer = setTimeout(() => { locked = false; }, GESTURE_GAP);
    return true;
  };
}

// Hero Slider
(function() {
  const heroSection = document.getElementById('heroSection');
  if (!heroSection) return;

  const track = document.getElementById('heroTrack');
  const tlFill = document.getElementById('heroTlFill');
  const tlDots = document.getElementById('heroTlDots');
  const downHint = document.getElementById('heroDownHint');
  const heroTimeline = document.getElementById('heroTimeline');

  // Slide count and labels come from the rendered slides (ACF repeater), not hardcoded
  const slides = document.querySelectorAll('.h-hero-slide');
  const H_SLIDES = slides.length;
  if (!H_SLIDES) return;
  let currentIndex = 0;
  let isAnimating = false;
  let autoInterval;

  // Size the filmstrip to the slide count (CSS default assumes 4: 400% / 25%)
  track.style.width = (H_SLIDES * 100) + '%';
  slides.forEach(slide => { slide.style.width = (100 / H_SLIDES) + '%'; });

  slides.forEach((slide, i) => {
    const dot = document.createElement('div');
    dot.className = 'hero-tl-dot';
    const label = document.createElement('span');
    label.className = 'dot-label';
    label.textContent = slide.dataset.label || '';
    dot.appendChild(label);
    dot.addEventListener('click', () => goToSlide(i));
    tlDots.appendChild(dot);
  });

  const dots = document.querySelectorAll('.hero-tl-dot');

  function goToSlide(index, force) {
    if (index < 0) index = 0;
    if (index >= H_SLIDES) index = H_SLIDES - 1;
    if (!force && (isAnimating || index === currentIndex)) return;
    isAnimating = true;
    slides.forEach((slide, i) => slide.classList.toggle('active', i === index));
    track.style.transform = `translateX(-${index * (100 / H_SLIDES)}%)`;
    tlFill.style.width = (H_SLIDES > 1 ? (index / (H_SLIDES - 1)) * 100 : 100) + '%';
    dots.forEach((dot, i) => {
      dot.classList.toggle('reached', i <= index);
      dot.classList.toggle('active', i === index);
    });
    if (downHint) downHint.style.opacity = index === H_SLIDES - 1 ? '1' : '0.4';
    currentIndex = index;
    setTimeout(() => { isAnimating = false; }, 750);
  }

  function updateTimelineVisibility() {
    if (heroSection && heroTimeline) {
      const heroBottom = heroSection.offsetTop + heroSection.offsetHeight;
      heroTimeline.classList.toggle('hidden', window.scrollY + 100 > heroBottom);
    }
  }

  // One wheel gesture = one slide. At the first/last slide the gesture is not
  // consumed, so the page scrolls normally on to the next section.
  const heroWheel = rohaWheelStepper(function(direction) {
    const rect = heroSection.getBoundingClientRect();
    if (rect.top > 100 || rect.bottom < 100) return false;
    const next = currentIndex + direction;
    if (next < 0 || next >= H_SLIDES) return false;
    goToSlide(next, true);
    clearInterval(autoInterval);
    return true;
  });
  heroSection.addEventListener('wheel', heroWheel, { passive: false });

  let touchStartX = 0;
  let touchStartY = 0;
  heroSection.addEventListener('touchstart', (e) => {
    touchStartX = e.changedTouches[0].screenX;
    touchStartY = e.changedTouches[0].screenY;
  }, { passive: true });
  heroSection.addEventListener('touchend', (e) => {
    const diff = e.changedTouches[0].screenX - touchStartX;
    const diffY = e.changedTouches[0].screenY - touchStartY;
    // Only a mostly-horizontal swipe changes slides; vertical swipes scroll the page.
    if (Math.abs(diff) > 40 && Math.abs(diff) > Math.abs(diffY)) {
      if (diff > 0 && currentIndex > 0) goToSlide(currentIndex - 1);
      else if (diff < 0 && currentIndex < H_SLIDES - 1) goToSlide(currentIndex + 1);
    }
  });

  if (downHint) downHint.addEventListener('click', () => {
    const stats = document.querySelector('.stats-bar');
    if (stats) stats.scrollIntoView({ behavior: 'smooth' });
  });

  function startAutoAdvance() {
    if (autoInterval) clearInterval(autoInterval);
    autoInterval = setInterval(() => {
      if (currentIndex < H_SLIDES - 1) goToSlide(currentIndex + 1);
      else clearInterval(autoInterval);
    }, 6000);
  }

  heroSection.addEventListener('click', () => clearInterval(autoInterval));
  window.addEventListener('scroll', updateTimelineVisibility, { passive: true });

  goToSlide(0, true);
  startAutoAdvance();
  updateTimelineVisibility();
})();

// Fade-up on scroll
const fadeEls = document.querySelectorAll('.fade-up');
const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => { if (entry.isIntersecting) entry.target.classList.add('visible'); });
}, { threshold: 0.1 });
fadeEls.forEach(el => observer.observe(el));

// Smooth anchor scroll
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function(e) {
    const hash = this.getAttribute('href');
    if (hash === '#' || hash === 'javascript:void(0)') return;
    const target = document.querySelector(hash);
    if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
  });
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const milestoneTrack = document.querySelector(".milestone-track");
    if (!milestoneTrack) return;

    // Vertical wheel over the track moves it one card per gesture. The old
    // `scrollLeft += deltaY` fought the track's mandatory scroll-snap and
    // smooth scroll-behavior: Safari snapped every small trackpad delta back,
    // so the track never moved while preventDefault() also blocked the page.
    // At either end the gesture falls through so the page keeps scrolling.
    milestoneTrack.addEventListener("wheel", rohaWheelStepper(function (direction) {
        const maxScrollLeft = milestoneTrack.scrollWidth - milestoneTrack.clientWidth;
        const current = milestoneTrack.scrollLeft;
        if (direction > 0 && current >= maxScrollLeft - 2) return false;
        if (direction < 0 && current <= 2) return false;

        const card = milestoneTrack.querySelector(".milestone-card");
        const gap = parseFloat(getComputedStyle(milestoneTrack).columnGap) || 0;
        const step = card ? card.offsetWidth + gap : milestoneTrack.clientWidth;
        const target = Math.max(0, Math.min(current + direction * step, maxScrollLeft));
        milestoneTrack.scrollTo({ left: target, behavior: "smooth" });
        return true;
    }), { passive: false });
});
</script>

<script>
// Milestones: prev/next arrows + auto-slide
document.addEventListener("DOMContentLoaded", function () {
    const milestoneTrack = document.querySelector(".milestone-track");
    if (!milestoneTrack) return;

    const slider = milestoneTrack.closest(".milestone-slider");
    const prevBtn = slider ? slider.querySelector(".milestone-nav-prev") : null;
    const nextBtn = slider ? slider.querySelector(".milestone-nav-next") : null;

    const AUTO_DELAY = 4000;          // time between auto slides
    const RESUME_AFTER = 6000;        // pause after the user interacts
    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    let inView = false;
    let hovering = false;
    let pausedUntil = 0;

    function maxScroll() {
        return milestoneTrack.scrollWidth - milestoneTrack.clientWidth;
    }

    function stepSize() {
        const card = milestoneTrack.querySelector(".milestone-card");
        const gap = parseFloat(getComputedStyle(milestoneTrack).columnGap) || 0;
        return card ? card.offsetWidth + gap : milestoneTrack.clientWidth;
    }

    function slide(direction) {
        const max = maxScroll();
        const current = milestoneTrack.scrollLeft;
        let target;

        if (direction > 0) {
            target = current >= max - 5 ? 0 : Math.min(current + stepSize(), max);
        } else {
            target = current <= 5 ? max : Math.max(current - stepSize(), 0);
        }

        milestoneTrack.scrollTo({ left: target, behavior: "smooth" });
    }

    function userInteracted() {
        pausedUntil = Date.now() + RESUME_AFTER;
    }

    function updateOverflow() {
        if (slider) slider.classList.toggle("no-overflow", maxScroll() <= 1);
    }

    if (prevBtn) prevBtn.addEventListener("click", function () { userInteracted(); slide(-1); });
    if (nextBtn) nextBtn.addEventListener("click", function () { userInteracted(); slide(1); });

    // Pause auto-slide while the user is engaging with the slider
    if (slider) {
        slider.addEventListener("mouseenter", function () { hovering = true; });
        slider.addEventListener("mouseleave", function () { hovering = false; });
        slider.addEventListener("focusin", function () { hovering = true; });
        slider.addEventListener("focusout", function () { hovering = false; });
    }
    milestoneTrack.addEventListener("touchstart", userInteracted, { passive: true });
    milestoneTrack.addEventListener("wheel", userInteracted, { passive: true });

    // Only auto-slide while the section is on screen
    new IntersectionObserver(function (entries) {
        inView = entries[0].isIntersecting;
    }, { threshold: 0.35 }).observe(milestoneTrack);

    updateOverflow();
    window.addEventListener("resize", updateOverflow);
    window.addEventListener("load", updateOverflow);

    if (!reduceMotion) {
        setInterval(function () {
            if (!inView || hovering || document.hidden || Date.now() < pausedUntil || maxScroll() <= 1) return;
            slide(1);
        }, AUTO_DELAY);
    }
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const milestoneTrack = document.querySelector(".milestone-track");
    if (!milestoneTrack) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                milestoneTrack.classList.add("animate-line");
                observer.unobserve(milestoneTrack);
            }
        });
    }, {
        threshold: 0.35
    });

    observer.observe(milestoneTrack);
});
</script>
<?php wp_footer(); ?>
</body>
</html>
