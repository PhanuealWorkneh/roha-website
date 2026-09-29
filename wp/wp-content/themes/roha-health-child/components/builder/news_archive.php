<?php
/**
 * ========== PAGE BUILDER: NEWS — ARCHIVE LIST ==========
 * One row of the page builder flexible content field, layout "news_archive".
 * Ported from components/news-media/archive.php, then changed from
 * auto-pulling the newest posts to a manual, editor-ordered pick — nothing
 * shows unless it's explicitly chosen below.
 */

$roha_pb_na_eyebrow  = get_sub_field( 'eyebrow' ) ?: 'Press Releases';
$roha_pb_na_heading  = get_sub_field( 'heading' ) ?: 'Official announcements <em>archive</em>';
$roha_pb_na_post_ids = get_sub_field( 'articles' );

$roha_pb_na_posts = array();
if ( $roha_pb_na_post_ids ) {
	$roha_pb_na_query = new WP_Query( array(
		'post_type'      => array( 'news', 'press_release' ),
		'post__in'       => $roha_pb_na_post_ids,
		'orderby'        => 'post__in',
		'posts_per_page' => count( $roha_pb_na_post_ids ),
		'no_found_rows'  => true,
	) );
	$roha_pb_na_posts = $roha_pb_na_query->posts;
}
?>
<!-- NEWS ARCHIVE -->
<section class="rb-news-archive">
	<div class="rb-news-archive-inner">
		<div class="rb-news-archive-header">
			<?php if ( $roha_pb_na_eyebrow ) : ?><div class="rb-tag"><?php echo esc_html( $roha_pb_na_eyebrow ); ?></div><?php endif; ?>
			<?php if ( $roha_pb_na_heading ) : ?><h2><?php echo wp_kses_post( $roha_pb_na_heading ); ?></h2><?php endif; ?>
		</div>
		<div class="rb-news-archive-list">
			<?php if ( $roha_pb_na_posts ) : ?>
				<?php global $post; foreach ( $roha_pb_na_posts as $post ) : setup_postdata( $post ); ?>
				<a href="<?php the_permalink(); ?>" class="rb-news-archive-item">
					<span class="rb-news-archive-title"><?php the_title(); ?></span>
					<span class="rb-news-archive-date"><?php echo esc_html( get_the_date() ); ?> →</span>
				</a>
				<?php endforeach; wp_reset_postdata(); ?>
			<?php else : ?>
				<p class="rb-news-archive-empty">No articles selected yet.</p>
			<?php endif; ?>
		</div>
	</div>
</section>
