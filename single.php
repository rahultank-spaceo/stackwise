<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package Stackwise
 * @since 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main" role="main">
    <div class="sw-container">
        <?php
        while ( have_posts() ) :
            the_post();
            ?>
            <div class="sw-singular">
                <?php
                get_template_part( 'template-parts/content/content', 'single' );

                stackwise_author_box();

                the_post_navigation(
                    array(
                        'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous post', 'stackwise' ) . '</span> <span class="nav-title">%title</span>',
                        'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next post', 'stackwise' ) . '</span> <span class="nav-title">%title</span>',
                    )
                );
                ?>
            </div><!-- .sw-singular -->

            <?php get_template_part( 'template-parts/related-posts' ); ?>

            <?php if ( comments_open() || get_comments_number() ) : ?>
                <div class="sw-singular">
                    <?php comments_template(); ?>
                </div>
            <?php endif; ?>
            <?php
        endwhile;
        ?>
    </div><!-- .sw-container -->
</main><!-- #primary -->

<?php
get_footer();
