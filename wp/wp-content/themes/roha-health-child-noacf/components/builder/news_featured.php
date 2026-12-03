<?php
/**
 * ========== PAGE BUILDER: NEWS — FEATURED ITEM ==========
 * One row of the page builder flexible content field, layout "news_featured".
 * Ported from components/news-media/featured.php: shows one featured item —
 * a Press Release, News Article, Gallery/Media item, or Resource — chosen
 * per-row via the sub-fields below, rather than page-level fields, so this
 * can be dropped onto any page. Leaving the post picker empty for the
 * chosen type auto-features the most recent item of that type.
 */

$roha_pb_nf_type = get_sub_field( 'featured_type' ) ?: 'press_release';

$roha_pb_nf_types = array(
	'press_release' => array( 'post_type' => 'press_release', 'field' => 'featured_press_release' ),
	'news'          => array( 'post_type' => 'news', 'field' => 'featured_news' ),
	'media'         => array( 'post_type' => 'gallery_item', 'field' => 'featured_media' ),
	'resource'      => array( 'post_type' => 'resource', 'field' => 'featured_resource' ),
);

$roha_pb_nf_post = null;

if ( isset( $roha_pb_nf_types[ $roha_pb_nf_type ] ) ) {
	$roha_pb_nf_config  = $roha_pb_nf_types[ $roha_pb_nf_type ];
	$roha_pb_nf_post_id = get_sub_field( $roha_pb_nf_config['field'] );

	if ( $roha_pb_nf_post_id ) {
		$roha_pb_nf_post = get_post( $roha_pb_nf_post_id );
	} else {
		$roha_pb_nf_fallback = new WP_Query( array(
			'post_type'      => $roha_pb_nf_config['post_type'],
			'posts_per_page' => 1,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'no_found_rows'  => true,
		) );
		if ( $roha_pb_nf_fallback->have_posts() ) {
			$roha_pb_nf_post = $roha_pb_nf_fallback->posts[0];
		}
	}
}

if ( $roha_pb_nf_post ) :
	global $post;
	$post = $roha_pb_nf_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- required so template tags below work outside the main loop.
	setup_postdata( $post );

	$roha_pb_nf_id = get_the_ID();

	if ( 'resource' === $roha_pb_nf_type ) :
		$roha_pb_nf_terms = get_the_terms( $roha_pb_nf_id, 'resource_category' );
		$roha_pb_nf_tag    = ( $roha_pb_nf_terms && ! is_wp_error( $roha_pb_nf_terms ) ) ? $roha_pb_nf_terms[0]->name : 'Resource';
		$roha_pb_nf_file      = get_field( 'resource_file' );
		$roha_pb_nf_file_url  = ! empty( $roha_pb_nf_file['url'] ) ? $roha_pb_nf_file['url'] : '';
		?>
<!-- FEATURED RESOURCE -->
<section class="rb-news-featured rb-news-featured--resource">
	<div class="rb-news-featured-resource-card">
		<div class="rb-news-featured-meta">
			<span class="rb-news-tag rb-news-tag--resource"><?php echo esc_html( $roha_pb_nf_tag ); ?></span>
			<span class="rb-news-date"><?php echo esc_html( get_the_date() ); ?></span>
		</div>
		<h2><?php the_title(); ?></h2>
		<?php if ( $roha_pb_nf_file_url ) : ?>
		<a href="<?php echo esc_url( $roha_pb_nf_file_url ); ?>" class="rb-news-featured-resource-btn" target="_blank" rel="noopener noreferrer">Download ↓</a>
		<?php else : ?>
		<a href="<?php the_permalink(); ?>" class="rb-news-featured-resource-btn">View resource →</a>
		<?php endif; ?>
	</div>
</section>
		<?php
	else :
		if ( 'news' === $roha_pb_nf_type ) {
			$roha_pb_nf_terms     = get_the_terms( $roha_pb_nf_id, 'news_category' );
			$roha_pb_nf_tag       = ( $roha_pb_nf_terms && ! is_wp_error( $roha_pb_nf_terms ) ) ? $roha_pb_nf_terms[0]->name : 'News';
			$roha_pb_nf_tag_class = 'rb-news-tag--news';
			$roha_pb_nf_cta       = 'Read the article →';
			$roha_pb_nf_image_url = has_post_thumbnail() ? get_the_post_thumbnail_url( $roha_pb_nf_id, 'large' ) : '';
			$roha_pb_nf_is_video  = false;
		} elseif ( 'media' === $roha_pb_nf_type ) {
			$roha_pb_nf_terms     = get_the_terms( $roha_pb_nf_id, 'gallery_category' );
			$roha_pb_nf_tag       = ( $roha_pb_nf_terms && ! is_wp_error( $roha_pb_nf_terms ) ) ? $roha_pb_nf_terms[0]->name : 'Gallery';
			$roha_pb_nf_tag_class = 'rb-news-tag--media';
			$roha_pb_nf_is_video  = function_exists( 'roha_gallery_item_cover_is_video' ) && roha_gallery_item_cover_is_video( $roha_pb_nf_id );
			$roha_pb_nf_cta       = $roha_pb_nf_is_video ? 'Watch the video →' : 'View the gallery →';
			$roha_pb_nf_image_url = function_exists( 'roha_get_gallery_item_cover_url' ) ? roha_get_gallery_item_cover_url( $roha_pb_nf_id, 'large' ) : '';
		} else {
			$roha_pb_nf_tag       = 'Press Release';
			$roha_pb_nf_tag_class = 'rb-news-tag--press';
			$roha_pb_nf_cta       = 'Read the release →';
			$roha_pb_nf_image_url = has_post_thumbnail() ? get_the_post_thumbnail_url( $roha_pb_nf_id, 'large' ) : '';
			$roha_pb_nf_is_video  = false;
		}
		?>
<!-- FEATURED <?php echo esc_html( strtoupper( $roha_pb_nf_type ) ); ?> -->
<section class="rb-news-featured">
	<div class="rb-news-featured-grid">
		<div class="rb-news-featured-image">
			<?php if ( $roha_pb_nf_image_url ) : ?>
			<img src="<?php echo esc_url( $roha_pb_nf_image_url ); ?>" alt="<?php the_title_attribute(); ?>" style="width:100%;height:100%;object-fit:cover;">
			<?php if ( $roha_pb_nf_is_video ) : ?>
			<span class="rb-news-featured-play" aria-hidden="true"></span>
			<?php endif; ?>
			<?php else : ?>
			<span><?php the_title(); ?></span>
			<?php endif; ?>
		</div>
		<div class="rb-news-featured-content">
			<div class="rb-news-featured-meta">
				<span class="rb-news-tag <?php echo esc_attr( $roha_pb_nf_tag_class ); ?>"><?php echo esc_html( $roha_pb_nf_tag ); ?></span>
				<span class="rb-news-date"><?php echo esc_html( get_the_date() ); ?></span>
			</div>
			<h2><?php the_title(); ?></h2>
			<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 34 ) ); ?></p>
			<a href="<?php the_permalink(); ?>" class="rb-news-read-more"><?php echo esc_html( $roha_pb_nf_cta ); ?></a>
		</div>
	</div>
</section>
		<?php
	endif;

	wp_reset_postdata();
endif;
?>
