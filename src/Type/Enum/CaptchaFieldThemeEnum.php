<?php
/**
 * Enum Type - CaptchaFieldThemeEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.4.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - CaptchaFieldThemeEnum
 */
final class CaptchaFieldThemeEnum extends EnumType {
	// Individual elements.
	public const DARK  = 'dark';
	public const LIGHT = 'light';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'CaptchaFieldThemeEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'The theme to be used for the reCAPTCHA field.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'LIGHT' => [
				'description' => static fn () => __( 'Light reCAPTCHA theme.', 'wp-graphql-gravity-forms' ),
				'value'       => self::LIGHT,
			],
			'DARK'  => [
				'description' => static fn () => __( 'Dark reCAPTCHA theme.', 'wp-graphql-gravity-forms' ),
				'value'       => self::DARK,
			],
		];
	}
}
