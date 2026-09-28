<?php
/**
 * Template part for displaying the contact section on the homepage
 *
 * @package Stackwise
 * @since 1.0.0
 */

// Get customizer values
$section_title    = get_theme_mod( 'stackwise_contact_title', __( 'Get In Touch', 'stackwise' ) );
$section_subtitle = get_theme_mod( 'stackwise_contact_subtitle', __( 'Let\'s work together', 'stackwise' ) );
$description      = get_theme_mod( 'stackwise_contact_description', __( 'I\'m currently available for freelance work and full-time positions. If you have a project in mind or just want to say hello, feel free to reach out!', 'stackwise' ) );
$email            = get_theme_mod( 'stackwise_contact_email', get_option( 'admin_email' ) );
$form_shortcode   = get_theme_mod( 'stackwise_contact_form_shortcode', '' );
?>

<section id="contact" class="sw-contact sw-section">
    <div class="sw-container">
        <header class="sw-section-header">
            <h2 class="sw-section-title"><?php echo esc_html( $section_title ); ?></h2>
            <?php if ( $section_subtitle ) : ?>
                <p class="sw-section-subtitle"><?php echo esc_html( $section_subtitle ); ?></p>
            <?php endif; ?>
        </header>

        <div class="sw-contact-content">
            <?php if ( $description ) : ?>
                <p class="sw-contact-description"><?php echo esc_html( $description ); ?></p>
            <?php endif; ?>

            <?php if ( $email ) : ?>
                <a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>" class="sw-contact-email sw-btn sw-btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                    <?php echo esc_html( antispambot( $email ) ); ?>
                </a>
            <?php endif; ?>

            <?php if ( $form_shortcode ) : ?>
                <div class="sw-contact-form">
                    <?php echo do_shortcode( $form_shortcode ); ?>
                </div>
            <?php endif; ?>

            <?php if ( stackwise_has_social_links() ) : ?>
                <div class="sw-social-links">
                    <?php stackwise_social_links(); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section><!-- #contact -->
