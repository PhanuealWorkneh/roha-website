<?php
$roha_news_terms = get_the_terms( get_the_ID(), 'news_category' );
$roha_news_tag   = ( $roha_news_terms && ! is_wp_error( $roha_news_terms ) ) ? $roha_news_terms[0]->name : 'News';
?>
<!-- ARTICLE HEADER -->
<header class="article-header" style="padding-top: 90px;">
    <div class="article-header-inner">
        <a href="<?php echo esc_url( roha_page_url( 'news-media' ) ); ?>" class="article-back-link">← Back to News &amp; Media</a>
        <div class="article-meta">
            <span class="article-tag article-tag-<?php echo esc_attr( sanitize_title( $roha_news_tag ) ); ?>"><?php echo esc_html( $roha_news_tag ); ?></span>
            <span class="article-date"><?php echo esc_html( get_the_date() ); ?></span>
        </div>
        <h1 class="article-title"><?php the_title(); ?></h1>
    </div>
</header>
