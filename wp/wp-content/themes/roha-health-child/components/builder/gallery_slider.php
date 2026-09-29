<?php
/**
 * ========== PAGE BUILDER: IMAGE GALLERY / SLIDER ==========
 * One row of the page builder flexible content field, layout "gallery_slider".
 * Rendered by roha_render_page_builder() in render.php.
 */

$roha_pb_gs_eyebrow  = get_sub_field( 'eyebrow' );
$roha_pb_gs_heading  = get_sub_field( 'heading' );
$roha_pb_gs_autoplay = get_sub_field( 'autoplay' );
$roha_pb_gs_slides   = get_sub_field( 'slides' );
$roha_pb_gs_uid      = 'rbGs' . wp_unique_id();
?>
<?php if ( $roha_pb_gs_slides ) : ?>
<section class="rb-gallery-slider">
	<div class="rb-gallery-slider-inner">
		<?php if ( $roha_pb_gs_eyebrow || $roha_pb_gs_heading ) : ?>
			<div class="rb-gallery-slider-head">
				<?php if ( $roha_pb_gs_eyebrow ) : ?><div class="rb-tag"><?php echo esc_html( $roha_pb_gs_eyebrow ); ?></div><?php endif; ?>
				<?php if ( $roha_pb_gs_heading ) : ?><h2><?php echo wp_kses_post( $roha_pb_gs_heading ); ?></h2><?php endif; ?>
			</div>
		<?php endif; ?>
		<div class="rb-carousel-track" id="<?php echo esc_attr( $roha_pb_gs_uid ); ?>Track">
			<?php foreach ( $roha_pb_gs_slides as $roha_slide ) :
				$roha_slide_url = ! empty( $roha_slide['image']['url'] ) ? $roha_slide['image']['url'] : '';
				?>
				<div class="rb-carousel-slide">
					<?php if ( $roha_slide_url ) : ?>
						<img src="<?php echo esc_url( $roha_slide_url ); ?>" alt="<?php echo esc_attr( $roha_slide['caption_title'] ?? '' ); ?>">
					<?php endif; ?>
					<?php if ( ! empty( $roha_slide['caption_title'] ) ) : ?>
						<span class="rb-carousel-caption"><?php echo esc_html( $roha_slide['caption_title'] ); ?></span>
					<?php endif; ?>
					<?php if ( ! empty( $roha_slide['caption_text'] ) ) : ?>
						<p class="rb-carousel-caption-text"><?php echo esc_html( $roha_slide['caption_text'] ); ?></p>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
		<?php if ( count( $roha_pb_gs_slides ) > 1 ) : ?>
			<div class="rb-carousel-dots" id="<?php echo esc_attr( $roha_pb_gs_uid ); ?>Dots">
				<?php foreach ( $roha_pb_gs_slides as $roha_dot_index => $roha_dot ) : ?>
					<button type="button" class="rb-carousel-dot<?php echo 0 === $roha_dot_index ? ' active' : ''; ?>" aria-label="<?php echo esc_attr( sprintf( 'Go to slide %d', $roha_dot_index + 1 ) ); ?>" data-slide-index="<?php echo esc_attr( $roha_dot_index ); ?>"></button>
				<?php endforeach; ?>
			</div>
			<?php if ( $roha_pb_gs_autoplay ) : ?>
			<script>
			(function () {
				var track = document.getElementById('<?php echo esc_js( $roha_pb_gs_uid ); ?>Track');
				if ( ! track ) return;
				var slides = track.children;
				if ( slides.length < 2 ) return;
				var dotsWrap = document.getElementById('<?php echo esc_js( $roha_pb_gs_uid ); ?>Dots');
				var dots = dotsWrap ? dotsWrap.querySelectorAll('.rb-carousel-dot') : [];
				var current = 0, autoplay;
				function updateDots() { dots.forEach(function (dot, i) { dot.classList.toggle('active', i === current); }); }
				function goTo(index) { current = (index + slides.length) % slides.length; track.scrollTo({ left: current * track.clientWidth, behavior: 'smooth' }); updateDots(); }
				function stop() { clearInterval(autoplay); }
				function start() { stop(); autoplay = setInterval(function () { goTo(current + 1); }, 2600); }
				track.addEventListener('mouseenter', stop);
				track.addEventListener('mouseleave', start);
				dots.forEach(function (dot, i) { dot.addEventListener('click', function () { goTo(i); start(); }); });
				start();
			})();
			</script>
			<?php endif; ?>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>
