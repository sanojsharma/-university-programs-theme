/**
 * Lead form popup: open/close, frontend validation and thank-you message.
 *
 * No data is sent anywhere: after a valid submit the form is replaced by the
 * thank-you message. Vanilla JS, no jQuery.
 */

// Indian mobile: optional +91 / 91 / 0, then 10 digits starting 6-9.
const PHONE_PATTERN = /^(?:\+?91|0)?[6-9]\d{9}$/;
const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
const NAME_PATTERN = /^[\p{L}][\p{L}\s'.-]{1,49}$/u;

const MESSAGES = {
	enquiring_as: 'Please tell us who you are enquiring as.',
	level: 'Please choose a level of interest.',
	programme: 'Please choose a programme.',
	first_name: 'Please enter your first name (letters only).',
	last_name: 'Please enter your last name (letters only).',
	country: 'Please choose your country.',
	city: 'Please choose your city.',
	phone: 'Please enter a valid 10-digit Indian mobile number, e.g. 98765 43210.',
	email: 'Please enter a valid email address, e.g. name@example.com.',
};

/**
 * Is this field's value valid?
 *
 * @param {HTMLInputElement|HTMLSelectElement} field Form field.
 * @return {boolean} Valid or not.
 */
function isValid( field ) {
	const value = field.value.trim();

	if ( value === '' ) {
		return false;
	}

	switch ( field.name ) {
		case 'first_name':
		case 'last_name':
			return NAME_PATTERN.test( value );
		case 'phone':
			return PHONE_PATTERN.test( value.replace( /[\s-]/g, '' ) );
		case 'email':
			return EMAIL_PATTERN.test( value );
		default:
			return true;
	}
}

/**
 * Show or clear the error message under a field.
 *
 * @param {HTMLElement} field Form field.
 * @param {boolean}     valid Whether it is valid.
 */
function showFieldState( field, valid ) {
	const error = document.getElementById(
		field.getAttribute( 'aria-describedby' )
	);

	field.setAttribute( 'aria-invalid', valid ? 'false' : 'true' );
	field
		.closest( '.lead-form__field' )
		?.classList.toggle( 'has-error', ! valid );

	if ( error ) {
		error.textContent = valid ? '' : MESSAGES[ field.name ] || '';
		error.hidden = valid;
	}
}

/**
 * Validate one field and show the result.
 *
 * @param {HTMLElement} field Form field.
 * @return {boolean} Valid or not.
 */
function validateField( field ) {
	const valid = isValid( field );
	showFieldState( field, valid );
	return valid;
}

/**
 * Only show programmes that match the chosen level.
 *
 * @param {HTMLSelectElement} levelSelect     Level dropdown.
 * @param {HTMLSelectElement} programmeSelect Programme dropdown.
 */
function filterProgrammes( levelSelect, programmeSelect ) {
	const level = levelSelect.value;

	Array.from( programmeSelect.options ).forEach( ( option ) => {
		if ( ! option.value ) {
			return;
		}
		const matches = ! level || option.dataset.level === level;
		option.hidden = ! matches;
		option.disabled = ! matches;
	} );

	const selected = programmeSelect.selectedOptions[ 0 ];
	if ( selected && selected.disabled ) {
		programmeSelect.value = '';
	}
}

function init() {
	const dialog = document.getElementById( 'lead-form-modal' );

	if ( ! dialog || typeof dialog.showModal !== 'function' ) {
		return;
	}

	const form = dialog.querySelector( '[data-lead-form]' );
	const formView = dialog.querySelector( '[data-lead-form-view]' );
	const thanks = dialog.querySelector( '[data-lead-thanks]' );
	const thanksTitle = dialog.querySelector( '[data-lead-thanks-title]' );
	const levelSelect = form.querySelector( '[data-lead-level]' );
	const programmeSelect = form.querySelector( '[data-lead-programme]' );
	const fields = Array.from( form.querySelectorAll( '[required]' ) );
	let lastTrigger = null;

	const resetForm = () => {
		form.reset();
		fields.forEach( ( field ) => {
			field.removeAttribute( 'aria-invalid' );
			field
				.closest( '.lead-form__field' )
				?.classList.remove( 'has-error' );
			const error = document.getElementById(
				field.getAttribute( 'aria-describedby' )
			);
			if ( error ) {
				error.hidden = true;
				error.textContent = '';
			}
		} );
		filterProgrammes( levelSelect, programmeSelect );
		formView.hidden = false;
		thanks.hidden = true;
	};

	const openModal = ( trigger ) => {
		lastTrigger = trigger;
		resetForm();

		// Coming from a program page: preselect that programme and its level.
		const programId = trigger.dataset.programId;
		const option = programId
			? programmeSelect.querySelector( `option[value="${ programId }"]` )
			: null;

		if ( option ) {
			levelSelect.value = option.dataset.level || '';
			filterProgrammes( levelSelect, programmeSelect );
			programmeSelect.value = programId;
		}

		dialog.showModal();
	};

	// Any button with aria-controls="lead-form-modal" opens the popup.
	document.addEventListener( 'click', ( event ) => {
		const trigger = event.target.closest(
			'[aria-controls="lead-form-modal"]'
		);
		if ( trigger ) {
			event.preventDefault();
			openModal( trigger );
		}
	} );

	// Close buttons, and clicks on the dark backdrop.
	dialog.addEventListener( 'click', ( event ) => {
		if (
			event.target.closest( '[data-lead-close]' ) ||
			event.target === dialog
		) {
			dialog.close();
		}
	} );

	// Return focus to the button that opened the popup.
	dialog.addEventListener( 'close', () => {
		lastTrigger?.focus();
	} );

	levelSelect.addEventListener( 'change', () =>
		filterProgrammes( levelSelect, programmeSelect )
	);

	// Validate a field when the user leaves it, and re-check while fixing an error.
	fields.forEach( ( field ) => {
		field.addEventListener( 'blur', () => validateField( field ) );
		field.addEventListener( 'input', () => {
			if ( field.getAttribute( 'aria-invalid' ) === 'true' ) {
				validateField( field );
			}
		} );
	} );

	form.addEventListener( 'submit', ( event ) => {
		event.preventDefault();

		const invalid = fields.filter( ( field ) => ! validateField( field ) );

		if ( invalid.length ) {
			invalid[ 0 ].focus();
			return;
		}

		// Valid: no backend, just show the thank-you message.
		formView.hidden = true;
		thanks.hidden = false;
		thanksTitle.focus();
	} );
}

if ( document.readyState === 'loading' ) {
	document.addEventListener( 'DOMContentLoaded', init );
} else {
	init();
}
