<?php
/**
 * Template part for displaying the experience timeline section on the homepage
 *
 * @package Stackwise
 * @since 1.0.0
 */

// Get customizer values
$section_title    = get_theme_mod( 'stackwise_experience_title', __( 'Experience', 'stackwise' ) );
$section_subtitle = get_theme_mod( 'stackwise_experience_subtitle', __( 'My professional journey', 'stackwise' ) );
$experience_items = get_theme_mod( 'stackwise_experience_items', stackwise_get_default_experience() );
?>

<section id="experience" class="sw-experience sw-section">
    <div class="sw-container">
        <header class="sw-section-header">
            <h2 class="sw-section-title"><?php echo esc_html( $section_title ); ?></h2>
            <?php if ( $section_subtitle ) : ?>
                <p class="sw-section-subtitle"><?php echo esc_html( $section_subtitle ); ?></p>
            <?php endif; ?>
        </header>

        <div class="sw-timeline">
            <?php
            $experiences = stackwise_parse_experience_items( $experience_items );
            foreach ( $experiences as $exp ) :
                ?>
                <div class="sw-timeline-item">
                    <span class="sw-timeline-date"><?php echo esc_html( $exp['date'] ); ?></span>
                    <h3 class="sw-timeline-title"><?php echo esc_html( $exp['title'] ); ?></h3>
                    <p class="sw-timeline-company"><?php echo esc_html( $exp['company'] ); ?></p>
                    <div class="sw-timeline-description">
                        <?php echo wp_kses_post( $exp['description'] ); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section><!-- #experience -->
