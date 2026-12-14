<?php
/**
 * Enum Type - FieldFiltersModeEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.4.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FieldFiltersModeEnum
 */
final class FieldFiltersModeEnum extends EnumType {
	// Individual elements.
	public const ALL = 'all';
	public const ANY = 'any';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FieldFiltersModeEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Whether to filter by ALL or ANY of the field filters. Default is ALL.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'ALL' => [
				'description' => static fn () => __( 'All field filters (default).', 'wp-graphql-gravity-forms' ),
				'value'       => self::ALL,
			],
			'ANY' => [
				'description' => static fn () => __( 'Any field filters.', 'wp-graphql-gravity-forms' ),
				'value'       => self::ANY,
			],
		];
	}
}
