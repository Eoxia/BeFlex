/**
 * Beflex front-end scripts.
 *
 * @package Beflex
 */

( function () {
	'use strict';

	/**
	 * Add the is-sticky class to the header part while the page is scrolled.
	 */
	function beflexStickyHeaderInit() {
		var header = document.querySelector( '.wp-site-blocks > header.wp-block-template-part' );

		if ( ! header ) {
			return;
		}

		var update = function () {
			header.classList.toggle( 'is-sticky', window.scrollY > 0 );
		};

		update();
		window.addEventListener( 'scroll', update, { passive: true } );
	}

	/**
	 * Beflex 4.x: fix the header-sticky header to the top of the screen once
	 * the page is scrolled past it.
	 */
	function beflexLegacyHeaderInit() {
		var header = document.querySelector( '.header-sticky' );
		var siteBlocks = document.querySelector( '.wp-site-blocks' );

		if ( ! header ) {
			return;
		}

		if ( siteBlocks ) {
			siteBlocks.style.paddingTop = header.offsetHeight + 'px';
		}

		var update = function () {
			header.classList.toggle( '-sticky', window.scrollY >= header.offsetHeight );
		};

		update();
		window.addEventListener( 'scroll', update, { passive: true } );
	}

	function beflexInit() {
		beflexStickyHeaderInit();
		beflexLegacyHeaderInit();
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', beflexInit );
	} else {
		beflexInit();
	}
}() );
