<?php
/**
 * Enum Type - PasswordFieldMinStrengthEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.4.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - PasswordFieldMinStrengthEnum
 */
final class PasswordFieldMinStrengthEnum extends EnumType {
	// Individual elements.
	public const SHORT  = 'short';
	public const BAD    = 'bad';
	public const GOOD   = 'good';
	public const STRONG = 'strong';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'PasswordFieldMinStrengthEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Indicates how strong the password should be.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'SHORT'  => [
				'description' => static fn () => __( 'The password strength must be "short" or better.', 'wp-graphql-gravity-forms' ),
				'value'       => self::SHORT,
			],
			'BAD'    => [
				'description' => static fn () => __( 'The password strength must be "bad" or better.', 'wp-graphql-gravity-forms' ),
				'value'       => self::BAD,
			],
			'GOOD'   => [
				'description' => static fn () => __( 'The password strength must be "good" or better.', 'wp-graphql-gravity-forms' ),
				'value'       => self::GOOD,
			],
			'STRONG' => [
				'description' => static fn () => __( 'The password strength must be "strong".', 'wp-graphql-gravity-forms' ),
				'value'       => self::STRONG,
			],
		];
	}
}
