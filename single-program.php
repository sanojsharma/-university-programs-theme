<?php
/**
 * /programmes/{program}: single program.
 *
 * @package University_Theme
 */

get_header();
?>
<main id="primary" class="site-main program-detail">
	<?php
	while ( have_posts() ) :
		the_post();
		$university_theme_type = university_theme_get_program_type( get_the_ID() );
		?>
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<h1 class="program-detail__title"><?php the_title(); ?></h1>

		<?php if ( $university_theme_type ) : ?>
			<p class="program-detail__type">
				<a href="<?php echo esc_url( get_term_link( $university_theme_type ) ); ?>"><?php echo esc_html( $university_theme_type->name ); ?></a>
			</p>
		<?php endif; ?>

		<div class="program-detail__content"><?php the_content(); ?></div>

		<p>
			<a href="<?php echo esc_url( get_post_type_archive_link( 'program' ) ); ?>"><?php esc_html_e( 'Back to programmes', 'university-theme' ); ?></a>
		</p>
	<?php endwhile; ?>
</main>
<?php
get_footer();