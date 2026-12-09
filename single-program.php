<?php
/**
 * /programmes/{program}: program detail page.
 *
 * @package University_Theme
 */

get_header();

while ( have_posts() ) :
	the_post();

	$university_theme_id       = get_the_ID();
	$university_theme_type     = university_theme_get_program_type( $university_theme_id );
	$university_theme_year     = get_post_meta( $university_theme_id, 'academic_year', true );
	$university_theme_duration = get_post_meta( $university_theme_id, 'duration', true );
	$university_theme_sections = get_post_meta( $university_theme_id, 'content_sections', true );
	$university_theme_sections = is_array( $university_theme_sections ) ? $university_theme_sections : array();
	$university_theme_related  = university_theme_get_related_programs( $university_theme_id, 3 );
	?>
	<main id="primary" class="site-main program-detail">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<header class="program-detail__hero">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="program-detail__media">
					<?php the_post_thumbnail( 'large', array( 'class' => 'program-detail__image' ) ); ?>
				</div>
			<?php endif; ?>

			<div class="program-detail__intro">
				<?php if ( $university_theme_type ) : ?>
					<a
						class="program-detail__type"
						href="<?php echo esc_url( get_term_link( $university_theme_type ) ); ?>"
						data-track="<?php echo program_track_attr( 'link', $university_theme_type->slug, 'programme-overview', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in program_track_attr(). ?>"
					><?php echo esc_html( $university_theme_type->name ); ?></a>
				<?php endif; ?>

				<h1 class="program-detail__title"><?php the_title(); ?></h1>

				<dl class="program-detail__facts">
					<?php if ( $university_theme_year ) : ?>
						<div>
							<dt><?php esc_html_e( 'Academic year', 'university-theme' ); ?></dt>
							<dd><?php echo esc_html( $university_theme_year ); ?></dd>
						</div>
					<?php endif; ?>
					<?php if ( $university_theme_duration ) : ?>
						<div>
							<dt><?php esc_html_e( 'Duration', 'university-theme' ); ?></dt>
							<dd><?php echo esc_html( $university_theme_duration ); ?></dd>
						</div>
					<?php endif; ?>
				</dl>

				<div id="enquire" class="program-detail__actions">
					<a
						class="button button--primary"
						href="<?php echo esc_url( university_theme_get_apply_url( $university_theme_id ) ); ?>"
						data-track="<?php echo program_track_attr( 'link', 'apply-now', 'programme-overview', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in program_track_attr(). ?>"
					><?php esc_html_e( 'Apply now', 'university-theme' ); ?></a>

					<button
						type="button"
						class="button button--secondary"
						aria-haspopup="dialog"
						aria-controls="lead-form-modal"
						data-track="<?php echo program_track_attr( 'button', 'open-enquiry-form', 'programme-overview', 'componentButton' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in program_track_attr(). ?>"
					><?php esc_html_e( 'Enquire now', 'university-theme' ); ?></button>
				</div>
			</div>
		</header>

		<div class="program-detail__content entry-content">
			<?php the_content(); ?>
		</div>

		<?php if ( $university_theme_sections ) : ?>
			<div class="program-detail__sections">
				<?php foreach ( $university_theme_sections as $university_theme_section ) : ?>
					<section class="program-section">
						<?php if ( ! empty( $university_theme_section['image_id'] ) ) : ?>
							<div class="program-section__media">
								<?php echo wp_get_attachment_image( absint( $university_theme_section['image_id'] ), 'medium_large', false, array( 'class' => 'program-section__image' ) ); ?>
							</div>
						<?php endif; ?>
						<div class="program-section__body">
							<h2 class="program-section__title"><?php echo esc_html( $university_theme_section['title'] ); ?></h2>
							<?php echo wp_kses_post( wpautop( $university_theme_section['description'] ?? '' ) ); ?>
						</div>
					</section>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<p class="program-detail__back">
			<a
				href="<?php echo esc_url( get_post_type_archive_link( 'program' ) ); ?>"
				data-track="<?php echo program_track_attr( 'link', 'back-to-programmes', 'programme-overview', 'componentLink' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in program_track_attr(). ?>"
			>&larr; <?php esc_html_e( 'Back to programmes', 'university-theme' ); ?></a>
		</p>

		<?php if ( $university_theme_related ) : ?>
			<section class="related-programmes" aria-labelledby="related-programmes-title">
				<h2 id="related-programmes-title" class="related-programmes__title"><?php esc_html_e( 'Related programmes', 'university-theme' ); ?></h2>
				<div class="program-grid">
					<?php
					foreach ( $university_theme_related as $university_theme_related_id ) {
						program_card( $university_theme_related_id, array( 'section' => 'related-programmes' ) );
					}
					?>
				</div>
			</section>
		<?php endif; ?>
	</main>
	<?php
endwhile;

get_footer();