<?php
/**
 * ========== MORE MILESTONES ==========
 * Ordered by Menu Order to match the scrollytelling timeline (see
 * components/progress/scrollytelling.php) rather than post date.
 */
$roha_more_milestones = new WP_Query( array(
	'post_type'      => 'milestone',
	'posts_per_page' => 4,
	'post__not_in'   => array( get_the_ID() ),
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
	'no_found_rows'  => true,
) );

if ( $roha_more_milestones->have_posts() ) :
?>
<!-- MORE MILESTONES -->
<section class="milestone-more">
    <div class="milestone-more-inner">
        <div class="milestone-more-label">More Milestones</div>
        <div class="milestone-more-list">

            <?php while ( $roha_more_milestones->have_posts() ) : $roha_more_milestones->the_post();
                $roha_more_date = get_field( 'milestone_date' );
            ?>
            <a href="<?php the_permalink(); ?>" class="milestone-more-item">
                <span class="milestone-more-title"><?php the_title(); ?></span>
                <?php if ( $roha_more_date ) : ?>
                <span class="milestone-more-date"><?php echo esc_html( $roha_more_date ); ?> →</span>
                <?php endif; ?>
            </a>
            <?php endwhile; wp_reset_postdata(); ?>

        </div>
    </div>
</section>
<?php endif; ?>
