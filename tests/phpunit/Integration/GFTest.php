<?php
/**
 * Tests the GF class.
 *
 * @package Tests\WPGraphQL\GF
 */

namespace Tests\WPGraphQL\GF\Integration;

use WPGraphQL\GF\GF;

/**
 * Class - GFTest
 */
class GFTest extends \Tests\WPGraphQL\GF\TestCase\TestCase {
	public $instance;

	public function set_up(): void {
		// Before...
		parent::set_up();

		\WPGraphQL::clear_schema();
	}

	public function tear_down(): void {
		// Your tear down methods here.

		unset( $this->instance );
		\WPGraphQL::clear_schema();

		// Then...
		parent::tear_down();
	}

	public function testInstance() {
		$this->instance = new GF();

		$this->assertTrue( $this->instance instanceof GF );
	}

	public function testInstanceBeforeInstantiation() {
		$instances = GF::instance();
		$this->assertNotEmpty( $instances );
	}
}
