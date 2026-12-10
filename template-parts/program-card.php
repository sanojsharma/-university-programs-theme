<?php
/**
 * Reusable program card: image, title, short description, academic year, duration.
 *
 * Load it with program_card( $post_id, $args ) or
 * get_template_part( 'template-parts/program-card', null, $args ).
 *
 * @package University_Theme
 *
 * @var array $args {
 *     @type int    $post_id Program ID.
 *     @type string $section Tracking section name.
 *     @type string $heading Heading tag (h2, h3 or h4).
 * }
 */

$university_theme_id = isset( $args['post_id'] ) ? absint( $args['post_id'] ) : get_the_ID();

if ( ! $university_theme_id || 'program' !== get_post_type( $university_theme_id ) ) {
	return;
}

$university_theme_section  = ! empty( $args['section'] ) ? $args['section'] : 'programme-listing';
$university_theme_heading  = ( ! empty( $args['heading'] ) && in_array( $args['heading'], array( 'h2', 'h3', 'h4' ), true ) ) ? $args['heading'] : 'h3';
$university_theme_title    = get_the_title( $university_theme_id );
$university_theme_year     = get_post_meta( $university_theme_id, 'academic_year', true );
$university_theme_duration = get_post_meta( $university_theme_id, 'duration', true );
$university_theme_image_id = get_post_thumbnail_id( $university_theme_id );
$university_theme_alt      = $university_theme_image_id ? get_post_meta( $university_theme_image_id, '_wp_attachment_image_alt', true ) : '';
$university_theme_excerpt  = wp_trim_words( get_the_excerpt( $university_theme_id ), 24 );
?>
<article class="program-card">
	<div class="program-card__media">
		<?php
		if ( $university_theme_image_id ) {
			echo wp_get_attachment_image(
				$university_theme_image_id,
				'medium_large',
				false,
				array(
					'class'   => 'program-card__image',
					'alt'     => $university_theme_alt ? $university_theme_alt : $university_theme_title,
					'loading' => 'lazy',
				)
			);
		}
		?>
	</div>

	<div class="program-card__body">
		<<?php echo esc_html( $university_theme_heading ); ?> class="program-card__title">
			<a
				class="program-card__link"
				href="<?php echo esc_url( get_permalink( $university_theme_id ) ); ?>"
				data-track="<?php echo program_track_attr( 'link', get_post_field( 'post_name', $university_theme_id ), $university_theme_section, 'componentCard' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in program_track_attr(). ?>"
			><?php echo esc_html( $university_theme_title ); ?></a>
		</<?php echo esc_html( $university_theme_heading ); ?>>

		<?php if ( $university_theme_excerpt ) : ?>
			<p class="program-card__excerpt"><?php echo esc_html( $university_theme_excerpt ); ?></p>
		<?php endif; ?>

		<dl class="program-card__meta">
			<?php if ( $university_theme_year ) : ?>
				<div class="program-card__fact">
					<dt><?php esc_html_e( 'Academic year', 'university-theme' ); ?></dt>
					<dd><?php echo esc_html( $university_theme_year ); ?></dd>
				</div>
			<?php endif; ?>
			<?php if ( $university_theme_duration ) : ?>
				<div class="program-card__fact">
					<dt><?php esc_html_e( 'Duration', 'university-theme' ); ?></dt>
					<dd><?php echo esc_html( $university_theme_duration ); ?></dd>
				</div>
			<?php endif; ?>
		</dl>
	</div>
</article>