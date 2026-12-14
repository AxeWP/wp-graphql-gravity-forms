<?php
/**
 * Enum Type - AmPmEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since 0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - AmPmEnum
 */
final class AmPmEnum extends EnumType {
	// Individual elements.
	public const AM = 'am';
	public const PM = 'pm';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'AmPmEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'The AM or PM cycle in a 12-hour clock.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'AM' => [
				'description' => static fn () => __( 'AM. The first 12-hour cycle of the day.', 'wp-graphql-gravity-forms' ),
				'value'       => self::AM,
			],
			'PM' => [
				'description' => static fn () => __( 'PM. The second 12-hour cycle of the day.', 'wp-graphql-gravity-forms' ),
				'value'       => self::PM,
			],
		];
	}
}
