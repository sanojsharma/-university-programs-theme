/**
 * Program Types: featured image picker using the WordPress media modal.
 * Plain JavaScript (wp.media is core's own API).
 */
( function () {
	const strings = window.universityThemeTermImage || {};

	function init( box ) {
		const input = box.querySelector( '[data-term-image-input]' );
		const preview = box.querySelector( '[data-term-image-preview]' );
		const select = box.querySelector( '[data-term-image-select]' );
		const remove = box.querySelector( '[data-term-image-remove]' );
		let frame;

		const set = ( id, url ) => {
			input.value = id || '';
			preview.textContent = '';

			if ( url ) {
				const img = document.createElement( 'img' );
				img.src = url;
				img.alt = '';
				img.style.cssText =
					'max-width:300px;height:auto;display:block;margin-bottom:8px;';
				preview.appendChild( img );
			}

			remove.hidden = ! id;
		};

		select.addEventListener( 'click', () => {
			if ( ! frame ) {
				frame = window.wp.media( {
					title: strings.title,
					button: { text: strings.button },
					library: { type: 'image' },
					multiple: false,
				} );

				frame.on( 'select', () => {
					const file = frame
						.state()
						.get( 'selection' )
						.first()
						.toJSON();
					const size =
						( file.sizes && file.sizes.medium ) || file.sizes?.full;
					set( file.id, size ? size.url : file.url );
				} );
			}

			frame.open();
		} );

		remove.addEventListener( 'click', () => set( 0, '' ) );

		// Core submits the Add New form with jQuery AJAX (admin only) and then
		// clears its fields; clear the picker too once a type is added.
		if ( box.closest( 'form#addtag' ) && window.jQuery ) {
			window
				.jQuery( document )
				.ajaxComplete( ( event, xhr, settings ) => {
					const data = String( settings.data || '' );
					if (
						data.includes( 'action=add-tag' ) &&
						! xhr.responseText.includes( 'wp_error' )
					) {
						set( 0, '' );
					}
				} );
		}
	}

	document.querySelectorAll( '[data-term-image]' ).forEach( init );
} )();
