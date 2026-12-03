<?php
/**
 * ========== PAGE BUILDER: STATS / COUNTERS ==========
 * One row of the page builder flexible content field, layout "stats".
 * Rendered by roha_render_page_builder() in render.php.
 */

$roha_pb_stats_theme = get_sub_field( 'theme' ) ?: 'dark';
$roha_pb_stats_items = get_sub_field( 'items' );
$roha_pb_stats_uid   = 'rbStats' . wp_unique_id();
?>
<?php if ( $roha_pb_stats_items ) : ?>
<section class="rb-stats rb-stats--<?php echo esc_attr( $roha_pb_stats_theme ); ?>" id="<?php echo esc_attr( $roha_pb_stats_uid ); ?>">
	<div class="rb-stats-inner">
		<?php foreach ( $roha_pb_stats_items as $roha_stat ) : ?>
			<div class="rb-stat-item">
				<span class="rb-stat-number" data-target="<?php echo esc_attr( $roha_stat['target'] ); ?>"<?php echo ! empty( $roha_stat['prefix'] ) ? ' data-prefix="' . esc_attr( $roha_stat['prefix'] ) . '"' : ''; ?><?php echo ! empty( $roha_stat['suffix'] ) ? ' data-suffix="' . esc_attr( $roha_stat['suffix'] ) . '"' : ''; ?>><?php echo esc_html( $roha_stat['prefix'] ?? '' ); ?>0<?php echo esc_html( $roha_stat['suffix'] ?? '' ); ?></span>
				<span class="rb-stat-label"><?php echo esc_html( $roha_stat['label'] ); ?></span>
				<?php if ( ! empty( $roha_stat['description'] ) ) : ?>
					<span class="rb-stat-description"><?php echo esc_html( $roha_stat['description'] ); ?></span>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
</section>
<script>
(function () {
	var section = document.getElementById('<?php echo esc_js( $roha_pb_stats_uid ); ?>');
	if ( ! section ) return;
	var counters = section.querySelectorAll('.rb-stat-number');

	function animate( counter ) {
		var target = Number( counter.dataset.target );
		if ( Number.isNaN( target ) ) return;
		var prefix = counter.dataset.prefix || '';
		var suffix = counter.dataset.suffix || '';
		var duration = 1600;
		var start = performance.now();

		function step( now ) {
			var progress = Math.min( ( now - start ) / duration, 1 );
			var eased = 1 - Math.pow( 1 - progress, 3 );
			var value = Math.floor( eased * target );
			counter.textContent = prefix + value.toLocaleString() + suffix;
			if ( progress < 1 ) {
				requestAnimationFrame( step );
			} else {
				counter.textContent = prefix + target.toLocaleString() + suffix;
			}
		}
		requestAnimationFrame( step );
	}

	if ( 'IntersectionObserver' in window ) {
		var observer = new IntersectionObserver( function ( entries, obs ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					animate( entry.target );
					obs.unobserve( entry.target );
				}
			} );
		}, { threshold: 0.2 } );
		counters.forEach( function ( counter ) { observer.observe( counter ); } );
	} else {
		counters.forEach( animate );
	}
})();
</script>
<?php endif; ?>
