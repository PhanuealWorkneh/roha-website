<?php
/**
 * ========== PRESS RELEASE LIST ==========
 * Content editable on this page's edit screen, List tab (heading only —
 * the list itself is every press_release post, newest first).
 */

$roha_press_list_eyebrow = get_field( 'press_release_list_eyebrow' ) ?: 'All Releases';
$roha_press_list_heading = get_field( 'press_release_list_heading' ) ?: 'Every announcement, <em>newest first</em>';
$roha_press_empty_text   = get_field( 'press_release_empty_text' ) ?: 'No press releases posted yet — add one from the Press Releases menu in wp-admin.';

$roha_press_list_query = new WP_Query( array(
    'post_type'      => 'press_release',
    'posts_per_page' => -1,
    'orderby'        => 'date',
    'order'          => 'DESC',
    'no_found_rows'  => true,
) );
?>
<!-- PRESS RELEASE LIST -->
<section class="press-release-section press-release-list-section">
    <div class="press-release-wrap">
        <div class="press-release-list-header">
            <div class="press-release-section-label"><?php echo esc_html( $roha_press_list_eyebrow ); ?></div>
            <h2><?php echo wp_kses_post( $roha_press_list_heading ); ?></h2>
        </div>
        <div class="press-release-list">

            <?php if ( $roha_press_list_query->have_posts() ) : ?>
                <?php while ( $roha_press_list_query->have_posts() ) : $roha_press_list_query->the_post(); ?>
                <a href="<?php the_permalink(); ?>" class="press-release-item">
                    <span class="press-release-item-date"><?php echo esc_html( get_the_date() ); ?></span>
                    <span class="press-release-item-title"><?php the_title(); ?></span>
                    <?php if ( has_excerpt() ) : ?>
                    <span class="press-release-item-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></span>
                    <?php endif; ?>
                    <span class="press-release-item-more">Read release →</span>
                </a>
                <?php endwhile; wp_reset_postdata(); ?>
            <?php else : ?>
                <div class="press-release-placeholder">
                    <p><?php echo esc_html( $roha_press_empty_text ); ?></p>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>
