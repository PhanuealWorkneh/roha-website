<?php if ( has_post_thumbnail() ) : ?>
<!-- RELEASE IMAGE -->
<div class="press-image">
    <?php the_post_thumbnail( 'large', array( 'class' => 'press-image-photo' ) ); ?>
</div>
<?php endif; ?>
