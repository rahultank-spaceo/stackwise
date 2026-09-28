<?php
/**
 * Stackwise Theme Customizer
 *
 * @package Stackwise
 * @since 1.0.0
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function stackwise_customize_register( $wp_customize ) {
    $wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
    $wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
    $wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

    if ( isset( $wp_customize->selective_refresh ) ) {
        $wp_customize->selective_refresh->add_partial(
            'blogname',
            array(
                'selector'        => '.site-title a',
                'render_callback' => 'stackwise_customize_partial_blogname',
            )
        );
        $wp_customize->selective_refresh->add_partial(
            'blogdescription',
            array(
                'selector'        => '.site-description',
                'render_callback' => 'stackwise_customize_partial_blogdescription',
            )
        );
    }

    /*
     * Theme Options Panel
     */
    $wp_customize->add_panel(
        'stackwise_theme_options',
        array(
            'title'       => __( 'Theme Options', 'stackwise' ),
            'description' => __( 'Customize the Stackwise theme settings.', 'stackwise' ),
            'priority'    => 130,
        )
    );

    /*
     * Colors Section
     */
    $wp_customize->add_section(
        'stackwise_colors',
        array(
            'title'    => __( 'Theme Colors', 'stackwise' ),
            'panel'    => 'stackwise_theme_options',
            'priority' => 10,
        )
    );

    // Accent Color
    $wp_customize->add_setting(
        'stackwise_accent_color',
        array(
            'default'           => '#58a6ff',
            'sanitize_callback' => 'sanitize_hex_color',
            'transport'         => 'postMessage',
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Color_Control(
            $wp_customize,
            'stackwise_accent_color',
            array(
                'label'   => __( 'Accent Color', 'stackwise' ),
                'section' => 'stackwise_colors',
            )
        )
    );

    /*
     * Hero Section
     */
    $wp_customize->add_section(
        'stackwise_hero_section',
        array(
            'title'    => __( 'Hero Section', 'stackwise' ),
            'panel'    => 'stackwise_theme_options',
            'priority' => 20,
        )
    );

    // Show Hero
    $wp_customize->add_setting(
        'stackwise_show_hero',
        array(
            'default'           => true,
            'sanitize_callback' => 'stackwise_sanitize_checkbox',
        )
    );

    $wp_customize->add_control(
        'stackwise_show_hero',
        array(
            'label'   => __( 'Show Hero Section', 'stackwise' ),
            'section' => 'stackwise_hero_section',
            'type'    => 'checkbox',
        )
    );

    // Hero Greeting
    $wp_customize->add_setting(
        'stackwise_hero_greeting',
        array(
            'default'           => __( 'Hello, I\'m', 'stackwise' ),
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'stackwise_hero_greeting',
        array(
            'label'   => __( 'Greeting Text', 'stackwise' ),
            'section' => 'stackwise_hero_section',
            'type'    => 'text',
        )
    );

    // Hero Name
    $wp_customize->add_setting(
        'stackwise_hero_name',
        array(
            'default'           => get_bloginfo( 'name' ),
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'stackwise_hero_name',
        array(
            'label'   => __( 'Your Name', 'stackwise' ),
            'section' => 'stackwise_hero_section',
            'type'    => 'text',
        )
    );

    // Hero Subtitle
    $wp_customize->add_setting(
        'stackwise_hero_subtitle',
        array(
            'default'           => __( 'Full Stack Developer', 'stackwise' ),
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'stackwise_hero_subtitle',
        array(
            'label'   => __( 'Subtitle / Job Title', 'stackwise' ),
            'section' => 'stackwise_hero_section',
            'type'    => 'text',
        )
    );

    // Enable Typing Effect
    $wp_customize->add_setting(
        'stackwise_hero_enable_typing',
        array(
            'default'           => true,
            'sanitize_callback' => 'stackwise_sanitize_checkbox',
        )
    );

    $wp_customize->add_control(
        'stackwise_hero_enable_typing',
        array(
            'label'       => __( 'Enable Typing Effect', 'stackwise' ),
            'section'     => 'stackwise_hero_section',
            'type'        => 'checkbox',
        )
    );

    // Typing Text
    $wp_customize->add_setting(
        'stackwise_hero_typing_text',
        array(
            'default'           => "Full Stack Developer\nFrontend Engineer\nBackend Developer\nUI/UX Enthusiast",
            'sanitize_callback' => 'sanitize_textarea_field',
        )
    );

    $wp_customize->add_control(
        'stackwise_hero_typing_text',
        array(
            'label'       => __( 'Typing Text (one per line)', 'stackwise' ),
            'section'     => 'stackwise_hero_section',
            'type'        => 'textarea',
            'description' => __( 'Enter each text on a new line.', 'stackwise' ),
        )
    );

    // Hero Description
    $wp_customize->add_setting(
        'stackwise_hero_description',
        array(
            'default'           => __( 'I build things for the web. Passionate about creating elegant solutions to complex problems.', 'stackwise' ),
            'sanitize_callback' => 'sanitize_textarea_field',
        )
    );

    $wp_customize->add_control(
        'stackwise_hero_description',
        array(
            'label'   => __( 'Description', 'stackwise' ),
            'section' => 'stackwise_hero_section',
            'type'    => 'textarea',
        )
    );

    // Primary Button Text
    $wp_customize->add_setting(
        'stackwise_hero_btn_primary_text',
        array(
            'default'           => __( 'View Projects', 'stackwise' ),
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'stackwise_hero_btn_primary_text',
        array(
            'label'   => __( 'Primary Button Text', 'stackwise' ),
            'section' => 'stackwise_hero_section',
            'type'    => 'text',
        )
    );

    // Primary Button URL
    $wp_customize->add_setting(
        'stackwise_hero_btn_primary_url',
        array(
            'default'           => '#projects',
            'sanitize_callback' => 'esc_url_raw',
        )
    );

    $wp_customize->add_control(
        'stackwise_hero_btn_primary_url',
        array(
            'label'   => __( 'Primary Button URL', 'stackwise' ),
            'section' => 'stackwise_hero_section',
            'type'    => 'url',
        )
    );

    // Secondary Button Text
    $wp_customize->add_setting(
        'stackwise_hero_btn_secondary_text',
        array(
            'default'           => __( 'Download CV', 'stackwise' ),
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'stackwise_hero_btn_secondary_text',
        array(
            'label'   => __( 'Secondary Button Text', 'stackwise' ),
            'section' => 'stackwise_hero_section',
            'type'    => 'text',
        )
    );

    // Secondary Button URL
    $wp_customize->add_setting(
        'stackwise_hero_btn_secondary_url',
        array(
            'default'           => '#',
            'sanitize_callback' => 'esc_url_raw',
        )
    );

    $wp_customize->add_control(
        'stackwise_hero_btn_secondary_url',
        array(
            'label'   => __( 'Secondary Button URL', 'stackwise' ),
            'section' => 'stackwise_hero_section',
            'type'    => 'url',
        )
    );

    /*
     * Tech Stack Section
     */
    $wp_customize->add_section(
        'stackwise_tech_section',
        array(
            'title'    => __( 'Tech Stack Section', 'stackwise' ),
            'panel'    => 'stackwise_theme_options',
            'priority' => 30,
        )
    );

    // Show Tech Stack
    $wp_customize->add_setting(
        'stackwise_show_tech_stack',
        array(
            'default'           => true,
            'sanitize_callback' => 'stackwise_sanitize_checkbox',
        )
    );

    $wp_customize->add_control(
        'stackwise_show_tech_stack',
        array(
            'label'   => __( 'Show Tech Stack Section', 'stackwise' ),
            'section' => 'stackwise_tech_section',
            'type'    => 'checkbox',
        )
    );

    // Tech Stack Title
    $wp_customize->add_setting(
        'stackwise_tech_title',
        array(
            'default'           => __( 'Tech Stack', 'stackwise' ),
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'stackwise_tech_title',
        array(
            'label'   => __( 'Section Title', 'stackwise' ),
            'section' => 'stackwise_tech_section',
            'type'    => 'text',
        )
    );

    // Tech Stack Subtitle
    $wp_customize->add_setting(
        'stackwise_tech_subtitle',
        array(
            'default'           => __( 'Technologies I work with', 'stackwise' ),
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'stackwise_tech_subtitle',
        array(
            'label'   => __( 'Section Subtitle', 'stackwise' ),
            'section' => 'stackwise_tech_section',
            'type'    => 'text',
        )
    );

    // Tech Items
    $wp_customize->add_setting(
        'stackwise_tech_items',
        array(
            'default'           => stackwise_get_default_tech_stack(),
            'sanitize_callback' => 'sanitize_textarea_field',
        )
    );

    $wp_customize->add_control(
        'stackwise_tech_items',
        array(
            'label'       => __( 'Technologies (one per line)', 'stackwise' ),
            'section'     => 'stackwise_tech_section',
            'type'        => 'textarea',
            'description' => __( 'Enter technology names, one per line. Supported: javascript, typescript, react, vue, angular, nodejs, php, python, java, go, rust, html, css, sass, tailwind, bootstrap, mysql, postgresql, mongodb, redis, docker, kubernetes, aws, git, linux, wordpress, laravel, django, nextjs, graphql', 'stackwise' ),
        )
    );

    /*
     * Projects Section
     */
    $wp_customize->add_section(
        'stackwise_projects_section',
        array(
            'title'    => __( 'Projects Section', 'stackwise' ),
            'panel'    => 'stackwise_theme_options',
            'priority' => 40,
        )
    );

    // Show Projects
    $wp_customize->add_setting(
        'stackwise_show_projects',
        array(
            'default'           => true,
            'sanitize_callback' => 'stackwise_sanitize_checkbox',
        )
    );

    $wp_customize->add_control(
        'stackwise_show_projects',
        array(
            'label'   => __( 'Show Projects Section', 'stackwise' ),
            'section' => 'stackwise_projects_section',
            'type'    => 'checkbox',
        )
    );

    // Projects Title
    $wp_customize->add_setting(
        'stackwise_projects_title',
        array(
            'default'           => __( 'Featured Projects', 'stackwise' ),
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'stackwise_projects_title',
        array(
            'label'   => __( 'Section Title', 'stackwise' ),
            'section' => 'stackwise_projects_section',
            'type'    => 'text',
        )
    );

    // Projects Subtitle
    $wp_customize->add_setting(
        'stackwise_projects_subtitle',
        array(
            'default'           => __( 'Some things I\'ve built', 'stackwise' ),
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'stackwise_projects_subtitle',
        array(
            'label'   => __( 'Section Subtitle', 'stackwise' ),
            'section' => 'stackwise_projects_section',
            'type'    => 'text',
        )
    );

    // Project Category
    $wp_customize->add_setting(
        'stackwise_project_category',
        array(
            'default'           => 'portfolio',
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'stackwise_project_category',
        array(
            'label'       => __( 'Project Category Slug', 'stackwise' ),
            'section'     => 'stackwise_projects_section',
            'type'        => 'text',
            'description' => __( 'Enter the category slug for projects (e.g., "portfolio"). Posts in this category will be displayed as projects.', 'stackwise' ),
        )
    );

    // Projects Count
    $wp_customize->add_setting(
        'stackwise_projects_count',
        array(
            'default'           => 6,
            'sanitize_callback' => 'absint',
        )
    );

    $wp_customize->add_control(
        'stackwise_projects_count',
        array(
            'label'   => __( 'Number of Projects', 'stackwise' ),
            'section' => 'stackwise_projects_section',
            'type'    => 'number',
            'input_attrs' => array(
                'min' => 1,
                'max' => 12,
            ),
        )
    );

    /*
     * Experience Section
     */
    $wp_customize->add_section(
        'stackwise_experience_section',
        array(
            'title'    => __( 'Experience Section', 'stackwise' ),
            'panel'    => 'stackwise_theme_options',
            'priority' => 50,
        )
    );

    // Show Experience
    $wp_customize->add_setting(
        'stackwise_show_experience',
        array(
            'default'           => true,
            'sanitize_callback' => 'stackwise_sanitize_checkbox',
        )
    );

    $wp_customize->add_control(
        'stackwise_show_experience',
        array(
            'label'   => __( 'Show Experience Section', 'stackwise' ),
            'section' => 'stackwise_experience_section',
            'type'    => 'checkbox',
        )
    );

    // Experience Title
    $wp_customize->add_setting(
        'stackwise_experience_title',
        array(
            'default'           => __( 'Experience', 'stackwise' ),
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'stackwise_experience_title',
        array(
            'label'   => __( 'Section Title', 'stackwise' ),
            'section' => 'stackwise_experience_section',
            'type'    => 'text',
        )
    );

    // Experience Subtitle
    $wp_customize->add_setting(
        'stackwise_experience_subtitle',
        array(
            'default'           => __( 'My professional journey', 'stackwise' ),
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'stackwise_experience_subtitle',
        array(
            'label'   => __( 'Section Subtitle', 'stackwise' ),
            'section' => 'stackwise_experience_section',
            'type'    => 'text',
        )
    );

    // Experience Items
    $wp_customize->add_setting(
        'stackwise_experience_items',
        array(
            'default'           => stackwise_get_default_experience(),
            'sanitize_callback' => 'wp_kses_post',
        )
    );

    $wp_customize->add_control(
        'stackwise_experience_items',
        array(
            'label'       => __( 'Experience Items', 'stackwise' ),
            'section'     => 'stackwise_experience_section',
            'type'        => 'textarea',
            'description' => __( 'Format: Date | Title | Company | Description. Separate each entry with a new line. Example: 2023 - Present | Senior Developer | Tech Corp | Leading development team.', 'stackwise' ),
        )
    );

    /*
     * Blog Section
     */
    $wp_customize->add_section(
        'stackwise_blog_section',
        array(
            'title'    => __( 'Blog Section', 'stackwise' ),
            'panel'    => 'stackwise_theme_options',
            'priority' => 60,
        )
    );

    // Show Blog
    $wp_customize->add_setting(
        'stackwise_show_blog',
        array(
            'default'           => true,
            'sanitize_callback' => 'stackwise_sanitize_checkbox',
        )
    );

    $wp_customize->add_control(
        'stackwise_show_blog',
        array(
            'label'   => __( 'Show Blog Section', 'stackwise' ),
            'section' => 'stackwise_blog_section',
            'type'    => 'checkbox',
        )
    );

    // Blog Title
    $wp_customize->add_setting(
        'stackwise_blog_title',
        array(
            'default'           => __( 'Latest Articles', 'stackwise' ),
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'stackwise_blog_title',
        array(
            'label'   => __( 'Section Title', 'stackwise' ),
            'section' => 'stackwise_blog_section',
            'type'    => 'text',
        )
    );

    // Blog Subtitle
    $wp_customize->add_setting(
        'stackwise_blog_subtitle',
        array(
            'default'           => __( 'Thoughts, tutorials, and insights', 'stackwise' ),
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'stackwise_blog_subtitle',
        array(
            'label'   => __( 'Section Subtitle', 'stackwise' ),
            'section' => 'stackwise_blog_section',
            'type'    => 'text',
        )
    );

    // Blog Posts Count
    $wp_customize->add_setting(
        'stackwise_blog_posts_count',
        array(
            'default'           => 3,
            'sanitize_callback' => 'absint',
        )
    );

    $wp_customize->add_control(
        'stackwise_blog_posts_count',
        array(
            'label'   => __( 'Number of Posts', 'stackwise' ),
            'section' => 'stackwise_blog_section',
            'type'    => 'number',
            'input_attrs' => array(
                'min' => 1,
                'max' => 6,
            ),
        )
    );

    /*
     * Contact Section
     */
    $wp_customize->add_section(
        'stackwise_contact_section',
        array(
            'title'    => __( 'Contact Section', 'stackwise' ),
            'panel'    => 'stackwise_theme_options',
            'priority' => 70,
        )
    );

    // Show Contact
    $wp_customize->add_setting(
        'stackwise_show_contact',
        array(
            'default'           => true,
            'sanitize_callback' => 'stackwise_sanitize_checkbox',
        )
    );

    $wp_customize->add_control(
        'stackwise_show_contact',
        array(
            'label'   => __( 'Show Contact Section', 'stackwise' ),
            'section' => 'stackwise_contact_section',
            'type'    => 'checkbox',
        )
    );

    // Contact Title
    $wp_customize->add_setting(
        'stackwise_contact_title',
        array(
            'default'           => __( 'Get In Touch', 'stackwise' ),
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'stackwise_contact_title',
        array(
            'label'   => __( 'Section Title', 'stackwise' ),
            'section' => 'stackwise_contact_section',
            'type'    => 'text',
        )
    );

    // Contact Subtitle
    $wp_customize->add_setting(
        'stackwise_contact_subtitle',
        array(
            'default'           => __( 'Let\'s work together', 'stackwise' ),
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'stackwise_contact_subtitle',
        array(
            'label'   => __( 'Section Subtitle', 'stackwise' ),
            'section' => 'stackwise_contact_section',
            'type'    => 'text',
        )
    );

    // Contact Description
    $wp_customize->add_setting(
        'stackwise_contact_description',
        array(
            'default'           => __( 'I\'m currently available for freelance work and full-time positions. If you have a project in mind or just want to say hello, feel free to reach out!', 'stackwise' ),
            'sanitize_callback' => 'sanitize_textarea_field',
        )
    );

    $wp_customize->add_control(
        'stackwise_contact_description',
        array(
            'label'   => __( 'Description', 'stackwise' ),
            'section' => 'stackwise_contact_section',
            'type'    => 'textarea',
        )
    );

    // Contact Email
    $wp_customize->add_setting(
        'stackwise_contact_email',
        array(
            'default'           => get_option( 'admin_email' ),
            'sanitize_callback' => 'sanitize_email',
        )
    );

    $wp_customize->add_control(
        'stackwise_contact_email',
        array(
            'label'   => __( 'Email Address', 'stackwise' ),
            'section' => 'stackwise_contact_section',
            'type'    => 'email',
        )
    );

    // Contact Form Shortcode
    $wp_customize->add_setting(
        'stackwise_contact_form_shortcode',
        array(
            'default'           => '',
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'stackwise_contact_form_shortcode',
        array(
            'label'       => __( 'Contact Form Shortcode', 'stackwise' ),
            'section'     => 'stackwise_contact_section',
            'type'        => 'text',
            'description' => __( 'Enter shortcode from Contact Form 7, WPForms, etc.', 'stackwise' ),
        )
    );

    /*
     * Social Links Section
     */
    $wp_customize->add_section(
        'stackwise_social_section',
        array(
            'title'    => __( 'Social Links', 'stackwise' ),
            'panel'    => 'stackwise_theme_options',
            'priority' => 80,
        )
    );

    $social_links = array(
        'github'    => __( 'GitHub URL', 'stackwise' ),
        'linkedin'  => __( 'LinkedIn URL', 'stackwise' ),
        'twitter'   => __( 'Twitter/X URL', 'stackwise' ),
        'instagram' => __( 'Instagram URL', 'stackwise' ),
        'youtube'   => __( 'YouTube URL', 'stackwise' ),
        'devto'     => __( 'Dev.to URL', 'stackwise' ),
        'codepen'   => __( 'CodePen URL', 'stackwise' ),
        'dribbble'  => __( 'Dribbble URL', 'stackwise' ),
    );

    foreach ( $social_links as $key => $label ) {
        $wp_customize->add_setting(
            'stackwise_social_' . $key,
            array(
                'default'           => '',
                'sanitize_callback' => 'esc_url_raw',
            )
        );

        $wp_customize->add_control(
            'stackwise_social_' . $key,
            array(
                'label'   => $label,
                'section' => 'stackwise_social_section',
                'type'    => 'url',
            )
        );
    }
}
add_action( 'customize_register', 'stackwise_customize_register' );

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function stackwise_customize_partial_blogname() {
    bloginfo( 'name' );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function stackwise_customize_partial_blogdescription() {
    bloginfo( 'description' );
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function stackwise_customize_preview_js() {
    wp_enqueue_script(
        'stackwise-customizer',
        get_template_directory_uri() . '/assets/js/customizer.js',
        array( 'customize-preview' ),
        STACKWISE_VERSION,
        true
    );
}
add_action( 'customize_preview_init', 'stackwise_customize_preview_js' );

/**
 * Sanitize checkbox values.
 *
 * @param bool $checked Whether the checkbox is checked.
 * @return bool
 */
function stackwise_sanitize_checkbox( $checked ) {
    return ( ( isset( $checked ) && true === $checked ) ? true : false );
}

/**
 * Get default tech stack.
 *
 * @return string Default tech stack items.
 */
function stackwise_get_default_tech_stack() {
    return "JavaScript\nTypeScript\nReact\nNode.js\nPHP\nWordPress\nMySQL\nGit\nDocker\nAWS";
}

/**
 * Get default experience items.
 *
 * @return string Default experience items.
 */
function stackwise_get_default_experience() {
    return "2023 - Present | Senior Developer | Tech Company | Leading development of web applications and mentoring junior developers.\n2021 - 2023 | Full Stack Developer | Digital Agency | Built custom WordPress themes and React applications for clients.\n2019 - 2021 | Junior Developer | Startup Inc | Developed features for SaaS platform using PHP and JavaScript.";
}
