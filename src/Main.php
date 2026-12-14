<?php
/**
 * Initializes a singleton instance of the plugin.
 *
 * @package WPGraphQL\GF
 * @since   0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF;

use WPGraphQL\GF\Vendor\AxeWP\Common\Contracts\Traits\Singleton;
use WPGraphQL\GF\Vendor\AxeWP\Common\Core\Config;

/**
 * Class - Main
 *
 * @internal
 */
final class Main {
	use Singleton;

	/**
	 * Registrable classes are entrypoints that "hook" into WordPress.
	 *
	 * @var class-string<\WPGraphQL\GF\Vendor\AxeWP\Common\Contracts\Interfaces\Registrable>[]
	 */
	private const REGISTRABLE_CLASSES = [
		// Extensions.
		Extensions\GFChainedSelects\GFChainedSelects::class,
		Extensions\GFQuiz\GFQuiz::class,
		Extensions\GFSignature\GFSignature::class,
		Extensions\WPGatsby\WPGatsby::class,
		Extensions\WPGraphQLContentBlocks\WPGraphQLContentBlocks::class,
		Extensions\WPGraphQLSmartCache\WPGraphQLSmartCache::class,
		Extensions\WPJamstackDeployments\WPJamstackDeployments::class,
		// Core.
		CoreSchemaFilters::class,
		UpdateChecker::class,
		Registry\TypeRegistry::class,
	];

	/**
	 * {@inheritDoc}
	 */
	protected function __construct() {
		$this->setup();

		/**
		 * Fire off init action.
		 */
		do_action( 'graphql_gf_init' );
	}

	/**
	 * Sets up the plugin.
	 */
	private function setup(): void {
		// Set up the axewp-common hook prefix.
		Config::set_hook_prefix( 'graphql_gf' );

		// Loop through all the classes, instantiate them, and register any hooks.
		foreach ( self::REGISTRABLE_CLASSES as $class_name ) {
			$instance = new $class_name();

			$instance->register_hooks();
		}
	}
}
