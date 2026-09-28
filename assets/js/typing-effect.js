/**
 * Typing Effect — animated text cycling in the hero section
 *
 * Reads an array of strings from the `stackwiseTyping.strings` global
 * (localised via wp_localize_script in functions.php) and cycles through
 * them with a typewriter animation on the element with
 * class="sw-typing-text".
 *
 * Respects prefers-reduced-motion: if the user has requested reduced motion
 * the strings are displayed statically (no animation) to avoid vestibular issues.
 *
 * @package Stackwise
 * @since 1.0.0
 */

( function () {
	'use strict';

	// Guard: only run on pages where the localised data and target element exist.
	if ( typeof stackwiseTyping === 'undefined' || ! stackwiseTyping.strings ) {
		return;
	}

	var target = document.querySelector( '.sw-typing-text' );
	if ( ! target ) {
		return;
	}

	var strings = stackwiseTyping.strings.filter( function ( s ) {
		return s && s.trim().length > 0;
	} );

	if ( 0 === strings.length ) {
		return;
	}

	// -------------------------------------------------------------------------
	// Respect prefers-reduced-motion
	// -------------------------------------------------------------------------
	var prefersReduced =
		window.matchMedia &&
		window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	if ( prefersReduced ) {
		// Show the first string statically.
		target.textContent = strings[ 0 ];
		return;
	}

	// -------------------------------------------------------------------------
	// Typing config
	// -------------------------------------------------------------------------
	var TYPE_SPEED   = 80;   // ms per character while typing
	var DELETE_SPEED = 40;   // ms per character while deleting
	var PAUSE_AFTER  = 2000; // ms to wait after finishing a word
	var PAUSE_BEFORE = 400;  // ms to wait before starting to type the next word

	var currentIndex = 0;
	var charIndex    = 0;
	var isDeleting   = false;
	var timeoutId    = null;

	/**
	 * The main animation tick.
	 */
	function tick() {
		var currentString = strings[ currentIndex ];

		if ( isDeleting ) {
			// Remove one character.
			charIndex--;
			target.textContent = currentString.slice( 0, charIndex );

			if ( 0 === charIndex ) {
				// Move to the next string.
				isDeleting   = false;
				currentIndex = ( currentIndex + 1 ) % strings.length;
				timeoutId    = setTimeout( tick, PAUSE_BEFORE );
				return;
			}

			timeoutId = setTimeout( tick, DELETE_SPEED );
		} else {
			// Add one character.
			charIndex++;
			target.textContent = currentString.slice( 0, charIndex );

			if ( charIndex === currentString.length ) {
				// Finished typing — pause then start deleting.
				// If there is only one string, don't bother deleting.
				if ( 1 === strings.length ) {
					return;
				}
				isDeleting = true;
				timeoutId  = setTimeout( tick, PAUSE_AFTER );
				return;
			}

			timeoutId = setTimeout( tick, TYPE_SPEED );
		}
	}

	// Add a blinking cursor via a CSS class; the actual cursor style is in
	// style.css (.sw-typing-text::after).
	target.classList.add( 'sw-typing-active' );

	// Kick off the animation.
	timeoutId = setTimeout( tick, PAUSE_BEFORE );

	// -------------------------------------------------------------------------
	// Pause when the tab is hidden to save CPU and avoid drift.
	// -------------------------------------------------------------------------
	document.addEventListener( 'visibilitychange', function () {
		if ( document.hidden ) {
			clearTimeout( timeoutId );
		} else {
			timeoutId = setTimeout( tick, PAUSE_BEFORE );
		}
	} );
}() );
