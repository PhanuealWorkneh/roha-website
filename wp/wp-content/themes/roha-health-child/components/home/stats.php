<?php
/**
 * ========== STATS BAR ==========
 * Content editable on the front page's edit screen, Stats tab.
 */

$roha_stats = get_field( 'stats' );

if ( ! $roha_stats ) {
	$roha_stats = array(
		array( 'target' => 300, 'prefix' => '', 'suffix' => '+', 'label' => 'Beds' ),
		array( 'target' => 5, 'prefix' => '', 'suffix' => '', 'label' => 'Centers of Excellence' ),
		array( 'target' => 110, 'prefix' => '$', 'suffix' => ' Million', 'label' => 'Investment in Healthcare' ),
	);
}
?>
<div class="stats-bar" style="padding: 80px 0px 80px;">
  <?php foreach ( $roha_stats as $roha_stats_index => $roha_stat ) : ?>
  <div class="stat-item fade-up<?php echo $roha_stats_index > 0 ? ' fade-up-delay-' . min( (int) $roha_stats_index, 2 ) : ''; ?>">
    <span class="stat-number" data-target="<?php echo esc_attr( $roha_stat['target'] ); ?>"<?php echo ! empty( $roha_stat['prefix'] ) ? ' data-prefix="' . esc_attr( $roha_stat['prefix'] ) . '"' : ''; ?><?php echo ! empty( $roha_stat['suffix'] ) ? ' data-suffix="' . esc_attr( $roha_stat['suffix'] ) . '"' : ''; ?>><?php echo esc_html( $roha_stat['prefix'] ); ?>0<?php echo esc_html( $roha_stat['suffix'] ); ?></span>
    <span class="stat-label"><?php echo esc_html( $roha_stat['label'] ); ?></span>
  </div>
  <?php endforeach; ?>
</div>


<script>
  document.addEventListener("DOMContentLoaded", () => {
  const counters = document.querySelectorAll(".stat-number");

  function animateCounter(counter) {
    const target = Number(counter.dataset.target);

    if (Number.isNaN(target)) {
      console.warn("Invalid counter target:", counter);
      return;
    }

    const prefix = counter.dataset.prefix || "";
    const suffix = counter.dataset.suffix || "";
    const duration = 1800;
    const startTime = performance.now();

    function updateCounter(currentTime) {
      const elapsedTime = currentTime - startTime;
      const progress = Math.min(elapsedTime / duration, 1);

      // Ease-out cubic animation
      const easedProgress = 1 - Math.pow(1 - progress, 3);
      const currentValue = Math.floor(easedProgress * target);

      counter.textContent = `${prefix}${currentValue.toLocaleString()}${suffix}`;

      if (progress < 1) {
        requestAnimationFrame(updateCounter);
      } else {
        counter.textContent = `${prefix}${target.toLocaleString()}${suffix}`;
      }
    }

    requestAnimationFrame(updateCounter);
  }

  if ("IntersectionObserver" in window) {
    const observer = new IntersectionObserver(
      (entries, observerInstance) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            animateCounter(entry.target);
            observerInstance.unobserve(entry.target);
          }
        });
      },
      {
        threshold: 0.2
      }
    );

    counters.forEach((counter) => observer.observe(counter));
  } else {
    // Fallback for older browsers
    counters.forEach(animateCounter);
  }
});
//   const counters = document.querySelectorAll(".stat-number");

// const animateCounter = (counter) => {
//   const target = +counter.dataset.target;
//   const prefix = counter.dataset.prefix || "";
//   const suffix = counter.dataset.suffix || "";

//   const duration = 1800;
//   const start = performance.now();

//   function update(now) {
//     const progress = Math.min((now - start) / duration, 1);

//     // Ease-out animation
//     const eased = 1 - Math.pow(1 - progress, 3);

//     const value = Math.floor(eased * target);

//     counter.textContent = `${prefix}${value}${suffix}`;

//     if (progress < 1) {
//       requestAnimationFrame(update);
//     } else {
//       counter.textContent = `${prefix}${target}${suffix}`;
//     }
//   }

//   requestAnimationFrame(update);
// };

// const observer = new IntersectionObserver((entries, obs) => {
//   entries.forEach(entry => {
//     if (entry.isIntersecting) {
//       animateCounter(entry.target);
//       obs.unobserve(entry.target); // Run only once
//     }
//   });
// }, {
//   threshold: 0.5
// });

// counters.forEach(counter => observer.observe(counter));
</script>