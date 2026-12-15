<?php
/**
 * Tests the Dependencies class.
 *
 * @package Tests\WPGraphQL\GF\Integration
 */

namespace Tests\WPGraphQL\GF\Integration;

use PHPUnit\Framework\Attributes\CoversClass;
use WPGraphQL\GF\Dependencies;

/**
 * Class - DependenciesTest
 */
#[CoversClass( Dependencies::class )]
class DependenciesTest extends \Tests\WPGraphQL\GF\TestCase\TestCase {
	/**
	 * Tests that the plugin requires Gravity Forms 3.0.3, and tells admins why it isn't loaded.
	 */
	public function testRequiresGravityForms303(): void {
		$user_id = self::factory()->user->create( [ 'role' => 'administrator' ] );

		// On multisite, `activate_plugins` also requires `manage_network_plugins`.
		if ( is_multisite() ) {
			grant_super_admin( $user_id );
		}

		wp_set_current_user( $user_id );

		$this->assertTrue( Dependencies::check() );
		$this->assertStringNotContainsString( 'must be active', get_echo( 'do_action', [ 'admin_notices' ] ) );

		$version            = \GFCommon::$version;
		\GFCommon::$version = '3.0.2';
		$ready              = Dependencies::check();
		\GFCommon::$version = $version;

		$this->assertFalse( $ready );
		$this->assertStringContainsString( 'Gravity Forms (v3.0.3) must be active', get_echo( 'do_action', [ 'admin_notices' ] ) );
		$this->assertStringContainsString( 'Gravity Forms (v3.0.3) must be active', get_echo( 'do_action', [ 'network_admin_notices' ] ) );
	}

	/**
	 * Tests that the notice is only shown to users who can activate plugins.
	 */
	public function testNoticeRequiresActivatePlugins(): void {
		$version            = \GFCommon::$version;
		\GFCommon::$version = '3.0.2';
		Dependencies::check();
		\GFCommon::$version = $version;

		wp_set_current_user( self::factory()->user->create( [ 'role' => 'editor' ] ) );

		$this->assertStringNotContainsString( 'must be active', get_echo( 'do_action', [ 'admin_notices' ] ) );
	}
}
