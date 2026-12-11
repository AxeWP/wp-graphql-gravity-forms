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

	public function setUp(): void {
		// Before...
		parent::setUp();

		\WPGraphQL::clear_schema();
	}

	public function tearDown(): void {
		// Your tear down methods here.

		unset( $this->instance );
		\WPGraphQL::clear_schema();

		// Then...
		parent::tearDown();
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
