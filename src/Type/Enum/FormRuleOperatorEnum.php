<?php
/**
 * Enum Type - FormRuleOperatorEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.4.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Utils\Utils;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FormRuleOperatorEnum
 */
final class FormRuleOperatorEnum extends EnumType {
	// Individual elements.
	public const IS           = 'is';
	public const IS_NOT       = 'isnot';
	public const CONTAINS     = 'contains';
	public const GREATER_THAN = '>';
	public const LESS_THAN    = '<';
	public const STARTS_WITH  = 'starts_with';
	public const ENDS_WITH    = 'ends_with';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormRuleOperatorEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Operator to be used when evaluating logic rules.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'IS'           => [
				'description' => static fn () => __( 'Evaluates values that match the comparison value.', 'wp-graphql-gravity-forms' ),
				'value'       => self::IS,
			],
			'IS_NOT'       => [
				'description' => static fn () => __( 'Evaluates values that do NOT match the comparison value.', 'wp-graphql-gravity-forms' ),
				'value'       => self::IS_NOT,
			],
			'CONTAINS'     => [
				'description' => static fn () => __( 'Evaluates values that CONTAIN the comparison value.', 'wp-graphql-gravity-forms' ),
				'value'       => self::CONTAINS,
			],
			'GREATER_THAN' => [
				'description' => static fn () => __( 'Evaluates values that are GREATER than the comparison value.', 'wp-graphql-gravity-forms' ),
				'value'       => self::GREATER_THAN,
			],
			'LESS_THAN'    => [
				'description' => static fn () => __( 'Evaluates values that are LESS than the comparison value.', 'wp-graphql-gravity-forms' ),
				'value'       => self::LESS_THAN,
			],
			'STARTS_WITH'  => [
				'description' => static fn () => __( 'Evaluates values that START with the comparison value.', 'wp-graphql-gravity-forms' ),
				'value'       => self::STARTS_WITH,
			],
			'ENDS_WITH'    => [
				'description' => static fn () => __( 'Evaluates values that END with the comparison value.', 'wp-graphql-gravity-forms' ),
				'value'       => self::ENDS_WITH,
			],
		];
	}

	/**
	 * Normalizes the operator aliases Gravity Forms accepts (e.g. `greater_than`) to the enum values.
	 *
	 * @param mixed $operator The stored operator.
	 */
	public static function normalize( $operator ): ?string {
		$aliases = [
			'greater_than' => self::GREATER_THAN,
			'less_than'    => self::LESS_THAN,
		];

		if ( is_string( $operator ) ) {
			$operator = $aliases[ $operator ] ?? $operator;
		}

		return Utils::get_supported_enum_value( self::get_type_name(), $operator );
	}
}
