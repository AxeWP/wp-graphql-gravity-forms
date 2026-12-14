<?php
/**
 * Enum Type - CaptchaFieldTypeEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.4.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - CaptchaFieldTypeEnum
 */
final class CaptchaFieldTypeEnum extends EnumType {
	// Individual elements.
	public const RECAPTCHA = 'recaptcha';
	public const SIMPLE    = 'simple_captcha';
	public const MATH      = 'math';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'CaptchaFieldTypeEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Type of CAPTCHA field to be used.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'RECAPTCHA' => [
				'description' => static fn () => __( 'reCAPTCHA type.', 'wp-graphql-gravity-forms' ),
				'value'       => self::RECAPTCHA,
			],
			'SIMPLE'    => [
				'description' => static fn () => __( 'Simple CAPTCHA type.', 'wp-graphql-gravity-forms' ),
				'value'       => self::SIMPLE,
			],
			'MATH'      => [
				'description' => static fn () => __( 'Math CAPTCHA type.', 'wp-graphql-gravity-forms' ),
				'value'       => self::MATH,
			],
		];
	}
}
