<?php

/**
 * /programmes: all programs, grouped by program type.
 *
 * @package University_Theme
 */

get_header();
?>
<main id="primary" class="site-main programmes">
	<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

	<h1 class="programmes__title"><?php esc_html_e( 'Programmes', 'university-theme' ); ?></h1>

	<?php foreach ( university_theme_get_program_types() as $university_theme_type ) : ?>
		<?php $university_theme_programs = university_theme_get_programs_by_type( $university_theme_type ); ?>
		<?php if ( $university_theme_programs->have_posts() ) : ?>
			<section class="programmes__group" aria-labelledby="type-<?php echo esc_attr( $university_theme_type->slug ); ?>">
				<h2 id="type-<?php echo esc_attr( $university_theme_type->slug ); ?>" class="programmes__group-title">
					<a href="<?php echo esc_url( get_term_link( $university_theme_type ) ); ?>"><?php echo esc_html( $university_theme_type->name ); ?></a>
				</h2>
				<div class="program-grid">
					<?php
					while ( $university_theme_programs->have_posts() ) :
						$university_theme_programs->the_post();
						get_template_part( 'template-parts/program-card', null, array( 'post_id' => get_the_ID() ) );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</section>
		<?php endif; ?>
	<?php endforeach; ?>
</main>
<?php
get_footer();
