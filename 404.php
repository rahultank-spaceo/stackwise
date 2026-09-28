<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package Stackwise
 * @since 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main" role="main">
    <div class="sw-container">
        <section class="error-404 not-found">
            <header class="page-header">
                <div class="sw-error-code">
                    <span class="sw-terminal-prompt">&gt;</span> 404
                </div>
                <h1 class="page-title"><?php esc_html_e( 'Page Not Found', 'stackwise' ); ?></h1>
            </header><!-- .page-header -->

            <div class="page-content">
                <p><?php esc_html_e( 'Oops! The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.', 'stackwise' ); ?></p>

                <div class="sw-404-actions">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="sw-btn sw-btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                        <?php esc_html_e( 'Back to Home', 'stackwise' ); ?>
                    </a>
                </div>

                <div class="sw-404-search">
                    <p><?php esc_html_e( 'Or try searching:', 'stackwise' ); ?></p>
                    <?php get_search_form(); ?>
                </div>
            </div><!-- .page-content -->
        </section><!-- .error-404 -->
    </div><!-- .sw-container -->
</main><!-- #primary -->

<?php
get_footer();
