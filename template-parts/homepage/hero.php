<?php
/**
 * Template part for displaying the hero section on the homepage
 *
 * @package Stackwise
 * @since 1.0.0
 */

// Get customizer values
$stackwise_greeting    = get_theme_mod( 'stackwise_hero_greeting', __( 'Hello, I\'m', 'stackwise' ) );
$stackwise_name        = get_theme_mod( 'stackwise_hero_name', get_bloginfo( 'name' ) );
$stackwise_subtitle    = get_theme_mod( 'stackwise_hero_subtitle', __( 'Full Stack Developer', 'stackwise' ) );
$stackwise_description = get_theme_mod( 'stackwise_hero_description', __( 'I build things for the web. Passionate about creating elegant solutions to complex problems.', 'stackwise' ) );
$stackwise_btn_primary_text = get_theme_mod( 'stackwise_hero_btn_primary_text', __( 'Read the Blog', 'stackwise' ) );
$stackwise_btn_primary_url  = get_theme_mod( 'stackwise_hero_btn_primary_url', '' );
$stackwise_btn_secondary_text = get_theme_mod( 'stackwise_hero_btn_secondary_text', __( 'Download CV', 'stackwise' ) );
$stackwise_btn_secondary_url  = get_theme_mod( 'stackwise_hero_btn_secondary_url', '' );

// Without a custom URL, the primary button links to the posts page.
if ( ! $stackwise_btn_primary_url ) {
	$stackwise_posts_page      = (int) get_option( 'page_for_posts' );
	$stackwise_btn_primary_url = $stackwise_posts_page ? get_permalink( $stackwise_posts_page ) : home_url( '/' );
}
$stackwise_enable_typing = get_theme_mod( 'stackwise_hero_enable_typing', true );
?>

<section id="hero" class="sw-hero sw-section<?php echo has_header_image() ? ' has-hero-image' : ''; ?>">
    <div class="sw-container">
        <div class="sw-hero-layout">
        <div class="sw-hero-content">
            <?php if ( $stackwise_greeting ) : ?>
                <span class="sw-hero-greeting"><?php echo esc_html( $stackwise_greeting ); ?></span>
            <?php endif; ?>

            <h1 class="sw-hero-title">
                <?php echo esc_html( $stackwise_name ); ?><span class="highlight">_</span>
            </h1>

            <?php if ( $stackwise_subtitle ) : ?>
                <p class="sw-hero-subtitle">
                    <span class="sw-terminal-prompt">&gt;</span>
                    <?php if ( $stackwise_enable_typing ) : ?>
                        <span class="sw-typing-text" id="typing-text" data-typing="true"></span>
                    <?php else : ?>
                        <?php echo esc_html( $stackwise_subtitle ); ?>
                    <?php endif; ?>
                </p>
            <?php endif; ?>

            <?php if ( $stackwise_description ) : ?>
                <p class="sw-hero-description">
                    <?php echo esc_html( $stackwise_description ); ?>
                </p>
            <?php endif; ?>

            <div class="sw-hero-cta">
                <?php if ( $stackwise_btn_primary_text && $stackwise_btn_primary_url ) : ?>
                    <a href="<?php echo esc_url( $stackwise_btn_primary_url ); ?>" class="sw-btn sw-btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                        </svg>
                        <?php echo esc_html( $stackwise_btn_primary_text ); ?>
                    </a>
                <?php endif; ?>

                <?php if ( $stackwise_btn_secondary_text && $stackwise_btn_secondary_url ) : ?>
                    <a href="<?php echo esc_url( $stackwise_btn_secondary_url ); ?>" class="sw-btn sw-btn-secondary">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" y1="15" x2="12" y2="3"></line>
                        </svg>
                        <?php echo esc_html( $stackwise_btn_secondary_text ); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <?php if ( has_header_image() ) : ?>
            <div class="sw-hero-media">
                <?php the_header_image_tag( array( 'class' => 'sw-hero-image', 'sizes' => '(min-width: 1024px) 40vw, 100vw' ) ); ?>
            </div>
        <?php else : ?>
            <?php
            // Decorative code window built from the hero settings above. Hidden from assistive technology.
            $stackwise_site_host = wp_parse_url( home_url( '/' ), PHP_URL_HOST );
            ?>
            <div class="sw-hero-code" aria-hidden="true">
                <div class="sw-hero-code-bar">
                    <span class="sw-dot"></span><span class="sw-dot"></span><span class="sw-dot"></span>
                    <span class="sw-hero-code-file">about.js</span>
                </div>
<pre class="sw-hero-code-body"><code><span class="sw-code-key">const</span> developer = {
  name: <span class="sw-code-string">'<?php echo esc_html( $stackwise_name ); ?>'</span>,
  role: <span class="sw-code-string">'<?php echo esc_html( $stackwise_subtitle ); ?>'</span>,
  site: <span class="sw-code-string">'<?php echo esc_html( $stackwise_site_host ); ?>'</span>,
};</code></pre>
            </div>
        <?php endif; ?>
        </div><!-- .sw-hero-layout -->
    </div>
</section><!-- #hero -->
