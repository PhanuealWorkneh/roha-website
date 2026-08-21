<?php
/**
 * ========== RELEASE HEADER ==========
 * Pulled from the current press_release post in the Loop.
 */
?>
<!-- RELEASE HEADER -->
<header class="press-header">
    <div class="press-header-inner">
        <a href="<?php echo esc_url( roha_page_url( 'news-media' ) ); ?>" class="press-back-link">← Back to News &amp; Media</a>
        <div class="press-meta">
            <span class="press-tag">Press Release</span>
            <span class="press-date"><?php echo esc_html( get_the_date() ); ?></span>
        </div>
        <h1 class="press-title"><?php the_title(); ?></h1>
        <!-- <div class="press-actions">
            <a href="#" class="press-btn press-btn-primary">Download PDF</a>
            <a href="#" class="press-btn press-btn-secondary">Media Contact</a>
        </div> -->
    </div>
</header>
