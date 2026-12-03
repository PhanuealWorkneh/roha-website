<?php
/**
 * ========== GALLERY GRID ==========
 * Filter tabs + tabbed grid — one pane per Gallery Category term (plus a
 * synthetic "All" pane stacking every category) — see filters.php,
 * all-grid.php and section.php. Also owns the tab-switching script and the
 * video lightbox modal used by gallery tiles.
 */
$roha_gallery_terms = get_terms( array(
	'taxonomy'   => 'gallery_category',
	'hide_empty' => false,
	'orderby'    => 'term_order',
	'order'      => 'ASC',
) );
if ( is_wp_error( $roha_gallery_terms ) ) {
	$roha_gallery_terms = array();
}
?>

<!-- Gallery Components -->
<?php require ROHA_THEME_DIR . '/components/gallery/filters.php'; ?>

<!-- GALLERY TAB CONTENT: "All" stacks every category's section; each
     other pane holds just that one category, so switching tabs shows one
     category at a time instead of one long scrolling page. -->
<div class="tab-content gallery-tab-content" id="galleryTabContent">

	<div class="tab-pane gallery-tab-pane active" id="gallery-pane-all" role="tabpanel" aria-labelledby="gallery-tab-all">
		<?php require ROHA_THEME_DIR . '/components/gallery/all-grid.php'; ?>
	</div>

	<?php foreach ( $roha_gallery_terms as $roha_gallery_section_term ) :
		$roha_gallery_section_soft = false;
	?>
	<div class="tab-pane gallery-tab-pane" id="gallery-pane-<?php echo esc_attr( $roha_gallery_section_term->slug ); ?>" role="tabpanel" aria-labelledby="gallery-tab-<?php echo esc_attr( $roha_gallery_section_term->slug ); ?>">
		<?php require ROHA_THEME_DIR . '/components/gallery/section.php'; ?>
	</div>
	<?php endforeach; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var tabButtons = document.querySelectorAll('#galleryTab .gallery-filter');
    var tabPanes   = document.querySelectorAll('#galleryTabContent .gallery-tab-pane');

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

<!-- GALLERY VIDEO MODAL -->
<div class="gallery-video-modal" id="galleryVideoModal">
    <div class="gallery-video-modal-backdrop" data-gallery-video-close></div>
    <div class="gallery-video-modal-dialog">
        <button type="button" class="gallery-video-modal-close" data-gallery-video-close aria-label="Close video">&times;</button>
        <div class="gallery-video-modal-body" id="galleryVideoModalBody"></div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modal = document.getElementById('galleryVideoModal');
    var body  = document.getElementById('galleryVideoModalBody');
    if ( ! modal || ! body ) {
        return;
    }

    function openGalleryVideoModal( embedHtml ) {
        body.innerHTML = embedHtml;
        modal.classList.add('is-open');
        document.documentElement.style.overflow = 'hidden'; // iOS Safari only honours the lock on <html>
        document.body.style.overflow = 'hidden';
    }

    function closeGalleryVideoModal() {
        modal.classList.remove('is-open');
        body.innerHTML = '';
        document.documentElement.style.overflow = '';
        document.body.style.overflow = '';
    }

    document.querySelectorAll('.gallery-tile-media-video').forEach(function ( button ) {
        button.addEventListener('click', function () {
            var embedHtml = button.getAttribute('data-gallery-video');
            if ( embedHtml ) {
                openGalleryVideoModal( embedHtml );
            }
        });
    });

    modal.querySelectorAll('[data-gallery-video-close]').forEach(function ( el ) {
        el.addEventListener('click', closeGalleryVideoModal);
    });

    document.addEventListener('keydown', function ( event ) {
        if ( 'Escape' === event.key && modal.classList.contains('is-open') ) {
            closeGalleryVideoModal();
        }
    });
});
</script>
