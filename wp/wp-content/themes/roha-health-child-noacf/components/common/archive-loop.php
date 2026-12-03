<?php
/**
 * Post grid + pagination for archive.php / category.php. Runs off the main
 * query (have_posts()/the_post()), so it respects whatever WordPress already
 * resolved for the current archive request — no custom WP_Query needed.
 */
?>
<!-- ARCHIVE LISTING -->
<section class="archive-section">
    <div class="archive-wrap">
        <div class="archive-grid">

            <?php if ( have_posts() ) : ?>
                <?php while ( have_posts() ) : the_post();
                    $roha_loop_post_type = get_post_type_object( get_post_type() );
                    $roha_loop_tag       = $roha_loop_post_type ? $roha_loop_post_type->labels->singular_name : 'Post';
                ?>
                <a href="<?php the_permalink(); ?>" class="archive-card">
                    <span class="archive-card-tag"><?php echo esc_html( $roha_loop_tag ); ?> · <?php echo esc_html( get_the_date() ); ?></span>
                    <span class="archive-card-title"><?php the_title(); ?></span>
                    <?php if ( has_excerpt() || get_the_content() ) : ?>
                        <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
                    <?php endif; ?>
                </a>
                <?php endwhile; ?>
            <?php else : ?>
                <p class="archive-empty">Nothing found.</p>
            <?php endif; ?>

        </div>

        <?php
        $roha_pagination_links = paginate_links( array(
            'total'     => $GLOBALS['wp_query']->max_num_pages,
            'current'   => max( 1, get_query_var( 'paged' ) ),
            'mid_size'  => 1,
            'prev_text' => '← Prev',
            'next_text' => 'Next →',
            'type'      => 'array',
        ) );
        ?>
        <?php if ( $roha_pagination_links ) : ?>
        <nav class="archive-pagination" aria-label="<?php esc_attr_e( 'Pagination', 'roha-health' ); ?>">
            <?php foreach ( $roha_pagination_links as $roha_pagination_link ) : ?>
                <?php echo $roha_pagination_link; ?>
            <?php endforeach; ?>
        </nav>
        <?php endif; ?>
    </div>
</section>

<?php wp_reset_postdata(); ?>
