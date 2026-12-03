<?php
$roha_news_grid_eyebrow = get_field( 'news_grid_eyebrow' ) ?: 'Library';
$roha_news_grid_heading = get_field( 'news_grid_heading' ) ?: 'News &amp; Insights';

$roha_news_grid_query = new WP_Query( array(
	'post_type'      => 'news',
	'posts_per_page' => 9,
	'orderby'        => 'date',
	'order'          => 'DESC',
) );
?>
<!-- NEWS & UPDATES GRID -->
<section class="news-section news-grid-section">
    <div class="news-wrap">
        <div class="news-grid-header">
            <div>
                <div class="news-eyebrow"><?php echo esc_html( $roha_news_grid_eyebrow ); ?></div>
                <h2><?php echo wp_kses_post( $roha_news_grid_heading ); ?></h2>
            </div>
        </div>
        <div class="news-grid">

            <?php if ( $roha_news_grid_query->have_posts() ) : ?>
                <?php while ( $roha_news_grid_query->have_posts() ) : $roha_news_grid_query->the_post();
                    $roha_grid_terms = get_the_terms( get_the_ID(), 'news_category' );
                    $roha_grid_tag   = ( $roha_grid_terms && ! is_wp_error( $roha_grid_terms ) ) ? $roha_grid_terms[0]->name : 'News';
                ?>
                <a href="<?php the_permalink(); ?>" class="news-card">
                    <span class="news-card-tag news-card-tag-<?php echo esc_attr( sanitize_title( $roha_grid_tag ) ); ?>"><?php echo esc_html( $roha_grid_tag ); ?> · <?php echo esc_html( get_the_date() ); ?></span>
                    <span class="news-card-title"><?php the_title(); ?></span>
                    <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
                </a>
                <?php endwhile; wp_reset_postdata(); ?>
            <?php else : ?>
                <p class="news-grid-empty">No news posted yet — add one from the News menu in wp-admin.</p>
            <?php endif; ?>

        </div>
    </div>
</section>
