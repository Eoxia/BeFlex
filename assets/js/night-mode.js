/**
 * Night mode: buttons with the Night mode style switch the site colors.
 *
 * The choice is kept in the browser (localStorage). Until the visitor chooses,
 * the site follows the color scheme of their device. The script in the page
 * head applies the saved choice before the page shows, without a flash.
 */
( function () {
	var root = document.documentElement;
	var storageKey = 'beflex-night-mode';
	var media = window.matchMedia( '(prefers-color-scheme: dark)' );

	function savedChoice() {
		try {
			return window.localStorage.getItem( storageKey );
		} catch ( e ) {
			return null;
		}
	}

	function apply( isNight ) {
		root.toggleAttribute( 'data-beflex-night', isNight );
		document.querySelectorAll( '.is-style-night-mode .wp-block-button__link' ).forEach( function ( button ) {
			button.setAttribute( 'aria-pressed', isNight ? 'true' : 'false' );
		} );
	}

	var choice = savedChoice();
	apply( choice ? 'on' === choice : media.matches );

	document.addEventListener( 'click', function ( event ) {
		var button = event.target.closest( '.is-style-night-mode .wp-block-button__link' );
		if ( ! button ) {
			return;
		}
		event.preventDefault();
		var isNight = ! root.hasAttribute( 'data-beflex-night' );
		try {
			window.localStorage.setItem( storageKey, isNight ? 'on' : 'off' );
		} catch ( e ) {}
		apply( isNight );
	} );

	media.addEventListener( 'change', function ( event ) {
		if ( ! savedChoice() ) {
			apply( event.matches );
		}
	} );
} )();
