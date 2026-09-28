<?php
/**
 * Template part for displaying results in search pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Stackwise
 * @since 1.0.0
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'sw-blog-card' ); ?>>
    <div class="sw-blog-meta">
        <span class="sw-post-type"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?></span>
        <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
            <?php echo esc_html( get_the_date() ); ?>
        </time>
    </div>

    <h3 class="sw-blog-title">
        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
    </h3>

    <div class="sw-blog-excerpt">
        <?php the_excerpt(); ?>
    </div>

    <a href="<?php the_permalink(); ?>" class="sw-blog-read-more">
        <?php esc_html_e( 'View', 'stackwise' ); ?>
        <span aria-hidden="true">&rarr;</span>
    </a>
</article><!-- #post-<?php the_ID(); ?> -->
