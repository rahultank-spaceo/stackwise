<?php
/**
 * Template part for displaying the blog preview section on the homepage
 *
 * @package Stackwise
 * @since 1.0.0
 */

// Get customizer values
$section_title    = get_theme_mod( 'stackwise_blog_title', __( 'Latest Articles', 'stackwise' ) );
$section_subtitle = get_theme_mod( 'stackwise_blog_subtitle', __( 'Thoughts, tutorials, and insights', 'stackwise' ) );
$posts_count      = get_theme_mod( 'stackwise_blog_posts_count', 3 );
$project_category = get_theme_mod( 'stackwise_project_category', 'portfolio' );

// Query for recent posts (excluding portfolio category)
$args = array(
    'post_type'      => 'post',
    'posts_per_page' => absint( $posts_count ),
    'category__not_in' => array(),
);

// Exclude portfolio category if it exists
$portfolio_cat = get_category_by_slug( $project_category );
if ( $portfolio_cat ) {
    $args['category__not_in'] = array( $portfolio_cat->term_id );
}

$blog_query = new WP_Query( $args );
?>

<section id="blog" class="sw-blog-preview sw-section">
    <div class="sw-container">
        <header class="sw-section-header">
            <h2 class="sw-section-title"><?php echo esc_html( $section_title ); ?></h2>
            <?php if ( $section_subtitle ) : ?>
                <p class="sw-section-subtitle"><?php echo esc_html( $section_subtitle ); ?></p>
            <?php endif; ?>
        </header>

        <?php if ( $blog_query->have_posts() ) : ?>
            <div class="sw-blog-grid">
                <?php
                while ( $blog_query->have_posts() ) :
                    $blog_query->the_post();
                    ?>
                    <article class="sw-blog-card">
                        <div class="sw-blog-meta">
                            <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                                <?php echo esc_html( get_the_date() ); ?>
                            </time>
                            <span class="sw-blog-reading-time">
                                <?php echo esc_html( stackwise_get_reading_time() ); ?>
                            </span>
                        </div>

                        <h3 class="sw-blog-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h3>

                        <div class="sw-blog-excerpt">
                            <?php echo wp_kses_post( get_the_excerpt() ); ?>
                        </div>

                        <a href="<?php the_permalink(); ?>" class="sw-blog-read-more">
                            <?php esc_html_e( 'Read more', 'stackwise' ); ?>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </article>
                <?php endwhile; ?>
            </div>

            <?php
            // View all posts link
            $blog_page_url = get_permalink( get_option( 'page_for_posts' ) );
            if ( $blog_page_url ) :
                ?>
                <div class="sw-section-footer text-center mt-2">
                    <a href="<?php echo esc_url( $blog_page_url ); ?>" class="sw-btn sw-btn-secondary">
                        <?php esc_html_e( 'View All Articles', 'stackwise' ); ?>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </div>
            <?php endif; ?>

            <?php wp_reset_postdata(); ?>

        <?php else : ?>
            <div class="sw-no-posts">
                <p><?php esc_html_e( 'No posts found. Start writing to display articles here.', 'stackwise' ); ?></p>
            </div>
        <?php endif; ?>
    </div>
</section><!-- #blog -->
