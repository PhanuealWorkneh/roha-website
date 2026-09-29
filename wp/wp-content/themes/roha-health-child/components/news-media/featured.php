<?php
/**
 * ========== FEATURED SECTION ==========
 * Shows one featured item — a Press Release, News Article, Gallery/Media
 * item, or Resource — picked on this page's edit screen (Featured tab).
 * Editors choose a Featured Type and, optionally, the specific post to
 * feature; leaving that post field empty auto-features the most recent
 * item of that type. Resource uses a different, imageless layout since
 * that post type has no thumbnail or body content — the other three share
 * the same image+content grid, styled per type.
 */

$roha_featured_type = get_field( 'news_featured_type' );
if ( $roha_featured_type === null ) {
	$roha_featured_type = 'press_release'; // Back-compat default from before this field existed.
}

$roha_featured_types = array(
	'press_release' => array( 'post_type' => 'press_release', 'field' => 'news_featured_press_release' ),
	'news'          => array( 'post_type' => 'news', 'field' => 'news_featured_news' ),
	'media'         => array( 'post_type' => 'gallery_item', 'field' => 'news_featured_media' ),
	'resource'      => array( 'post_type' => 'resource', 'field' => 'news_featured_resource' ),
);

$roha_featured_post = null;

if ( isset( $roha_featured_types[ $roha_featured_type ] ) ) {
	$roha_featured_config  = $roha_featured_types[ $roha_featured_type ];
	$roha_featured_post_id = get_field( $roha_featured_config['field'] );

	if ( $roha_featured_post_id ) {
		$roha_featured_post = get_post( $roha_featured_post_id );
	} else {
		$roha_fallback_query = new WP_Query( array(
			'post_type'      => $roha_featured_config['post_type'],
			'posts_per_page' => 1,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'no_found_rows'  => true,
		) );
		if ( $roha_fallback_query->have_posts() ) {
			$roha_featured_post = $roha_fallback_query->posts[0];
		}
	}
}

if ( $roha_featured_post ) :
	global $post;
	$post = $roha_featured_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- required so template tags (the_title(), get_the_terms(), etc.) below work outside the main loop.
	setup_postdata( $post );

	$roha_featured_id = get_the_ID();

	if ( 'resource' === $roha_featured_type ) :
		$roha_terms    = get_the_terms( $roha_featured_id, 'resource_category' );
		$roha_tag      = ( $roha_terms && ! is_wp_error( $roha_terms ) ) ? $roha_terms[0]->name : 'Resource';
		$roha_file     = get_field( 'resource_file' );
		$roha_file_url = ! empty( $roha_file['url'] ) ? $roha_file['url'] : '';
		?>
<!-- FEATURED RESOURCE -->
<section class="news-section news-featured news-featured-resource">
    <div class="news-wrap">
        <div class="news-featured-resource-card">
            <div class="news-featured-meta">
                <span class="news-tag news-tag-resource"><?php echo esc_html( $roha_tag ); ?></span>
                <span class="news-date"><?php echo esc_html( get_the_date() ); ?></span>
            </div>
            <h2><?php the_title(); ?></h2>
            <?php if ( $roha_file_url ) : ?>
            <a href="<?php echo esc_url( $roha_file_url ); ?>" class="news-featured-resource-btn" target="_blank" rel="noopener noreferrer">Download ↓</a>
            <?php else : ?>
            <a href="<?php the_permalink(); ?>" class="news-featured-resource-btn">View resource →</a>
            <?php endif; ?>
        </div>
    </div>
</section>
		<?php
	else :
		if ( 'news' === $roha_featured_type ) {
			$roha_terms      = get_the_terms( $roha_featured_id, 'news_category' );
			$roha_tag        = ( $roha_terms && ! is_wp_error( $roha_terms ) ) ? $roha_terms[0]->name : 'News';
			$roha_tag_class  = 'news-tag-news';
			$roha_cta        = 'Read the article →';
			$roha_image_url  = has_post_thumbnail() ? get_the_post_thumbnail_url( $roha_featured_id, 'large' ) : '';
			$roha_is_video   = false;
		} elseif ( 'media' === $roha_featured_type ) {
			$roha_terms      = get_the_terms( $roha_featured_id, 'gallery_category' );
			$roha_tag        = ( $roha_terms && ! is_wp_error( $roha_terms ) ) ? $roha_terms[0]->name : 'Gallery';
			$roha_tag_class  = 'news-tag-media';
			$roha_is_video   = roha_gallery_item_cover_is_video( $roha_featured_id );
			$roha_cta        = $roha_is_video ? 'Watch the video →' : 'View the gallery →';
			$roha_image_url  = roha_get_gallery_item_cover_url( $roha_featured_id, 'large' );
		} else {
			$roha_tag        = 'Press Release';
			$roha_tag_class  = 'news-tag-press';
			$roha_cta        = 'Read the release →';
			$roha_image_url  = has_post_thumbnail() ? get_the_post_thumbnail_url( $roha_featured_id, 'large' ) : '';
			$roha_is_video   = false;
		}
		?>
<!-- FEATURED <?php echo esc_html( strtoupper( $roha_featured_type ) ); ?> -->
<section class="news-section news-featured">
    <div class="news-wrap">
        <div class="news-featured-grid">
            <div class="news-featured-image">
                <?php if ( $roha_image_url ) : ?>
                <img src="<?php echo esc_url( $roha_image_url ); ?>" alt="<?php the_title_attribute(); ?>" style="width:100%;height:100%;object-fit:cover;" />
                <?php if ( $roha_is_video ) : ?>
                <span class="news-featured-play" aria-hidden="true"></span>
                <?php endif; ?>
                <?php else : ?>
                <span><?php the_title(); ?></span>
                <?php endif; ?>
            </div>
            <div class="news-featured-content">
                <div class="news-featured-meta">
                    <span class="news-tag <?php echo esc_attr( $roha_tag_class ); ?>"><?php echo esc_html( $roha_tag ); ?></span>
                    <span class="news-date"><?php echo esc_html( get_the_date() ); ?></span>
                </div>
                <h2><?php the_title(); ?></h2>
                <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 34 ) ); ?></p>
                <a href="<?php the_permalink(); ?>" class="news-read-more"><?php echo esc_html( $roha_cta ); ?></a>
            </div>
        </div>
    </div>
</section>
		<?php
	endif;

	wp_reset_postdata();
endif;
?>
