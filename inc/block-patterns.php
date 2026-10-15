<?php
/**
 * Block patterns and block styles for the Stackwise theme.
 *
 * All pattern text is translatable. Patterns never use an h1, because the
 * page or post title already is the h1.
 *
 * @package Stackwise
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Markup for the Skills Columns pattern. Also used by the starter content.
 *
 * @return string Block markup.
 */
function stackwise_pattern_skills_columns() {
	$groups = array(
		array(
			'title' => __( 'Frontend', 'stackwise' ),
			'items' => array( __( 'React and Next.js', 'stackwise' ), __( 'TypeScript', 'stackwise' ), __( 'CSS and Tailwind', 'stackwise' ), __( 'Accessible HTML', 'stackwise' ) ),
		),
		array(
			'title' => __( 'Backend', 'stackwise' ),
			'items' => array( __( 'PHP and WordPress', 'stackwise' ), __( 'Node.js', 'stackwise' ), __( 'REST and GraphQL APIs', 'stackwise' ), __( 'MySQL', 'stackwise' ) ),
		),
		array(
			'title' => __( 'Tools', 'stackwise' ),
			'items' => array( __( 'Git and GitHub', 'stackwise' ), __( 'Docker', 'stackwise' ), __( 'CI/CD', 'stackwise' ), __( 'Linux', 'stackwise' ) ),
		),
	);

	$columns = '';
	foreach ( $groups as $group ) {
		$items = '';
		foreach ( $group['items'] as $item ) {
			$items .= '<!-- wp:list-item --><li>' . esc_html( $item ) . '</li><!-- /wp:list-item -->';
		}
		$columns .= '<!-- wp:column {"className":"sw-skill-card"} --><div class="wp-block-column sw-skill-card">'
			. '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">' . esc_html( $group['title'] ) . '</h3><!-- /wp:heading -->'
			. '<!-- wp:list --><ul class="wp-block-list">' . $items . '</ul><!-- /wp:list -->'
			. '</div><!-- /wp:column -->';
	}

	return '<!-- wp:columns {"className":"sw-skill-cards"} --><div class="wp-block-columns sw-skill-cards">' . $columns . '</div><!-- /wp:columns -->';
}

/**
 * Markup for the Call to Action pattern. Also used by the starter content.
 *
 * @return string Block markup.
 */
function stackwise_pattern_call_to_action() {
	return '<!-- wp:group {"className":"sw-cta-block","layout":{"type":"constrained"}} --><div class="wp-block-group sw-cta-block">'
		. '<!-- wp:heading {"textAlign":"center"} --><h2 class="wp-block-heading has-text-align-center">' . esc_html__( 'Let us work together', 'stackwise' ) . '</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center">' . esc_html__( 'I am available for freelance projects and full-time roles. Tell me about your idea.', 'stackwise' ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} --><div class="wp-block-buttons">'
		. '<!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button">' . esc_html__( 'Get in touch', 'stackwise' ) . '</a></div><!-- /wp:button -->'
		. '</div><!-- /wp:buttons -->'
		. '</div><!-- /wp:group -->';
}

/**
 * Register the theme's block pattern category and patterns.
 */
