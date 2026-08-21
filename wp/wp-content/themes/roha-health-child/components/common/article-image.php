<!-- HERO IMAGE -->
<div class="article-image">
    <?php if ( has_post_thumbnail() ) : ?>
        <?php the_post_thumbnail( 'large', array( 'class' => 'article-image-photo' ) ); ?>
    <?php else : ?>
        <div class="article-image-placeholder">
            <span><?php the_title(); ?></span>
        </div>
    <?php endif; ?>
</div>
