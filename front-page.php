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

<main id="primary" class="site-main sw-front-page" role="main" tabindex="-1">

	<?php
	if ( get_theme_mod( 'stackwise_show_hero', true ) ) :
		get_template_part( 'template-parts/homepage/hero' );
	endif;

	// Content of the page set as the static front page (its title is not repeated: the hero holds the h1).
	while ( have_posts() ) :
		the_post();
		if ( '' !== trim( get_the_content() ) ) :
			?>
			<section class="sw-section sw-fp-page-content">
				<div class="sw-container">
					<div class="sw-singular entry-content">
						<?php the_content(); ?>
					</div>
				</div>
			</section>
			<?php
		endif;
	endwhile;

	get_template_part(
		'template-parts/homepage/page-section',
		null,
		array(
			'page_id' => get_theme_mod( 'stackwise_fp_about_page', 0 ),
			'id'      => 'about',
			'label'   => __( 'About', 'stackwise' ),
		)
	);

	get_template_part(
		'template-parts/homepage/page-section',
		null,
		array(
			'page_id' => get_theme_mod( 'stackwise_fp_services_page', 0 ),
			'id'      => 'services',
			'label'   => __( 'Services', 'stackwise' ),
		)
	);

	/**
	 * Fires after the About and Services sections. Plugins and child themes can add sections here.
	 */
	do_action( 'stackwise_homepage_tech_stack' );

	get_template_part( 'template-parts/homepage/projects' );

	/** Fires after the Projects section. */
	do_action( 'stackwise_homepage_projects' );

	/** Fires before the Latest Articles section. */
	do_action( 'stackwise_homepage_experience' );

	if ( get_theme_mod( 'stackwise_show_blog', true ) ) :
		get_template_part( 'template-parts/homepage/blog-preview' );
	endif;

	get_template_part(
		'template-parts/homepage/page-section',
		null,
		array(
			'page_id' => get_theme_mod( 'stackwise_fp_contact_page', 0 ),
			'id'      => 'contact',
			'label'   => __( 'Contact', 'stackwise' ),
			'extra'   => 'contact',
		)
	);

	/** Fires after the Contact section. */
	do_action( 'stackwise_homepage_contact' );
	?>

</main><!-- #primary -->

<?php
get_footer();
