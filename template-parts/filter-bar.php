<?php
/**
 * Programmes filter bar: All / one item per program type.
 *
 * Real links (work without JavaScript); the Interactivity API store
 * intercepts clicks and loads the cards without a page reload.
 *
 * @package University_Theme
 */

$university_theme_filters = array(
	array(
		'type'  => 'all',
		'label' => __( 'All', 'university-theme' ),
		'url'   => get_post_type_archive_link( 'program' ),
	),
);

foreach ( university_theme_get_program_types() as $university_theme_term ) {
	$university_theme_filters[] = array(
		'type'  => $university_theme_term->slug,
		'label' => $university_theme_term->name,
		'url'   => get_term_link( $university_theme_term ),
	);
}
?>
<nav class="programme-filter" aria-label="<?php esc_attr_e( 'Filter programmes', 'university-theme' ); ?>">
	<ul class="programme-filter__list">
		<?php foreach ( $university_theme_filters as $university_theme_filter ) : ?>
			<li>
				<a
					class="programme-filter__link"
					href="<?php echo esc_url( $university_theme_filter['url'] ); ?>"
					<?php
					echo wp_interactivity_data_wp_context( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WordPress.
						array(
							'type' => $university_theme_filter['type'],
							'url'  => $university_theme_filter['url'],
						)
					);
					?>
					data-wp-on--click="actions.filter"
					data-wp-class--is-active="state.isActive"
					data-wp-bind--aria-current="state.ariaCurrent"
					data-track="<?php echo program_track_attr( 'link', $university_theme_filter['type'], 'programme-filter', 'componentFilter' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in program_track_attr(). ?>"
				><?php echo esc_html( $university_theme_filter['label'] ); ?></a>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>