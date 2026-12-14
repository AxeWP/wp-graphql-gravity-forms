<?php
/**
 * Enum Type - TimeFieldFormatEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.4.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - TimeFieldFormatEnum
 */
final class TimeFieldFormatEnum extends EnumType {
	// Individual elements.
	public const H12 = '12';
	public const H24 = '24';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'TimeFieldFormatEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'How the time is displayed.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'H12' => [
				'description' => static fn () => __( '12-hour time format.', 'wp-graphql-gravity-forms' ),
				'value'       => self::H12,
			],
			'H24' => [
				'description' => static fn () => __( '24-hour time format.', 'wp-graphql-gravity-forms' ),
				'value'       => self::H24,
			],
		];
	}
}
