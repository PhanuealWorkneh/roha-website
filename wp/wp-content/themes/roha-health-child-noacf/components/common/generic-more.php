<?php
/**
 * "More Posts" for the generic single-post fallback (single.php). Pulls
 * other standard posts by date, with no taxonomy assumptions — see
 * generic-header.php.
 */
$roha_more_posts = new WP_Query( array(
	'post_type'      => 'post',
	'posts_per_page' => 3,
	'post__not_in'   => array( get_the_ID() ),
	'orderby'        => 'date',
	'order'          => 'DESC',
	'no_found_rows'  => true,
) );

if ( $roha_more_posts->have_posts() ) :
?>
<!-- MORE POSTS -->
<section class="article-more">
    <div class="article-more-inner">
        <div class="article-more-label">More Posts</div>
        <div class="article-more-grid">

            <?php while ( $roha_more_posts->have_posts() ) : $roha_more_posts->the_post(); ?>
            <a href="<?php the_permalink(); ?>" class="article-more-card">
                <div class="article-more-title"><?php the_title(); ?></div>
            </a>
            <?php endwhile; wp_reset_postdata(); ?>

        </div>
    </div>
</section>
<?php endif; ?>
