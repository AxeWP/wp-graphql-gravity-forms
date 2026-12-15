<?php
/**
 * Tests the Main class.
 *
 * @package Tests\WPGraphQL\GF
 */

namespace Tests\WPGraphQL\GF\Integration;

use PHPUnit\Framework\Attributes\CoversClass;
use WPGraphQL\GF\Dependencies;
use WPGraphQL\GF\Main;

/**
 * Class - MainTest
 */
#[CoversClass( Dependencies::class )]
#[CoversClass( Main::class )]
class MainTest extends \Tests\WPGraphQL\GF\TestCase\TestCase {
	/**
	 * Tests that `graphql_gf_init` only fires when the plugin is initialized.
	 */
	public function testInitFiresOnce(): void {
		Main::get_instance();

		$this->assertSame( 1, did_action( 'graphql_gf_init' ) );
	}

	/**
	 * Tests that the plugin requires Gravity Forms 3.0.3.
	 */
	public function testDependenciesRequireGravityForms303(): void {
		$version = \GFCommon::$version;

		\GFCommon::$version = '3.0.2';
		$ready              = Dependencies::check();
		\GFCommon::$version = $version;

		$this->assertFalse( $ready );
		$this->assertTrue( Dependencies::check() );
	}
}
