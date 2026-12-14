<?php
/**
 * Enum Type - AddressFieldTypeEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.4.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - AddressFieldTypeEnum
 */
final class AddressFieldTypeEnum extends EnumType {
	// Individual elements.
	public const INTERNATIONAL = 'international';
	public const US            = 'us';
	public const CANADIAN      = 'canadian';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'AddressFieldTypeEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Determines the type of address to be displayed.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'INTERNATIONAL' => [
				'description' => static fn () => __( 'International address type.', 'wp-graphql-gravity-forms' ),
				'value'       => self::INTERNATIONAL,
			],
			'US'            => [
				'description' => static fn () => __( 'United States address type.', 'wp-graphql-gravity-forms' ),
				'value'       => self::US,
			],
			'CANADA'        => [
				'description' => static fn () => __( 'Canada address type.', 'wp-graphql-gravity-forms' ),
				'value'       => self::CANADIAN,
			],
		];
	}
}
