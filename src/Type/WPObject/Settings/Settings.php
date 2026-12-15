<?php
/**
 * GraphQL Object Type - Gravity Forms Settings.
 *
 * @package WPGraphQL\GF\Type\WPObject
 * @since   0.10.2
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPObject\Settings;

use GFCommon;
use WPGraphQL\GF\Type\Enum\CurrencyEnum;
use WPGraphQL\GF\Type\Enum\FormThemeEnum;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\ObjectType;

/**
 * Class - Settings
 */
final class Settings extends ObjectType {
	/**
	 * Field registered in WPGraphQL.
	 *
	 * @var string
	 */
	public static string $field_name = 'gfSettings';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfSettings';
	}

	/**
	 * {@inheritDoc}
	 */
	public function register(): void {
		parent::register();

		$this->register_field();
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Gravity Forms Settings.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'currency'                   => [
				'type'        => CurrencyEnum::get_type_name(),
				'description' => static fn () => __( 'The default currency for your forms. Used for product, credit card, and other fields.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn (): string => GFCommon::get_currency(),
			],
			'defaultTheme'               => [
				'type'        => FormThemeEnum::get_type_name(),
				'description' => static fn () => __( 'The default theme for forms embedded with the block or shortcode.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function (): ?string {
					$theme = \GFForms::get_default_theme();

					return in_array(
						$theme,
						[
							FormThemeEnum::GRAVITY_THEME,
							FormThemeEnum::ORBITAL,
						],
						true
					) ? $theme : null;
				},
			],
			'hasBackgroundNotifications' => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether notifications are sent in the background (asynchronously).', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn (): bool => (bool) get_option( 'gform_enable_async_notifications' ),
			],
			'hasDefaultCss'              => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether to output Gravity Forms\' default CSS.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn (): bool => ! (bool) apply_filters( 'gform_disable_css', get_option( 'rg_gforms_disable_css' ) ), // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Gravity Forms filter.
			],
			'hasBackgroundUpdates'       => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether Gravity Forms to download and install bug fixes and security updates automatically in the background. Requires a valid license key.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn (): bool => (bool) get_option( 'gform_enable_background_updates' ),
			],
			'hasToolbar'                 => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether to display the forms menu in the WordPress top toolbar. The forms menu will display the ten forms recently opened in the form editor.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn (): bool => (bool) get_option( 'gform_enable_toolbar_menu' ),
			],
			'isAkismetEnabled'           => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether the Akismet integration is enabled. Always false when Akismet isn\'t installed, or the Gravity Forms Akismet Add-On handles it.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn (): bool => (bool) GFCommon::akismet_enabled( 0 ),
			],
			'isNoConflictModeEnabled'    => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Enable to prevent extraneous scripts and styles from being printed on a Gravity Forms admin pages, reducing conflicts with other plugins and themes.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn (): bool => (bool) get_option( 'gform_enable_noconflict' ),
			],
			'logging'                    => [
				'type'        => SettingsLogging::get_type_name(),
				'description' => static fn () => __( 'Logging settings.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn () => [],
			],
		];
	}

	/**
	 * Register settings query.
	 */
	protected function register_field(): void {
		register_graphql_field(
			'RootQuery',
			self::$field_name,
			[
				'description' => static fn () => __( 'Gravity Forms settings.', 'wp-graphql-gravity-forms' ),
				'type'        => self::get_type_name(),
				'resolve'     => static fn () => [],
			]
		);
	}
}
