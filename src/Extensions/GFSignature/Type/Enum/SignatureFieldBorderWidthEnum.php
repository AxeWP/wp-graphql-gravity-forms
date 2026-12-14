<?php
/**
 * Enum Type - SignatureFieldBorderWidthEnum
 *
 * @package WPGraphQL\GF\Extensions\GFSignature\Type\Enum,
 * @since 0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Extensions\GFSignature\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - SignatureFieldBorderWidthEnum
 */
final class SignatureFieldBorderWidthEnum extends EnumType {
	// Individual elements.
	public const NONE   = '0';
	public const SMALL  = '1';
	public const MEDIUM = '2';
	public const LARGE  = '3';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'SignatureFieldBorderWidthEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Width of the border around the signature area.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'NONE'   => [
				'description' => static fn () => __( 'No border width.', 'wp-graphql-gravity-forms' ),
				'value'       => self::NONE,
			],
			'SMALL'  => [
				'description' => static fn () => __( 'A small border width.', 'wp-graphql-gravity-forms' ),
				'value'       => self::SMALL,
			],
			'MEDIUM' => [
				'description' => static fn () => __( 'A medium border width.', 'wp-graphql-gravity-forms' ),
				'value'       => self::MEDIUM,
			],
			'LARGE'  => [
				'description' => static fn () => __( 'A large border width.', 'wp-graphql-gravity-forms' ),
				'value'       => self::LARGE,
			],
		];
	}
}
