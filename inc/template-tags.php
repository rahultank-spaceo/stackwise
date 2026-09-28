<?php
/**
 * Custom template tags for this theme
 *
 * @package Stackwise
 * @since 1.0.0
 */

if ( ! function_exists( 'stackwise_posted_on' ) ) :
    /**
     * Prints HTML with meta information for the current post-date/time.
     */
    function stackwise_posted_on() {
        $time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
        if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
            $time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
        }

        $time_string = sprintf(
            $time_string,
            esc_attr( get_the_date( DATE_W3C ) ),
            esc_html( get_the_date() ),
            esc_attr( get_the_modified_date( DATE_W3C ) ),
            esc_html( get_the_modified_date() )
        );

        printf(
            '<span class="posted-on">%s</span>',
            $time_string // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        );
    }
endif;

if ( ! function_exists( 'stackwise_posted_by' ) ) :
    /**
     * Prints HTML with meta information for the current author.
     */
    function stackwise_posted_by() {
        printf(
            '<span class="byline"><span class="author vcard"><a class="url fn n" href="%1$s">%2$s</a></span></span>',
            esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ),
            esc_html( get_the_author() )
        );
    }
endif;

if ( ! function_exists( 'stackwise_entry_footer' ) ) :
    /**
     * Prints HTML with meta information for the categories, tags and comments.
     */
    function stackwise_entry_footer() {
        // Tags for posts. Categories are shown in the single post header.
        if ( 'post' === get_post_type() ) {
            $tags = get_the_tags();
            if ( $tags ) {
                echo '<div class="tags-links"><span class="screen-reader-text">' . esc_html__( 'Tags:', 'stackwise' ) . '</span>';
                foreach ( $tags as $tag ) {
                    printf(
                        '<a class="sw-tag" href="%1$s" rel="tag">#%2$s</a>',
                        esc_url( get_tag_link( $tag ) ),
                        esc_html( $tag->name )
                    );
                }
                echo '</div>';
            }
        }

        if ( ! is_single() && ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
            echo '<span class="comments-link">';
            comments_popup_link(
                sprintf(
                    wp_kses(
                        /* translators: %s: post title */
                        __( 'Leave a Comment<span class="screen-reader-text"> on %s</span>', 'stackwise' ),
                        array(
                            'span' => array(
                                'class' => array(),
                            ),
                        )
                    ),
                    wp_kses_post( get_the_title() )
                )
            );
            echo '</span>';
        }

        edit_post_link(
            sprintf(
                wp_kses(
                    /* translators: %s: Name of current post. Only visible to screen readers */
                    __( 'Edit <span class="screen-reader-text">%s</span>', 'stackwise' ),
                    array(
                        'span' => array(
                            'class' => array(),
                        ),
                    )
                ),
                wp_kses_post( get_the_title() )
            ),
            '<span class="edit-link">',
            '</span>'
        );
    }
endif;

if ( ! function_exists( 'stackwise_entry_categories' ) ) :
    /**
     * Prints the post's categories as links, for the single post header.
     */
    function stackwise_entry_categories() {
        if ( 'post' !== get_post_type() ) {
            return;
        }

        $categories = get_the_category();
        if ( empty( $categories ) ) {
            return;
        }

        echo '<div class="entry-categories">';
        foreach ( $categories as $category ) {
            printf(
                '<a class="sw-blog-category" href="%1$s">%2$s</a>',
                esc_url( get_category_link( $category ) ),
                esc_html( $category->name )
            );
        }
        echo '</div>';
    }
endif;

