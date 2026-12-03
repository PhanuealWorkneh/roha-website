<?php
/**
 * ========== RELEASE HEADER ==========
 * Pulled from the current press_release post in the Loop.
 */
$roha_press_terms = get_the_terms( get_the_ID(), 'press_release_category' );
$roha_press_tag    = ( $roha_press_terms && ! is_wp_error( $roha_press_terms ) ) ? $roha_press_terms[0]->name : 'Press Release';
?>
<!-- RELEASE HEADER -->
<header class="press-header">
    <div class="press-header-inner">
        <a href="<?php echo esc_url( roha_page_url( 'news-media' ) ); ?>" class="press-back-link">← Back to News &amp; Media</a>
        <div class="press-meta">
            <span class="press-tag"><?php echo esc_html( $roha_press_tag ); ?></span>
            <span class="press-date"><?php echo esc_html( get_the_date() ); ?></span>
        </div>
        <h1 class="press-title"><?php the_title(); ?></h1>
        <!-- <div class="press-actions">
            <a href="#" class="press-btn press-btn-primary">Download PDF</a>
            <a href="#" class="press-btn press-btn-secondary">Media Contact</a>
        </div> -->
    </div>
</header>
