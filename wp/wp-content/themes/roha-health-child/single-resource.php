<?php
/**
 * Single template for the "resource" post type.
 * Deliberately minimal: title, category, and a link to the file — the
 * post itself only has those three things to edit.
 */

get_header( 'home' );

while ( have_posts() ) :
	the_post();

	$roha_resource_terms = get_the_terms( get_the_ID(), 'resource_category' );
	$roha_resource_category = ( $roha_resource_terms && ! is_wp_error( $roha_resource_terms ) ) ? $roha_resource_terms[0]->name : '';

	$roha_resource_file     = get_field( 'resource_file' );
	$roha_resource_file_url = ! empty( $roha_resource_file['url'] ) ? $roha_resource_file['url'] : '';
	?>

<style>
.resource-single { max-width: 640px; margin: 0 auto; padding: 140px 32px 100px; text-align: center; font-family: 'Roboto Serif', Georgia, serif; }
.resource-single-category { font-family: 'Poppins', Arial, sans-serif; font-size: 12px; letter-spacing: .18em; text-transform: uppercase; font-weight: 700; color: #007E76; margin-bottom: 16px; }
.resource-single h1 { font-family: 'Poppins', Arial, sans-serif; font-weight: 600; font-size: clamp(26px,3.4vw,36px); color: #003854; margin: 0 0 32px; }
.resource-single-btn { display: inline-flex; align-items: center; gap: 10px; background: #003854; color: #fff; border-radius: 2px; font-family: 'Poppins', Arial, sans-serif; font-weight: 700; font-size: 14px; padding: 14px 28px; text-decoration: none; }
.resource-single-btn:hover { background: #002A40; }
.resource-single-pending { font-style: italic; color: #566B75; }
.resource-single-back { display: inline-flex; margin-top: 40px; color: #566B75; font-family: 'Poppins', Arial, sans-serif; font-size: 12.5px; text-decoration: none; }
</style>

<div class="resource-single">
    <?php if ( $roha_resource_category ) : ?>
    <div class="resource-single-category"><?php echo esc_html( $roha_resource_category ); ?></div>
    <?php endif; ?>

    <h1><?php the_title(); ?></h1>

    <?php if ( $roha_resource_file_url ) : ?>
    <a href="<?php echo esc_url( $roha_resource_file_url ); ?>" class="resource-single-btn" target="_blank" rel="noopener noreferrer">Download ↓</a>
    <?php else : ?>
    <p class="resource-single-pending">No file uploaded yet.</p>
    <?php endif; ?>

    <br>
    <a href="<?php echo esc_url( roha_page_url( 'resources' ) ); ?>" class="resource-single-back">← Back to Resources</a>
</div>

<?php endwhile; ?>

<?php get_footer( 'home' ); ?>
