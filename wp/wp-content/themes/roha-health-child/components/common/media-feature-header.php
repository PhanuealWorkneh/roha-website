<?php
/**
 * ========== FEATURE HEADER ==========
 * Pulled from the current media-features post in the Loop.
 */
$roha_media_terms = get_the_terms( get_the_ID(), 'media_feature_category' );
$roha_media_tag   = ( $roha_media_terms && ! is_wp_error( $roha_media_terms ) ) ? $roha_media_terms[0]->name : 'Media Feature';
?>
<!-- FEATURE HEADER -->
<header class="press-header">
    <div class="press-header-inner">
        <a href="<?php echo esc_url( roha_page_url( 'news-media' ) ); ?>" class="press-back-link">← Back to News &amp; Media</a>
        <div class="press-meta">
            <span class="press-tag"><?php echo esc_html( $roha_media_tag ); ?></span>
            <span class="press-date"><?php echo esc_html( get_the_date() ); ?></span>
        </div>
        <h1 class="press-title"><?php the_title(); ?></h1>
    </div>
</header>
