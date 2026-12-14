<?php
/**
 * Enum Type - PhoneFieldFormatEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.4.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Utils\Utils;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - PhoneFieldFormatEnum
 */
final class PhoneFieldFormatEnum extends EnumType {
	// Individual elements.
	public const STANDARD      = 'standard';
	public const INTERNATIONAL = 'international';
	public const FORMATTED     = 'formatted';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'PhoneFieldFormatEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'The allowed format for phone numbers.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'STANDARD'      => [
				'description' => static fn () => __( 'Standard phone number format.', 'wp-graphql-gravity-forms' ),
				'value'       => self::STANDARD,
			],
			'INTERNATIONAL' => [
				'description' => static fn () => __( 'International phone number format.', 'wp-graphql-gravity-forms' ),
				'value'       => self::INTERNATIONAL,
			],
			'FORMATTED'     => [
				'description' => static fn () => __( 'International phone number format, with a country picker and formatting.', 'wp-graphql-gravity-forms' ),
				'value'       => self::FORMATTED,
			],
		];
	}

	/**
	 * Normalizes the stored phone format to the enum values.
	 *
	 * @param mixed $format The stored phone format.
	 */
	public static function normalize( $format ): ?string {
		return Utils::get_supported_enum_value( self::get_type_name(), $format );
	}
}
