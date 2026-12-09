<?php
/**
 * /programmes/{type}: programs of one type.
 *
 * @package University_Theme
 */

get_header();
?>
<main id="primary" class="site-main programmes">
	<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

	<h1 class="programmes__title">
		<?php
		/* translators: %s: program type, e.g. Undergraduate. */
		printf( esc_html__( '%s Programmes', 'university-theme' ), esc_html( single_term_title( '', false ) ) );
		?>
	</h1>

	<?php if ( have_posts() ) : ?>
		<div class="program-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/program-card', null, array( 'post_id' => get_the_ID() ) );
			endwhile;
			?>
		</div>
	<?php else : ?>
		<p class="programmes__empty"><?php esc_html_e( 'No programmes found.', 'university-theme' ); ?></p>
	<?php endif; ?>
</main>
<?php
get_footer();