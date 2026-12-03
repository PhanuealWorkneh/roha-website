<?php
/**
 * ========== PAGE BUILDER: SPLIT CONTENT + MEDIA ==========
 * One row of the page builder flexible content field, layout "split_media".
 * Rendered by roha_render_page_builder() in render.php.
 */

$roha_pb_sm_reverse    = get_sub_field( 'reverse' );
$roha_pb_sm_media_type = get_sub_field( 'media_type' ) ?: 'image';
$roha_pb_sm_eyebrow    = get_sub_field( 'eyebrow' );
$roha_pb_sm_heading    = get_sub_field( 'heading' );
$roha_pb_sm_paragraphs = get_sub_field( 'paragraphs' );
$roha_pb_sm_button     = get_sub_field( 'button' );
$roha_pb_sm_image      = get_sub_field( 'image' );
$roha_pb_sm_slides     = get_sub_field( 'slides' );
$roha_pb_sm_uid        = 'rbSm' . wp_unique_id();
?>
<section class="rb-split-media<?php echo $roha_pb_sm_reverse ? ' rb-split-media--reverse' : ''; ?>">
	<div class="rb-split-media-inner">
		<div class="rb-split-media-text">
			<?php if ( $roha_pb_sm_eyebrow ) : ?>
				<div class="rb-tag"><?php echo esc_html( $roha_pb_sm_eyebrow ); ?></div>
			<?php endif; ?>
			<?php if ( $roha_pb_sm_heading ) : ?>
				<h2><?php echo wp_kses_post( $roha_pb_sm_heading ); ?></h2>
			<?php endif; ?>
			<?php foreach ( (array) $roha_pb_sm_paragraphs as $roha_paragraph ) : ?>
				<p><?php echo wp_kses_post( $roha_paragraph['text'] ); ?></p>
			<?php endforeach; ?>
			<?php if ( ! empty( $roha_pb_sm_button['url'] ) ) : ?>
				<a class="rb-btn rb-btn--primary" href="<?php echo esc_url( $roha_pb_sm_button['url'] ); ?>"<?php echo '_blank' === ( $roha_pb_sm_button['target'] ?? '' ) ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html( $roha_pb_sm_button['title'] ?? '' ); ?></a>
			<?php endif; ?>
		</div>
		<div class="rb-split-media-visual">
			<?php if ( 'carousel' === $roha_pb_sm_media_type && $roha_pb_sm_slides ) : ?>
				<div class="rb-carousel-track" id="<?php echo esc_attr( $roha_pb_sm_uid ); ?>Track">
					<?php foreach ( $roha_pb_sm_slides as $roha_slide ) :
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
				<?php if ( count( $roha_pb_sm_slides ) > 1 ) : ?>
					<div class="rb-carousel-dots" id="<?php echo esc_attr( $roha_pb_sm_uid ); ?>Dots">
						<?php foreach ( $roha_pb_sm_slides as $roha_dot_index => $roha_dot ) : ?>
							<button type="button" class="rb-carousel-dot<?php echo 0 === $roha_dot_index ? ' active' : ''; ?>" aria-label="<?php echo esc_attr( sprintf( 'Go to slide %d', $roha_dot_index + 1 ) ); ?>" data-slide-index="<?php echo esc_attr( $roha_dot_index ); ?>"></button>
						<?php endforeach; ?>
					</div>
					<script>
					(function () {
						var track = document.getElementById('<?php echo esc_js( $roha_pb_sm_uid ); ?>Track');
						if ( ! track ) return;
						var slides = track.children;
						if ( slides.length < 2 ) return;
						var dotsWrap = document.getElementById('<?php echo esc_js( $roha_pb_sm_uid ); ?>Dots');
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
			<?php elseif ( ! empty( $roha_pb_sm_image['url'] ) ) : ?>
				<img src="<?php echo esc_url( $roha_pb_sm_image['url'] ); ?>" alt="<?php echo esc_attr( $roha_pb_sm_image['alt'] ?? '' ); ?>">
			<?php endif; ?>
		</div>
	</div>
</section>
