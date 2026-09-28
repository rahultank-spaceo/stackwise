<?php
/**
 * Custom search form template
 *
 * @package Stackwise
 * @since 1.0.0
 */

$stackwise_unique_id = wp_unique_id( 'search-form-' );
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <label for="<?php echo esc_attr( $stackwise_unique_id ); ?>">
        <span class="screen-reader-text"><?php echo esc_html_x( 'Search for:', 'label', 'stackwise' ); ?></span>
    </label>
    <div class="search-form-wrapper">
        <input type="search" id="<?php echo esc_attr( $stackwise_unique_id ); ?>" class="search-field" placeholder="<?php echo esc_attr_x( 'Search...', 'placeholder', 'stackwise' ); ?>" value="<?php echo get_search_query(); ?>" name="s" />
        <button type="submit" class="search-submit">
            <span class="screen-reader-text"><?php echo esc_html_x( 'Search', 'submit button', 'stackwise' ); ?></span>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
        </button>
    </div>
</form>
