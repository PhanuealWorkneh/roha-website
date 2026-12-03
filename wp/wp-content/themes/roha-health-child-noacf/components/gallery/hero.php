<?php
/**
 * Content editable on this page's edit screen, Hero tab (requires the
 * "Gallery" template selected under Page Attributes).
 */
$roha_gallery_hero_tag  = get_field( 'gallery_hero_tag' ) ?: 'Gallery';
$roha_gallery_hero_head = get_field( 'gallery_hero_heading' ) ?: 'Photos &amp; <em>videos</em>';
$roha_gallery_hero_sub  = get_field( 'gallery_hero_sub' ) ?: 'The campus, our people, and our progress — captured across events and construction milestones.';
?>
<!-- HERO -->
<header class="gallery-hero">
    <div class="gallery-hero-inner">
        <a href="<?php echo esc_url( roha_page_url( 'news-media' ) ); ?>" class="gallery-back-link">← Back to News &amp; Media</a>
        <div class="gallery-hero-tag"><?php echo wp_kses_post( $roha_gallery_hero_tag ); ?></div>
        <h1><?php echo wp_kses_post( $roha_gallery_hero_head ); ?></h1>
        <p class="gallery-hero-sub"><?php echo esc_html( $roha_gallery_hero_sub ); ?></p>
    </div>
</header>