<?php

/**
 * Program card (basic version)
 *
 * @package University_Theme
 *
 * @var array $args { @type int $post_id Program ID. }
 */

$university_theme_id = isset( $args['post_id'] ) ? absint( $args['post_id'] ) : get_the_ID();
?>
<article class="program-card">
	<a class="program-card__link" href="<?php echo esc_url( get_permalink( $university_theme_id ) ); ?>">
		<?php echo get_the_post_thumbnail( $university_theme_id, 'medium_large', array( 'class' => 'program-card__image' ) ); ?>
		<h3 class="program-card__title"><?php echo esc_html( get_the_title( $university_theme_id ) ); ?></h3>
	</a>
	<dl class="program-card__meta">
		<dt><?php esc_html_e( 'Academic year', 'university-theme' ); ?></dt>
		<dd><?php echo esc_html( get_post_meta( $university_theme_id, 'academic_year', true ) ); ?></dd>
		<dt><?php esc_html_e( 'Duration', 'university-theme' ); ?></dt>
		<dd><?php echo esc_html( get_post_meta( $university_theme_id, 'duration', true ) ); ?></dd>
	</dl>
</article>