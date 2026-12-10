<?php
/**
 * WP-CLI commands.
 *
 * Usage: wp programs seed
 *
 * Loaded from functions.php only when WP-CLI is running. The seeding logic
 * lives in inc/seeder.php so it can also run from Tools > Seed Programs.
 *
 * @package University_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Seed 10 sample programs.
 *
 * ## EXAMPLES
 *
 *     wp programs seed
 */
function university_theme_cli_seed() {
	$result = university_theme_seed_programs();

	foreach ( $result['messages'] as $message ) {
		WP_CLI::log( $message );
	}

	WP_CLI::success(
		sprintf( '%d created, %d skipped.', $result['created'], $result['skipped'] )
	);
}

WP_CLI::add_command( 'programs seed', 'university_theme_cli_seed' );
