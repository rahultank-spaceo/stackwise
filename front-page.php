<?php
/**
 * The front page template file
 *
 * This template is used for the homepage when a static page is set.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Stackwise
 * @since 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main" role="main">

	<?php
	// Hero Section — presentation only, stays in the theme.
	if ( get_theme_mod( 'stackwise_show_hero', true ) ) :
		get_template_part( 'template-parts/homepage/hero' );
	endif;

	// Tech Stack Section — provided by Stackwise Companion plugin.
	if ( get_theme_mod( 'stackwise_show_tech_stack', true ) ) :
		do_action( 'stackwise_homepage_tech_stack' );
	endif;

	// Projects Section — provided by Stackwise Companion plugin.
	if ( get_theme_mod( 'stackwise_show_projects', true ) ) :
		do_action( 'stackwise_homepage_projects' );
	endif;

	// Experience Timeline Section — provided by Stackwise Companion plugin.
	if ( get_theme_mod( 'stackwise_show_experience', true ) ) :
		do_action( 'stackwise_homepage_experience' );
	endif;

	// Blog Preview Section — uses standard WP posts, stays in the theme.
	if ( get_theme_mod( 'stackwise_show_blog', true ) ) :
		get_template_part( 'template-parts/homepage/blog-preview' );
	endif;

	// Contact Section — provided by Stackwise Companion plugin.
	if ( get_theme_mod( 'stackwise_show_contact', true ) ) :
		do_action( 'stackwise_homepage_contact' );
	endif;
	?>

</main><!-- #primary -->

<?php
get_footer();
