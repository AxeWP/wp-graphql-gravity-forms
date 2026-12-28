<?php
/**
 * Plugin Name: WPGraphQL for Gravity Forms
 * Plugin URI: https://github.com/axewp/wp-graphql-gravity-forms
 * GitHub Plugin URI: https://github.com/axewp/wp-graphql-gravity-forms
 * Description: Adds Gravity Forms functionality to the WPGraphQL schema.
 * Author: AxePress Development
 * Author URI: https://axepress.dev
 * Update URI: https://github.com/axewp/wp-graphql-gravity-forms/releases
 * x-release-please-start-version
 * Version: 0.14.0
 * x-release-please-end
 * Text Domain: wp-graphql-gravity-forms
 * Domain Path: /languages
 * Requires at least: 6.9
 * Tested up to: 7.2
 * Requires PHP: 8.2
 * Requires Plugins: wp-graphql
 * Gravity Forms requires at least: 3.0.3
 * WPGraphQL requires at least: 2.21.1
 * WPGraphQL tested up to: 2.30.0
 * License: GPL-3
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 *
 * @package WPGraphQL\GF
 * @author axepress
 * @license GPL-3
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Define plugin constants.
 */
function constants(): void {
	// Plugin version.
	if ( ! defined( 'WPGRAPHQL_GF_VERSION' ) ) {
		define( 'WPGRAPHQL_GF_VERSION', '0.14.0' ); // x-release-please-version.
	}

	// Plugin Folder Path.
	if ( ! defined( 'WPGRAPHQL_GF_PLUGIN_DIR' ) ) {
		define( 'WPGRAPHQL_GF_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
	}

	// Plugin Folder URL.
	if ( ! defined( 'WPGRAPHQL_GF_PLUGIN_URL' ) ) {
		define( 'WPGRAPHQL_GF_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
	}

	// Plugin Root File.
	if ( ! defined( 'WPGRAPHQL_GF_PLUGIN_FILE' ) ) {
		define( 'WPGRAPHQL_GF_PLUGIN_FILE', __FILE__ );
	}

	// Whether to autoload the files or not.
	if ( ! defined( 'WPGRAPHQL_GF_AUTOLOAD' ) ) {
		define( 'WPGRAPHQL_GF_AUTOLOAD', true );
	}

	// Whether to enable untested form fields the files or not.
	if ( ! defined( 'WPGRAPHQL_GF_EXPERIMENTAL_FIELDS' ) ) {
		define( 'WPGRAPHQL_GF_EXPERIMENTAL_FIELDS', false );
	}
}

constants();

// Load the autoloader.
require_once __DIR__ . '/src/Autoloader.php';
if ( ! Autoloader::autoload() ) {
	return;
}

// These must be registered when the file is first included, since `plugins_loaded` has already fired by the time a plugin is activated.
register_activation_hook( __FILE__, __NAMESPACE__ . '\activation_callback' );
register_deactivation_hook( __FILE__, __NAMESPACE__ . '\deactivation_callback' );

// Load the main plugin class once all the plugin dependencies are available.
add_action(
	'plugins_loaded',
	static function (): void {
		if ( ! Dependencies::check() ) {
			return;
		}

		Main::get_instance();
	}
);
