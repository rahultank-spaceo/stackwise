<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Stackwise
 * @since 1.0.0
 */

?>

    </div><!-- #content -->

    <footer id="colophon" class="site-footer" role="contentinfo">
        <div class="sw-container">
            <?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
                <div class="sw-footer-widgets">
                    <?php dynamic_sidebar( 'footer-1' ); ?>
                </div><!-- .sw-footer-widgets -->
            <?php endif; ?>

            <div class="sw-footer-content">
                <div class="sw-footer-top">
                    <div class="sw-footer-brand">
                        <p class="sw-footer-site-title">
                            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
                        </p>
                        <?php
                        $stackwise_footer_tagline = get_bloginfo( 'description', 'display' );
                        if ( $stackwise_footer_tagline ) :
                            ?>
                            <p class="sw-footer-tagline"><?php echo esc_html( $stackwise_footer_tagline ); ?></p>
                        <?php endif; ?>
                    </div>

                    <?php if ( has_nav_menu( 'footer' ) ) : ?>
                        <nav class="sw-footer-nav" aria-label="<?php esc_attr_e( 'Footer Menu', 'stackwise' ); ?>">
                            <?php
                            wp_nav_menu(
                                array(
                                    'theme_location' => 'footer',
                                    'menu_class'     => 'sw-footer-menu',
                                    'container'      => false,
                                    'depth'          => 1,
                                )
                            );
                            ?>
                        </nav>
                    <?php endif; ?>

                    <?php if ( stackwise_has_social_links() ) : ?>
                        <div class="sw-footer-social">
                            <?php stackwise_social_links(); ?>
                        </div>
                    <?php endif; ?>
                </div><!-- .sw-footer-top -->

                <div class="sw-footer-bottom">
                    <div class="sw-footer-copyright">
                        <?php
                        printf(
                            /* translators: %1$s: current year, %2$s: site name */
                            esc_html__( '© %1$s %2$s. All rights reserved.', 'stackwise' ),
                            esc_html( date_i18n( 'Y' ) ),
                            esc_html( get_bloginfo( 'name' ) )
                        );
                        ?>
                    </div>

                    <div class="sw-footer-credit">
                        <?php
                        printf(
                            /* translators: %1$s: Theme name link, %2$s: WordPress link */
                            esc_html__( 'Theme: %1$s | Powered by %2$s', 'stackwise' ),
                            '<a href="' . esc_url( 'https://profiles.wordpress.org/rahultank/' ) . '">Stackwise</a>',
                            '<a href="' . esc_url( 'https://wordpress.org/' ) . '">' . esc_html__( 'WordPress', 'stackwise' ) . '</a>'
                        );
                        ?>
                    </div>
                </div><!-- .sw-footer-bottom -->
            </div><!-- .sw-footer-content -->
        </div><!-- .sw-container -->
    </footer><!-- #colophon -->

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
