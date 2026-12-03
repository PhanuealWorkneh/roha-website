<?php
/**
 * Hero banner for archive.php / category.php. Expects $roha_archive_eyebrow
 * and $roha_archive_heading (plain strings, escaped here) to be set by the
 * including template; $roha_archive_sub is optional.
 */
?>
<!-- ARCHIVE HERO -->
<header class="archive-hero">
    <div class="archive-hero-inner">
        <div class="archive-eyebrow"><?php echo esc_html( $roha_archive_eyebrow ); ?></div>
        <h1><?php echo esc_html( $roha_archive_heading ); ?></h1>
        <?php if ( ! empty( $roha_archive_sub ) ) : ?>
            <p class="archive-hero-sub"><?php echo wp_kses_post( $roha_archive_sub ); ?></p>
        <?php endif; ?>
    </div>
</header>
