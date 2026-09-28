<?php
/**
 * Template part for displaying posts in archive/blog views
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Stackwise
 * @since 1.0.0
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'sw-blog-card' ); ?>>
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
        <?php the_excerpt(); ?>
    </div>

    <a href="<?php the_permalink(); ?>" class="sw-blog-read-more">
        <?php esc_html_e( 'Read more', 'stackwise' ); ?>
        <span aria-hidden="true">&rarr;</span>
    </a>
</article><!-- #post-<?php the_ID(); ?> -->
