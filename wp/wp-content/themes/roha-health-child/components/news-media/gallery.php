<?php
/**
 * ========== GALLERY PREVIEW ==========
 * Content editable on this page's edit screen, Gallery tab for the heading;
 * items themselves come from the Gallery post type (wp-admin > Gallery),
 * tagged with a Gallery Category. Categories are loaded dynamically from
 * the gallery_category taxonomy (wp-admin > Gallery > Categories) and any
 * category with no items is skipped entirely. Tiles link through to their
 * single-gallery_item.php page, same as the full Gallery page grid.
 *
 * Shown as nav tabs — "All" (the newest items across every category,
 * capped for a preview) plus one tab per category — so the section stays
 * compact instead of stacking every category's grid on the page.
 */

$roha_gallery_eyebrow = get_field( 'news_gallery_eyebrow' ) ?: 'Gallery';
$roha_gallery_heading = get_field( 'news_gallery_heading' ) ?: 'Photos, footage &amp; <em>brand assets</em>';

$roha_gallery_terms = get_terms( array(
	'taxonomy'   => 'gallery_category',
	'hide_empty' => true,
	'orderby'    => 'term_order',
	'order'      => 'ASC',
) );
if ( is_wp_error( $roha_gallery_terms ) ) {
	$roha_gallery_terms = array();
}

$roha_gallery_groups   = array();
$roha_gallery_all_items = array();
foreach ( $roha_gallery_terms as $roha_gallery_term_index => $roha_gallery_term ) {
	$roha_group_query = new WP_Query( array(
		'post_type'      => 'gallery_item',
		'posts_per_page' => 4,
		'orderby'        => 'date',
		'order'          => 'DESC',
		'no_found_rows'  => true,
		'tax_query'      => array(
			array(
				'taxonomy' => 'gallery_category',
				'field'    => 'term_id',
				'terms'    => $roha_gallery_term->term_id,
			),
		),
	) );
	if ( ! $roha_group_query->posts ) {
		continue;
	}
	$roha_group_dark = ( 1 === $roha_gallery_term_index % 2 );
	$roha_gallery_groups[] = array(
		'slug'  => $roha_gallery_term->slug,
		'label' => $roha_gallery_term->name,
		'sub'   => $roha_gallery_term->description,
		'dark'  => $roha_group_dark,
		'items' => $roha_group_query->posts,
	);
	foreach ( $roha_group_query->posts as $roha_group_item ) {
		$roha_gallery_all_items[] = array(
			'post' => $roha_group_item,
			'dark' => $roha_group_dark,
		);
	}
}

usort( $roha_gallery_all_items, function ( $roha_item_a, $roha_item_b ) {
	return strtotime( $roha_item_b['post']->post_date ) <=> strtotime( $roha_item_a['post']->post_date );
} );
$roha_gallery_all_items = array_slice( $roha_gallery_all_items, 0, 8 );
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

        <?php if ( $roha_gallery_groups ) : ?>
        <ul class="nav nav-tabs news-gallery-nav-tabs" id="newsGalleryTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link news-gallery-filter active" id="news-gallery-tab-all" type="button" role="tab" data-gallery-tab="news-gallery-pane-all" aria-controls="news-gallery-pane-all" aria-selected="true">All</button>
            </li>
            <?php foreach ( $roha_gallery_groups as $roha_group ) :
                $roha_group_slug = esc_attr( $roha_group['slug'] );
            ?>
            <li class="nav-item" role="presentation">
                <button class="nav-link news-gallery-filter" id="news-gallery-tab-<?php echo $roha_group_slug; ?>" type="button" role="tab" data-gallery-tab="news-gallery-pane-<?php echo $roha_group_slug; ?>" aria-controls="news-gallery-pane-<?php echo $roha_group_slug; ?>" aria-selected="false"><?php echo esc_html( $roha_group['label'] ); ?></button>
            </li>
            <?php endforeach; ?>
        </ul>

        <div class="tab-content news-gallery-tab-content" id="newsGalleryTabContent">
            <div class="tab-pane news-gallery-tab-pane active" id="news-gallery-pane-all" role="tabpanel" aria-labelledby="news-gallery-tab-all">
                <div class="news-gallery-grid">
                    <?php foreach ( $roha_gallery_all_items as $roha_all_item ) :
                        $roha_item        = $roha_all_item['post'];
                        $roha_item_class  = 'news-gallery-item' . ( $roha_all_item['dark'] ? ' news-gallery-item-dark' : '' );
                        $roha_cover_url   = roha_get_gallery_item_cover_url( $roha_item->ID );
                        $roha_item_url    = get_permalink( $roha_item );
                    ?>
                    <a href="<?php echo esc_url( $roha_item_url ); ?>" class="<?php echo esc_attr( $roha_item_class ); ?>">
                        <span class="news-gallery-item-media"<?php echo $roha_cover_url ? ' style="background-image:url(' . esc_url( $roha_cover_url ) . ');background-size:cover;background-position:center;"' : ''; ?>></span>
                        <span class="news-gallery-item-title"><?php echo esc_html( get_the_title( $roha_item ) ); ?></span>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php foreach ( $roha_gallery_groups as $roha_group ) : ?>
            <div class="tab-pane news-gallery-tab-pane" id="news-gallery-pane-<?php echo esc_attr( $roha_group['slug'] ); ?>" role="tabpanel" aria-labelledby="news-gallery-tab-<?php echo esc_attr( $roha_group['slug'] ); ?>">
                <?php if ( $roha_group['sub'] ) : ?>
                <p class="news-gallery-group-sub"><?php echo esc_html( $roha_group['sub'] ); ?></p>
                <?php endif; ?>
                <div class="news-gallery-grid">
                    <?php foreach ( $roha_group['items'] as $roha_item ) :
                        $roha_item_class = 'news-gallery-item' . ( $roha_group['dark'] ? ' news-gallery-item-dark' : '' );
                        $roha_cover_url  = roha_get_gallery_item_cover_url( $roha_item->ID );
                        $roha_item_url   = get_permalink( $roha_item );
                        ?>
                    <a href="<?php echo esc_url( $roha_item_url ); ?>" class="<?php echo esc_attr( $roha_item_class ); ?>">
                        <span class="news-gallery-item-media"<?php echo $roha_cover_url ? ' style="background-image:url(' . esc_url( $roha_cover_url ) . ');background-size:cover;background-position:center;"' : ''; ?>></span>
                        <span class="news-gallery-item-title"><?php echo esc_html( get_the_title( $roha_item ) ); ?></span>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <script>
        document.addEventListener('DOMContentLoaded', function () {
            var tabButtons = document.querySelectorAll('#newsGalleryTab .news-gallery-filter');
            var tabPanes   = document.querySelectorAll('#newsGalleryTabContent .news-gallery-tab-pane');

            tabButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    var targetId = button.getAttribute('data-gallery-tab');

                    tabButtons.forEach(function (btn) {
                        btn.classList.remove('active');
                        btn.setAttribute('aria-selected', 'false');
                    });
                    button.classList.add('active');
                    button.setAttribute('aria-selected', 'true');

                    tabPanes.forEach(function (pane) {
                        pane.classList.toggle('active', pane.id === targetId);
                    });
                });
            });
        });
        </script>
        <?php endif; ?>
    </div>
</section>
