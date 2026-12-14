<?php
/**
 * Enum Type - FieldFiltersOperatorInputEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.0.1
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FieldFiltersOperatorEnum
 */
final class FieldFiltersOperatorInputEnum extends EnumType {
	// Individual elements.
	public const CONTAINS              = 'contains';
	public const GREATER_THAN          = '>';
	public const GREATER_THAN_OR_EQUAL = '>=';
	public const IN                    = 'in';
	public const IS                    = 'is';
	public const IS_NOT                = 'is not';
	public const LESS_THAN             = '<';
	public const LESS_THAN_OR_EQUAL    = '<=';
	public const LIKE                  = 'like';
	public const NOT_IN                = 'not in';
	public const NOT_LIKE              = 'not like';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FieldFiltersOperatorEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'The operator to use for filtering.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'CONTAINS'              => [
				'description' => static fn () => __( 'Find field values that contain the passed value. Only one value may be passed when using this operator. SQL Equivalent: `LIKE %value%`.', 'wp-graphql-gravity-forms' ),
				'value'       => self::CONTAINS,
			],
			'GREATER_THAN'          => [
				'description' => static fn () => __( 'Find field values that are greater than the passed value. Only one value may be passed when using this operator. SQL Equivalent: `>`.', 'wp-graphql-gravity-forms' ),
				'value'       => self::GREATER_THAN,
			],
			'GREATER_THAN_OR_EQUAL' => [
				'description' => static fn () => __( 'Find field values that are greater than or equal to the passed value. Only one value may be passed when using this operator. SQL Equivalent: `>=`.', 'wp-graphql-gravity-forms' ),
				'value'       => self::GREATER_THAN_OR_EQUAL,
			],
			'IN'                    => [
				'description' => static fn () => __( 'Default. Find field values that are equal to one of the values in the passed array. Default.', 'wp-graphql-gravity-forms' ),
				'value'       => self::IN,
			],
			'IS'                    => [
				'description' => static fn () => __( 'Find field values that are an exact match for the passed value. Only one value may be passed when using this operator. SQL Equivalent: `=`.', 'wp-graphql-gravity-forms' ),
				'value'       => self::IS,
			],
			'IS_NOT'                => [
				'description' => static fn () => __( 'Find field values that are NOT an exact match for the passed value. Only one value may be passed when using this operator. SQL Equivalent: `NOT`.', 'wp-graphql-gravity-forms' ),
				'value'       => self::IS_NOT,
			],
			'LESS_THAN'             => [
				'description' => static fn () => __( 'Find field values that are less than the passed value. Only one value may be passed when using this operator. SQL Equivalent: `<`.', 'wp-graphql-gravity-forms' ),
				'value'       => self::LESS_THAN,
			],
			'LESS_THAN_OR_EQUAL'    => [
				'description' => static fn () => __( 'Find field values that are less than or equal to the passed value. Only one value may be passed when using this operator. SQL Equivalent: `<=`.', 'wp-graphql-gravity-forms' ),
				'value'       => self::LESS_THAN_OR_EQUAL,
			],
			'LIKE'                  => [
				'description' => static fn () => __( 'Find field values that are an exact match for the passed value. SQL wildcards are supported. Only one value may be passed when using this operator. SQL Equivalent: `LIKE`.', 'wp-graphql-gravity-forms' ),
				'value'       => self::LIKE,
			],
			'NOT_IN'                => [
				'description' => static fn () => __( 'Find field values that do NOT match those in the values array.', 'wp-graphql-gravity-forms' ),
				'value'       => self::NOT_IN,
			],
			'NOT_LIKE'              => [
				'description' => static fn () => __( 'Find field values that do NOT match the passed value. SQL wildcards are supported, except on Number fields. Only one value may be passed when using this operator. SQL Equivalent: `NOT LIKE`.', 'wp-graphql-gravity-forms' ),
				'value'       => self::NOT_LIKE,
			],
		];
	}
}
