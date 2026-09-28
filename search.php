<?php
/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package Stackwise
 * @since 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main" role="main">
    <div class="sw-container">
        <?php get_template_part( 'template-parts/archive-header' ); ?>

        <?php if ( have_posts() ) : ?>

            <div class="sw-blog-grid">
                <?php
                while ( have_posts() ) :
                    the_post();
                    get_template_part( 'template-parts/content/content' );
                endwhile;
                ?>
            </div><!-- .sw-blog-grid -->

            <?php stackwise_posts_pagination(); ?>

        <?php else : ?>

            <?php get_template_part( 'template-parts/content/content', 'none' ); ?>

        <?php endif; ?>
    </div><!-- .sw-container -->
</main><!-- #primary -->

<?php
get_footer();
