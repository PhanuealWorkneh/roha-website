<?php
$roha_more_media = new WP_Query( array(
	'post_type'      => 'media-features',
	'posts_per_page' => 4,
	'post__not_in'   => array( get_the_ID() ),
	'orderby'        => 'date',
	'order'          => 'DESC',
	'no_found_rows'  => true,
) );

if ( $roha_more_media->have_posts() ) :
?>
<!-- MORE FEATURES -->
<section class="press-more">
    <div class="press-more-inner">
        <div class="press-more-label">More Media Features</div>
        <div class="press-more-list">

            <?php while ( $roha_more_media->have_posts() ) : $roha_more_media->the_post(); ?>
            <a href="<?php the_permalink(); ?>" class="press-more-item">
                <span class="press-more-title"><?php the_title(); ?></span>
                <span class="press-more-date"><?php echo esc_html( get_the_date() ); ?> →</span>
            </a>
            <?php endwhile; wp_reset_postdata(); ?>

        </div>
    </div>
</section>
<?php endif; ?>
