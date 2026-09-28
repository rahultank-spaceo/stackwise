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
 * Parse tech stack items from a newline-separated string.
 *
 * Accepts one technology name per line (plain name).
 * Returns an array of [ 'name' => 'JavaScript', 'slug' => 'javascript' ].
 *
 * @param string $tech_items Newline-separated technology names.
 * @return array Parsed tech items.
 */
function stackwise_parse_tech_items( $tech_items ) {
	if ( empty( $tech_items ) ) {
		return array();
	}

	$lines  = explode( "\n", $tech_items );
	$result = array();

	foreach ( $lines as $line ) {
		$line = trim( $line );
		if ( empty( $line ) ) {
			continue;
		}

		$slug     = strtolower( preg_replace( '/[^a-zA-Z0-9]/', '', $line ) );
		$result[] = array(
			'name' => $line,
			'slug' => $slug,
		);
	}

	return $result;
}

/**
 * Return an inline SVG icon for a given technology slug.
 *
 * Falls back to a text badge using the first two characters if no icon is defined.
 *
 * @param string $slug Technology slug (e.g. 'javascript', 'react').
 * @return string SVG or fallback HTML string — already sanitized.
 */
function stackwise_get_tech_icon( $slug ) {
	$icons = array(

		'javascript' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><rect width="32" height="32" rx="4" fill="#f7df1e"/><path d="M20.809 23.875a2.866 2.866 0 0 0 2.6 1.6c1.09 0 1.787-.545 1.787-1.3 0-.9-.716-1.222-1.916-1.747l-.658-.282c-1.9-.809-3.16-1.822-3.16-3.964 0-1.973 1.5-3.475 3.853-3.475a3.889 3.889 0 0 1 3.742 2.109l-2.049 1.315a1.789 1.789 0 0 0-1.693-1.124 1.147 1.147 0 0 0-1.261 1.124c0 .787.485 1.106 1.607 1.593l.658.282c2.237.959 3.5 1.938 3.5 4.138 0 2.37-1.861 3.668-4.36 3.668a5.055 5.055 0 0 1-4.795-2.691zm-9.295.228c.413.733.789 1.353 1.693 1.353.864 0 1.41-.338 1.41-1.653v-8.947h2.52v8.981c0 2.724-1.595 3.964-3.925 3.964a4.079 4.079 0 0 1-3.944-2.428z"/></svg>',

		'typescript' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><rect width="32" height="32" rx="4" fill="#3178c6"/><path fill="#fff" d="M18.245 23.685V26.3a7.666 7.666 0 0 0 1.968.609 12.053 12.053 0 0 0 2.281.207 10.8 10.8 0 0 0 2.214-.214 5.315 5.315 0 0 0 1.787-.68 3.38 3.38 0 0 0 1.2-1.247 3.9 3.9 0 0 0 .436-1.923 3.754 3.754 0 0 0-.238-1.388 3.329 3.329 0 0 0-.7-1.076 5.118 5.118 0 0 0-1.117-.847 12.565 12.565 0 0 0-1.491-.7q-.608-.239-1.094-.461a5.068 5.068 0 0 1-.8-.437 1.786 1.786 0 0 1-.49-.484 1.063 1.063 0 0 1-.166-.586 1.005 1.005 0 0 1 .149-.548 1.267 1.267 0 0 1 .428-.4 2.217 2.217 0 0 1 .67-.252 4.085 4.085 0 0 1 .875-.088 6.077 6.077 0 0 1 .8.056 6.263 6.263 0 0 1 .819.176 5.573 5.573 0 0 1 .778.31 4.576 4.576 0 0 1 .691.442v-2.449a8.294 8.294 0 0 0-1.763-.453 13.208 13.208 0 0 0-2.1-.149 9.7 9.7 0 0 0-2.191.233 5.284 5.284 0 0 0-1.763.718 3.511 3.511 0 0 0-1.179 1.249 3.8 3.8 0 0 0-.427 1.862 3.7 3.7 0 0 0 .864 2.526 6.37 6.37 0 0 0 2.609 1.652q.639.248 1.171.485a6.148 6.148 0 0 1 .891.488 2.124 2.124 0 0 1 .565.558 1.218 1.218 0 0 1 .2.689 1.106 1.106 0 0 1-.137.543 1.241 1.241 0 0 1-.407.42 2.14 2.14 0 0 1-.67.275 3.986 3.986 0 0 1-.916.1 5.784 5.784 0 0 1-1.93-.338 5.617 5.617 0 0 1-1.705-.985zm-5.628-8.3h3.95v-2.223H6v2.223h3.934V26.9h2.683z"/></svg>',

		'react' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><circle cx="16" cy="16" r="2.5" fill="#61dafb"/><g stroke="#61dafb" stroke-width="1.2" fill="none"><ellipse rx="10" ry="4" cx="16" cy="16"/><ellipse rx="10" ry="4" cx="16" cy="16" transform="rotate(60 16 16)"/><ellipse rx="10" ry="4" cx="16" cy="16" transform="rotate(120 16 16)"/></g></svg>',

		'vue' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><polygon points="16,28 2,6 9,6 16,18.5 23,6 30,6" fill="#42b883"/><polygon points="16,22 8,8 12.5,8 16,14.5 19.5,8 24,8" fill="#35495e"/></svg>',

		'angular' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><polygon points="16,3 29,7.5 27,24.5 16,29 5,24.5 3,7.5" fill="#dd0031"/><polygon points="16,3 16,29 5,24.5 3,7.5" fill="#c3002f"/><polygon points="16,7 10,21.5 12,21.5 13.5,18 18.5,18 20,21.5 22,21.5" fill="#fff"/><polygon points="16,12 14.5,17 17.5,17" fill="#fff"/></svg>',

		'nodejs' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><path d="M16 3l13 7.5v15L16 33 3 25.5v-15z" fill="#43853d"/><path d="M16 6l10.5 6.1v12.2L16 30 5.5 24.3V12.1z" fill="#3d7b35"/><text x="16" y="21" font-size="8" font-family="monospace" font-weight="bold" fill="#fff" text-anchor="middle">JS</text></svg>',

		'php' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><ellipse cx="16" cy="16" rx="14" ry="9" fill="#777bb4"/><text x="16" y="20" font-size="9" font-family="monospace" font-weight="bold" fill="#fff" text-anchor="middle">PHP</text></svg>',

		'python' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><path d="M16 3C9 3 9.5 6 9.5 6v3.5H16v1H6S3 10.3 3 17c0 7 3.5 6.7 3.5 6.7H8v-3.5S7.8 17 11 17h10s3 .05 3-2.9V8.9S24.5 3 16 3zm-1 2.5c.8 0 1.5.7 1.5 1.5S15.8 8.5 15 8.5 13.5 7.8 13.5 7s.7-1.5 1.5-1.5z" fill="#366a96"/><path d="M16 29c7 0 6.5-3 6.5-3v-3.5H16v-1h10s3 .2 3-6.5c0-7-3.5-6.7-3.5-6.7H24v3.5s.2 3.2-3 3.2H11s-3-.05-3 2.9v5.2S7.5 29 16 29zm1-2.5c-.8 0-1.5-.7-1.5-1.5s.7-1.5 1.5-1.5 1.5.7 1.5 1.5-.7 1.5-1.5 1.5z" fill="#ffd845"/></svg>',

		'java' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><text x="16" y="22" font-size="11" font-family="serif" font-weight="bold" fill="#f89820" text-anchor="middle">Java</text></svg>',

		'go' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><text x="16" y="22" font-size="14" font-family="monospace" font-weight="bold" fill="#00acd7" text-anchor="middle">Go</text></svg>',

		'rust' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><circle cx="16" cy="16" r="12" fill="none" stroke="#ce422b" stroke-width="2"/><text x="16" y="20" font-size="8" font-family="monospace" font-weight="bold" fill="#ce422b" text-anchor="middle">RUST</text></svg>',

		'html' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><path d="M5 3l2 23 9 3 9-3 2-23z" fill="#e44d26"/><path d="M16 5v22l7.3-2.5 1.7-19.5z" fill="#f16529"/><path d="M16 13h-4.1l-.3-3H16v-3H8.7l.8 9H16zm0 8.5l-.1.1-3.2-.9-.2-2.4H9.2l.4 5 6.4 1.8z" fill="#fff"/><path d="M15.9 13H16v3h3.5l-.4 4.5-3.2.9V24l6.4-1.8.9-9.2z" fill="#ebebeb"/></svg>',

		'css' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><path d="M5 3l2 23 9 3 9-3 2-23z" fill="#264de4"/><path d="M16 5v22l7.3-2.5 1.7-19.5z" fill="#2965f1"/><path d="M12 10H20.5l-.3 3H12l.2 2.5H20l-.6 6.5-3.5 1-3.5-1-.2-2.5H14l.1 1.2 1.9.5 1.9-.5.2-2.2H11.5z" fill="#fff"/><path d="M20.5 10H16v3h4.2l-.2 2.5H16V18h3.7l-.2 2.2-3.5.9V25l3.5-1 .6-6.5.6-6z" fill="#ebebeb"/></svg>',

		'sass' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><circle cx="16" cy="16" r="13" fill="#cd6799"/><text x="16" y="20" font-size="9" font-family="monospace" font-weight="bold" fill="#fff" text-anchor="middle">Sass</text></svg>',

		'tailwind' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><path d="M9 13.5c1-4 3.5-6 7.5-6 6 0 6.75 4.5 9.75 5.25C28.5 13.5 30.5 12 31 9c-1 4-3.5 6-7.5 6-6 0-6.75-4.5-9.75-5.25C11.5 9 9.5 10.5 9 13.5zm-8 9c1-4 3.5-6 7.5-6 6 0 6.75 4.5 9.75 5.25C20.5 22.5 22.5 21 23 18c-1 4-3.5 6-7.5 6-6 0-6.75-4.5-9.75-5.25C3.5 18 1.5 19.5 1 22.5z" fill="#38b2ac"/></svg>',

		'bootstrap' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><rect width="24" height="24" x="4" y="4" rx="5" fill="#7952b3"/><path d="M10.5 22V10.5H16a4.5 4.5 0 0 1 2.7.7 2.4 2.4 0 0 1 1 2.1 2.6 2.6 0 0 1-.4 1.5 2.7 2.7 0 0 1-1.2 1 2.8 2.8 0 0 1 1.6 1 2.9 2.9 0 0 1 .5 1.7 3 3 0 0 1-1 2.4 4.7 4.7 0 0 1-3 .9zm2.2-5.7v3.7H16a2.5 2.5 0 0 0 1.7-.5 1.7 1.7 0 0 0 .6-1.4q0-1.9-2.4-1.9zm0-4.8v3.5h2.8q2.2 0 2.2-1.7 0-1.8-2.1-1.8z" fill="#fff"/></svg>',

		'mysql' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><text x="16" y="14" font-size="6" font-family="monospace" font-weight="bold" fill="#4479a1" text-anchor="middle">MySQL</text><path d="M8 18c0-2 3.6-3.5 8-3.5s8 1.5 8 3.5-3.6 3.5-8 3.5-8-1.5-8-3.5zm0 4c0 .5.5 1 1.5 1.5V25c0 2 2.9 3.5 6.5 3.5S22 27 22 25v-1.5c1-.5 1.5-1 1.5-1.5v-4c-1 1.5-4 2.5-7.5 2.5S9 19.5 8 18z" fill="#4479a1"/></svg>',

		'postgresql' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><text x="16" y="19" font-size="6" font-family="monospace" font-weight="bold" fill="#336791" text-anchor="middle">PostgreSQL</text></svg>',

		'mongodb' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><path d="M16 3C9 3 9 12 9 14c0 3 1.5 5 7 8.5v6.5h1V22.5c5.5-3.5 7-5.5 7-8.5 0-2 0-11-8-11z" fill="#589636"/><path d="M16 3v26h.5V22.5c5.5-3.5 7-5.5 7-8.5 0-2 0-11-7.5-11z" fill="#6cac48"/></svg>',

		'redis' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><text x="16" y="19" font-size="8" font-family="monospace" font-weight="bold" fill="#d82c20" text-anchor="middle">Redis</text></svg>',

		'docker' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><path d="M29.8 13.9a5.3 5.3 0 0 0-3.3-1.2 4.7 4.7 0 0 0-.6-3.2 4.8 4.8 0 0 0-2.9-1.9 6.1 6.1 0 0 0-4 .8 5.2 5.2 0 0 0-2.3-1.2A5.8 5.8 0 0 0 13 8a6.8 6.8 0 0 0-1.8 3.5 6.3 6.3 0 0 0-4.1 1.9A6 6 0 0 0 5.5 17c0 3.8 3.1 6.9 8.5 6.9h8.5a6.7 6.7 0 0 0 7-6.4 5.5 5.5 0 0 0-.7-3.6z" fill="#2496ed"/><rect x="10" y="13" width="3" height="3" rx=".5" fill="#fff"/><rect x="14" y="13" width="3" height="3" rx=".5" fill="#fff"/><rect x="18" y="13" width="3" height="3" rx=".5" fill="#fff"/><rect x="14" y="9" width="3" height="3" rx=".5" fill="#fff"/><rect x="18" y="9" width="3" height="3" rx=".5" fill="#fff"/></svg>',

		'kubernetes' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><circle cx="16" cy="16" r="13" fill="#326de6"/><text x="16" y="20" font-size="7" font-family="monospace" font-weight="bold" fill="#fff" text-anchor="middle">k8s</text></svg>',

		'aws' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><text x="16" y="20" font-size="10" font-family="monospace" font-weight="bold" fill="#ff9900" text-anchor="middle">AWS</text></svg>',

		'git' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><path d="M30.2 14.7L17.3 1.8a2.6 2.6 0 0 0-3.7 0L10.8 4.6l3.7 3.7a3 3 0 0 1 3.8 3.8l3.6 3.6a3 3 0 1 1-1.8 1.8l-3.4-3.4v8.8a3 3 0 1 1-2.4 0v-9a3 3 0 0 1-1.6-3.9L9.1 6.4 1.8 13.7a2.6 2.6 0 0 0 0 3.7L14.7 30.2a2.6 2.6 0 0 0 3.7 0L30.2 18.4a2.6 2.6 0 0 0 0-3.7z" fill="#f05133"/></svg>',

		'linux' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><text x="16" y="20" font-size="7" font-family="monospace" font-weight="bold" fill="#e6edf3" text-anchor="middle">Linux</text></svg>',

		'wordpress' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><circle cx="16" cy="16" r="13" fill="none" stroke="#21759b" stroke-width="2"/><path d="M3.5 16A12.5 12.5 0 0 0 16 28.5L5 11.3A12.4 12.4 0 0 0 3.5 16zM22.8 15.3c0-1.5-.6-2.6-1-3.5-.6-1-1.2-1.9-1.2-2.9 0-1.1.9-2.2 2.1-2.2a12.5 12.5 0 0 0-18.9 4.1L9.6 11c.8 0 2.1-.1 2.1-.1.4 0 .5.6.1.6 0 0-.4.1-.9.1L16.1 23l3.1-9.3-2.2-.6c-.4 0-.5-.6-.1-.6 0 0 1.3.1 2.2.1.8 0 2.1-.1 2.1-.1.4 0 .5.6.1.6 0 0-.4.1-.9.1l3.3 9.8.9-3A12 12 0 0 0 22.8 15.3zM16 28.5A12.5 12.5 0 0 0 28.5 16c0-2.8-.9-5.3-2.4-7.4L17.6 28a12.5 12.5 0 0 0 1.4-.2z" fill="#21759b"/></svg>',

		'laravel' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><text x="16" y="20" font-size="8" font-family="monospace" font-weight="bold" fill="#ff2d20" text-anchor="middle">Laravel</text></svg>',

		'django' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><text x="16" y="20" font-size="8" font-family="monospace" font-weight="bold" fill="#0c4b33" text-anchor="middle">Django</text></svg>',

		'nextjs' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><circle cx="16" cy="16" r="13" fill="#000"/><text x="16" y="20" font-size="7" font-family="monospace" font-weight="bold" fill="#fff" text-anchor="middle">Next.js</text></svg>',

		'graphql' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="sw-tech-icon" aria-hidden="true" focusable="false"><text x="16" y="20" font-size="7" font-family="monospace" font-weight="bold" fill="#e10098" text-anchor="middle">GraphQL</text></svg>',
	);

	if ( isset( $icons[ $slug ] ) ) {
		return $icons[ $slug ];
	}

	// Fallback: render a badge with first two uppercase letters.
	$initials = strtoupper( substr( $slug, 0, 2 ) );
	return sprintf(
		'<span class="sw-tech-icon sw-tech-icon--fallback" aria-hidden="true">%s</span>',
		esc_html( $initials )
	);
}

/**
 * Parse experience items from a newline-separated string.
 *
 * Each line format: "Date | Title | Company | Description"
 *
 * @param string $experience_items Newline-separated experience entries.
 * @return array Parsed experience items.
 */
function stackwise_parse_experience_items( $experience_items ) {
	if ( empty( $experience_items ) ) {
		return array();
	}

	$lines  = explode( "\n", $experience_items );
	$result = array();

	foreach ( $lines as $line ) {
		$line = trim( $line );
		if ( empty( $line ) ) {
			continue;
		}

		$parts = array_map( 'trim', explode( '|', $line ) );

		$result[] = array(
			'date'        => isset( $parts[0] ) ? $parts[0] : '',
			'title'       => isset( $parts[1] ) ? $parts[1] : '',
			'company'     => isset( $parts[2] ) ? $parts[2] : '',
			'description' => isset( $parts[3] ) ? $parts[3] : '',
		);
	}

	return $result;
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
