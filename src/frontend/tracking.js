/**
 * Click tracking.
 *
 * One delegated listener on the document catches clicks on any element with
 * a data-track attribute (including cards added later by the filter), and
 * sends its JSON payload to the REST endpoint without delaying navigation.
 */

const endpoint = window.universityThemeTracking?.endpoint;

/**
 * Send a payload. sendBeacon survives page navigation; fetch with keepalive
 * is the fallback. Errors are swallowed so tracking can never break the page.
 *
 * @param {Object} payload Click event payload.
 */
function send( payload ) {
	const body = JSON.stringify( payload );

	try {
		const blob = new window.Blob( [ body ], { type: 'application/json' } );

		if ( navigator.sendBeacon && navigator.sendBeacon( endpoint, blob ) ) {
			return;
		}

		window
			.fetch( endpoint, {
				method: 'POST',
				body,
				headers: { 'Content-Type': 'application/json' },
				keepalive: true,
				credentials: 'same-origin',
			} )
			.catch( () => {} );
	} catch {
		// Never let tracking throw.
	}
}

/**
 * Read and parse the closest data-track attribute.
 *
 * @param {MouseEvent} event Click event.
 */
function handleClick( event ) {
	const element = event.target.closest?.( '[data-track]' );

	if ( ! element ) {
		return;
	}

	let payload;

	try {
		payload = JSON.parse( element.dataset.track );
	} catch {
		return; // Invalid JSON: ignore silently.
	}

	if ( payload && typeof payload === 'object' ) {
		send( payload );
	}
}

if ( endpoint ) {
	// Capture phase: runs before other handlers, never calls preventDefault().
	document.addEventListener( 'click', handleClick, { capture: true } );
}
