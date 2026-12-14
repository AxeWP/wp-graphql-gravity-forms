<?php
/**
 * Enum Type - NumberFieldFormatEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.4.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - NumberFieldFormatEnum
 */
final class NumberFieldFormatEnum extends EnumType {
	// Individual elements.
	public const CURRENCY      = 'currency';
	public const DECIMAL_DOT   = 'decimal_dot';
	public const DECIMAL_COMMA = 'decimal_comma';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'NumberFieldFormatEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'The format allowed for the number field. .', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'CURRENCY'      => [
				'description' => static fn () => __( 'Currency format.', 'wp-graphql-gravity-forms' ),
				'value'       => self::CURRENCY,
			],
			'DECIMAL_DOT'   => [
				'description' => static fn () => __( 'Decimal-dot format (e.g. 9,999.99).', 'wp-graphql-gravity-forms' ),
				'value'       => self::DECIMAL_DOT,
			],
			'DECIMAL_COMMA' => [
				'description' => static fn () => __( 'Decimal-comma format (e.g. 9.999,99).', 'wp-graphql-gravity-forms' ),
				'value'       => self::DECIMAL_COMMA,
			],
		];
	}
}
