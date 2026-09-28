<?php
/**
 * Header for the blog, archive and search result listings.
 *
 * @package Stackwise
 * @since 1.2.0
 */

global $wp_query;

$stackwise_eyebrow     = '';
$stackwise_title       = '';
$stackwise_description = '';

if ( is_search() ) {
	$stackwise_eyebrow = __( 'Search results', 'stackwise' );
	/* translators: %s: search query. */
	$stackwise_title = sprintf( __( 'Results for &ldquo;%s&rdquo;', 'stackwise' ), esc_html( get_search_query( false ) ) );
} elseif ( is_home() ) {
	$stackwise_eyebrow = __( 'Blog', 'stackwise' );
	$stackwise_title   = is_front_page() ? __( 'Latest Posts', 'stackwise' ) : single_post_title( '', false );
} elseif ( is_category() ) {
	$stackwise_eyebrow     = __( 'Category', 'stackwise' );
	$stackwise_title       = single_term_title( '', false );
	$stackwise_description = get_the_archive_description();
} elseif ( is_tag() ) {
	$stackwise_eyebrow     = __( 'Tag', 'stackwise' );
	$stackwise_title       = single_term_title( '', false );
	$stackwise_description = get_the_archive_description();
} elseif ( is_author() ) {
	$stackwise_eyebrow     = __( 'Author', 'stackwise' );
	$stackwise_title       = get_the_author_meta( 'display_name', (int) get_query_var( 'author' ) );
	$stackwise_description = get_the_author_meta( 'description', (int) get_query_var( 'author' ) );
} else {
	$stackwise_eyebrow     = __( 'Archive', 'stackwise' );
	$stackwise_title       = get_the_archive_title();
	$stackwise_description = get_the_archive_description();
}

$stackwise_count = (int) $wp_query->found_posts;
?>

<header class="sw-archive-header">
	<p class="sw-archive-eyebrow"><?php echo esc_html( $stackwise_eyebrow ); ?></p>

	<h1 class="sw-archive-title"><?php echo wp_kses_post( $stackwise_title ); ?></h1>

	<?php if ( $stackwise_description ) : ?>
		<div class="sw-archive-description"><?php echo wp_kses_post( wpautop( $stackwise_description ) ); ?></div>
	<?php endif; ?>

	<p class="sw-archive-count">
		<?php
		/* translators: %s: number of posts. */
		echo esc_html( sprintf( _n( '%s post', '%s posts', $stackwise_count, 'stackwise' ), number_format_i18n( $stackwise_count ) ) );
		?>
	</p>

	<?php if ( is_search() ) : ?>
		<div class="sw-archive-search"><?php get_search_form(); ?></div>
	<?php endif; ?>
</header><!-- .sw-archive-header -->
