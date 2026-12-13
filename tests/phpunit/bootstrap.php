<?php
/**
 * Bootstrap the PHPUnit tests.
 *
 * @package Tests\WPGraphQL\GF
 *
 * phpcs:disable WordPressVIPMinimum.Files.IncludingFile.UsingVariable
 * phpcs:disable WordPress.NamingConventions.PrefixAllGlobals
 */

declare( strict_types = 1 );

define( 'TESTS_REPO_ROOT_DIR', dirname( __DIR__, 2 ) );

// Load Composer dependencies if applicable.
if ( file_exists( TESTS_REPO_ROOT_DIR . '/vendor/autoload.php' ) ) {
	require_once TESTS_REPO_ROOT_DIR . '/vendor/autoload.php';
}

// Detect where to load the WordPress tests environment from.
if ( false !== getenv( 'WP_TESTS_DIR' ) ) {
	$_test_root = getenv( 'WP_TESTS_DIR' );
} elseif ( false !== getenv( 'WP_DEVELOP_DIR' ) ) {
	$_test_root = getenv( 'WP_DEVELOP_DIR' ) . '/tests/phpunit';
} elseif ( false !== getenv( 'WP_PHPUNIT__DIR' ) ) {
	$_test_root = getenv( 'WP_PHPUNIT__DIR' );
} elseif ( file_exists( TESTS_REPO_ROOT_DIR . '/../../../../../tests/phpunit/includes/functions.php' ) ) {
	$_test_root = TESTS_REPO_ROOT_DIR . '/../../../../../tests/phpunit';
} else { // Fallback.
	$_test_root = '/tmp/wordpress-tests-lib';
}

// Give access to tests_add_filter() function.
require_once $_test_root . '/includes/functions.php';

// Mock the PHP functions that require real HTTP uploads.
require_once __DIR__ . '/Helper/functions.php';

// Use the reCAPTCHA test keys: https://developers.google.com/recaptcha/docs/faq .
define( 'GF_RECAPTCHA_PUBLIC_KEY', '6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI' );
define( 'GF_RECAPTCHA_PRIVATE_KEY', '6LeIxAcTAAAAAGG-vFI1TnRWxMZNFuojJ4WifJWe' );

// We use GRAPHQL_DEBUG responses in our tests.
tests_add_filter( 'graphql_debug_enabled', '__return_true', 99 );

// Load the plugin and its dependencies.
tests_add_filter(
	'muplugins_loaded',
	static function (): void {
		$plugins_dir = dirname( TESTS_REPO_ROOT_DIR );

		// Required dependencies.
		$plugins = [
			'wp-graphql/wp-graphql.php',
			'gravityforms/gravityforms.php',
			'wp-graphql-upload/wp-graphql-upload.php',
		];

		// Optional Gravity Forms add-ons. Their tests are skipped when the add-on isn't installed.
		$addons = [
			'gravityformschainedselects/chainedselects.php',
			'gravityformsquiz/quiz.php',
			'gravityformssignature/signature.php',
		];

		foreach ( $plugins as $plugin ) {
			require_once $plugins_dir . '/' . $plugin;
		}

		foreach ( $addons as $addon ) {
			if ( file_exists( $plugins_dir . '/' . $addon ) ) {
				require_once $plugins_dir . '/' . $addon;
			}
		}

		// Require ( to bypass require_once ).
		require TESTS_REPO_ROOT_DIR . '/wp-graphql-gravity-forms.php';
	}
);

// Install Gravity Forms, since the test suite starts with a fresh database.
tests_add_filter(
	'setup_theme',
	static function (): void {
		if ( function_exists( 'gf_upgrade' ) ) {
			gf_upgrade()->install();
		}
	}
);

// Start up the WP testing environment.
require $_test_root . '/includes/bootstrap.php';
