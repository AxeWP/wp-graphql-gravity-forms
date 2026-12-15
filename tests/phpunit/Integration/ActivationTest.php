<?php
/**
 * Tests the plugin activation and deactivation callbacks.
 *
 * @package Tests\WPGraphQL\GF\Integration
 */

namespace Tests\WPGraphQL\GF\Integration;

use PHPUnit\Framework\Attributes\CoversFunction;

/**
 * Class - ActivationTest
 */
#[CoversFunction( 'WPGraphQL\GF\activation_callback' )]
#[CoversFunction( 'WPGraphQL\GF\deactivation_callback' )]
class ActivationTest extends \Tests\WPGraphQL\GF\TestCase\TestCase {
	/**
	 * Tests the activation callback.
	 */
	public function testActivation(): void {
		delete_option( 'wp_graphql_gf_version' );
		$fired = did_action( 'graphql_gf_activate' );

		\WPGraphQL\GF\activation_callback();

		$this->assertSame( $fired + 1, did_action( 'graphql_gf_activate' ) );
		$this->assertSame( WPGRAPHQL_GF_VERSION, get_option( 'wp_graphql_gf_version' ) );
	}

	/**
	 * Tests the deactivation callback.
	 */
	public function testDeactivation(): void {
		$fired = did_action( 'graphql_gf_deactivate' );

		\WPGraphQL\GF\deactivation_callback();

		$this->assertSame( $fired + 1, did_action( 'graphql_gf_deactivate' ) );
	}
}
