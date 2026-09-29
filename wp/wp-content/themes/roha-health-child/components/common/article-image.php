<?php if ( has_post_thumbnail() ) : ?>
<!-- HERO IMAGE -->
<div class="article-image">
    <?php the_post_thumbnail( 'large', array( 'class' => 'article-image-photo' ) ); ?>
</div>
<?php endif; ?>
