<?php
/**
 * Front page (Figma 2001:362): one template part per section.
 *
 * Each part decides for itself whether it shows (no slides, section switched
 * off in Customizer > Home page, or no content → nothing is printed).
 *
 * @package University_Theme
 */

get_header();
?>

<main id="primary" class="site-main home-page">
	<?php
	get_template_part( 'template-parts/home/hero-slider' );
	get_template_part( 'template-parts/home/careers' );
	get_template_part( 'template-parts/home/programmes' );
	?>
</main>

<?php
get_footer();
