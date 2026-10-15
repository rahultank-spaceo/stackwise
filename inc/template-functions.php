<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package Stackwise
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add custom classes to nav menu items.
 *
 * @param array    $classes Array of the CSS classes applied to the menu item's `<li>` element.
 * @param WP_Post  $item    The current menu item.
 * @param stdClass $args    An object of wp_nav_menu() arguments.
 * @return array Modified classes.
 */
function stackwise_nav_menu_item_classes( $classes, $item, $args ) {
	if ( 'primary' !== $args->theme_location ) {
		return $classes;
	}

	if ( in_array( 'current-menu-item', $classes, true ) ) {
		$classes[] = 'sw-nav-item--active';
	}

	return $classes;
}
add_filter( 'nav_menu_css_class', 'stackwise_nav_menu_item_classes', 10, 3 );
