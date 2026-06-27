/* NØDiE front-end */
( function () {
	'use strict';
	document.addEventListener( 'DOMContentLoaded', function () {
		var burger = document.querySelector( '.hamburger' );
		var drawer = document.querySelector( '.mobile-nav' );
		if ( ! burger || ! drawer ) {
			return;
		}
		burger.addEventListener( 'click', function () {
			var open = drawer.classList.toggle( 'is-open' );
			burger.classList.toggle( 'is-open', open );
			burger.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			document.body.style.overflow = open ? 'hidden' : '';
		} );
		// Close on link click.
		drawer.querySelectorAll( 'a' ).forEach( function ( a ) {
			a.addEventListener( 'click', function () {
				drawer.classList.remove( 'is-open' );
				burger.classList.remove( 'is-open' );
				burger.setAttribute( 'aria-expanded', 'false' );
				document.body.style.overflow = '';
			} );
		} );
	} );
} )();
