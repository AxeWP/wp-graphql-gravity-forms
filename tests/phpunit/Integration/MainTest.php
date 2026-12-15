<?php
/**
 * Tests the Main class.
 *
 * @package Tests\WPGraphQL\GF\Integration
 */

namespace Tests\WPGraphQL\GF\Integration;

use PHPUnit\Framework\Attributes\CoversClass;
use WPGraphQL\GF\Main;

/**
 * Class - MainTest
 */
#[CoversClass( Main::class )]
class MainTest extends \Tests\WPGraphQL\GF\TestCase\TestCase {
	/**
	 * Tests that `graphql_gf_init` only fires when the plugin is initialized.
	 */
	public function testInitFiresOnce(): void {
		Main::get_instance();

		$this->assertSame( 1, did_action( 'graphql_gf_init' ) );
	}
}
