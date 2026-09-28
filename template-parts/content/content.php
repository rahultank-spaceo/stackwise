<?php
/**
 * Template part for a post card in blog, archive and search listings.
 *
 * Accepts an optional 'heading' argument (h2 or h3) so the card fits the
 * heading structure of the page it is used on.
 *
 * @package Stackwise
 * @since 1.0.0
 */

$stackwise_heading = ( isset( $args['heading'] ) && in_array( $args['heading'], array( 'h2', 'h3' ), true ) ) ? $args['heading'] : 'h2';
$stackwise_title   = get_the_title();

if ( '' === trim( wp_strip_all_tags( $stackwise_title ) ) ) {
	$stackwise_title = __( '(no title)', 'stackwise' );
}

$stackwise_categories = 'post' === get_post_type() ? get_the_category() : array();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'sw-blog-card' ); ?>>
	<?php if ( has_post_thumbnail() && ! post_password_required() ) : ?>
		<a class="sw-blog-card-image" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'stackwise-blog' ); ?>
		</a>
	<?php endif; ?>

	<div class="sw-blog-card-body">
		<div class="sw-blog-meta">
			<?php if ( is_sticky() && is_home() && ! is_paged() ) : ?>
				<span class="sw-badge"><?php esc_html_e( 'Featured', 'stackwise' ); ?></span>
			<?php endif; ?>

			<?php if ( ! empty( $stackwise_categories ) ) : ?>
				<a class="sw-blog-category" href="<?php echo esc_url( get_category_link( $stackwise_categories[0] ) ); ?>">
					<?php echo esc_html( $stackwise_categories[0]->name ); ?>
				</a>
			<?php elseif ( 'post' !== get_post_type() ) : ?>
				<span class="sw-blog-category"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?></span>
			<?php endif; ?>

			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
				<?php echo esc_html( get_the_date() ); ?>
			</time>

			<?php if ( 'post' === get_post_type() ) : ?>
				<span class="sw-blog-reading-time">
					<?php echo esc_html( stackwise_get_reading_time() ); ?>
				</span>
			<?php endif; ?>
		</div>

		<<?php echo esc_attr( $stackwise_heading ); ?> class="sw-blog-title">
			<a href="<?php the_permalink(); ?>"><?php echo wp_kses_post( $stackwise_title ); ?></a>
		</<?php echo esc_attr( $stackwise_heading ); ?>>

		<div class="sw-blog-excerpt">
			<?php the_excerpt(); ?>
		</div>

		<a href="<?php the_permalink(); ?>" class="sw-blog-read-more">
			<?php esc_html_e( 'Read more', 'stackwise' ); ?>
			<span class="screen-reader-text">
				<?php
				/* translators: %s: post title. */
				echo esc_html( sprintf( __( 'about %s', 'stackwise' ), wp_strip_all_tags( $stackwise_title ) ) );
				?>
			</span>
			<span aria-hidden="true">&rarr;</span>
		</a>
	</div>
</article><!-- #post-<?php the_ID(); ?> -->
