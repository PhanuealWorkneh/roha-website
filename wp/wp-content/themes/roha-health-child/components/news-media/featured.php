<?php
/**
 * ========== FEATURED PRESS RELEASE ==========
 * Shows the most recent press release. Content editable on this page's
 * edit screen, Featured tab, only controls whether the section shows at all.
 */

$roha_news_featured_enabled = get_field( 'news_featured_enabled' );
if ( $roha_news_featured_enabled === null ) {
	$roha_news_featured_enabled = true;
}

$roha_featured_query = $roha_news_featured_enabled ? new WP_Query( array(
	'post_type'      => 'press_release',
	'posts_per_page' => 1,
	'orderby'        => 'date',
	'order'          => 'DESC',
	'no_found_rows'  => true,
) ) : null;

if ( $roha_featured_query && $roha_featured_query->have_posts() ) :
	$roha_featured_query->the_post();
	?>
<!-- FEATURED PRESS RELEASE -->
<section class="news-section news-featured">
    <div class="news-wrap">
        <div class="news-featured-grid">
            <div class="news-featured-image">
                <?php if ( has_post_thumbnail() ) : ?>
                <?php the_post_thumbnail( 'large', array( 'style' => 'width:100%;height:100%;object-fit:cover;' ) ); ?>
                <?php else : ?>
                <span><?php the_title(); ?></span>
                <?php endif; ?>
            </div>
            <div class="news-featured-content">
                <div class="news-featured-meta">
                    <span class="news-tag news-tag-press">Press Release</span>
                    <span class="news-date"><?php echo esc_html( get_the_date() ); ?></span>
                </div>
                <h2><?php the_title(); ?></h2>
                <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 34 ) ); ?></p>
                <a href="<?php the_permalink(); ?>" class="news-read-more">Read the release →</a>
            </div>
        </div>
    </div>
</section>
<?php
	wp_reset_postdata();
endif;
?>
