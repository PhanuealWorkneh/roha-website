<?php
/**
 * ========== MEDIA FEATURES LIST ==========
 * Content editable on this page's edit screen, List tab (heading only —
 * the list itself is every media-features post, newest first).
 */

$roha_media_list_eyebrow = get_field( 'media_features_list_eyebrow' ) ?: 'All Features';
$roha_media_list_heading = get_field( 'media_features_list_heading' ) ?: 'Every feature, <em>newest first</em>';
$roha_media_empty_text   = get_field( 'media_features_empty_text' ) ?: 'No media features posted yet — add one from the Media Features menu in wp-admin.';

$roha_media_list_query = new WP_Query( array(
    'post_type'      => 'media-features',
    'posts_per_page' => -1,
    'orderby'        => 'date',
    'order'          => 'DESC',
    'no_found_rows'  => true,
) );
?>
<!-- MEDIA FEATURES LIST -->
<section class="press-release-section press-release-list-section">
    <div class="press-release-wrap">
        <div class="press-release-list-header">
            <div class="press-release-section-label"><?php echo esc_html( $roha_media_list_eyebrow ); ?></div>
            <h2><?php echo wp_kses_post( $roha_media_list_heading ); ?></h2>
        </div>
        <div class="press-release-list">

            <?php if ( $roha_media_list_query->have_posts() ) : ?>
                <?php while ( $roha_media_list_query->have_posts() ) : $roha_media_list_query->the_post(); ?>
                <a href="<?php the_permalink(); ?>" class="press-release-item">
                    <span class="press-release-item-date"><?php echo esc_html( get_the_date() ); ?></span>
                    <span class="press-release-item-title"><?php the_title(); ?></span>
                    <?php if ( has_excerpt() ) : ?>
                    <span class="press-release-item-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></span>
                    <?php endif; ?>
                    <span class="press-release-item-more">Read feature →</span>
                </a>
                <?php endwhile; wp_reset_postdata(); ?>
            <?php else : ?>
                <div class="press-release-placeholder">
                    <p><?php echo esc_html( $roha_media_empty_text ); ?></p>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>
