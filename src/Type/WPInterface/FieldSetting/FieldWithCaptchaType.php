<?php
/**
 * GraphQL Interface for a FormField with the `captcha_type_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

use WPGraphQL\GF\Type\Enum\CaptchaFieldTypeEnum;

/**
 * Class - FieldWithCaptchaType
 */
final class FieldWithCaptchaType extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'captcha_type_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithCaptchaTypeSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'captchaType' => [
				'type'        => CaptchaFieldTypeEnum::get_type_name(),
				'description' => static fn () => __( 'Determines the type of CAPTCHA field to be used.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => ! empty( $source->captchaType ) ? $source->captchaType : 'recaptcha',
			],
			'isInvisible' => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether the reCAPTCHA is invisible. Null for other CAPTCHA types.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ): ?bool => self::is_recaptcha( $source ) ? $source->gfField->is_invisible_recaptcha() : null,
			],
			'siteKey'     => [
				'type'        => 'String',
				'description' => static fn () => __( 'The reCAPTCHA site key used to render the field. Null for other CAPTCHA types.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ): ?string => self::is_recaptcha( $source ) ? ( $source->gfField->get_site_key() ?: null ) : null,
			],
		];
	}

	/**
	 * Whether the field is a reCAPTCHA field.
	 *
	 * @param \WPGraphQL\GF\Model\FormField $source The form field model.
	 */
	private static function is_recaptcha( $source ): bool {
		return $source->gfField instanceof \GF_Field_CAPTCHA && ! in_array( $source->gfField->captchaType, [ 'simple_captcha', 'math' ], true );
	}
}
