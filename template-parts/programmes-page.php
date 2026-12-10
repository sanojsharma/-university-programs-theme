<?php
/**
 * Programmes listing with the Interactivity API filter.
 *
 * Used by archive-program.php ('all') and taxonomy-program-type.php (a type slug).
 * Without JavaScript the filter items are normal links, so every view still works.
 *
 * @package University_Theme
 *
 * @var array $args { @type string $type 'all' or a program type slug. }
 */

$university_theme_type    = ! empty( $args['type'] ) ? $args['type'] : 'all';
$university_theme_heading = university_theme_programmes_heading( $university_theme_type );

// Render the cards first so we know the count for the empty state.
ob_start();
$university_theme_count   = university_theme_render_programmes( $university_theme_type );
$university_theme_results = ob_get_clean();

wp_interactivity_state(
	'university/programs',
	array(
		'currentType' => $university_theme_type,
		'heading'     => $university_theme_heading,
		'isLoading'   => false,
		'isEmpty'     => 0 === $university_theme_count,
		'restUrl'     => rest_url( 'programs/v1/list' ),
		// Derived state: the server needs these to render the first view.
		'isActive'    => function () {
			$state   = wp_interactivity_state( 'university/programs' );
			$context = wp_interactivity_get_context();
			return isset( $context['type'] ) && $context['type'] === $state['currentType'];
		},
		'ariaCurrent' => function () {
			$state   = wp_interactivity_state( 'university/programs' );
			$context = wp_interactivity_get_context();
			return ( isset( $context['type'] ) && $context['type'] === $state['currentType'] ) ? 'page' : null;
		},
	)
);

ob_start();
?>
<main id="primary" class="site-main programmes">
	<div
		class="programmes__app"
		data-wp-interactive="university/programs"
		data-wp-init="callbacks.init"
	>
		<header class="page-banner">
			<div class="container">
				<?php get_template_part( 'template-parts/breadcrumbs' ); ?>
				<h1 class="page-banner__title programmes__title" data-wp-text="state.heading"><?php echo esc_html( $university_theme_heading ); ?></h1>
			</div>
		</header>

		<div class="container programmes__body">
			<?php get_template_part( 'template-parts/filter-bar' ); ?>

			<p class="programmes__loader" role="status" data-wp-bind--hidden="!state.isLoading">
				<?php esc_html_e( 'Loading programmes…', 'university-theme' ); ?>
			</p>

			<div
				id="programme-results"
				class="programmes__results"
				data-wp-bind--aria-busy="state.isLoading"
				data-wp-class--is-loading="state.isLoading"
			>
				<?php echo $university_theme_results; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in university_theme_render_programmes(). ?>
			</div>

			<p class="programmes__empty" data-wp-bind--hidden="!state.isEmpty">
				<?php esc_html_e( 'No programmes found.', 'university-theme' ); ?>
			</p>
		</div>
	</div>
</main>
<?php
// Classic theme: process the directives ourselves so the first render matches the state.
echo wp_interactivity_process_directives( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Template markup, escaped above.