<?php
/**
 * Enum Type - FormLimitEntriesPeriodEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.4.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FormLimitEntriesPeriodEnum
 */
final class FormLimitEntriesPeriodEnum extends EnumType {
	// Individual elements.
	public const DAY   = 'day';
	public const WEEK  = 'week';
	public const MONTH = 'month';
	public const YEAR  = 'year';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormLimitEntriesPeriodEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'When limitEntries is set to 1, this property specifies the time period during which submissions are allowed.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'DAY'   => [
				'description' => static fn () => __( 'Limit entries by "day".', 'wp-graphql-gravity-forms' ),
				'value'       => self::DAY,
			],
			'WEEK'  => [
				'description' => static fn () => __( 'Limit entries by "week".', 'wp-graphql-gravity-forms' ),
				'value'       => self::WEEK,
			],
			'MONTH' => [
				'description' => static fn () => __( 'Limit entries by "month".', 'wp-graphql-gravity-forms' ),
				'value'       => self::MONTH,
			],
			'YEAR'  => [
				'description' => static fn () => __( 'Limit entries by "year".', 'wp-graphql-gravity-forms' ),
				'value'       => self::YEAR,
			],
		];
	}
}