function stackwise_register_block_patterns() {

	register_block_pattern_category(
		'stackwise',
		array(
			'label'       => esc_html__( 'Stackwise', 'stackwise' ),
			'description' => esc_html__( 'Patterns for the Stackwise developer portfolio theme.', 'stackwise' ),
		)
	);

	// Intro: a short introduction for the top of a page.
	register_block_pattern(
		'stackwise/intro',
		array(
			'title'       => esc_html__( 'Intro', 'stackwise' ),
			'description' => esc_html__( 'A short introduction with a heading, a lead paragraph and two buttons.', 'stackwise' ),
			'categories'  => array( 'stackwise' ),
			'content'     => '<!-- wp:group {"className":"sw-pattern-intro","layout":{"type":"constrained"}} --><div class="wp-block-group sw-pattern-intro">'
				. '<!-- wp:paragraph {"className":"is-style-stackwise-terminal"} --><p class="is-style-stackwise-terminal">' . esc_html__( '> Hello, world', 'stackwise' ) . '</p><!-- /wp:paragraph -->'
				. '<!-- wp:heading --><h2 class="wp-block-heading">' . esc_html__( 'I build fast, accessible websites', 'stackwise' ) . '</h2><!-- /wp:heading -->'
				. '<!-- wp:paragraph {"className":"sw-lead"} --><p class="sw-lead">' . esc_html__( 'Full stack developer working with WordPress, PHP and JavaScript. I care about clean code and interfaces that work for everyone.', 'stackwise' ) . '</p><!-- /wp:paragraph -->'
				. '<!-- wp:buttons --><div class="wp-block-buttons">'
				. '<!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button">' . esc_html__( 'See my work', 'stackwise' ) . '</a></div><!-- /wp:button -->'
				. '<!-- wp:button {"className":"is-style-stackwise-outline"} --><div class="wp-block-button is-style-stackwise-outline"><a class="wp-block-button__link wp-element-button">' . esc_html__( 'Contact me', 'stackwise' ) . '</a></div><!-- /wp:button -->'
				. '</div><!-- /wp:buttons -->'
				. '</div><!-- /wp:group -->',
		)
	);

	// Skills Columns: three cards of skills.
	register_block_pattern(
		'stackwise/skills-columns',
		array(
			'title'       => esc_html__( 'Skills Columns', 'stackwise' ),
			'description' => esc_html__( 'Three cards of skills grouped by area, without a section heading.', 'stackwise' ),
			'categories'  => array( 'stackwise' ),
			'content'     => stackwise_pattern_skills_columns(),
		)
	);

	// Project Card.
	register_block_pattern(
		'stackwise/project-card',
		array(
			'title'       => esc_html__( 'Project Card', 'stackwise' ),
			'description' => esc_html__( 'A card with a project name, a short description, technology tags and a link.', 'stackwise' ),
			'categories'  => array( 'stackwise' ),
			'content'     => '<!-- wp:group {"className":"is-style-stackwise-card sw-project-card-pattern"} --><div class="wp-block-group is-style-stackwise-card sw-project-card-pattern">'
				. '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">' . esc_html__( 'Project name', 'stackwise' ) . '</h3><!-- /wp:heading -->'
				. '<!-- wp:paragraph --><p>' . esc_html__( 'What the project does, the problem it solves and your role in it.', 'stackwise' ) . '</p><!-- /wp:paragraph -->'
				. '<!-- wp:paragraph {"className":"sw-tech-tags"} --><p class="sw-tech-tags"><code>React</code> <code>Node.js</code> <code>PostgreSQL</code></p><!-- /wp:paragraph -->'
				. '<!-- wp:buttons --><div class="wp-block-buttons">'
				. '<!-- wp:button {"className":"is-style-stackwise-outline"} --><div class="wp-block-button is-style-stackwise-outline"><a class="wp-block-button__link wp-element-button">' . esc_html__( 'View project', 'stackwise' ) . '</a></div><!-- /wp:button -->'
				. '</div><!-- /wp:buttons -->'
				. '</div><!-- /wp:group -->',
		)
	);

	// Experience Timeline Item.
	register_block_pattern(
		'stackwise/timeline-item',
		array(
			'title'       => esc_html__( 'Experience Timeline Item', 'stackwise' ),
			'description' => esc_html__( 'A timeline entry with dates, role, company and a description.', 'stackwise' ),
			'categories'  => array( 'stackwise' ),
			'content'     => '<!-- wp:group {"className":"sw-timeline-entry"} --><div class="wp-block-group sw-timeline-entry">'
				. '<!-- wp:paragraph {"className":"sw-timeline-date"} --><p class="sw-timeline-date">' . esc_html__( '2023 to present', 'stackwise' ) . '</p><!-- /wp:paragraph -->'
				. '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">' . esc_html__( 'Senior Developer', 'stackwise' ) . '</h3><!-- /wp:heading -->'
				. '<!-- wp:paragraph {"className":"sw-timeline-company"} --><p class="sw-timeline-company">' . esc_html__( 'Company name', 'stackwise' ) . '</p><!-- /wp:paragraph -->'
				. '<!-- wp:paragraph --><p>' . esc_html__( 'What you worked on, what you improved and what you learned.', 'stackwise' ) . '</p><!-- /wp:paragraph -->'
				. '</div><!-- /wp:group -->',
		)
	);

	// Call to Action.
	register_block_pattern(
		'stackwise/call-to-action',
		array(
			'title'       => esc_html__( 'Call to Action', 'stackwise' ),
			'description' => esc_html__( 'A centered call to action with a heading, a sentence and a button.', 'stackwise' ),
			'categories'  => array( 'stackwise' ),
			'content'     => stackwise_pattern_call_to_action(),
		)
	);

	// Code Showcase.
	register_block_pattern(
		'stackwise/code-showcase',
		array(
			'title'       => esc_html__( 'Code Showcase', 'stackwise' ),
			'description' => esc_html__( 'Two columns: a short explanation next to a code block.', 'stackwise' ),
			'categories'  => array( 'stackwise' ),
			'content'     => '<!-- wp:columns {"verticalAlignment":"center"} --><div class="wp-block-columns are-vertically-aligned-center">'
				. '<!-- wp:column {"verticalAlignment":"center"} --><div class="wp-block-column is-vertically-aligned-center">'
				. '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">' . esc_html__( 'Clean, readable code', 'stackwise' ) . '</h3><!-- /wp:heading -->'
				. '<!-- wp:paragraph --><p>' . esc_html__( 'Explain what the code does and why it matters.', 'stackwise' ) . '</p><!-- /wp:paragraph -->'
				. '</div><!-- /wp:column -->'
				. '<!-- wp:column {"verticalAlignment":"center"} --><div class="wp-block-column is-vertically-aligned-center">'
				. '<!-- wp:code --><pre class="wp-block-code"><code>function greet( name ) {' . "\n" . '  return `Hello, ${name}!`;' . "\n" . '}</code></pre><!-- /wp:code -->'
				. '</div><!-- /wp:column -->'
				. '</div><!-- /wp:columns -->',
		)
	);

	// Testimonial.
	register_block_pattern(
		'stackwise/testimonial',
		array(
			'title'       => esc_html__( 'Testimonial', 'stackwise' ),
			'description' => esc_html__( 'A quote from a client or colleague with their name.', 'stackwise' ),
			'categories'  => array( 'stackwise' ),
			'content'     => '<!-- wp:quote {"className":"is-style-stackwise-accent"} --><blockquote class="wp-block-quote is-style-stackwise-accent">'
				. '<!-- wp:paragraph --><p>' . esc_html__( 'Add a short quote from someone you have worked with.', 'stackwise' ) . '</p><!-- /wp:paragraph -->'
				. '<cite>' . esc_html__( 'Name, role and company', 'stackwise' ) . '</cite></blockquote><!-- /wp:quote -->',
		)
	);
}
add_action( 'init', 'stackwise_register_block_patterns' );

/**
 * Register block style variations. Their CSS is in style.css and
 * assets/css/editor-style.css.
 */
function stackwise_register_block_styles() {
	register_block_style(
		'core/button',
		array(
			'name'  => 'stackwise-outline',
			'label' => esc_html__( 'Outline Accent', 'stackwise' ),
		)
	);

	register_block_style(
		'core/paragraph',
		array(
			'name'  => 'stackwise-terminal',
			'label' => esc_html__( 'Terminal', 'stackwise' ),
		)
	);

	register_block_style(
		'core/group',
		array(
			'name'  => 'stackwise-card',
			'label' => esc_html__( 'Card', 'stackwise' ),
		)
	);

	register_block_style(
		'core/quote',
		array(
			'name'  => 'stackwise-accent',
			'label' => esc_html__( 'Accent Border', 'stackwise' ),
		)
	);
}
add_action( 'init', 'stackwise_register_block_styles' );
