/**
 * Admin entry: Program details metabox (React).
 *
 * content sections repeater (add, remove, reorder, collapse, media image).
 */
import { createRoot } from '@wordpress/element';
import App from './App';
import './style.scss';

const root = document.getElementById( 'program-details-root' );

if ( root ) {
	let initial = {};

	try {
		initial = JSON.parse( root.dataset.initial || '{}' );
	} catch ( error ) {
		initial = {};
	}

	createRoot( root ).render( <App initial={ initial } /> );
}
