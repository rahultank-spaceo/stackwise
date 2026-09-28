<?php
/**
 * The front page template file
 *
 * Respects Settings > Reading. When "Your latest posts" is selected, the
 * blog posts index is shown. When a static page is selected, the hero, the
 * page's own content and the homepage sections are shown.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Stackwise
 * @since 1.0.0
 */

if ( 'page' !== get_option( 'show_on_front' ) ) {
	get_template_part( 'index' );
	return;
}

get_header();
?>

<main id="primary" class="site-main sw-front-page" role="main">

	<?php
	// Hero Section — presentation only, stays in the theme.
	if ( get_theme_mod( 'stackwise_show_hero', true ) ) :
		get_template_part( 'template-parts/homepage/hero' );
	endif;

	// Content of the page selected as the static front page.
	while ( have_posts() ) :
		the_post();
		if ( '' !== trim( get_the_content() ) ) :
			echo '<div class="sw-container">';
			get_template_part( 'template-parts/content/content', 'page' );
			echo '</div>';
		endif;
	endwhile;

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
