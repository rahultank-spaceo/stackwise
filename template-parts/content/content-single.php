<?php
/**
 * Template part for displaying a single post.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Stackwise
 * @since 1.0.0
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <header class="entry-header">
        <?php stackwise_entry_categories(); ?>

        <h1 class="entry-title"><?php echo wp_kses_post( stackwise_get_title() ); ?></h1>

        <div class="entry-meta">
            <?php echo get_avatar( get_the_author_meta( 'ID' ), 32, '', '', array( 'class' => 'entry-meta-avatar' ) ); ?>
            <?php
            stackwise_posted_by();
            stackwise_posted_on();
            ?>
            <span class="reading-time">
                <?php echo esc_html( stackwise_get_reading_time() ); ?>
            </span>
        </div><!-- .entry-meta -->
    </header><!-- .entry-header -->

    <?php if ( has_post_thumbnail() && ! post_password_required() ) : ?>
        <figure class="entry-thumbnail">
            <?php the_post_thumbnail( 'large' ); ?>
            <?php
            $stackwise_thumbnail_caption = wp_get_attachment_caption( get_post_thumbnail_id() );
            if ( $stackwise_thumbnail_caption ) :
                ?>
                <figcaption><?php echo wp_kses_post( $stackwise_thumbnail_caption ); ?></figcaption>
            <?php endif; ?>
        </figure>
    <?php endif; ?>

    <div class="entry-content">
        <?php
        the_content(
            sprintf(
                wp_kses(
                    /* translators: %s: Name of current post. Only visible to screen readers */
                    __( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'stackwise' ),
                    array(
                        'span' => array(
                            'class' => array(),
                        ),
                    )
                ),
                wp_kses_post( get_the_title() )
            )
        );

        wp_link_pages(
            array(
                'before'      => '<nav class="page-links" aria-label="' . esc_attr__( 'Post pages', 'stackwise' ) . '"><span class="page-links-title">' . esc_html__( 'Pages:', 'stackwise' ) . '</span>',
                'after'       => '</nav>',
                'link_before' => '<span class="page-link">',
                'link_after'  => '</span>',
            )
        );
        ?>
    </div><!-- .entry-content -->

    <footer class="entry-footer">
        <?php stackwise_entry_footer(); ?>
    </footer><!-- .entry-footer -->
</article><!-- #post-<?php the_ID(); ?> -->
