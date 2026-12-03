<?php
/**
 * Search results template. Reuses archive.php's hero/grid partials so
 * results look consistent with the archive/category listings.
 */

get_header();

$roha_archive_eyebrow = 'Search';
$roha_archive_heading = have_posts()
    ? sprintf( 'Search results for "%s"', get_search_query() )
    : sprintf( 'Nothing found for "%s"', get_search_query() );
$roha_archive_sub = '';
?>

<style>
<?php require ROHA_THEME_DIR . '/components/common/archive.css'; ?>
</style>

<?php require ROHA_THEME_DIR . '/components/common/archive-hero.php'; ?>
<?php require ROHA_THEME_DIR . '/components/common/archive-loop.php'; ?>

<?php get_footer(); ?>
