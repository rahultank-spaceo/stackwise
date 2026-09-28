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

/**
 * Wrap nav menu links with extra attributes for accessibility.
 *
 * @param array    $atts  The HTML attributes applied to the menu item's `<a>` element.
 * @param WP_Post  $item  The current menu item object.
 * @param stdClass $args  An object of wp_nav_menu() arguments.
 * @return array Modified attributes.
 */
function stackwise_nav_menu_link_attributes( $atts, $item, $args ) {
	if ( in_array( 'menu-item-has-children', $item->classes, true ) ) {
		$atts['aria-haspopup'] = 'true';
		$atts['aria-expanded'] = 'false';
	}

	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'stackwise_nav_menu_link_attributes', 10, 3 );

/**
 * Display the archive description or term description.
 *
 * Used in archive.php and search.php.
 *
 * @return void
 */
function stackwise_archive_description() {
	if ( is_search() ) {
		printf(
			/* translators: %s: search query. */
			'<p>' . esc_html__( 'Search results for: %s', 'stackwise' ) . '</p>',
			'<strong>' . esc_html( get_search_query() ) . '</strong>'
		);
		return;
	}

	$description = get_the_archive_description();
	if ( $description ) {
		echo '<div class="archive-description">' . wp_kses_post( $description ) . '</div>';
	}
}

/**
 * Return a human-readable relative date for recent posts (e.g. "3 days ago")
 * and a formatted date for older posts.
 *
 * @return string Formatted date string.
 */
function stackwise_get_relative_date() {
	$post_date   = get_the_time( 'U' );
	$now         = current_time( 'timestamp' ); // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp.Requested
	$diff        = $now - $post_date;
	$days        = floor( $diff / DAY_IN_SECONDS );

	if ( $days < 1 ) {
		return esc_html__( 'Today', 'stackwise' );
	} elseif ( $days < 7 ) {
		/* translators: %d: number of days */
		return sprintf( esc_html( _n( '%d day ago', '%d days ago', $days, 'stackwise' ) ), $days );
	}

	return esc_html( get_the_date() );
}

/**
 * Get post reading time estimate.
 *
 * Alias kept for templates that may call this directly.
 *
 * @return string Reading time string.
 */
function stackwise_reading_time() {
	echo esc_html( stackwise_get_reading_time() );
}
