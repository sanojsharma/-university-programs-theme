<?php
/**
 * Home "Careers and Employability" (Figma 2001:535).
 *
 * All content comes from Customizer > Home page > Careers and Employability.
 *
 * @package University_Theme
 */

defined( 'ABSPATH' ) || exit;

if ( ! university_theme_home_mod( 'university_theme_home_careers_enabled' ) ) {
	return;
}

$university_theme_title  = university_theme_home_mod( 'university_theme_home_careers_title' );
$university_theme_text   = university_theme_home_mod( 'university_theme_home_careers_text' );
$university_theme_image  = absint( university_theme_home_mod( 'university_theme_home_careers_image' ) );
$university_theme_button = university_theme_home_mod( 'university_theme_home_careers_button' );
$university_theme_url    = university_theme_home_mod( 'university_theme_home_careers_url' );

// Nothing to show yet: keep the page clean instead of an empty band.
if ( ! $university_theme_text && ! $university_theme_image ) {
	return;
}
?>

<section class="home-careers" aria-labelledby="home-careers-title">
	<div class="container">
		<h2 id="home-careers-title" class="home-careers__title"><?php echo esc_html( $university_theme_title ); ?></h2>

		<div class="home-careers__layout<?php echo $university_theme_image ? '' : ' home-careers__layout--text-only'; ?>">
			<?php if ( $university_theme_image ) : ?>
				<div class="home-careers__media">
					<?php
					echo wp_get_attachment_image(
						$university_theme_image,
						'large',
						false,
						array(
							'class' => 'home-careers__image',
							'sizes' => '(min-width: 1024px) 687px, 100vw',
						)
					);
					?>
				</div>
			<?php endif; ?>

			<div class="home-careers__body">
				<?php
				if ( $university_theme_text ) {
					echo wp_kses_post( wpautop( esc_html( $university_theme_text ) ) );
				}
				?>

				<?php if ( $university_theme_button && $university_theme_url ) : ?>
					<p class="home-careers__actions">
						<a
							class="button button--primary"
							href="<?php echo esc_url( $university_theme_url ); ?>"
							data-track="<?php echo program_track_attr( 'button', $university_theme_button, 'homeCareers', 'componentButton' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in program_track_attr(). ?>"
						><?php echo esc_html( $university_theme_button ); ?></a>
					</p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
