<?php
/**
 * ========== SCROLLYTELLING ==========
 * Each step is a "milestone" post (see roha_register_milestone_post_type()
 * in inc/post-types.php), ordered by Menu Order — drag to reorder on the
 * Milestones list screen — since entries like "2026 · Target" aren't real
 * dates to sort by. Date / Short Caption / Image come from the "Milestone
 * Details" ACF group (acf-fields/progress-milestones-import-20260820-182328.json).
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
                $roha_accent      = $roha_milestone_accents[ $roha_step_index % count( $roha_milestone_accents ) ];
                $roha_date        = get_field( 'milestone_date' );
                $roha_short_title = get_field( 'milestone_short_title' );
                $roha_permalink   = get_permalink();

                // Body text: full content trimmed to a fixed character count
                // (falling back to the short caption), so long entries don't
                // blow out the sticky-scroll rhythm of the timeline.
                $roha_char_limit = 160;
                $roha_body       = wp_strip_all_tags( get_the_content(), true );
                if ( ! $roha_body ) {
                    $roha_body = $roha_short_title;
                }
                $roha_truncated = false;
                if ( mb_strlen( $roha_body ) > $roha_char_limit ) {
                    $roha_body      = rtrim( preg_replace( '/\s+?(\S+)?$/', '', mb_substr( $roha_body, 0, $roha_char_limit ) ) );
                    $roha_truncated = true;
                }
            ?>
            <div class="progress-step" data-step="<?php echo esc_attr( $roha_step_index ); ?>">
                <?php
                // Mobile only: the sticky media panel is hidden below 861px,
                // so each step carries its own image instead.
                $roha_step_image = get_field( 'milestone_image' );
                if ( $roha_step_image ) :
                    $roha_step_image_url = $roha_step_image['sizes']['medium_large'] ?? $roha_step_image['url'];
                    ?>
                <a href="<?php echo esc_url( $roha_permalink ); ?>" class="progress-step-media" tabindex="-1" aria-hidden="true">
                    <img src="<?php echo esc_url( $roha_step_image_url ); ?>" alt="" loading="lazy">
                </a>
                <?php endif; ?>
                <?php if ( $roha_date ) : ?>
                <div class="progress-step-date" style="color:<?php echo esc_attr( $roha_accent ); ?>;"><?php echo esc_html( $roha_date ); ?></div>
                <?php endif; ?>
                <h3 class="progress-step-title"><a href="<?php echo esc_url( $roha_permalink ); ?>"><?php the_title(); ?></a></h3>
                <div class="progress-step-body">
                    <?php if ( $roha_body ) : ?>
                    <p><?php echo esc_html( $roha_body ); ?><?php echo $roha_truncated ? '&hellip;' : ''; ?></p>
                    <?php endif; ?>
                    <a href="<?php echo esc_url( $roha_permalink ); ?>" class="progress-step-readmore" style="color:<?php echo esc_attr( $roha_accent ); ?>;">Read more &nbsp;→</a>
                </div>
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
            <p>No milestones published yet</p>
        </div>

        <?php endif; ?>

    </div>
</section>
