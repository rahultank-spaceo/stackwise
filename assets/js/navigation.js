/**
 * Navigation — mobile menu toggle and keyboard accessibility
 *
 * Handles:
 *  - Hamburger button toggling the primary nav menu open/closed
 *  - Updating aria-expanded on the toggle button
 *  - Closing the menu when the Escape key is pressed
 *  - Closing the menu when a click occurs outside the nav
 *  - Sub-menu keyboard navigation (Enter / Space to open, Escape to close)
 *
 * @package Stackwise
 * @since 1.0.0
 */

( function () {
	'use strict';

	var menuToggle = document.getElementById( 'site-navigation' ) &&
		document.querySelector( '.menu-toggle' );
	var primaryMenu = document.getElementById( 'primary-menu' );
	var siteNav = document.getElementById( 'site-navigation' );

	if ( ! menuToggle || ! primaryMenu ) {
		return;
	}

	// -------------------------------------------------------------------------
	// Toggle open / closed
	// -------------------------------------------------------------------------

	/**
	 * Open the mobile menu.
	 */
	function openMenu() {
		menuToggle.setAttribute( 'aria-expanded', 'true' );
		primaryMenu.classList.add( 'nav-menu--open' );
		menuToggle.classList.add( 'menu-toggle--open' );
		document.body.classList.add( 'nav-open' );
	}

	/**
	 * Close the mobile menu.
	 */
	function closeMenu() {
		menuToggle.setAttribute( 'aria-expanded', 'false' );
		primaryMenu.classList.remove( 'nav-menu--open' );
		menuToggle.classList.remove( 'menu-toggle--open' );
		document.body.classList.remove( 'nav-open' );
		closeAllSubMenus();
	}

	menuToggle.addEventListener( 'click', function () {
		var isOpen = menuToggle.getAttribute( 'aria-expanded' ) === 'true';
		if ( isOpen ) {
			closeMenu();
		} else {
			openMenu();
		}
	} );

	// -------------------------------------------------------------------------
	// Close on Escape
	// -------------------------------------------------------------------------
	document.addEventListener( 'keydown', function ( event ) {
		if ( 'Escape' === event.key || 'Esc' === event.key ) {
			if ( menuToggle.getAttribute( 'aria-expanded' ) === 'true' ) {
				closeMenu();
				menuToggle.focus();
			}
		}
	} );

	// -------------------------------------------------------------------------
	// Close when clicking outside the nav
	// -------------------------------------------------------------------------
	document.addEventListener( 'click', function ( event ) {
		if ( siteNav && ! siteNav.contains( event.target ) ) {
			if ( menuToggle.getAttribute( 'aria-expanded' ) === 'true' ) {
				closeMenu();
			}
		}
	} );

	// -------------------------------------------------------------------------
	// Sub-menu keyboard support
	// -------------------------------------------------------------------------
	var subMenuToggles = primaryMenu.querySelectorAll( '.menu-item-has-children > a' );

	// Set initial ARIA attributes on sub-menu parent links
	subMenuToggles.forEach( function ( toggle ) {
		toggle.setAttribute( 'aria-haspopup', 'true' );
		toggle.setAttribute( 'aria-expanded', 'false' );
		var subMenu = toggle.nextElementSibling;
		if ( subMenu ) {
			subMenu.setAttribute( 'aria-hidden', 'true' );
		}
	} );

	/**
	 * Close all open sub-menus.
	 */
	function closeAllSubMenus() {
		subMenuToggles.forEach( function ( toggle ) {
			toggle.setAttribute( 'aria-expanded', 'false' );
			var subMenu = toggle.nextElementSibling;
			if ( subMenu ) {
				subMenu.classList.remove( 'sub-menu--open' );
				subMenu.setAttribute( 'aria-hidden', 'true' );
			}
		} );
	}

	subMenuToggles.forEach( function ( toggle ) {
		toggle.addEventListener( 'keydown', function ( event ) {
			if ( 'Enter' === event.key || ' ' === event.key ) {
				event.preventDefault();
				var isExpanded = toggle.getAttribute( 'aria-expanded' ) === 'true';
				var subMenu = toggle.nextElementSibling;

				if ( isExpanded ) {
					toggle.setAttribute( 'aria-expanded', 'false' );
					if ( subMenu ) {
						subMenu.classList.remove( 'sub-menu--open' );
						subMenu.setAttribute( 'aria-hidden', 'true' );
					}
				} else {
					closeAllSubMenus();
					toggle.setAttribute( 'aria-expanded', 'true' );
					if ( subMenu ) {
						subMenu.classList.add( 'sub-menu--open' );
						subMenu.setAttribute( 'aria-hidden', 'false' );
					}
				}
			}
		} );
	} );

	// -------------------------------------------------------------------------
	// Close sub-menus when focus leaves the nav entirely
	// -------------------------------------------------------------------------
	if ( siteNav ) {
		siteNav.addEventListener( 'focusout', function ( event ) {
			if ( ! siteNav.contains( event.relatedTarget ) ) {
				closeAllSubMenus();
			}
		} );
	}
}() );
