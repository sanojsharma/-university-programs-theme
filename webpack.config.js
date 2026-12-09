/**
 * Build configuration.
 *
 * Extends the default @wordpress/scripts config. With --experimental-modules
 * the default export is two configs: classic scripts and ES modules.
 *
 * - Scripts: admin metabox app (React) and frontend scripts (tracking, modal).
 * - Modules: Interactivity API stores (loaded with wp_enqueue_script_module).
 *
 * Output goes to build/, with a *.asset.php file per entry listing
 * dependencies and a version hash for enqueueing.
 */
const [ scriptConfig, moduleConfig ] = require( '@wordpress/scripts/config/webpack.config' );

module.exports = [
	{
		...scriptConfig,
		entry: {
			'admin/index': './src/admin/index.js',
			'frontend/index': './src/frontend/index.js',
		},
	},
	{
		...moduleConfig,
		entry: {
			'interactivity/view': './src/interactivity/view.js',
		},
	},
];
