<?php
/**
 * ========== SCROLLYTELLING ==========
 * Each step is a "milestone" post (see roha_register_milestone_post_type()
 * in inc/post-types.php), ordered by Menu Order — drag to reorder on the
 * Milestones list screen — since entries like "2026 · Target" aren't real
 * dates to sort by. Date / Short Caption / Image come from the "Milestone
 * Details" ACF group (acf-fields/progress-milestones-import.json).
 */

$roha_milestones_query = new WP_Query( array(
	'post_type'      => 'milestone',
	'posts_per_page' => -1,
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
	'no_found_rows'  => true,
) );

$roha_milestone_accents   = array( '#007E76', '#501195', '#003854' );
$roha_milestone_gradients = array(
	'linear-gradient(160deg,#48BFB7,#007E76)',
	'linear-gradient(160deg,#6B43B5,#501195)',
	'linear-gradient(160deg,#003854,#001C2A)',
);
?>
<!-- SCROLLYTELLING -->
<section class="progress-scrolly">
    <div class="progress-scrolly-grid">

        <?php if ( $roha_milestones_query->have_posts() ) : ?>

        <!-- TEXT STEPS -->
        <div class="progress-text-steps" id="progress-steps-container">
            <?php
            $roha_step_index = 0;
            while ( $roha_milestones_query->have_posts() ) : $roha_milestones_query->the_post();
                $roha_accent = $roha_milestone_accents[ $roha_step_index % count( $roha_milestone_accents ) ];
                $roha_date   = get_field( 'milestone_date' );
            ?>
            <div class="progress-step" data-step="<?php echo esc_attr( $roha_step_index ); ?>">
                <?php if ( $roha_date ) : ?>
                <div class="progress-step-date" style="color:<?php echo esc_attr( $roha_accent ); ?>;"><?php echo esc_html( $roha_date ); ?></div>
                <?php endif; ?>
                <h3 class="progress-step-title"><?php the_title(); ?></h3>
                <div class="progress-step-body"><?php the_content(); ?></div>
            </div>
            <?php
                $roha_step_index++;
            endwhile;
            wp_reset_postdata();
            ?>
        </div>

        <!-- STICKY MEDIA PANEL -->
        <div class="progress-media-wrapper">
            <div class="progress-media-panel" id="progress-media-panel">
                <?php
                $roha_step_index = 0;
                while ( $roha_milestones_query->have_posts() ) : $roha_milestones_query->the_post();
                    $roha_image       = get_field( 'milestone_image' );
                    $roha_short_title = get_field( 'milestone_short_title' );
                    $roha_gradient    = $roha_milestone_gradients[ $roha_step_index % count( $roha_milestone_gradients ) ];
                    $roha_background  = $roha_image
                        ? 'linear-gradient(to top, rgba(0,0,0,.55), rgba(0,0,0,0) 55%), url(' . esc_url( $roha_image['sizes']['large'] ?? $roha_image['url'] ) . ')'
                        : 'linear-gradient(to top, rgba(0,0,0,.25), rgba(0,0,0,0) 55%), ' . $roha_gradient;
                ?>
                <div class="progress-media-slide<?php echo 0 === $roha_step_index ? ' active' : ''; ?>" data-step="<?php echo esc_attr( $roha_step_index ); ?>">
                    <div class="progress-media-content" style="background:<?php echo esc_attr( $roha_background ); ?>;background-size:cover;background-position:center;">
                        <?php if ( $roha_short_title ) : ?>
                        <span class="progress-media-caption"><?php echo esc_html( $roha_short_title ); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php
                    $roha_step_index++;
                endwhile;
                wp_reset_postdata();
                ?>
            </div>
        </div>

        <?php else : ?>

        <div class="progress-placeholder">
            <p>No milestones published yet — add entries from the Milestones menu in wp-admin and they'll appear here in order.</p>
        </div>

        <?php endif; ?>

    </div>
</section>
