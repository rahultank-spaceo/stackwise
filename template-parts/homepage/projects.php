<?php
/**
 * Front page section: posts from the category chosen in the Customizer.
 *
 * @package Stackwise
 * @since 1.2.0
 */

$stackwise_projects_cat = get_category( absint( get_theme_mod( 'stackwise_fp_projects_category', 0 ) ) );

if ( ! $stackwise_projects_cat || is_wp_error( $stackwise_projects_cat ) ) {
	return;
}

$stackwise_projects = new WP_Query(
	array(
		'post_type'           => 'post',
		'cat'                 => $stackwise_projects_cat->term_id,
		'posts_per_page'      => absint( get_theme_mod( 'stackwise_fp_projects_count', 3 ) ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

if ( ! $stackwise_projects->have_posts() ) {
	return;
}

$stackwise_projects_title = get_theme_mod( 'stackwise_fp_projects_title', __( 'Featured Projects', 'stackwise' ) );
?>

<section id="projects" class="sw-section sw-fp-projects">
	<div class="sw-container">
		<header class="sw-fp-header sw-fp-header--center">
			<p class="sw-fp-label"><?php echo esc_html( $stackwise_projects_cat->name ); ?></p>
			<h2 class="sw-fp-title"><?php echo esc_html( $stackwise_projects_title ); ?></h2>
			<?php if ( $stackwise_projects_cat->description ) : ?>
				<div class="sw-fp-intro"><?php echo wp_kses_post( wpautop( $stackwise_projects_cat->description ) ); ?></div>
			<?php endif; ?>
		</header>

		<div class="sw-blog-grid">
			<?php
			while ( $stackwise_projects->have_posts() ) :
				$stackwise_projects->the_post();
				get_template_part( 'template-parts/content/content', null, array( 'heading' => 'h3' ) );
			endwhile;
			wp_reset_postdata();
			?>
		</div>

		<div class="sw-section-footer">
			<a class="sw-btn sw-btn-secondary" href="<?php echo esc_url( get_category_link( $stackwise_projects_cat ) ); ?>">
				<?php esc_html_e( 'View all projects', 'stackwise' ); ?>
				<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
					<line x1="5" y1="12" x2="19" y2="12"></line>
					<polyline points="12 5 19 12 12 19"></polyline>
				</svg>
			</a>
		</div>
	</div>
</section>
