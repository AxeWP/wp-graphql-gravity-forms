<?php
/**
 * GraphQL Interface for a FormField with the `password_strength_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

use WPGraphQL\GF\Type\Enum\PasswordFieldMinStrengthEnum;

/**
 * Class - FieldWithPasswordStrength
 */
final class FieldWithPasswordStrength extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'password_strength_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithPasswordStrengthSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'hasPasswordStrengthIndicator' => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Indicates whether the field displays the password strength indicator.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => ! empty( $source->passwordStrengthEnabled ),
			],
			'minPasswordStrength'          => [
				'type'        => PasswordFieldMinStrengthEnum::get_type_name(),
				'description' => static fn () => __( 'Indicates how strong the password should be.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
