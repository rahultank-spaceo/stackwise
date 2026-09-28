<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Stackwise
 * @since 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main" role="main">
    <div class="sw-container">
        <?php if ( is_home() && ! is_front_page() ) : ?>
            <header class="page-header">
                <h1 class="page-title sw-section-title">
                    <?php single_post_title(); ?>
                </h1>
            </header>
        <?php endif; ?>

        <?php if ( have_posts() ) : ?>

            <div class="sw-blog-grid">
                <?php
                /* Start the Loop */
                while ( have_posts() ) :
                    the_post();

                    get_template_part( 'template-parts/content/content', get_post_type() );

                endwhile;
                ?>
            </div><!-- .sw-blog-grid -->

            <?php
            the_posts_pagination(
                array(
                    'prev_text'          => '<span class="screen-reader-text">' . esc_html__( 'Previous', 'stackwise' ) . '</span><span aria-hidden="true">&larr;</span>',
                    'next_text'          => '<span class="screen-reader-text">' . esc_html__( 'Next', 'stackwise' ) . '</span><span aria-hidden="true">&rarr;</span>',
                    'before_page_number' => '<span class="meta-nav screen-reader-text">' . esc_html__( 'Page', 'stackwise' ) . ' </span>',
                )
            );

        else :

            get_template_part( 'template-parts/content/content', 'none' );

        endif;
        ?>
    </div><!-- .sw-container -->
</main><!-- #primary -->

<?php
get_footer();
