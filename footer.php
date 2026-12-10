<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package University_Theme
 */

?>

	<footer id="colophon" class="site-footer">
		<div class="site-footer__main">
			<div class="container site-footer__inner">
				<div class="site-footer__info">
					<?php university_theme_logo(); ?>

					<?php
					$university_theme_address = get_theme_mod( 'university_theme_footer_address', '' );
					$university_theme_phone   = get_theme_mod( 'university_theme_footer_phone', '' );
					?>

					<?php if ( $university_theme_address || $university_theme_phone ) : ?>
						<div class="site-footer__contact">
							<?php if ( $university_theme_address ) : ?>
								<address class="site-footer__address"><?php echo nl2br( esc_html( $university_theme_address ) ); ?></address>
							<?php endif; ?>

							<?php if ( $university_theme_phone ) : ?>
								<p class="site-footer__phone">
									<?php esc_html_e( 'Tel:', 'university-theme' ); ?>
									<a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $university_theme_phone ) ); ?>"><?php echo esc_html( $university_theme_phone ); ?></a>
								</p>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php
					wp_nav_menu(
						array(
							'theme_location'       => 'menu-footer',
							'container'            => 'nav',
							'container_aria_label' => __( 'Footer', 'university-theme' ),
							'menu_class'           => 'site-footer__links',
							'depth'                => 1,
							'fallback_cb'          => false,
						)
					);
					?>
				</div>

				<div class="site-footer__social">
					<h2 class="site-footer__heading"><?php esc_html_e( 'Connect With Us', 'university-theme' ); ?></h2>
					<?php get_template_part( 'template-parts/footer/social-links' ); ?>
				</div>
			</div>
		</div>

		<div class="site-footer__bottom">
			<?php
			wp_nav_menu(
				array(
					'theme_location'       => 'menu-legal',
					'container'            => 'nav',
					'container_aria_label' => __( 'Legal', 'university-theme' ),
					'menu_class'           => 'site-footer__legal',
					'depth'                => 1,
					'fallback_cb'          => false,
				)
			);
			?>
			<p class="site-footer__copyright">
				<?php
				/* translators: %s: site name. */
				printf( esc_html__( '© %s', 'university-theme' ), esc_html( get_bloginfo( 'name' ) ) );
				?>
			</p>
		</div>
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
