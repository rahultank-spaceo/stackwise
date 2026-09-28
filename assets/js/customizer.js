/**
 * Customizer live-preview bindings
 *
 * Updates the live preview iframe in real-time as the user adjusts
 * Customizer controls that use `transport: 'postMessage'`.
 *
 * Controls handled:
 *  - blogname          → .site-title a  (text)
 *  - blogdescription   → .site-description (text)
 *  - stackwise_accent_color → --sw-color-accent CSS variable on :root
 *
 * @package Stackwise
 * @since 1.0.0
 */

( function ( $ ) {
	'use strict';

	// Guard: wp.customize is only available inside the Customizer preview.
	if ( typeof wp === 'undefined' || typeof wp.customize === 'undefined' ) {
		return;
	}

	// -------------------------------------------------------------------------
	// Site identity
	// -------------------------------------------------------------------------

	wp.customize( 'blogname', function ( value ) {
		value.bind( function ( newVal ) {
			$( '.site-title a' ).text( newVal );
		} );
	} );

	wp.customize( 'blogdescription', function ( value ) {
		value.bind( function ( newVal ) {
			$( '.site-description' ).text( newVal );
		} );
	} );

	// -------------------------------------------------------------------------
	// Accent colour
	// -------------------------------------------------------------------------

	wp.customize( 'stackwise_accent_color', function ( value ) {
		value.bind( function ( newVal ) {
			document.documentElement.style.setProperty(
				'--sw-color-accent',
				newVal
			);
		} );
	} );

}( jQuery ) );
