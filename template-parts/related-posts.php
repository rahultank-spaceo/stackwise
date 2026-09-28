<?php
/**
 * Related posts below a single post: up to three posts from the same categories.
 *
 * @package Stackwise
 * @since 1.2.0
 */

$stackwise_related_categories = wp_get_post_categories( get_the_ID() );

if ( empty( $stackwise_related_categories ) ) {
	return;
}

$stackwise_related = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'category__in'        => $stackwise_related_categories,
		'post__not_in'        => array( get_the_ID() ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

if ( ! $stackwise_related->have_posts() ) {
	return;
}
?>

<section class="sw-related-posts" aria-labelledby="sw-related-title">
	<h2 id="sw-related-title" class="sw-related-title"><?php esc_html_e( 'Related Posts', 'stackwise' ); ?></h2>

	<div class="sw-blog-grid">
		<?php
		while ( $stackwise_related->have_posts() ) :
			$stackwise_related->the_post();
			get_template_part( 'template-parts/content/content', null, array( 'heading' => 'h3' ) );
		endwhile;
		wp_reset_postdata();
		?>
	</div>
</section><!-- .sw-related-posts -->
