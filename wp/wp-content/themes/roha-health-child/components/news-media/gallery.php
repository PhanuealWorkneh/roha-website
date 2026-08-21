<?php
/**
 * ========== GALLERY PREVIEW ==========
 * Content editable on this page's edit screen, Gallery tab for the heading;
 * items themselves come from the Gallery post type (wp-admin > Gallery),
 * tagged with the matching Gallery Category (Events / Construction Updates
 * / Others). "Logo Files" was dropped from this preview — it only ever
 * showed here, not on the full Gallery page.
 */

$roha_gallery_eyebrow = get_field( 'news_gallery_eyebrow' ) ?: 'Gallery';
$roha_gallery_heading = get_field( 'news_gallery_heading' ) ?: 'Photos, footage &amp; <em>brand assets</em>';

$roha_gallery_groups = array(
	array(
		'label' => 'Events',
		'sub'   => 'Launch ceremony, site visits, awards',
		'term'  => 'Events',
		'dark'  => false,
	),
	array(
		'label' => 'Construction Updates',
		'sub'   => 'Progress photos, drone footage, milestones',
		'term'  => 'Construction Updates',
		'dark'  => true,
	),
	array(
		'label' => 'Others',
		'sub'   => 'Renders, campus maps, misc. assets',
		'term'  => 'Others',
		'dark'  => false,
	),
);

$roha_gallery_has_any_items = false;
foreach ( $roha_gallery_groups as &$roha_group ) {
	$roha_group_query = new WP_Query( array(
		'post_type'      => 'gallery_item',
		'posts_per_page' => 4,
		'orderby'        => 'date',
		'order'          => 'DESC',
		'no_found_rows'  => true,
		'tax_query'      => array(
			array(
				'taxonomy' => 'gallery_category',
				'field'    => 'name',
				'terms'    => $roha_group['term'],
			),
		),
	) );
	$roha_group['items'] = $roha_group_query->posts;
	if ( $roha_group['items'] ) {
		$roha_gallery_has_any_items = true;
	}
}
unset( $roha_group );
?>
<!-- GALLERY -->
<section class="news-section news-gallery">
    <div class="news-wrap">
        <div class="news-sec-head">
            <div class="news-sec-num">01</div>
            <div>
                <div class="news-eyebrow"><?php echo esc_html( $roha_gallery_eyebrow ); ?></div>
                <h2><?php echo wp_kses_post( $roha_gallery_heading ); ?></h2>
            </div>
            <div style="display:flex;gap:12px;flex-wrap:wrap;">
                <a href="<?php echo esc_url( roha_page_url( 'gallery' ) ); ?>" style="display:inline-flex;align-items:center;gap:8px;background:#003854;color:#fff;border:1px solid #003854;border-radius:2px;font-family:'Poppins',Arial,sans-serif;font-weight:700;font-size:12.5px;padding:11px 18px;text-decoration:none;white-space:nowrap;">View Full Gallery →</a>
                <a href="<?php echo esc_url( roha_page_url( 'resources' ) ); ?>" style="display:inline-flex;align-items:center;gap:8px;background:#fff;color:#003854;border:1px solid #003854;border-radius:2px;font-family:'Poppins',Arial,sans-serif;font-weight:700;font-size:12.5px;padding:11px 18px;text-decoration:none;white-space:nowrap;">All Resources →</a>
            </div>
        </div>

        <?php foreach ( $roha_gallery_groups as $roha_group ) : ?>
        <div class="news-gallery-group">
            <div class="news-gallery-group-header">
                <div class="news-gallery-group-label"><?php echo esc_html( $roha_group['label'] ); ?></div>
                <span class="news-gallery-group-sub"><?php echo esc_html( $roha_group['sub'] ); ?></span>
            </div>
            <?php if ( $roha_group['items'] ) : ?>
            <div class="news-gallery-grid">
                <?php foreach ( $roha_group['items'] as $roha_item ) :
                    $roha_item_class = 'news-gallery-item' . ( $roha_group['dark'] ? ' news-gallery-item-dark' : '' );
                    $roha_thumb_id   = get_post_thumbnail_id( $roha_item->ID );
                    ?>
                <div class="<?php echo esc_attr( $roha_item_class ); ?>"<?php echo $roha_thumb_id ? ' style="background-image:url(' . esc_url( wp_get_attachment_image_url( $roha_thumb_id, 'medium' ) ) . ');background-size:cover;background-position:center;"' : ''; ?>>
                    <span><?php echo esc_html( get_the_title( $roha_item ) ); ?></span>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else : ?>
            <p class="news-gallery-empty" style="font-size:13px;font-style:italic;color:#566B75;">No <?php echo esc_html( strtolower( $roha_group['label'] ) ); ?> uploaded yet — add some from the Gallery menu in wp-admin.</p>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>

        <?php if ( ! $roha_gallery_has_any_items ) : ?>
        <!-- <div class="news-gallery-note">
            <p>Gallery tiles are placeholders — drop in real event photos, construction footage, and logo files and I'll wire them into this grid.</p>
        </div> -->
        <?php endif; ?>
    </div>
</section>
