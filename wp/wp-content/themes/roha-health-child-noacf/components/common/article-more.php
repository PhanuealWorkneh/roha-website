<?php
$roha_more_news = new WP_Query( array(
	'post_type'      => 'news',
	'posts_per_page' => 3,
	'post__not_in'   => array( get_the_ID() ),
	'orderby'        => 'date',
	'order'          => 'DESC',
	'no_found_rows'  => true,
) );

if ( $roha_more_news->have_posts() ) :
?>
<!-- MORE NEWS -->
<section class="article-more">
    <div class="article-more-inner">
        <div class="article-more-label">More from Roha</div>
        <div class="article-more-grid">

            <?php while ( $roha_more_news->have_posts() ) : $roha_more_news->the_post();
                $roha_more_terms = get_the_terms( get_the_ID(), 'news_category' );
                $roha_more_tag   = ( $roha_more_terms && ! is_wp_error( $roha_more_terms ) ) ? $roha_more_terms[0]->name : 'News';
            ?>
            <a href="<?php the_permalink(); ?>" class="article-more-card">
                <span class="article-more-tag article-more-tag-<?php echo esc_attr( sanitize_title( $roha_more_tag ) ); ?>"><?php echo esc_html( $roha_more_tag ); ?></span>
                <div class="article-more-title"><?php the_title(); ?></div>
            </a>
            <?php endwhile; wp_reset_postdata(); ?>

        </div>
    </div>
</section>
<?php endif; ?>
