<?php
/**
 * Template part for displaying the tech stack section on the homepage
 *
 * @package Stackwise
 * @since 1.0.0
 */

// Get customizer values
$section_title    = get_theme_mod( 'stackwise_tech_title', __( 'Tech Stack', 'stackwise' ) );
$section_subtitle = get_theme_mod( 'stackwise_tech_subtitle', __( 'Technologies I work with', 'stackwise' ) );
$tech_items       = get_theme_mod( 'stackwise_tech_items', stackwise_get_default_tech_stack() );
?>

<section id="tech-stack" class="sw-tech-stack sw-section">
    <div class="sw-container">
        <header class="sw-section-header">
            <h2 class="sw-section-title"><?php echo esc_html( $section_title ); ?></h2>
            <?php if ( $section_subtitle ) : ?>
                <p class="sw-section-subtitle"><?php echo esc_html( $section_subtitle ); ?></p>
            <?php endif; ?>
        </header>

        <div class="sw-tech-grid">
            <?php
            $tech_array = stackwise_parse_tech_items( $tech_items );
            foreach ( $tech_array as $tech ) :
                ?>
                <div class="sw-tech-item">
                    <?php echo stackwise_get_tech_icon( $tech['slug'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <span><?php echo esc_html( $tech['name'] ); ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section><!-- #tech-stack -->
