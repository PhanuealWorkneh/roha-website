<?php
/**
 * Header for the generic single-post fallback (single.php). Unlike
 * article-header.php (news) or press-header.php (press releases), this
 * makes no assumption about post type or taxonomy — it only uses what
 * every standard WordPress post has: a category, a date, and a title.
 */
$roha_post_categories = get_the_category();
$roha_post_tag        = ! empty( $roha_post_categories ) ? $roha_post_categories[0]->name : '';
?>
<!-- ARTICLE HEADER -->
<header class="article-header" style="padding-top: 90px;">
    <div class="article-header-inner">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="article-back-link">← Back to Home</a>
        <div class="article-meta">
            <?php if ( $roha_post_tag ) : ?>
            <span class="article-tag"><?php echo esc_html( $roha_post_tag ); ?></span>
            <?php endif; ?>
            <span class="article-date"><?php echo esc_html( get_the_date() ); ?></span>
        </div>
        <h1 class="article-title"><?php the_title(); ?></h1>
    </div>
</header>
