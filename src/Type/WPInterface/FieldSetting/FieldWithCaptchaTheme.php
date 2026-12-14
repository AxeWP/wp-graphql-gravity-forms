<?php
/**
 * GraphQL Interface for a FormField with the `captcha_theme_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

use WPGraphQL\GF\Type\Enum\CaptchaFieldThemeEnum;

/**
 * Class - FieldWithCaptchaTheme
 */
final class FieldWithCaptchaTheme extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'captcha_theme_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithCaptchaThemeSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'captchaTheme' => [
				'type'        => CaptchaFieldThemeEnum::get_type_name(),
				'description' => static fn () => __( 'Determines the theme to be used for the reCAPTCHA field. Only applicable to the recaptcha captcha type.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => ! empty( $source->captchaTheme ) ? $source->captchaTheme : null,
			],
		];
	}
}
