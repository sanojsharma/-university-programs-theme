<?php
/**
 * Footer social links. Only networks with a URL in Customizer > Footer are shown.
 *
 * @package University_Theme
 */

defined( 'ABSPATH' ) || exit;

$university_theme_links = array();

foreach ( university_theme_social_networks() as $university_theme_key => $university_theme_network ) {
	$university_theme_url = get_theme_mod( 'university_theme_social_' . $university_theme_key, '' );

	if ( $university_theme_url ) {
		$university_theme_links[ $university_theme_key ] = $university_theme_network + array( 'url' => $university_theme_url );
	}
}

if ( ! $university_theme_links ) {
	return;
}
?>
<ul class="social-links">
	<?php foreach ( $university_theme_links as $university_theme_key => $university_theme_link ) : ?>
		<li>
			<a class="social-links__link" href="<?php echo esc_url( $university_theme_link['url'] ); ?>" target="_blank" rel="noopener noreferrer">
				<img
					src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/icon-' . $university_theme_key . '.svg' ); ?>"
					width="<?php echo absint( $university_theme_link['width'] ); ?>"
					height="<?php echo absint( $university_theme_link['height'] ); ?>"
					alt=""
				>
				<span class="screen-reader-text">
					<?php
					/* translators: %s: social network name. */
					printf( esc_html__( '%s (opens in a new tab)', 'university-theme' ), esc_html( $university_theme_link['label'] ) );
					?>
				</span>
			</a>
		</li>
	<?php endforeach; ?>
</ul>
