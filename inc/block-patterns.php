<?php
/**
 * Register block patterns for the Stackwise theme
 *
 * @package Stackwise
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the theme's block pattern category and individual patterns.
 */
function stackwise_register_block_patterns() {

	// Register a pattern category for this theme.
	register_block_pattern_category(
		'stackwise',
		array(
			'label'       => esc_html__( 'Stackwise', 'stackwise' ),
			'description' => esc_html__( 'Patterns for the Stackwise developer portfolio theme.', 'stackwise' ),
		)
	);

	// -------------------------------------------------------------------------
	// Pattern: Hero Section
	// -------------------------------------------------------------------------
	register_block_pattern(
		'stackwise/hero-section',
		array(
			'title'       => esc_html__( 'Hero Section', 'stackwise' ),
			'description' => esc_html__( 'A full-width hero section with headline, subheadline, and call-to-action buttons.', 'stackwise' ),
			'categories'  => array( 'stackwise' ),
			'content'     => '<!-- wp:group {"className":"sw-pattern-hero","style":{"spacing":{"padding":{"top":"6rem","bottom":"6rem"}}}} --><div class="wp-block-group sw-pattern-hero">
<!-- wp:heading {"level":1,"fontSize":"large"} --><h1 class="wp-block-heading has-large-font-size">Hi, I\'m <strong>Your Name</strong></h1><!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"medium"} --><p class="has-medium-font-size">Full Stack Developer &amp; Open Source Enthusiast</p><!-- /wp:paragraph -->
<!-- wp:paragraph --><p>I build fast, accessible, and user-friendly web applications using modern technologies.</p><!-- /wp:paragraph -->
<!-- wp:buttons --><div class="wp-block-buttons">
<!-- wp:button {"className":"sw-btn-primary"} --><div class="wp-block-button sw-btn-primary"><a class="wp-block-button__link wp-element-button" href="#projects">View Projects</a></div><!-- /wp:button -->
<!-- wp:button {"className":"sw-btn-secondary"} --><div class="wp-block-button sw-btn-secondary"><a class="wp-block-button__link wp-element-button" href="#contact">Get In Touch</a></div><!-- /wp:button -->
</div><!-- /wp:buttons -->
</div><!-- /wp:group -->',
		)
	);

	// -------------------------------------------------------------------------
	// Pattern: Project Card
	// -------------------------------------------------------------------------
	register_block_pattern(
		'stackwise/project-card',
		array(
			'title'       => esc_html__( 'Project Card', 'stackwise' ),
			'description' => esc_html__( 'A card displaying a project with title, description, tech tags, and links.', 'stackwise' ),
			'categories'  => array( 'stackwise' ),
			'content'     => '<!-- wp:group {"className":"sw-project-card","style":{"border":{"radius":"8px"},"spacing":{"padding":{"top":"1.5rem","right":"1.5rem","bottom":"1.5rem","left":"1.5rem"}}}} --><div class="wp-block-group sw-project-card">
<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Project Name</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p>A brief description of what this project does and the problem it solves.</p><!-- /wp:paragraph -->
<!-- wp:group {"className":"sw-tech-tags","layout":{"type":"flex","flexWrap":"wrap"}} --><div class="wp-block-group sw-tech-tags">
<!-- wp:paragraph {"className":"sw-tag"} --><p class="sw-tag">React</p><!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sw-tag"} --><p class="sw-tag">Node.js</p><!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sw-tag"} --><p class="sw-tag">MongoDB</p><!-- /wp:paragraph -->
</div><!-- /wp:group -->
<!-- wp:buttons --><div class="wp-block-buttons">
<!-- wp:button {"className":"sw-btn-sm"} --><div class="wp-block-button sw-btn-sm"><a class="wp-block-button__link wp-element-button" href="#">Live Demo</a></div><!-- /wp:button -->
<!-- wp:button {"className":"sw-btn-sm sw-btn-ghost"} --><div class="wp-block-button sw-btn-sm sw-btn-ghost"><a class="wp-block-button__link wp-element-button" href="#">GitHub</a></div><!-- /wp:button -->
</div><!-- /wp:buttons -->
</div><!-- /wp:group -->',
		)
	);

	// -------------------------------------------------------------------------
	// Pattern: Skills Grid
	// -------------------------------------------------------------------------
	register_block_pattern(
		'stackwise/skills-grid',
		array(
			'title'       => esc_html__( 'Skills Grid', 'stackwise' ),
			'description' => esc_html__( 'A 3-column grid listing technical skills grouped by category.', 'stackwise' ),
			'categories'  => array( 'stackwise' ),
			'content'     => '<!-- wp:group {"className":"sw-skills-section"} --><div class="wp-block-group sw-skills-section">
<!-- wp:heading {"level":2,"textAlign":"center"} --><h2 class="wp-block-heading has-text-align-center">Skills &amp; Technologies</h2><!-- /wp:heading -->
<!-- wp:columns --><div class="wp-block-columns">
<!-- wp:column --><div class="wp-block-column">
<!-- wp:heading {"level":4} --><h4 class="wp-block-heading">Frontend</h4><!-- /wp:heading -->
<!-- wp:list --><ul class="wp-block-list"><li>React / Next.js</li><li>TypeScript</li><li>CSS / Tailwind</li><li>HTML5</li></ul><!-- /wp:list -->
</div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column">
<!-- wp:heading {"level":4} --><h4 class="wp-block-heading">Backend</h4><!-- /wp:heading -->
<!-- wp:list --><ul class="wp-block-list"><li>Node.js</li><li>PHP / Laravel</li><li>Python</li><li>REST &amp; GraphQL</li></ul><!-- /wp:list -->
</div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column">
<!-- wp:heading {"level":4} --><h4 class="wp-block-heading">DevOps</h4><!-- /wp:heading -->
<!-- wp:list --><ul class="wp-block-list"><li>Docker</li><li>AWS</li><li>Git / GitHub</li><li>Linux</li></ul><!-- /wp:list -->
</div><!-- /wp:column -->
</div><!-- /wp:columns -->
</div><!-- /wp:group -->',
		)
	);

	// -------------------------------------------------------------------------
	// Pattern: Skills Columns (no section heading, for the Services section)
	// -------------------------------------------------------------------------
	$stackwise_skill_groups = array(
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

	$stackwise_columns = '';
	foreach ( $stackwise_skill_groups as $stackwise_group ) {
		$stackwise_items = '';
		foreach ( $stackwise_group['items'] as $stackwise_item ) {
			$stackwise_items .= '<li>' . esc_html( $stackwise_item ) . '</li>';
		}
		$stackwise_columns .= '<!-- wp:column {"className":"sw-skill-card"} --><div class="wp-block-column sw-skill-card">'
			. '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">' . esc_html( $stackwise_group['title'] ) . '</h3><!-- /wp:heading -->'
			. '<!-- wp:list --><ul class="wp-block-list">' . $stackwise_items . '</ul><!-- /wp:list -->'
			. '</div><!-- /wp:column -->';
	}

	register_block_pattern(
		'stackwise/skills-columns',
		array(
			'title'       => esc_html__( 'Skills Columns', 'stackwise' ),
			'description' => esc_html__( 'Three cards of skills grouped by area, without a section heading.', 'stackwise' ),
			'categories'  => array( 'stackwise' ),
			'content'     => '<!-- wp:columns {"className":"sw-skill-cards"} --><div class="wp-block-columns sw-skill-cards">' . $stackwise_columns . '</div><!-- /wp:columns -->',
		)
	);

	// -------------------------------------------------------------------------
	// Pattern: Experience Timeline Item
	// -------------------------------------------------------------------------
	register_block_pattern(
		'stackwise/timeline-item',
		array(
			'title'       => esc_html__( 'Experience Timeline Item', 'stackwise' ),
			'description' => esc_html__( 'A single timeline entry with date, role, company, and description.', 'stackwise' ),
			'categories'  => array( 'stackwise' ),
			'content'     => '<!-- wp:group {"className":"sw-timeline-item","style":{"spacing":{"padding":{"left":"2rem"},"margin":{"bottom":"2rem"}}}} --><div class="wp-block-group sw-timeline-item">
<!-- wp:paragraph {"className":"sw-timeline-date","fontSize":"small"} --><p class="sw-timeline-date has-small-font-size">2023 – Present</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Senior Developer</h3><!-- /wp:heading -->
<!-- wp:paragraph {"className":"sw-timeline-company"} --><p class="sw-timeline-company"><strong>Tech Company Inc.</strong></p><!-- /wp:paragraph -->
<!-- wp:paragraph --><p>Led development of key product features, reduced load time by 40%, and mentored a team of 4 junior engineers.</p><!-- /wp:paragraph -->
</div><!-- /wp:group -->',
		)
	);

	// -------------------------------------------------------------------------
	// Pattern: Call to Action
	// -------------------------------------------------------------------------
	register_block_pattern(
		'stackwise/call-to-action',
		array(
			'title'       => esc_html__( 'Call to Action', 'stackwise' ),
			'description' => esc_html__( 'A centered call-to-action block with headline and a button.', 'stackwise' ),
			'categories'  => array( 'stackwise' ),
			'content'     => '<!-- wp:group {"className":"sw-cta-block","textAlign":"center","style":{"spacing":{"padding":{"top":"4rem","bottom":"4rem"}}}} --><div class="wp-block-group sw-cta-block">
<!-- wp:heading {"textAlign":"center","level":2} --><h2 class="wp-block-heading has-text-align-center">Let\'s Work Together</h2><!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center">I\'m currently available for freelance projects and full-time opportunities.</p><!-- /wp:paragraph -->
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} --><div class="wp-block-buttons">
<!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:hello@example.com">Get In Touch</a></div><!-- /wp:button -->
</div><!-- /wp:buttons -->
</div><!-- /wp:group -->',
		)
	);

	// -------------------------------------------------------------------------
	// Pattern: Code Showcase
	// -------------------------------------------------------------------------
	register_block_pattern(
		'stackwise/code-showcase',
		array(
			'title'       => esc_html__( 'Code Showcase', 'stackwise' ),
			'description' => esc_html__( 'A two-column layout with explanatory text alongside a code block.', 'stackwise' ),
			'categories'  => array( 'stackwise' ),
			'content'     => '<!-- wp:columns {"verticalAlignment":"center"} --><div class="wp-block-columns are-vertically-aligned-center">
<!-- wp:column --><div class="wp-block-column">
<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Clean, Readable Code</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p>I write maintainable, well-documented code following SOLID principles and modern best practices.</p><!-- /wp:paragraph -->
</div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column">
<!-- wp:code --><pre class="wp-block-code"><code>function greet( name ) {
  return `Hello, ${name}!`;
}

console.log( greet( \'World\' ) );</code></pre><!-- /wp:code -->
</div><!-- /wp:column -->
</div><!-- /wp:columns -->',
		)
	);

	// -------------------------------------------------------------------------
	// Pattern: Testimonial
	// -------------------------------------------------------------------------
	register_block_pattern(
		'stackwise/testimonial',
		array(
			'title'       => esc_html__( 'Testimonial', 'stackwise' ),
			'description' => esc_html__( 'A blockquote-style testimonial with attribution.', 'stackwise' ),
			'categories'  => array( 'stackwise' ),
			'content'     => '<!-- wp:group {"className":"sw-testimonial","style":{"spacing":{"padding":{"top":"2rem","right":"2rem","bottom":"2rem","left":"2rem"}},"border":{"radius":"8px"}}} --><div class="wp-block-group sw-testimonial">
<!-- wp:quote --><blockquote class="wp-block-quote">
<!-- wp:paragraph --><p>Working with this developer was an outstanding experience. The code quality, communication, and delivery were all top-notch.</p><!-- /wp:paragraph -->
<cite>Jane Smith — CEO, Example Company</cite></blockquote><!-- /wp:quote -->
</div><!-- /wp:group -->',
		)
	);
}
add_action( 'init', 'stackwise_register_block_patterns' );

/**
 * Register custom block styles for core blocks.
 *
 * Adds Stackwise-specific style variations that authors can select
 * in the block inspector sidebar.
 */
function stackwise_register_block_styles() {

    // Outlined button style
    register_block_style(
        'core/button',
        array(
            'name'  => 'sw-outline',
            'label' => esc_html__( 'Outline', 'stackwise' ),
        )
    );

    // Terminal / monospace paragraph style
    register_block_style(
        'core/paragraph',
        array(
            'name'  => 'sw-terminal',
            'label' => esc_html__( 'Terminal', 'stackwise' ),
        )
    );

    // Card-style group
    register_block_style(
        'core/group',
        array(
            'name'  => 'sw-card',
            'label' => esc_html__( 'Card', 'stackwise' ),
        )
    );

    // Accent-border quote
    register_block_style(
        'core/quote',
        array(
            'name'  => 'sw-accent',
            'label' => esc_html__( 'Accent Border', 'stackwise' ),
        )
    );
}
add_action( 'init', 'stackwise_register_block_styles' );