if ( ! function_exists( 'stackwise_author_box' ) ) :
    /**
     * Prints an author box below single posts when the author has a biography.
     */
    function stackwise_author_box() {
        if ( 'post' !== get_post_type() ) {
            return;
        }

        $author_id   = (int) get_the_author_meta( 'ID' );
        $description = get_the_author_meta( 'description', $author_id );

        if ( ! $description ) {
            return;
        }
        ?>
        <section class="sw-author-box" aria-label="<?php esc_attr_e( 'About the author', 'stackwise' ); ?>">
            <?php echo get_avatar( $author_id, 72, '', '', array( 'class' => 'sw-author-avatar' ) ); ?>
            <div class="sw-author-body">
                <p class="sw-author-label"><?php esc_html_e( 'Written by', 'stackwise' ); ?></p>
                <h2 class="sw-author-name"><?php echo esc_html( get_the_author_meta( 'display_name', $author_id ) ); ?></h2>
                <div class="sw-author-bio"><?php echo wp_kses_post( wpautop( $description ) ); ?></div>
                <a class="sw-author-link" href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>">
                    <?php
                    /* translators: %s: author name. */
                    echo esc_html( sprintf( __( 'View all posts by %s', 'stackwise' ), get_the_author_meta( 'display_name', $author_id ) ) );
                    ?>
                </a>
            </div>
        </section>
        <?php
    }
endif;

if ( ! function_exists( 'stackwise_get_reading_time' ) ) :
    /**
     * Calculate reading time for a post.
     *
     * @return string Reading time string.
     */
    function stackwise_get_reading_time() {
        $content    = get_post_field( 'post_content', get_the_ID() );
        $word_count = str_word_count( wp_strip_all_tags( $content ) );
        $reading_time = ceil( $word_count / 200 ); // Average reading speed

        if ( $reading_time < 1 ) {
            $reading_time = 1;
        }

        /* translators: %d: number of minutes */
        return sprintf( _n( '%d min read', '%d min read', $reading_time, 'stackwise' ), $reading_time );
    }
endif;

if ( ! function_exists( 'stackwise_has_social_links' ) ) :
    /**
     * Check if any social links are set.
     *
     * @return bool Whether any social links are set.
     */
    function stackwise_has_social_links() {
        $social_keys = array( 'github', 'linkedin', 'twitter', 'instagram', 'youtube', 'devto', 'codepen', 'dribbble' );

        foreach ( $social_keys as $key ) {
            if ( get_theme_mod( 'stackwise_social_' . $key ) ) {
                return true;
            }
        }

        return false;
    }
endif;

