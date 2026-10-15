/**
 * Theme Toggle — dark / light mode switcher
 *
 * Reads the saved preference from localStorage (key: 'stackwise-theme').
 * Applies `data-theme="light"` to <html> for light mode; dark mode is the
 * default (no attribute) as defined in style.css.
 *
 * The toggle button is output by header.php with id="theme-toggle".
 *
 * @package Stackwise
 * @since 1.0.0
 */

( function () {
	'use strict';

	var STORAGE_KEY  = 'stackwise-theme';
	var LIGHT_VALUE  = 'light';
	var DARK_VALUE   = 'dark';
	var toggleButton = document.getElementById( 'theme-toggle' );
	var htmlEl       = document.documentElement;

	// -------------------------------------------------------------------------
	// Initialise from stored preference on first load
	// -------------------------------------------------------------------------

	/**
	 * Return the user's stored preference, or null if none is set.
	 *
	 * @return {string|null}
	 */
	function getSavedTheme() {
		try {
			return localStorage.getItem( STORAGE_KEY );
		} catch ( e ) {
			// localStorage may be unavailable (private mode, security policy).
			return null;
		}
	}

	/**
	 * Persist the user's choice.
	 *
	 * @param {string} theme  'light' or 'dark'.
	 */
	function saveTheme( theme ) {
		try {
			localStorage.setItem( STORAGE_KEY, theme );
		} catch ( e ) {
			// Silently ignore if storage is unavailable.
		}
	}

	/**
	 * Return a translated fallback label passed from PHP (stackwiseToggle).
	 *
	 * @param {string} key  'labelDark' or 'labelLight'.
	 * @return {string}
	 */
	function getLabel( key ) {
		return ( window.stackwiseToggle && window.stackwiseToggle[ key ] ) || '';
	}

	/**
	 * Apply a theme by setting / removing data-theme on <html>.
	 *
	 * @param {string} theme  'light' or 'dark'.
	 */
	function applyTheme( theme ) {
		if ( LIGHT_VALUE === theme ) {
			htmlEl.setAttribute( 'data-theme', LIGHT_VALUE );
		} else {
			htmlEl.removeAttribute( 'data-theme' );
		}

		// Update the button's aria-label so screen readers stay informed.
		if ( toggleButton ) {
			if ( LIGHT_VALUE === theme ) {
				toggleButton.setAttribute(
					'aria-label',
					toggleButton.getAttribute( 'data-label-dark' ) ||
					getLabel( 'labelDark' )
				);
			} else {
				toggleButton.setAttribute(
					'aria-label',
					toggleButton.getAttribute( 'data-label-light' ) ||
					getLabel( 'labelLight' )
				);
			}
		}
	}

	/**
	 * Return the currently active theme name.
	 *
	 * @return {string} 'light' or 'dark'.
	 */
	function getCurrentTheme() {
		return htmlEl.getAttribute( 'data-theme' ) === LIGHT_VALUE
			? LIGHT_VALUE
			: DARK_VALUE;
	}

	// Apply the saved preference. An inline script in wp_head already set
	// data-theme before the first paint; this also updates the button label.
	var savedTheme = getSavedTheme();
	if ( savedTheme ) {
		applyTheme( savedTheme );
	} else if (
		window.matchMedia &&
		window.matchMedia( '(prefers-color-scheme: light)' ).matches
	) {
		// Respect the OS-level preference when no manual choice has been saved.
		applyTheme( LIGHT_VALUE );
	}

	// -------------------------------------------------------------------------
	// Toggle on button click
	// -------------------------------------------------------------------------
	if ( toggleButton ) {
		toggleButton.addEventListener( 'click', function () {
			var current = getCurrentTheme();
			var next    = LIGHT_VALUE === current ? DARK_VALUE : LIGHT_VALUE;
			applyTheme( next );
			saveTheme( next );
		} );
	}

	// -------------------------------------------------------------------------
	// Respond to OS-level preference changes (user switches system dark/light)
	// -------------------------------------------------------------------------
	if ( window.matchMedia ) {
		window.matchMedia( '(prefers-color-scheme: light)' ).addEventListener(
			'change',
			function ( event ) {
				// Only follow the OS change if the user has not manually picked a theme.
				if ( ! getSavedTheme() ) {
					applyTheme( event.matches ? LIGHT_VALUE : DARK_VALUE );
				}
			}
		);
	}
}() );
