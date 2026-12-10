/**
 * Home hero slider: plain JS on top of a CSS scroll-snap track.
 *
 * Without JS the slides still swipe/scroll. With JS we show labelled
 * prev/next buttons and dots, keep the active dot in sync with the scroll
 * position and disable the arrows at either end. No autoplay.
 */

const reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' );

function initSlider( slider ) {
	const track = slider.querySelector( '[data-slider-track]' );
	const slides = [ ...slider.querySelectorAll( '[data-slide]' ) ];
	const prev = slider.querySelector( '[data-slider-prev]' );
	const next = slider.querySelector( '[data-slider-next]' );
	const dotsWrap = slider.querySelector( '[data-slider-dots]' );
	const dots = dotsWrap
		? [ ...dotsWrap.querySelectorAll( '[data-slider-dot]' ) ]
		: [];

	if ( ! track || slides.length < 2 || ! prev || ! next ) {
		return;
	}

	let current = 0;

	const goTo = ( index ) => {
		const target = Math.max( 0, Math.min( index, slides.length - 1 ) );
		track.scrollTo( {
			left: slides[ target ].offsetLeft,
			behavior: reduceMotion.matches ? 'auto' : 'smooth',
		} );
	};

	const update = () => {
		current = Math.round( track.scrollLeft / track.clientWidth );

		prev.disabled = current === 0;
		next.disabled = current === slides.length - 1;

		slides.forEach( ( slide, i ) => {
			// Off-screen slides are hidden from screen readers and tab order.
			slide.inert = i !== current;
		} );

		dots.forEach( ( dot, i ) => {
			if ( i === current ) {
				dot.setAttribute( 'aria-current', 'true' );
			} else {
				dot.removeAttribute( 'aria-current' );
			}
		} );
	};

	prev.addEventListener( 'click', () => goTo( current - 1 ) );
	next.addEventListener( 'click', () => goTo( current + 1 ) );
	dots.forEach( ( dot, i ) =>
		dot.addEventListener( 'click', () => goTo( i ) )
	);

	let frame = 0;
	track.addEventListener(
		'scroll',
		() => {
			window.cancelAnimationFrame( frame );
			frame = window.requestAnimationFrame( update );
		},
		{ passive: true }
	);

	// Keep the same slide in view after a resize.
	window.addEventListener( 'resize', () => {
		track.scrollLeft = slides[ current ].offsetLeft;
	} );

	prev.hidden = false;
	next.hidden = false;
	if ( dotsWrap ) {
		dotsWrap.hidden = false;
	}
	slider.classList.add( 'is-enhanced' );
	update();
}

document.querySelectorAll( '[data-hero-slider]' ).forEach( initSlider );
