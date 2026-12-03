<?php
/**
 * ========== PAGE BUILDER: DOCUMENT DOWNLOAD LIST ==========
 * One row of the page builder flexible content field, layout "document_list".
 * Rendered by roha_render_page_builder() in render.php.
 */

$roha_pb_dl_eyebrow   = get_sub_field( 'eyebrow' );
$roha_pb_dl_heading   = get_sub_field( 'heading' );
$roha_pb_dl_documents = get_sub_field( 'documents' );
$roha_pb_dl_empty     = get_sub_field( 'empty_text' ) ?: 'Documents will be added here soon.';
?>
<section class="rb-document-list">
	<div class="rb-document-list-inner">
		<?php if ( $roha_pb_dl_eyebrow || $roha_pb_dl_heading ) : ?>
			<div class="rb-document-list-head">
				<?php if ( $roha_pb_dl_eyebrow ) : ?><div class="rb-tag"><?php echo esc_html( $roha_pb_dl_eyebrow ); ?></div><?php endif; ?>
				<?php if ( $roha_pb_dl_heading ) : ?><h2><?php echo esc_html( $roha_pb_dl_heading ); ?></h2><?php endif; ?>
			</div>
		<?php endif; ?>
		<?php if ( $roha_pb_dl_documents ) : ?>
			<div class="rb-document-items">
				<?php foreach ( $roha_pb_dl_documents as $roha_document ) :
					$roha_document_url = ! empty( $roha_document['file']['url'] ) ? $roha_document['file']['url'] : '';
					?>
					<a href="<?php echo esc_url( $roha_document_url ?: '#' ); ?>" class="rb-document-item"<?php echo $roha_document_url ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
						<span class="rb-document-name"><?php echo esc_html( $roha_document['title'] ); ?></span>
						<span class="rb-document-status"><?php echo $roha_document_url ? 'Download ↓' : 'Pending'; ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<div class="rb-document-empty">
				<p><?php echo esc_html( $roha_pb_dl_empty ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>
