<?php
/**
 * Template Name: Contact
 * Template Post Type: page
 *
 * A page layout with the page content (add a contact form block from any form
 * plugin here) next to a card with the email address, location and social
 * links set in the Customizer. The theme does not provide a form itself.
 *
 * @package Stackwise
 * @since 1.2.0
 */

get_header();

$stackwise_contact_email    = sanitize_email( get_theme_mod( 'stackwise_fp_contact_email', '' ) );
$stackwise_contact_location = get_theme_mod( 'stackwise_contact_location', '' );
$stackwise_has_card         = $stackwise_contact_email || $stackwise_contact_location || stackwise_has_social_links();
?>

<main id="primary" class="site-main" role="main">
    <div class="sw-container">
        <?php
        while ( have_posts() ) :
            the_post();
            ?>
            <div class="sw-contact-layout<?php echo $stackwise_has_card ? ' has-card' : ''; ?>">
                <article id="post-<?php the_ID(); ?>" <?php post_class( 'sw-contact-main' ); ?>>
                    <header class="entry-header">
                        <p class="sw-fp-label"><?php esc_html_e( 'Contact', 'stackwise' ); ?></p>
                        <h1 class="entry-title"><?php echo wp_kses_post( stackwise_get_title() ); ?></h1>
                    </header>

                    <div class="entry-content">
                        <?php
                        the_content();

                        wp_link_pages(
                            array(
                                'before'      => '<nav class="page-links" aria-label="' . esc_attr__( 'Page sections', 'stackwise' ) . '"><span class="page-links-title">' . esc_html__( 'Pages:', 'stackwise' ) . '</span>',
                                'after'       => '</nav>',
                                'link_before' => '<span class="page-link">',
                                'link_after'  => '</span>',
                            )
                        );
                        ?>
                    </div>

                    <?php if ( get_edit_post_link() ) : ?>
                        <footer class="entry-footer">
                            <?php
                            edit_post_link(
                                sprintf(
                                    /* translators: %s: page title, only visible to screen readers. */
                                    esc_html__( 'Edit %s', 'stackwise' ),
                                    '<span class="screen-reader-text">' . esc_html( get_the_title() ) . '</span>'
                                ),
                                '<span class="edit-link">',
                                '</span>'
                            );
                            ?>
                        </footer>
                    <?php endif; ?>
                </article>

                <?php if ( $stackwise_has_card ) : ?>
                    <aside class="sw-contact-card" aria-labelledby="sw-contact-card-title">
                        <h2 id="sw-contact-card-title" class="sw-contact-card-title"><?php esc_html_e( 'Contact details', 'stackwise' ); ?></h2>

                        <dl class="sw-contact-list">
                            <?php if ( $stackwise_contact_email ) : ?>
                                <div class="sw-contact-item">
                                    <dt><?php esc_html_e( 'Email', 'stackwise' ); ?></dt>
                                    <dd>
                                        <a href="<?php echo esc_url( 'mailto:' . antispambot( $stackwise_contact_email ) ); ?>"><?php echo esc_html( antispambot( $stackwise_contact_email ) ); ?></a>
                                    </dd>
                                </div>
                            <?php endif; ?>

                            <?php if ( $stackwise_contact_location ) : ?>
                                <div class="sw-contact-item">
                                    <dt><?php esc_html_e( 'Location', 'stackwise' ); ?></dt>
                                    <dd><?php echo esc_html( $stackwise_contact_location ); ?></dd>
                                </div>
                            <?php endif; ?>
                        </dl>

                        <?php if ( stackwise_has_social_links() ) : ?>
                            <div class="sw-contact-social">
                                <p class="sw-contact-social-label"><?php esc_html_e( 'Elsewhere', 'stackwise' ); ?></p>
                                <?php stackwise_social_links(); ?>
                            </div>
                        <?php endif; ?>
                    </aside>
                <?php endif; ?>
            </div><!-- .sw-contact-layout -->

            <?php
            if ( comments_open() || get_comments_number() ) :
                echo '<div class="sw-singular">';
                comments_template();
                echo '</div>';
            endif;
        endwhile;
        ?>
    </div><!-- .sw-container -->
</main><!-- #primary -->

<?php
get_footer();
