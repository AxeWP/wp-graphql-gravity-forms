<?php
/**
 * Tests the Gravity Forms settings queries.
 *
 * @package Tests\WPGraphQL\GF\Integration\Type\WPObject\Settings
 */

namespace Tests\WPGraphQL\GF\Integration\Type\WPObject\Settings;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\Helper\GFHelpers\Dummy;
use WPGraphQL\GF\Type\Enum\CurrencyEnum;
use WPGraphQL\GF\Type\Enum\FormThemeEnum;
use WPGraphQL\GF\Type\WPObject\Settings\Logger;
use WPGraphQL\GF\Type\WPObject\Settings\Settings;
use WPGraphQL\GF\Type\WPObject\Settings\SettingsLogging;

/**
 * Class - SettingsTest
 */
#[CoversClass( CurrencyEnum::class )]
#[CoversClass( FormThemeEnum::class )]
#[CoversClass( Logger::class )]
#[CoversClass( Settings::class )]
#[CoversClass( SettingsLogging::class )]
class SettingsTest extends \Tests\WPGraphQL\GF\TestCase\TestCase {
	/**
	 * Provides access to dummy functions.
	 *
	 * @var \Tests\WPGraphQL\GF\Helper\Dummy
	 */
	public $dummy;
	public array $options;

	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		$this->dummy = new Dummy();

		parent::setUp();

		$this->options = [
			'currency'                => [ 'rg_gforms_currency' => 'ILS' ],
			'hasBackgroundUpdates'    => [ 'gform_enable_background_updates' => $this->dummy->yesno() ],
			'hasDefaultCss'           => [ 'rg_gforms_disable_css' => $this->dummy->yesno() ],
			'hasToolbar'              => [ 'gform_enable_toolbar_menu' => $this->dummy->yesno() ],
			'isLoggingEnabled'        => [ 'gform_enable_logging' => $this->dummy->yesno() ],
			'isNoConflictModeEnabled' => [ 'gform_enable_noconflict' => $this->dummy->yesno() ],
		];

		foreach ( $this->options as $key => $setting ) {
			$key = key( $setting );
			update_option( $key, $setting[ $key ] );
		}
	}

	/**
	 * Tests the theme, background notification and Akismet settings.
	 */
	public function testGlobalSettings(): void {
		update_option( 'rg_gforms_default_theme', 'orbital' );
		update_option( 'gform_enable_async_notifications', '1' );

		$actual = $this->graphql( [ 'query' => '{ gfSettings { defaultTheme hasBackgroundNotifications isAkismetEnabled } }' ] );

		delete_option( 'rg_gforms_default_theme' );
		delete_option( 'gform_enable_async_notifications' );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( 'ORBITAL', $actual['data']['gfSettings']['defaultTheme'] );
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

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertFalse( $actual['data']['gfSettings']['hasDefaultCss'] );
	}

	/**
	 * Tests the loggers from the Gravity Forms logging settings.
	 *
	 * @param mixed                                $settings The logging add-on settings.
	 * @param ?array<int,array<string,bool|string>> $expected The expected loggers.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'loggersProvider' )]
	public function testLoggers( $settings, ?array $expected ): void {
		$logging  = \GFLogging::get_instance();
		$original = $logging->get_plugin_settings();

		$logging->update_plugin_settings( $settings );

		$actual = $this->graphql( [ 'query' => '{ gfSettings { logging { loggers { isEnabled name } } } }' ] );

		// GFAddOn caches plugin settings in a static, which the DB rollback doesn't reset.
		$logging->update_plugin_settings( $original );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( $expected, $actual['data']['gfSettings']['logging']['loggers'] );
	}

	/**
	 * Data provider for testLoggers().
	 *
	 * @return array<string,array{0:mixed,1:?array<int,array<string,bool|string>>}>
	 */
	public static function loggersProvider(): array {
		return [
			'enabled'  => [
				[ 'gravityforms' => [ 'enable' => '1' ] ],
				[
					[
						'isEnabled' => true,
						'name'      => 'Gravity Forms Core',
					],
				],
			],
			'disabled' => [
				[ 'gravityforms' => [ 'enable' => '0' ] ],
				[
					[
						'isEnabled' => false,
						'name'      => 'Gravity Forms Core',
					],
				],
			],
			'unset'    => [ false, null ],
		];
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
					isNoConflictModeEnabled
					logging {
						isLoggingEnabled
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
					$this->expectedField( 'isNoConflictModeEnabled', $this->options['isNoConflictModeEnabled']['gform_enable_noconflict'] ),
					$this->expectedObject(
						'logging',
						[
							$this->expectedField( 'isLoggingEnabled', $this->options['isLoggingEnabled']['gform_enable_logging'] ),
						]
					),
				]
			),
		];
	}
}
