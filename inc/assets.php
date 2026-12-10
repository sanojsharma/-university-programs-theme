<?php
/**
 * Asset loading for files compiled into build/ by @wordpress/scripts.
 *
 * Each entry has a matching *.asset.php file with its dependencies and a
 * version hash, so files are cache-busted automatically after a build.
 *
 * @package University_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Read the generated asset file for a build entry.
 *
 * @param string $entry Entry name relative to build/, e.g. 'frontend/index'.
 * @return array|null Asset data (dependencies, version) or null if not built.
 */
function university_theme_get_asset( $entry ) {
	$file = get_template_directory() . '/build/' . $entry . '.asset.php';

	if ( ! file_exists( $file ) ) {
		return null;
	}

	return require $file;
}

/**
 * Register a compiled classic script, plus its stylesheet when one exists.
 *
 * @param string   $handle     Script and style handle.
 * @param string   $entry      Entry name relative to build/.
 * @param string[] $style_deps Optional stylesheet handles to load before this one.
 * @return bool True when registered, false when the build is missing.
 */
function university_theme_register_build_script( $handle, $entry, $style_deps = array() ) {
	$asset = university_theme_get_asset( $entry );

	if ( null === $asset ) {
		return false;
	}

	wp_register_script(
		$handle,
		get_template_directory_uri() . '/build/' . $entry . '.js',
		$asset['dependencies'],
		$asset['version'],
		array( 'strategy' => 'defer' )
	);

	$dir   = dirname( $entry );
	$style = $dir . '/style-' . basename( $entry ) . '.css';

	if ( file_exists( get_template_directory() . '/build/' . $style ) ) {
		wp_register_style(
			$handle,
			get_template_directory_uri() . '/build/' . $style,
			$style_deps,
			$asset['version']
		);
		wp_style_add_data( $handle, 'rtl', 'replace' );
	}

	return true;
}

/**
 * Enqueue the compiled frontend script and styles.
 */
function university_theme_enqueue_frontend_assets() {
	// Load after Underscores' style.css so the Figma base styles win.
	if ( university_theme_register_build_script( 'university-theme-frontend', 'frontend/index', array( 'university-theme-style' ) ) ) {
		wp_enqueue_script( 'university-theme-frontend' );
		wp_enqueue_style( 'university-theme-frontend' );

		// Tracking endpoint for src/frontend/tracking.js.
		wp_add_inline_script(
			'university-theme-frontend',
			'window.universityThemeTracking = ' . wp_json_encode( array( 'endpoint' => rest_url( 'programs/v1/track' ) ) ) . ';',
			'before'
		);
	}
}
add_action( 'wp_enqueue_scripts', 'university_theme_enqueue_frontend_assets' );

/**
 * Load the programmes filter (Interactivity API script module) on listing pages.
 */
function university_theme_enqueue_programmes_filter() {
	if ( ! is_post_type_archive( 'program' ) && ! is_tax( 'program-type' ) ) {
		return;
	}

	$asset = university_theme_get_asset( 'interactivity/view' );

	if ( null === $asset ) {
		return;
	}

	wp_enqueue_script_module(
		'university-theme-programmes-filter',
		get_template_directory_uri() . '/build/interactivity/view.js',
		$asset['dependencies'],
		$asset['version']
	);
}
add_action( 'wp_enqueue_scripts', 'university_theme_enqueue_programmes_filter' );
