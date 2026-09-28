<?php
/**
 * Template part for displaying the blog preview section on the homepage
 *
 * @package Stackwise
 * @since 1.0.0
 */

// Get customizer values
$stackwise_section_title    = get_theme_mod( 'stackwise_blog_title', __( 'Latest Articles', 'stackwise' ) );
$stackwise_section_subtitle = get_theme_mod( 'stackwise_blog_subtitle', __( 'Thoughts, tutorials, and insights', 'stackwise' ) );
$stackwise_posts_count      = get_theme_mod( 'stackwise_blog_posts_count', 3 );

// Query for recent posts (excluding portfolio category)
$stackwise_args = array(
    'post_type'           => 'post',
    'posts_per_page'      => absint( $stackwise_posts_count ),
    'ignore_sticky_posts' => true,
    'no_found_rows'       => true,
    'category__not_in'    => array(),
);

// Posts shown in the Projects section are left out of Latest Articles.
$stackwise_projects_category = absint( get_theme_mod( 'stackwise_fp_projects_category', 0 ) );
if ( $stackwise_projects_category ) {
    $stackwise_args['category__not_in'] = array( $stackwise_projects_category );
}

$stackwise_blog_query = new WP_Query( $stackwise_args );

// Visitors see nothing when there are no posts; editors get a hint.
if ( ! $stackwise_blog_query->have_posts() && ! current_user_can( 'publish_posts' ) ) {
    return;
}
?>

<section id="blog" class="sw-blog-preview sw-section">
    <div class="sw-container">
        <header class="sw-fp-header sw-fp-header--center">
            <p class="sw-fp-label"><?php esc_html_e( 'Blog', 'stackwise' ); ?></p>
            <h2 class="sw-fp-title"><?php echo esc_html( $stackwise_section_title ); ?></h2>
            <?php if ( $stackwise_section_subtitle ) : ?>
                <p class="sw-fp-intro"><?php echo esc_html( $stackwise_section_subtitle ); ?></p>
            <?php endif; ?>
        </header>

        <?php if ( $stackwise_blog_query->have_posts() ) : ?>
            <div class="sw-blog-grid">
                <?php
                while ( $stackwise_blog_query->have_posts() ) :
                    $stackwise_blog_query->the_post();
                    get_template_part( 'template-parts/content/content', null, array( 'heading' => 'h3' ) );
                endwhile;
                ?>
            </div>

            <?php
            // "View all" link: only when a posts page is set in Settings > Reading.
            $stackwise_posts_page    = (int) get_option( 'page_for_posts' );
            $stackwise_blog_page_url = $stackwise_posts_page ? get_permalink( $stackwise_posts_page ) : '';
            if ( $stackwise_blog_page_url ) :
                ?>
                <div class="sw-section-footer">
                    <a href="<?php echo esc_url( $stackwise_blog_page_url ); ?>" class="sw-btn sw-btn-secondary">
                        <?php esc_html_e( 'View all articles', 'stackwise' ); ?>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </div>
            <?php endif; ?>

            <?php wp_reset_postdata(); ?>

        <?php elseif ( current_user_can( 'publish_posts' ) ) : ?>
            <div class="sw-no-posts">
                <p><?php esc_html_e( 'No posts found. Start writing to display articles here.', 'stackwise' ); ?></p>
            </div>
        <?php endif; ?>
    </div>
</section><!-- #blog -->
