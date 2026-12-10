/**
 * Programmes filter (Interactivity API).
 *
 * Clicking All / Undergraduate / Postgraduate loads the matching cards from
 * the REST API without a page reload, updates the URL with pushState and
 * keeps browser back/forward working. Without JavaScript the links still work.
 */
import { store, getContext, withSyncEvent } from '@wordpress/interactivity';

const { state, actions } = store( 'university/programs', {
	state: {
		// Is the filter link this directive sits on the current one?
		get isActive() {
			return getContext().type === state.currentType;
		},
		get ariaCurrent() {
			return state.isActive ? 'page' : null;
		},
	},

	actions: {
		// withSyncEvent: needed to call preventDefault() in an async action.
		filter: withSyncEvent( function* ( event ) {
			// Let Cmd/Ctrl/Shift/middle clicks open a new tab as normal.
			if (
				event.metaKey ||
				event.ctrlKey ||
				event.shiftKey ||
				event.button !== 0
			) {
				return;
			}

			event.preventDefault();

			const { type, url } = getContext();

			if ( type === state.currentType || state.isLoading ) {
				return;
			}

			window.history.pushState( { programmesType: type }, '', url );
			yield actions.load( type, url );
		} ),

		*load( type, url ) {
			state.isLoading = true;

			try {
				// URL() keeps this working with any permalink setting.
				const endpoint = new URL( state.restUrl );
				endpoint.searchParams.set( 'type', type );

				const response = yield fetch( endpoint );

				if ( ! response.ok ) {
					throw new Error( `HTTP ${ response.status }` );
				}

				const data = yield response.json();

				document.getElementById( 'programme-results' ).innerHTML =
					data.html;

				state.currentType = type;
				state.heading = data.heading;
				state.isEmpty = data.count === 0;
				document.title = data.documentTitle;
			} catch {
				// Network or server problem: fall back to a normal page load.
				window.location.assign( url );
			} finally {
				state.isLoading = false;
			}
		},
	},

	callbacks: {
		// Runs once when the filter mounts: remember the first view and handle back/forward.
		init() {
			window.history.replaceState(
				{ programmesType: state.currentType },
				'',
				window.location.href
			);

			window.addEventListener( 'popstate', ( event ) => {
				const type = event.state?.programmesType;

				if ( type && type !== state.currentType ) {
					actions.load( type, window.location.href );
				}
			} );
		},
	},
} );
