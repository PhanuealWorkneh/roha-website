<?php
/**
 * ========== PAGE BUILDER: NEWS — CARD GRID ==========
 * One row of the page builder flexible content field, layout "news_grid".
 * Ported from components/news-media/grid.php: a card grid of the chosen
 * post type's most recent items, generalized with its own Source, Heading,
 * and item-count sub-fields so it can be dropped onto any page.
 */

$roha_pb_ng_eyebrow   = get_sub_field( 'eyebrow' ) ?: 'Library';
$roha_pb_ng_heading   = get_sub_field( 'heading' ) ?: 'News & Insights';
$roha_pb_ng_post_type = get_sub_field( 'post_type' ) ?: 'news';
$roha_pb_ng_count     = (int) ( get_sub_field( 'count' ) ?: 9 );
$roha_pb_ng_taxonomy  = 'press_release' === $roha_pb_ng_post_type ? '' : 'news_category';

$roha_pb_ng_query = new WP_Query( array(
	'post_type'      => $roha_pb_ng_post_type,
	'posts_per_page' => $roha_pb_ng_count,
	'orderby'        => 'date',
	'order'          => 'DESC',
) );
?>
<!-- NEWS GRID -->
<section class="rb-news-grid-section">
	<div class="rb-news-grid-inner">
		<div class="rb-news-grid-header">
			<?php if ( $roha_pb_ng_eyebrow ) : ?><div class="rb-tag"><?php echo esc_html( $roha_pb_ng_eyebrow ); ?></div><?php endif; ?>
			<?php if ( $roha_pb_ng_heading ) : ?><h2><?php echo esc_html( $roha_pb_ng_heading ); ?></h2><?php endif; ?>
		</div>
		<div class="rb-news-grid">
			<?php if ( $roha_pb_ng_query->have_posts() ) : ?>
				<?php while ( $roha_pb_ng_query->have_posts() ) : $roha_pb_ng_query->the_post();
					$roha_pb_ng_tag = 'News';
					if ( $roha_pb_ng_taxonomy ) {
						$roha_pb_ng_terms = get_the_terms( get_the_ID(), $roha_pb_ng_taxonomy );
						$roha_pb_ng_tag   = ( $roha_pb_ng_terms && ! is_wp_error( $roha_pb_ng_terms ) ) ? $roha_pb_ng_terms[0]->name : 'News';
					}
					?>
				<a href="<?php the_permalink(); ?>" class="rb-news-card">
					<span class="rb-news-card-tag"><?php echo esc_html( $roha_pb_ng_tag ); ?> · <?php echo esc_html( get_the_date() ); ?></span>
					<span class="rb-news-card-title"><?php the_title(); ?></span>
					<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
				</a>
				<?php endwhile; wp_reset_postdata(); ?>
			<?php else : ?>
				<p class="rb-news-grid-empty">Nothing posted yet.</p>
			<?php endif; ?>
		</div>
	</div>
</section>
