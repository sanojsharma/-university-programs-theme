<?php
/**
 * Home hero slider (Figma 2001:404), fed by the Home Slides post type.
 *
 * Accessible carousel: a scroll-snap track that works without JS (swipe or
 * scroll), labelled prev/next buttons and dot buttons added by
 * src/frontend/home-slider.js. No autoplay.
 *
 * @package University_Theme
 */

defined( 'ABSPATH' ) || exit;

$university_theme_slides = university_theme_get_slides();

if ( ! $university_theme_slides ) {
	return;
}

$university_theme_count  = count( $university_theme_slides );
$university_theme_icons  = get_template_directory_uri() . '/assets/images/';
$university_theme_single = 1 === $university_theme_count;
?>

<section
	class="hero-slider<?php echo $university_theme_single ? ' hero-slider--single' : ''; ?>"
	aria-roledescription="carousel"
	aria-label="<?php esc_attr_e( 'Highlights', 'university-theme' ); ?>"
	data-hero-slider
>
	<div class="hero-slider__track" data-slider-track>
		<?php
		foreach ( $university_theme_slides as $university_theme_index => $university_theme_slide ) :
			$university_theme_link = get_post_meta( $university_theme_slide->ID, 'slide_link_url', true );
			?>
			<div
				class="hero-slide"
				role="group"
				aria-roledescription="slide"
				aria-label="<?php echo esc_attr( sprintf( /* translators: 1: slide number, 2: total slides. */ __( '%1$d of %2$d', 'university-theme' ), $university_theme_index + 1, $university_theme_count ) ); ?>"
				data-slide
			>
				<div class="hero-slide__media">
					<?php
					echo get_the_post_thumbnail(
						$university_theme_slide,
						'full',
						array(
							'class'         => 'hero-slide__image',
							'alt'           => '',
							'sizes'         => '100vw',
							'loading'       => 0 === $university_theme_index ? 'eager' : 'lazy',
							'fetchpriority' => 0 === $university_theme_index ? 'high' : 'auto',
						)
					);
					?>
				</div>

				<div class="hero-slide__content">
					<div class="container hero-slide__inner">
						<?php if ( 0 === $university_theme_index ) : ?>
							<h1 class="hero-slide__title"><?php echo esc_html( get_the_title( $university_theme_slide ) ); ?></h1>
						<?php else : ?>
							<h2 class="hero-slide__title"><?php echo esc_html( get_the_title( $university_theme_slide ) ); ?></h2>
						<?php endif; ?>

						<?php if ( has_excerpt( $university_theme_slide ) || $university_theme_link ) : ?>
							<p class="hero-slide__text">
								<?php echo esc_html( get_the_excerpt( $university_theme_slide ) ); ?>
								<?php if ( $university_theme_link ) : ?>
									<a
										class="hero-slide__link"
										href="<?php echo esc_url( $university_theme_link ); ?>"
										data-track="<?php echo program_track_attr( 'link', 'hero-slide-' . ( $university_theme_index + 1 ), 'homeHero', 'componentSlider' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in program_track_attr(). ?>"
									>
										<span class="screen-reader-text">
											<?php
											/* translators: %s: slide title. */
											echo esc_html( sprintf( __( 'Read more: %s', 'university-theme' ), get_the_title( $university_theme_slide ) ) );
											?>
										</span>
										<img src="<?php echo esc_url( $university_theme_icons . 'icon-arrow-right.svg' ); ?>" width="18" height="16" alt="">
									</a>
								<?php endif; ?>
							</p>
						<?php endif; ?>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>

	<?php if ( ! $university_theme_single ) : ?>
		<button type="button" class="hero-slider__arrow hero-slider__arrow--prev" data-slider-prev hidden>
			<img src="<?php echo esc_url( $university_theme_icons . 'icon-chevron.svg' ); ?>" width="20" height="32" alt="">
			<span class="screen-reader-text"><?php esc_html_e( 'Previous slide', 'university-theme' ); ?></span>
		</button>
		<button type="button" class="hero-slider__arrow hero-slider__arrow--next" data-slider-next hidden>
			<img src="<?php echo esc_url( $university_theme_icons . 'icon-chevron.svg' ); ?>" width="20" height="32" alt="">
			<span class="screen-reader-text"><?php esc_html_e( 'Next slide', 'university-theme' ); ?></span>
		</button>

		<div class="hero-slider__dots" data-slider-dots hidden>
			<?php for ( $university_theme_i = 1; $university_theme_i <= $university_theme_count; $university_theme_i++ ) : ?>
				<button type="button" class="hero-slider__dot" data-slider-dot="<?php echo esc_attr( $university_theme_i - 1 ); ?>">
					<span class="screen-reader-text">
						<?php
						/* translators: %d: slide number. */
						echo esc_html( sprintf( __( 'Go to slide %d', 'university-theme' ), $university_theme_i ) );
						?>
					</span>
				</button>
			<?php endfor; ?>
		</div>
	<?php endif; ?>
</section>
