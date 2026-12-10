<?php
/**
 * Home "Our Programmes" (Figma 2001:550): one card per programme type.
 *
 * Switched on/off in Customizer > Home page > Our Programmes. Cards are built
 * from the Program Type terms, so a new type shows up without code changes.
 *
 * @package University_Theme
 */

defined( 'ABSPATH' ) || exit;

if ( ! university_theme_home_mod( 'university_theme_home_programmes_enabled' ) ) {
	return;
}

$university_theme_cards = university_theme_home_programme_types();

if ( ! $university_theme_cards ) {
	return;
}

$university_theme_title = university_theme_home_mod( 'university_theme_home_programmes_title' );
$university_theme_arrow = get_template_directory_uri() . '/assets/images/icon-arrow-right.svg';
?>

<section class="home-programmes" aria-labelledby="home-programmes-title">
	<div class="container">
		<h2 id="home-programmes-title" class="home-programmes__title"><?php echo esc_html( $university_theme_title ); ?></h2>

		<ul class="home-programmes__grid" role="list">
			<?php
			foreach ( $university_theme_cards as $university_theme_card ) :
				$university_theme_term = $university_theme_card['term'];
				/* translators: %s: programme type name, e.g. Undergraduate. */
				$university_theme_name = sprintf( __( '%s Programmes', 'university-theme' ), $university_theme_term->name );
				?>
				<li class="type-card">
					<div class="type-card__media">
						<?php
						if ( $university_theme_card['image_id'] ) {
							echo wp_get_attachment_image(
								$university_theme_card['image_id'],
								'large',
								false,
								array(
									'class' => 'type-card__image',
									'alt'   => '',
									'sizes' => '(min-width: 1024px) 584px, 100vw',
								)
							);
						}
						?>
					</div>

					<div class="type-card__body">
						<h3 class="type-card__title"><?php echo esc_html( $university_theme_name ); ?></h3>

						<?php if ( $university_theme_term->description ) : ?>
							<p class="type-card__text"><?php echo esc_html( $university_theme_term->description ); ?></p>
						<?php endif; ?>

						<a
							class="type-card__link"
							href="<?php echo esc_url( $university_theme_card['url'] ); ?>"
							data-track="<?php echo program_track_attr( 'link', 'see-more-' . $university_theme_term->slug, 'homeProgrammes', 'componentCard' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in program_track_attr(). ?>"
						>
							<?php esc_html_e( 'See More', 'university-theme' ); ?>
							<span class="screen-reader-text"><?php echo esc_html( $university_theme_name ); ?></span>
							<img src="<?php echo esc_url( $university_theme_arrow ); ?>" width="18" height="16" alt="">
						</a>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
