/**
 * GNN front-end features: smooth scroll, scroll-to-top, preloader/loading
 * fade-out and scroll-in animations. Config comes from gnnFeatures.
 */
( function () {
	'use strict';

	var cfg = window.gnnFeatures || {};
	var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	/* Preloader / loading overlay: hide once the page has loaded. */
	function hideOverlays() {
		[ '.gnn-preloader', '.gnn-loading' ].forEach( function ( sel ) {
			var el = document.querySelector( sel );
			if ( el ) {
				el.classList.add( 'is-done' );
				setTimeout( function () { el.remove(); }, 600 );
			}
		} );
	}
	if ( cfg.preloader || cfg.loading ) {
		if ( document.readyState === 'complete' ) {
			hideOverlays();
		} else {
			window.addEventListener( 'load', hideOverlays, { once: true } );
			setTimeout( hideOverlays, 4000 );
		}
	}

	/* Move keyboard focus with the scroll, as the browser does for a plain anchor. */
	function focusTarget( target ) {
		target.focus( { preventScroll: true } );
		if ( document.activeElement === target ) { return; }
		var outline = target.style.outline;
		target.setAttribute( 'tabindex', '-1' );
		target.style.outline = 'none';
		target.focus( { preventScroll: true } );
		target.addEventListener( 'blur', function () {
			target.removeAttribute( 'tabindex' );
			target.style.outline = outline;
		}, { once: true } );
	}

	/* Smooth scroll for same-page anchor links. */
	if ( cfg.smoothScroll && ! reduce ) {
		document.addEventListener( 'click', function ( e ) {
			var a = e.target.closest( 'a[href*="#"]' );
			if ( ! a ) { return; }
			var url = a.getAttribute( 'href' );
			if ( ! url || url.charAt( 0 ) !== '#' ) {
				// Allow full URLs that point to the current page + hash.
				if ( a.pathname !== location.pathname || a.hostname !== location.hostname ) { return; }
			}
			var id = url.slice( url.indexOf( '#' ) + 1 );
			if ( ! id ) { return; }
			var target = document.getElementById( id ) || document.getElementsByName( id )[0];
			if ( ! target ) { return; }
			var handled = e.defaultPrevented;
			e.preventDefault();
			target.scrollIntoView( { behavior: 'smooth', block: 'start' } );
			history.pushState( null, '', '#' + id );
			// Another script, such as a tab list, may already manage focus for this link.
			if ( ! handled ) { focusTarget( target ); }
		} );
	}

	/* Scroll-to-top button. */
	if ( cfg.scrollTop ) {
		var btn = document.querySelector( '.gnn-scrolltop' );
		if ( btn ) {
			var onScroll = function () {
				btn.classList.toggle( 'is-visible', window.pageYOffset > 300 );
			};
			window.addEventListener( 'scroll', onScroll, { passive: true } );
			onScroll();
			btn.addEventListener( 'click', function () {
				window.scrollTo( { top: 0, behavior: reduce ? 'auto' : 'smooth' } );
			} );
		}
	}

	/* Scroll-in animations for elements with the gnn-anim class. */
	if ( cfg.scrollAnim && ! reduce && 'IntersectionObserver' in window ) {
		var items = document.querySelectorAll( '.gnn-anim' );
		if ( items.length ) {
			var io = new IntersectionObserver( function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( entry.isIntersecting ) {
						entry.target.classList.add( 'is-in' );
						io.unobserve( entry.target );
					}
				} );
			}, { threshold: 0 } );
			items.forEach( function ( el ) {
				var rect = el.getBoundingClientRect();
				// A deferred script must never hide content already in view.
				if ( el.classList.contains( 'is-in' ) || ( rect.top < window.innerHeight && rect.bottom > 0 ) ) {
					el.classList.add( 'is-in' );
					return;
				}
				el.classList.add( 'gnn-anim--pending' );
				io.observe( el );
			} );
		}
	}
} )();
