<?php
/**
 * Tests the GF class.
 *
 * @package Tests\WPGraphQL\GF
 */

use WPGraphQL\GF\GF;

/**
 * Class - GFTest
 */
class GFTest extends \Codeception\TestCase\WPTestCase {
	/**
	 * @var \WpunitTester
	 */
	protected $tester;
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
