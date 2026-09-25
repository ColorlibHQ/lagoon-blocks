/**
 * Lagoon: scroll reveals, the counters, the testimonials slider, the quote
 * card's tabs and the header's shadow once the page has scrolled.
 *
 * All five are enhancements. Without this file every section is visible, the
 * counters show their final figures, the testimonials scroll sideways on
 * their own, and the quote card shows both of its forms one under the other,
 * so nothing on the page depends on it running.
 *
 * Reveals and counting are skipped for a visitor who asks the system for reduced motion,
 * and a site owner can switch them off with the
 * `lagoon_enable_scroll_animations` filter, which sets
 * `window.lagoonMotion.enabled` to false.
 */
( function () {
	'use strict';

	var settings = window.lagoonMotion || {};
	var reduced = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var motion = settings.enabled !== false && ! reduced && 'IntersectionObserver' in window;

	/*
	 * Only what is below the first screen is ever hidden. Anything a visitor can
	 * already see stays where it is: hiding the opening screen is what makes
	 * PageSpeed report no first contentful paint, and it flashes on load besides.
	 */
	function belowTheFold( el ) {
		return el.getBoundingClientRect().top > window.innerHeight * 0.92;
	}

	function reveals() {
		if ( ! motion ) {
			return;
		}

		var candidates = Array.prototype.slice.call( document.querySelectorAll( [
			'main .lagoon-section-head',
			'main .wp-block-columns > .wp-block-column',
			'main .wp-block-post-template > .wp-block-post'
		].join( ',' ) ) );

		// Animate the innermost element, so a row of cards arrives one card at a
		// time rather than as one block. Nothing inside the slider: its slides
		// sit side by side off screen and would never be seen to arrive.
		var targets = candidates.filter( function ( el ) {
			return ! el.closest( '.lagoon-slider' ) && ! candidates.some( function ( other ) {
				return other !== el && el.contains( other );
			} );
		} ).filter( belowTheFold );

		if ( ! targets.length ) {
			return;
		}

		var rows = new Map();
		targets.forEach( function ( el ) {
			var row = rows.get( el.parentElement ) || [];
			row.push( el );
			rows.set( el.parentElement, row );
		} );
		rows.forEach( function ( row ) {
			row.forEach( function ( el, i ) {
				el.style.setProperty( '--lagoon-reveal-delay', Math.min( i, 5 ) * 110 + 'ms' );
				el.classList.add( 'lagoon-reveal' );
			} );
		} );

		document.documentElement.classList.add( 'lagoon-motion' );

		var observer = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					entry.target.classList.add( 'is-revealed' );
					observer.unobserve( entry.target );
				}
			} );
		}, { rootMargin: '0px 0px -8% 0px' } );

		targets.forEach( function ( el ) {
			observer.observe( el );
		} );
	}

	/*
	 * The counters count up from zero the first time they come into view, as
	 * the template's do. The figure is whatever the paragraph says — "18,400+",
	 * "620", "46" — so editing the number in the editor is all it takes; the
	 * decimals, the prefix and the suffix are kept. A counter already on
	 * screen at load is left alone.
	 */
	function counters() {
		if ( ! motion ) {
			return;
		}
		Array.prototype.forEach.call( document.querySelectorAll( '.lagoon-counter__number' ), function ( el ) {
			var text = el.textContent;
			var match = text.match( /(\d[\d,]*(?:\.\d+)?)/ );
			if ( ! match || ! belowTheFold( el ) ) {
				return;
			}
			var target = parseFloat( match[ 1 ].replace( /,/g, '' ) );
			var decimals = ( match[ 1 ].split( '.' )[ 1 ] || '' ).length;
			var before = text.slice( 0, match.index );
			var after = text.slice( match.index + match[ 1 ].length );
			var grouped = match[ 1 ].indexOf( ',' ) > -1;

			function show( value ) {
				var out = value.toFixed( decimals );
				if ( grouped ) {
					out = Number( out ).toLocaleString( 'en-US', { minimumFractionDigits: decimals } );
				}
				el.textContent = before + out + after;
			}

			el.setAttribute( 'aria-label', text.trim() );
			show( 0 );

			var observer = new IntersectionObserver( function ( entries ) {
				if ( ! entries[ 0 ].isIntersecting ) {
					return;
				}
				observer.disconnect();
				var start = null;
				function step( now ) {
					start = start || now;
					var t = Math.min( 1, ( now - start ) / 1600 );
					show( target * ( 1 - Math.pow( 1 - t, 3 ) ) );
					if ( t < 1 ) {
						window.requestAnimationFrame( step );
					} else {
						el.textContent = text;
					}
				}
				window.requestAnimationFrame( step );
			}, { rootMargin: '0px 0px -10% 0px' } );
			observer.observe( el );
		} );
	}

	/*
	 * The testimonials slider. The slides are a horizontal scroll-snap strip
	 * already (style.css), so a finger or a trackpad moves them with or
	 * without this. The script adds the template's two arrows beneath, as
	 * real buttons, and keeps slides out of view hidden from assistive
	 * technology.
	 */
	function sliders() {
		Array.prototype.forEach.call( document.querySelectorAll( '.lagoon-slider' ), function ( slider ) {
			var slides = Array.prototype.filter.call( slider.children, function ( el ) {
				return el.classList.contains( 'lagoon-slide' );
			} );
			if ( slides.length < 2 ) {
				return;
			}

			slider.setAttribute( 'role', 'region' );
			slider.setAttribute( 'aria-label', settings.sliderLabel || 'Testimonials' );

			var nav = document.createElement( 'div' );
			nav.className = 'lagoon-slider__nav';

			function arrow( which, label ) {
				var button = document.createElement( 'button' );
				button.type = 'button';
				button.className = 'lagoon-slider__arrow lagoon-slider__arrow--' + which;
				button.setAttribute( 'aria-label', label );
				nav.appendChild( button );
				return button;
			}

			var prev = arrow( 'prev', settings.prevLabel || 'Previous testimonial' );
			var next = arrow( 'next', settings.nextLabel || 'Next testimonial' );

			function current() {
				var index = Math.round( slider.scrollLeft / Math.max( 1, slider.clientWidth ) );
				return Math.max( 0, Math.min( slides.length - 1, index ) );
			}

			function go( index ) {
				var slide = slides[ Math.max( 0, Math.min( slides.length - 1, index ) ) ];
				slider.scrollTo( { left: slide.offsetLeft - slider.offsetLeft, behavior: reduced ? 'auto' : 'smooth' } );
			}

			prev.addEventListener( 'click', function () {
				go( current() - 1 );
			} );
			next.addEventListener( 'click', function () {
				go( current() + 1 );
			} );

			slider.insertAdjacentElement( 'afterend', nav );

			function mark() {
				var index = current();
				prev.disabled = 0 === index;
				next.disabled = slides.length - 1 === index;
				slides.forEach( function ( slide, i ) {
					if ( i === index ) {
						slide.removeAttribute( 'aria-hidden' );
					} else {
						slide.setAttribute( 'aria-hidden', 'true' );
					}
				} );
			}

			var pending = null;
			slider.addEventListener( 'scroll', function () {
				window.cancelAnimationFrame( pending );
				pending = window.requestAnimationFrame( mark );
			}, { passive: true } );
			mark();
		} );
	}

	/*
	 * The quote card's tabs. Each `.lagoon-tab` group opens with a heading;
	 * the script turns those headings into a tab row above the card and shows
	 * one panel at a time, as the template's "Get an estimation / Track
	 * Shipment" tabs. The headings stay the words an editor changes. A link to
	 * a tab's anchor — "Ask our desk" points at #shipment-question — opens
	 * that tab.
	 */
	function tabs() {
		Array.prototype.forEach.call( document.querySelectorAll( '.lagoon-tabs' ), function ( box, n ) {
			var panels = Array.prototype.filter.call( box.children, function ( el ) {
				return el.classList.contains( 'lagoon-tab' );
			} );
			if ( panels.length < 2 ) {
				return;
			}

			var list = document.createElement( 'div' );
			list.className = 'lagoon-tabs__list';
			list.setAttribute( 'role', 'tablist' );
			list.setAttribute( 'aria-label', settings.tabsLabel || 'Forms' );

			var buttons = panels.map( function ( panel, i ) {
				var label = panel.querySelector( '.lagoon-tab__label' );
				var button = document.createElement( 'button' );
				var id = 'lagoon-tab-' + n + '-' + i;
				if ( ! panel.id ) {
					panel.id = 'lagoon-panel-' + n + '-' + i;
				}
				button.type = 'button';
				button.id = id;
				button.className = 'lagoon-tabs__tab';
				button.setAttribute( 'role', 'tab' );
				button.setAttribute( 'aria-controls', panel.id );
				button.textContent = label ? label.textContent : String( i + 1 );
				panel.setAttribute( 'role', 'tabpanel' );
				panel.setAttribute( 'aria-labelledby', id );
				panel.setAttribute( 'tabindex', '-1' );
				button.addEventListener( 'click', function () {
					select( i );
				} );
				button.addEventListener( 'keydown', function ( event ) {
					var step = { ArrowRight: 1, ArrowLeft: -1 }[ event.key ];
					if ( step ) {
						event.preventDefault();
						var to = ( i + step + panels.length ) % panels.length;
						select( to );
						buttons[ to ].focus();
					}
				} );
				list.appendChild( button );
				return button;
			} );

			function select( index, focusPanel ) {
				buttons.forEach( function ( button, i ) {
					var on = i === index;
					button.setAttribute( 'aria-selected', on ? 'true' : 'false' );
					button.tabIndex = on ? 0 : -1;
					panels[ i ].hidden = ! on;
				} );
				if ( focusPanel ) {
					panels[ index ].focus( { preventScroll: true } );
				}
			}

			function fromHash() {
				var hash = window.location.hash.slice( 1 );
				var index = -1;
				panels.forEach( function ( panel, i ) {
					if ( hash && ( panel.id === hash || panel.querySelector( '[id="' + hash + '"]' ) ) ) {
						index = i;
					}
				} );
				return index;
			}

			box.insertBefore( list, box.firstChild );
			box.classList.add( 'is-tabbed' );

			// A form sent back with a result opens on its own tab.
			var start = fromHash();
			select( start > -1 ? start : 0 );

			window.addEventListener( 'hashchange', function () {
				var index = fromHash();
				if ( index > -1 ) {
					select( index, true );
					box.scrollIntoView( { block: 'start', behavior: reduced ? 'auto' : 'smooth' } );
				}
			} );
		} );
	}

	/* The sticky header gains its shadow once the page has moved. */
	function header() {
		var bar = document.querySelector( '.lagoon-header' );
		if ( ! bar ) {
			return;
		}
		var pending = null;
		function update() {
			bar.classList.toggle( 'is-scrolled', window.scrollY > 8 );
		}
		window.addEventListener( 'scroll', function () {
			window.cancelAnimationFrame( pending );
			pending = window.requestAnimationFrame( update );
		}, { passive: true } );
		update();
	}

	function init() {
		header();
		reveals();
		counters();
		sliders();
		tabs();
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
}() );
