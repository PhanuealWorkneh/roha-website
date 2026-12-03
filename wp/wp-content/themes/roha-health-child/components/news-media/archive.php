<?php
/**
 * ========== PRESS RELEASE ARCHIVE ==========
 * Content editable on this page's edit screen, Archive tab (heading only —
 * the list itself is every press_release post, newest first).
 */

$roha_archive_eyebrow = get_field( 'news_archive_eyebrow' ) ?: 'Press Releases';
$roha_archive_heading = get_field( 'news_archive_heading' ) ?: 'Official announcements <em>archive</em>';

$roha_archive_query = new WP_Query( array(
	'post_type'      => 'press_release',
	'posts_per_page' => 20,
	'orderby'        => 'date',
	'order'          => 'DESC',
	'no_found_rows'  => true,
	'tax_query'      => array(
		array(
			'taxonomy' => 'press_release_category',
			'field'    => 'name',
			'terms'    => 'Press Release',
		),
	),
) );
?>
<!-- PRESS RELEASE ARCHIVE -->
<section class="news-section news-archive">
    <div class="news-wrap">
        <div class="news-archive-header">
            <div class="news-eyebrow"><?php echo esc_html( $roha_archive_eyebrow ); ?></div>
            <h2><?php echo wp_kses_post( $roha_archive_heading ); ?></h2>
            <a href="<?php echo esc_url( roha_page_url( 'press-release' ) ); ?>" class="news-library-btn">View All Press Releases →</a>
        </div>
        <div class="news-archive-list">

            <?php if ( $roha_archive_query->have_posts() ) : ?>
                <?php while ( $roha_archive_query->have_posts() ) : $roha_archive_query->the_post(); ?>
                <a href="<?php the_permalink(); ?>" class="news-archive-item">
                    <span class="news-archive-title"><?php the_title(); ?></span>
                    <span class="news-archive-date"><?php echo esc_html( get_the_date() ); ?> →</span>
                </a>
                <?php endwhile; wp_reset_postdata(); ?>
            <?php else : ?>
                <p>No press releases posted yet — add one from the Press Releases menu in wp-admin.</p>
            <?php endif; ?>

        </div>
    </div>
</section>
