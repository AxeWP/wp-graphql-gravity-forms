<?php
/**
 * Tests the Gravity Forms settings queries.
 *
 * @package Tests\WPGraphQL\GF
 */

namespace Tests\WPGraphQL\GF\Integration;

use Tests\WPGraphQL\GF\Helper\GFHelpers\Dummy;
use Tests\WPGraphQL\GF\Helper\GFHelpers\GFHelpers;
use WPGraphQL\GF\Type\Enum\RecaptchaTypeEnum;

/**
 * Class - SettingsTest
 */
class SettingsTest extends \Tests\WPGraphQL\GF\TestCase\TestCase {
	public $instance;

	/**
	 * Provides access to dummy functions.
	 *
	 * @var \Tests\WPGraphQL\GF\Helper\Dummy
	 */
	public $dummy;
	public array $options;

	public function setUp(): void {
		$this->dummy = new Dummy();

		// Before...
		parent::setUp();

		$this->options = [
			'currency'                => [ 'rg_gforms_currency' => 'ILS' ],
			'hasBackgroundUpdates'    => [ 'gform_enable_background_updates' => $this->dummy->yesno() ],
			'hasDefaultCss'           => [ 'rg_gforms_disable_css' => $this->dummy->yesno() ],
			'hasToolbar'              => [ 'gform_enable_toolbar_menu' => $this->dummy->yesno() ],
			'isHtml5Enabled'          => [ 'rg_gforms_enable_html5' => $this->dummy->yesno() ],
			'isLoggingEnabled'        => [ 'gform_enable_logging' => $this->dummy->yesno() ],
			'isNoConflictModeEnabled' => [ 'gform_enable_noconflict' => $this->dummy->yesno() ],
			'recaptchaType'           => [ 'rg_gforms_captcha_type' => 'invisible' ],
			'publicKey'               => [ 'rg_gforms_captcha_public_key' => '6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI' ],
		];

		foreach ( $this->options as $key => $setting ) {
			$key = key( $setting );
			update_option( $key, $setting[ $key ] );
		}
		\WPGraphQL::clear_schema();
	}

	public function tearDown(): void {
		// Your tear down methods here.

		unset( $this->instance );
		\WPGraphQL::clear_schema();

		// Then...
		parent::tearDown();
	}

	// Tests.

	/**
	 * Tests the background notification and Akismet settings.
	 */
	public function testGlobalSettings(): void {
		update_option( 'gform_enable_async_notifications', '1' );

		$actual = $this->graphql( [ 'query' => '{ gfSettings { hasBackgroundNotifications isAkismetEnabled } }' ] );

		delete_option( 'gform_enable_async_notifications' );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertTrue( $actual['data']['gfSettings']['hasBackgroundNotifications'] );
		// Akismet isn't installed in the test environment.
		$this->assertFalse( $actual['data']['gfSettings']['isAkismetEnabled'] );

		update_option( 'gform_enable_async_notifications', '0' );

		$actual = $this->graphql( [ 'query' => '{ gfSettings { hasBackgroundNotifications } }' ] );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertFalse( $actual['data']['gfSettings']['hasBackgroundNotifications'] );
	}

	/**
	 * Tests that `isAkismetEnabled` follows the Gravity Forms setting when Akismet is available.
	 *
	 * Runs in its own process, since the Akismet stub can't be removed and would enable spam checks in other tests.
	 *
	 * @runInSeparateProcess
	 * @preserveGlobalState disabled
	 */
	#[\PHPUnit\Framework\Attributes\RunInSeparateProcess]
	#[\PHPUnit\Framework\Attributes\PreserveGlobalState( false )]
	public function testIsAkismetEnabled(): void {
		$stub = new class() {
			public static function http_post(): void {}
		};
		class_alias( get_class( $stub ), 'Akismet' );

		$query = '{ gfSettings { isAkismetEnabled } }';

		update_option( 'rg_gforms_enable_akismet', '1' );
		$actual = $this->graphql( [ 'query' => $query ] );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertTrue( $actual['data']['gfSettings']['isAkismetEnabled'] );

		update_option( 'rg_gforms_enable_akismet', '0' );
		$actual = $this->graphql( [ 'query' => $query ] );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertFalse( $actual['data']['gfSettings']['isAkismetEnabled'] );
	}

	/**
	 * Tests that `hasDefaultCss` respects the `gform_disable_css` filter.
	 */
	public function testHasDefaultCssFilter(): void {
		update_option( 'rg_gforms_disable_css', false );
		add_filter( 'gform_disable_css', '__return_true' );

		$actual = $this->graphql( [ 'query' => '{ gfSettings { hasDefaultCss } }' ] );

		remove_filter( 'gform_disable_css', '__return_true' );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertFalse( $actual['data']['gfSettings']['hasDefaultCss'] );
	}

	/**
	 * Tests GfSettings object.
	 */
	public function testSettings() {
		$query = '
			query gfSettings {
				gfSettings {
					currency
					hasBackgroundUpdates
					hasDefaultCss
					hasToolbar
					isHtml5Enabled
					isNoConflictModeEnabled
					logging {
						isLoggingEnabled
						loggers {
							isEnabled
							name
						}
					}
					recaptcha {
						publicKey
						type
					}
				}
			}
		';

		$response = $this->graphql( compact( 'query' ) );
		$this->assertArrayNotHasKey( 'errors', $response, 'field has errors' );

		$expected = $this->expected_field_response();

		$this->assertQuerySuccessful( $response, $expected );
	}

	public function expected_field_response(): array {
		return [
			$this->expectedObject(
				'gfSettings',
				[
					$this->expectedField( 'currency', $this->options['currency']['rg_gforms_currency'] ),
					$this->expectedField( 'hasBackgroundUpdates', $this->options['hasBackgroundUpdates']['gform_enable_background_updates'] ),
					$this->expectedField( 'hasDefaultCss', ! $this->options['hasDefaultCss']['rg_gforms_disable_css'] ),
					$this->expectedField( 'hasToolbar', $this->options['hasToolbar']['gform_enable_toolbar_menu'] ),
					$this->expectedField( 'isHtml5Enabled', $this->options['isHtml5Enabled']['rg_gforms_enable_html5'] ),
					$this->expectedField( 'isNoConflictModeEnabled', $this->options['isNoConflictModeEnabled']['gform_enable_noconflict'] ),
					$this->expectedObject(
						'logging',
						[
							$this->expectedField( 'isLoggingEnabled', $this->options['isLoggingEnabled']['gform_enable_logging'] ),
						]
					),
					$this->expectedObject(
						'recaptcha',
						[
							$this->expectedField( 'publicKey', $this->options['publicKey']['rg_gforms_captcha_public_key'] ),
							$this->expectedField( 'type', GFHelpers::get_enum_for_value( RecaptchaTypeEnum::get_type_name(), $this->options['recaptchaType']['rg_gforms_captcha_type'] ) ),
						]
					),
				]
			),
		];
	}
}
