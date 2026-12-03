<?php
/**
 * Template Name: Page Builder
 *
 * Renders the "Page Builder" flexible content field (Hero, CTA, ... — see
 * components/builder/) top to bottom. Assign this template to a page, then
 * add/reorder/remove sections under the "Page Builder" field on that page's
 * edit screen.
 */

get_header();
?>

<style>
<?php require ROHA_THEME_DIR . '/components/builder/builder.css'; ?>
</style>

<?php roha_render_page_builder(); ?>

<?php roha_render_page_builder( 'page_builder_v2' ); ?>

<?php get_footer(); ?>
