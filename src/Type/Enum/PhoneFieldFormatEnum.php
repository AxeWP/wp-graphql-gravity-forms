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

/**
 * Class - PhoneFieldFormatEnum
 */
class PhoneFieldFormatEnum extends AbstractEnum {
	/**
	 * Type registered in WPGraphQL.
	 *
	 * @var string
	 */
	public static string $type = 'PhoneFieldFormatEnum';

	// Individual elements.
	public const STANDARD      = 'standard';
	public const INTERNATIONAL = 'international';
	public const FORMATTED     = 'formatted';

	/**
	 * {@inheritDoc}
	 */
	public static function get_description(): string {
		return __( 'The allowed format for phone numbers.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public static function get_values(): array {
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
				'description' => static fn () => __( 'International phone number format, with a country picker and formatting (Gravity Forms 3.0+).', 'wp-graphql-gravity-forms' ),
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
