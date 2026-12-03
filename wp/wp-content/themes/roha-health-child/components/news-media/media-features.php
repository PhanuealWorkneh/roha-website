<?php
/**
 * ========== MEDIA FEATURES ARCHIVE ==========
 * Same layout as the Press Release archive above it, on a white background.
 * Content editable on this page's edit screen, Media Features tab (heading
 * only — the list itself is every media-features post, newest first).
 */

$roha_media_archive_eyebrow = get_field( 'news_media_features_eyebrow' ) ?: 'Media Features';
$roha_media_archive_heading = get_field( 'news_media_features_heading' ) ?: 'Roha in the <em>media</em>';

$roha_media_archive_query = new WP_Query( array(
	'post_type'      => 'media-features',
	'posts_per_page' => 20,
	'orderby'        => 'date',
	'order'          => 'DESC',
	'no_found_rows'  => true,
) );
?>
<!-- MEDIA FEATURES ARCHIVE -->
<section class="news-section news-archive news-archive--white">
    <div class="news-wrap">
        <div class="news-archive-header">
            <div class="news-eyebrow"><?php echo esc_html( $roha_media_archive_eyebrow ); ?></div>
            <h2><?php echo wp_kses_post( $roha_media_archive_heading ); ?></h2>
            <a href="<?php echo esc_url( roha_page_url( 'media-features' ) ); ?>" class="news-library-btn">View All Media Features →</a>
        </div>
        <div class="news-archive-list">

            <?php if ( $roha_media_archive_query->have_posts() ) : ?>
                <?php while ( $roha_media_archive_query->have_posts() ) : $roha_media_archive_query->the_post(); ?>
                <a href="<?php the_permalink(); ?>" class="news-archive-item">
                    <span class="news-archive-title"><?php the_title(); ?></span>
                    <span class="news-archive-date"><?php echo esc_html( get_the_date() ); ?> →</span>
                </a>
                <?php endwhile; wp_reset_postdata(); ?>
            <?php else : ?>
                <p>No media features posted yet — add one from the Media Features menu in wp-admin.</p>
            <?php endif; ?>

        </div>
    </div>
</section>
