<?php
/**
 * Filter tabs, one per Gallery Category term (Gallery > Categories in
 * wp-admin) — categories can be renamed, added, or deleted there and this
 * list follows. $roha_gallery_terms is set by page-gallery.php before this
 * file is required. "All" is a synthetic first tab that shows every
 * category's section stacked; each other tab shows only its own section
 * (see components/gallery/section.php and the tab script in
 * page-gallery.php).
 */
?>
<!-- FILTER TABS -->
<div class="gallery-filters">
    <div class="gallery-filters-inner">
        <ul class="nav nav-tabs gallery-nav-tabs" id="galleryTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link gallery-filter active" id="gallery-tab-all" type="button" role="tab" data-gallery-tab="gallery-pane-all" aria-controls="gallery-pane-all" aria-selected="true">All</button>
            </li>
            <?php foreach ( $roha_gallery_terms as $roha_filter_term ) :
                $roha_filter_slug = esc_attr( $roha_filter_term->slug );
            ?>
            <li class="nav-item" role="presentation">
                <button class="nav-link gallery-filter" id="gallery-tab-<?php echo $roha_filter_slug; ?>" type="button" role="tab" data-gallery-tab="gallery-pane-<?php echo $roha_filter_slug; ?>" aria-controls="gallery-pane-<?php echo $roha_filter_slug; ?>" aria-selected="false"><?php echo esc_html( $roha_filter_term->name ); ?></button>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>
