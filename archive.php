<?php
/**
 * The template for displaying archive pages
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
        <?php if ( have_posts() ) : ?>

            <header class="page-header">
                <?php
                the_archive_title( '<h1 class="page-title sw-section-title">', '</h1>' );
                the_archive_description( '<div class="archive-description sw-section-subtitle">', '</div>' );
                ?>
            </header><!-- .page-header -->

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
