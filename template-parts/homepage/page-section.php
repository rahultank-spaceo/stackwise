<?php
/**
 * Front page section that displays the content of a page chosen in the Customizer.
 *
 * Used for the About, Services and Contact sections. The content comes from a
 * normal page, so it stays with the user when they switch themes.
 *
 * Expected $args:
 * - page_id (int)    The page to display.
 * - id      (string) HTML id for the section, used by menu anchor links.
 * - label   (string) Small label shown above the title.
 * - extra   (string) Optional: 'contact' adds the contact email button.
 *
 * @package Stackwise
 * @since 1.2.0
 */

$stackwise_section_page = isset( $args['page_id'] ) ? get_post( absint( $args['page_id'] ) ) : null;

if ( ! $stackwise_section_page || 'page' !== $stackwise_section_page->post_type || 'publish' !== $stackwise_section_page->post_status || post_password_required( $stackwise_section_page ) ) {
	return;
}

$stackwise_section_id    = isset( $args['id'] ) ? sanitize_html_class( $args['id'] ) : 'section-' . $stackwise_section_page->ID;
$stackwise_section_label = isset( $args['label'] ) ? $args['label'] : '';
$stackwise_is_contact    = isset( $args['extra'] ) && 'contact' === $args['extra'];
$stackwise_has_media     = has_post_thumbnail( $stackwise_section_page );

global $post;
$post = $stackwise_section_page; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Restored with wp_reset_postdata() below.
setup_postdata( $post );
?>

<section id="<?php echo esc_attr( $stackwise_section_id ); ?>" class="sw-section sw-fp-section sw-fp-<?php echo esc_attr( $stackwise_section_id ); ?><?php echo $stackwise_has_media ? ' has-media' : ''; ?>">
	<div class="sw-container">
		<div class="sw-fp-layout">
			<div class="sw-fp-text">
				<header class="sw-fp-header">
					<?php if ( $stackwise_section_label ) : ?>
						<p class="sw-fp-label"><?php echo esc_html( $stackwise_section_label ); ?></p>
					<?php endif; ?>
					<h2 class="sw-fp-title"><?php echo wp_kses_post( stackwise_get_title() ); ?></h2>
				</header>

				<div class="entry-content sw-fp-content">
					<?php the_content(); ?>
				</div>

				<?php if ( $stackwise_is_contact ) : ?>
					<?php
					$stackwise_contact_email = sanitize_email( get_theme_mod( 'stackwise_fp_contact_email', '' ) );
					if ( $stackwise_contact_email ) :
						?>
						<div class="sw-fp-contact-links">
							<a class="sw-btn sw-btn-secondary" href="<?php echo esc_url( 'mailto:' . antispambot( $stackwise_contact_email ) ); ?>">
								<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="14" rx="2"></rect><polyline points="3 7 12 13 21 7"></polyline></svg>
								<?php echo esc_html( antispambot( $stackwise_contact_email ) ); ?>
							</a>
						</div>
					<?php endif; ?>
				<?php endif; ?>

				<?php
				edit_post_link(
					sprintf(
						/* translators: %s: page title, only visible to screen readers. */
						esc_html__( 'Edit %s', 'stackwise' ),
						'<span class="screen-reader-text">' . esc_html( get_the_title() ) . '</span>'
					),
					'<p class="sw-fp-edit">',
					'</p>'
				);
				?>
			</div>

			<?php if ( $stackwise_has_media ) : ?>
				<div class="sw-fp-media">
					<?php the_post_thumbnail( 'large' ); ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php
wp_reset_postdata();
