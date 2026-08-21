jQuery( function ( $ ) {
	var frame;
	var $select  = $( '#roha-gallery-media-select' );
	var $input   = $( '#roha_gallery_media_ids' );
	var $preview = $( '#roha-gallery-media-preview' );

	function currentIds() {
		var val = $input.val();
		return val ? val.split( ',' ).filter( Boolean ) : [];
	}

	function isVideo( attachment ) {
		return 'video' === attachment.type;
	}

	function thumbMarkup( attachment ) {
		var src = isVideo( attachment )
			? attachment.url
			: ( attachment.sizes && attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url );

		var $media = isVideo( attachment )
			? $( '<video>', { src: src, muted: true } )
			: $( '<img>', { src: src, alt: '' } );

		var $remove = $( '<span>', { class: 'roha-gallery-media-remove', title: 'Remove', html: '&times;' } );

		return $( '<div>', { class: 'roha-gallery-media-item', 'data-id': attachment.id } ).append( $media, $remove );
	}

	$select.on( 'click', function ( e ) {
		e.preventDefault();

		if ( ! frame ) {
			frame = wp.media( {
				title: 'Select or Upload Media',
				library: { type: [ 'image', 'video' ] },
				button: { text: 'Add to gallery' },
				multiple: true
			} );

			frame.on( 'select', function () {
				var selection = frame.state().get( 'selection' ).toJSON();
				var ids = currentIds();

				selection.forEach( function ( attachment ) {
					var id = String( attachment.id );
					if ( -1 === ids.indexOf( id ) ) {
						ids.push( id );
						$preview.append( thumbMarkup( attachment ) );
					}
				} );

				$input.val( ids.join( ',' ) );
			} );
		}

		frame.open();
	} );

	$preview.on( 'click', '.roha-gallery-media-remove', function () {
		var $item = $( this ).closest( '.roha-gallery-media-item' );
		var id    = String( $item.data( 'id' ) );
		var ids   = currentIds().filter( function ( existingId ) {
			return existingId !== id;
		} );

		$input.val( ids.join( ',' ) );
		$item.remove();
	} );
} );