if ( ! function_exists( 'stackwise_social_links' ) ) :
    /**
     * Display social links.
     */
    function stackwise_social_links() {
        $social_links = array(
            'github'    => array(
                'label' => __( 'GitHub', 'stackwise' ),
                'icon'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"></path></svg>',
            ),
            'linkedin'  => array(
                'label' => __( 'LinkedIn', 'stackwise' ),
                'icon'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>',
            ),
            'twitter'   => array(
                'label' => __( 'Twitter', 'stackwise' ),
                'icon'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4l11.733 16h4.267l-11.733 -16z"></path><path d="M4 20l6.768 -6.768m2.46 -2.46l6.772 -6.772"></path></svg>',
            ),
            'instagram' => array(
                'label' => __( 'Instagram', 'stackwise' ),
                'icon'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>',
            ),
            'youtube'   => array(
                'label' => __( 'YouTube', 'stackwise' ),
                'icon'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"></path><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"></polygon></svg>',
            ),
            'devto'     => array(
                'label' => __( 'Dev.to', 'stackwise' ),
                'icon'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M7.42 10.05c-.18-.16-.46-.23-.84-.23H6v4.36h.58c.37 0 .65-.08.84-.23.21-.17.31-.45.31-.87v-2.15c0-.43-.1-.71-.31-.88zM20.57 3H3.43C2.64 3 2 3.64 2 4.43v15.14c0 .79.64 1.43 1.43 1.43h17.14c.79 0 1.43-.64 1.43-1.43V4.43c0-.79-.64-1.43-1.43-1.43zM8.93 14.27c0 .9-.56 2.27-2.34 2.27H4.68V7.46h1.98c1.67 0 2.27 1.3 2.27 2.23v4.58zm4.09-4.2H10.9v1.81h1.29v1.4H10.9v1.81h2.12v1.4H10.2a.66.66 0 01-.66-.66V8.12c0-.36.3-.66.66-.66h2.82v1.4h-.01zm5.69 5.54c-.55 1.2-1.27 1.38-2.06 1.38-.79 0-1.49-.44-1.86-1.38l-1.62-6.14h1.62l1.11 4.81 1.11-4.81h1.6l-1.62 6.14h.72z"/></svg>',
            ),
            'codepen'   => array(
                'label' => __( 'CodePen', 'stackwise' ),
                'icon'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 22 8.5 22 15.5 12 22 2 15.5 2 8.5 12 2"></polygon><line x1="12" y1="22" x2="12" y2="15.5"></line><polyline points="22 8.5 12 15.5 2 8.5"></polyline><polyline points="2 15.5 12 8.5 22 15.5"></polyline><line x1="12" y1="2" x2="12" y2="8.5"></line></svg>',
            ),
            'dribbble'  => array(
                'label' => __( 'Dribbble', 'stackwise' ),
                'icon'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M8.56 2.75c4.37 6.03 6.02 9.42 8.03 17.72m2.54-15.38c-3.72 4.35-8.94 5.66-16.88 5.85m19.5 1.9c-3.5-.93-6.63-.82-8.94 0-2.58.92-5.01 2.86-7.44 6.32"></path></svg>',
            ),
        );

        $links = '';
        foreach ( $social_links as $key => $data ) {
            $url = get_theme_mod( 'stackwise_social_' . $key );
            if ( $url ) {
                $links .= sprintf(
                    '<a href="%1$s" class="sw-social-link" target="_blank" rel="noopener noreferrer" aria-label="%2$s">%3$s</a>',
                    esc_url( $url ),
                    /* translators: %s: social network name. */
                    esc_attr( sprintf( __( '%s (opens in a new tab)', 'stackwise' ), $data['label'] ) ),
                    str_replace( '<svg ', '<svg aria-hidden="true" focusable="false" ', $data['icon'] )
                );
            }
        }

        if ( $links ) {
            echo '<div class="sw-social-links">' . $links . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from escaped values and static SVG markup above.
        }
    }
endif;

if ( ! function_exists( 'stackwise_fallback_menu' ) ) :
    /**
     * Fallback menu when no primary menu is set.
     */
    function stackwise_fallback_menu() {
        echo '<ul id="primary-menu" class="nav-menu">';
        echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'stackwise' ) . '</a></li>';
        wp_list_pages(
            array(
                'title_li' => '',
                'depth'    => 1,
            )
        );
        echo '</ul>';
    }
endif;

if ( ! function_exists( 'stackwise_posts_pagination' ) ) :
    /**
     * Numbered pagination for post listings.
     */
    function stackwise_posts_pagination() {
        the_posts_pagination(
            array(
                'mid_size'           => 1,
                'prev_text'          => '<span class="screen-reader-text">' . esc_html__( 'Previous', 'stackwise' ) . '</span><span aria-hidden="true">&larr;</span>',
                'next_text'          => '<span class="screen-reader-text">' . esc_html__( 'Next', 'stackwise' ) . '</span><span aria-hidden="true">&rarr;</span>',
                'before_page_number' => '<span class="meta-nav screen-reader-text">' . esc_html__( 'Page', 'stackwise' ) . ' </span>',
            )
        );
    }
endif;

if ( ! function_exists( 'stackwise_get_title' ) ) :
    /**
     * The post title, or "(no title)" when it is empty, so headings and links are never blank.
     *
     * @param int|WP_Post|null $post Optional post. Defaults to the current post.
     * @return string Title (may contain allowed HTML).
     */
    function stackwise_get_title( $post = null ) {
        $title = get_the_title( $post );
        if ( '' === trim( wp_strip_all_tags( $title ) ) ) {
            $title = __( '(no title)', 'stackwise' );
        }
        return $title;
    }
endif;
