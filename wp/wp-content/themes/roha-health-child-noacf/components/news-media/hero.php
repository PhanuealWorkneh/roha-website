<?php
/**
 * ========== HERO ==========
 * Content editable on this page's edit screen, Hero tab.
 */

$roha_news_hero_tag     = get_field( 'news_hero_tag' ) ?: 'News &amp; Media';
$roha_news_hero_heading = get_field( 'news_hero_heading' ) ?: 'Updates from the <em>Roha campus</em>';
$roha_news_hero_sub     = get_field( 'news_hero_sub' ) ?: 'News, official press releases, and a growing archive of photos and brand assets from Addis Ababa.';
?>
<!-- HERO -->
<header class="news-hero">
    <div class="news-hero-grid">
        <div>
            <div class="news-hero-tag"><?php echo wp_kses_post( $roha_news_hero_tag ); ?></div>
            <h1><?php echo wp_kses_post( $roha_news_hero_heading ); ?></h1>
            <p class="news-hero-sub"><?php echo esc_html( $roha_news_hero_sub ); ?></p>
        </div>
    </div>
</header>
