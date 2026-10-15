/**
 * Navigation — menu toggle and keyboard accessibility
 *
 * Handles:
 *  - Hamburger button toggling the primary nav menu open/closed
 *  - Updating aria-expanded on the toggle button
 *  - Closing the menu when the Escape key is pressed
 *  - Keeping keyboard focus inside the open toggle menu and the dark mode toggle
 *  - Closing the menu when a click occurs outside the nav
 *  - Collapsing the desktop menu into the toggle when its items do not fit
 *
 * Sub-menus need no script: on wide screens they open on hover and on
 * keyboard focus (:focus-within), and in the toggle menu they are always
 * shown, so parent links keep working as normal links.
 *
 * @package Stackwise
 * @since 1.0.0
 */
( function () {
	'use strict';

	var siteNav = document.getElementById( 'site-navigation' );
	var menuToggle = siteNav && siteNav.querySelector( '.menu-toggle' );
	var primaryMenu = document.getElementById( 'primary-menu' );

	if ( ! menuToggle || ! primaryMenu ) {
		return;
	}

	// -------------------------------------------------------------------------
	// Toggle open / closed
	// -------------------------------------------------------------------------

	/**
	 * Open the toggle menu.
	 */
	function openMenu() {
		menuToggle.setAttribute( 'aria-expanded', 'true' );
		primaryMenu.classList.add( 'nav-menu--open' );
		menuToggle.classList.add( 'menu-toggle--open' );
		document.body.classList.add( 'nav-open' );
	}

	/**
	 * Close the toggle menu.
	 */
	function closeMenu() {
		menuToggle.setAttribute( 'aria-expanded', 'false' );
		primaryMenu.classList.remove( 'nav-menu--open' );
		menuToggle.classList.remove( 'menu-toggle--open' );
		document.body.classList.remove( 'nav-open' );
	}

	function isOpen() {
		return menuToggle.getAttribute( 'aria-expanded' ) === 'true';
	}

	menuToggle.addEventListener( 'click', function () {
		if ( isOpen() ) {
			closeMenu();
		} else {
			openMenu();
		}
	} );

	// -------------------------------------------------------------------------
	// Close after choosing a link (for example an anchor to a front page section)
	// -------------------------------------------------------------------------
	primaryMenu.addEventListener( 'click', function ( event ) {
		if ( event.target.closest( 'a' ) && isOpen() ) {
			closeMenu();
		}
	} );

	// -------------------------------------------------------------------------
	// Close on Escape and return focus to the toggle
	// -------------------------------------------------------------------------
	document.addEventListener( 'keydown', function ( event ) {
		if ( ( 'Escape' === event.key || 'Esc' === event.key ) && isOpen() ) {
			closeMenu();
			menuToggle.focus();
		}
	} );

	// -------------------------------------------------------------------------
	// Keep keyboard focus inside the open toggle menu
	//
	// The cycle is: menu toggle, the visible menu links, then the dark mode
	// toggle (it stays visible in the header while the menu is open). Tab on
	// the last control goes back to the menu toggle and Shift+Tab on the menu
	// toggle goes to the last control, so focus never moves into the page
	// behind the menu.
	// -------------------------------------------------------------------------
	var themeToggle = document.getElementById( 'theme-toggle' );

	function isVisible( el ) {
		return el.offsetWidth > 0 || el.offsetHeight > 0;
	}

	document.addEventListener( 'keydown', function ( event ) {
		if ( 'Tab' !== event.key || ! isOpen() ) {
			return;
		}

		var controls = [ menuToggle ].concat(
			Array.prototype.filter.call(
				primaryMenu.querySelectorAll( 'a[href], button:not([disabled])' ),
				isVisible
			)
		);

		if ( themeToggle && isVisible( themeToggle ) ) {
			controls.push( themeToggle );
		}

		var first = controls[ 0 ];
		var last = controls[ controls.length - 1 ];
		var active = document.activeElement;

		if ( event.shiftKey && active === first ) {
			event.preventDefault();
			last.focus();
		} else if ( ! event.shiftKey && active === last ) {
			event.preventDefault();
			first.focus();
		} else if ( -1 === controls.indexOf( active ) ) {
			event.preventDefault();
			first.focus();
		}
	} );

	// -------------------------------------------------------------------------
	// Close when clicking outside the nav
	// -------------------------------------------------------------------------
	document.addEventListener( 'click', function ( event ) {
		if ( ! siteNav.contains( event.target ) && isOpen() ) {
			closeMenu();
		}
	} );

	// -------------------------------------------------------------------------
	// Collapse the desktop menu into the toggle when the items do not fit
	// -------------------------------------------------------------------------
	var headerInner = siteNav.parentElement;
	var wideScreen = window.matchMedia( '(min-width: 769px)' );

	function updateCollapsed() {
		var wasCollapsed = document.body.classList.contains( 'sw-nav-collapsed' );

		document.body.classList.remove( 'sw-nav-collapsed' );
		document.body.classList.add( 'sw-nav-measuring' );

		// Hidden sub-menus are positioned outside the header and would add to
		// its scroll width, so take them out of the layout while measuring.
		// Nothing is painted in between, so this causes no flicker.
		var subMenus = primaryMenu.querySelectorAll( '.sub-menu, .children' );

		Array.prototype.forEach.call( subMenus, function ( subMenu ) {
			subMenu.style.display = 'none';
		} );

		var overflows = wideScreen.matches && headerInner.scrollWidth > headerInner.clientWidth;

		Array.prototype.forEach.call( subMenus, function ( subMenu ) {
			subMenu.style.display = '';
		} );
		document.body.classList.remove( 'sw-nav-measuring' );

		if ( overflows ) {
			document.body.classList.add( 'sw-nav-collapsed' );
		} else if ( wasCollapsed && isOpen() ) {
			closeMenu();
		}
	}

	var resizeTimer;
	window.addEventListener( 'resize', function () {
		window.clearTimeout( resizeTimer );
		resizeTimer = window.setTimeout( updateCollapsed, 100 );
	} );

	if ( document.fonts && document.fonts.ready ) {
		document.fonts.ready.then( updateCollapsed );
	}
	updateCollapsed();
}() );
