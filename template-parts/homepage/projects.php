<?php
/**
 * Template part for displaying the projects section on the homepage
 *
 * @package Stackwise
 * @since 1.0.0
 */

// Get customizer values
$section_title    = get_theme_mod( 'stackwise_projects_title', __( 'Featured Projects', 'stackwise' ) );
$section_subtitle = get_theme_mod( 'stackwise_projects_subtitle', __( 'Some things I\'ve built', 'stackwise' ) );
$projects_count   = get_theme_mod( 'stackwise_projects_count', 6 );
$project_category = get_theme_mod( 'stackwise_project_category', 'portfolio' );

// Query for projects (posts in portfolio category)
$args = array(
    'post_type'      => 'post',
    'posts_per_page' => absint( $projects_count ),
    'category_name'  => sanitize_title( $project_category ),
);

$projects_query = new WP_Query( $args );
?>

<section id="projects" class="sw-projects sw-section">
    <div class="sw-container">
        <header class="sw-section-header">
            <h2 class="sw-section-title"><?php echo esc_html( $section_title ); ?></h2>
            <?php if ( $section_subtitle ) : ?>
                <p class="sw-section-subtitle"><?php echo esc_html( $section_subtitle ); ?></p>
            <?php endif; ?>
        </header>

        <?php if ( $projects_query->have_posts() ) : ?>
            <div class="sw-projects-grid">
                <?php
                while ( $projects_query->have_posts() ) :
                    $projects_query->the_post();

                    // Get custom fields (can be extended with ACF or custom meta)
                    $project_url    = get_post_meta( get_the_ID(), '_stackwise_project_url', true );
                    $project_github = get_post_meta( get_the_ID(), '_stackwise_project_github', true );
                    $project_tags   = get_the_tags();
                    ?>
                    <article class="sw-project-card">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="sw-project-image">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail( 'stackwise-project' ); ?>
                                </a>
                            </div>
                        <?php else : ?>
                            <div class="sw-project-image sw-project-placeholder">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="16 18 22 12 16 6"></polyline>
                                    <polyline points="8 6 2 12 8 18"></polyline>
                                </svg>
                            </div>
                        <?php endif; ?>

                        <div class="sw-project-content">
                            <h3 class="sw-project-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>

                            <div class="sw-project-description">
                                <?php echo wp_kses_post( get_the_excerpt() ); ?>
                            </div>

                            <?php if ( $project_tags ) : ?>
                                <div class="sw-project-tags">
                                    <?php foreach ( $project_tags as $tag ) : ?>
                                        <span class="sw-project-tag"><?php echo esc_html( $tag->name ); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <div class="sw-project-links">
                                <?php if ( $project_url ) : ?>
                                    <a href="<?php echo esc_url( $project_url ); ?>" class="sw-project-link" target="_blank" rel="noopener noreferrer">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                                            <polyline points="15 3 21 3 21 9"></polyline>
                                            <line x1="10" y1="14" x2="21" y2="3"></line>
                                        </svg>
                                        <?php esc_html_e( 'Live Demo', 'stackwise' ); ?>
                                    </a>
                                <?php endif; ?>

                                <?php if ( $project_github ) : ?>
                                    <a href="<?php echo esc_url( $project_github ); ?>" class="sw-project-link" target="_blank" rel="noopener noreferrer">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"></path>
                                        </svg>
                                        <?php esc_html_e( 'Source Code', 'stackwise' ); ?>
                                    </a>
                                <?php endif; ?>

                                <a href="<?php the_permalink(); ?>" class="sw-project-link">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" y1="16" x2="12" y2="12"></line>
                                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                    </svg>
                                    <?php esc_html_e( 'Details', 'stackwise' ); ?>
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <?php
            // View all projects link
            $category = get_category_by_slug( $project_category );
            if ( $category ) :
                ?>
                <div class="sw-section-footer text-center mt-2">
                    <a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>" class="sw-btn sw-btn-secondary">
                        <?php esc_html_e( 'View All Projects', 'stackwise' ); ?>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </div>
            <?php endif; ?>

            <?php wp_reset_postdata(); ?>

        <?php else : ?>
            <div class="sw-no-projects">
                <p><?php esc_html_e( 'No projects found. Create posts in the "portfolio" category to display them here.', 'stackwise' ); ?></p>
            </div>
        <?php endif; ?>
    </div>
</section><!-- #projects -->
