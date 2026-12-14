<?php
/**
 * Enum Type - DateFieldFormatEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.4.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - DateFieldFormatEnum
 */
final class DateFieldFormatEnum extends EnumType {
	// Individual elements.
	public const MDY       = 'mdy';
	public const DMY       = 'dmy';
	public const DMY_DASH  = 'dmy_dash';
	public const DMY_DOT   = 'dmy_dot';
	public const YMD_SLASH = 'ymd_slash';
	public const YMD_DASH  = 'ymd_dash';
	public const YMD_DOT   = 'ymd_dot';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'DateFieldFormatEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'How the DateField date is displayed.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'MDY'       => [
				'description' => static fn () => __( 'mm/dd/yyyy format.', 'wp-graphql-gravity-forms' ),
				'value'       => self::MDY,
			],
			'DMY'       => [
				'description' => static fn () => __( 'dd/mm/yyyy format.', 'wp-graphql-gravity-forms' ),
				'value'       => self::DMY,
			],
			'DMY_DASH'  => [
				'description' => static fn () => __( 'dd-mm-yyyy format.', 'wp-graphql-gravity-forms' ),
				'value'       => self::DMY_DASH,
			],
			'DMY_DOT'   => [
				'description' => static fn () => __( 'dd.mm.yyyy format.', 'wp-graphql-gravity-forms' ),
				'value'       => self::DMY_DOT,
			],
			'YMD_SLASH' => [
				'description' => static fn () => __( 'yyyy/mm/dd format.', 'wp-graphql-gravity-forms' ),
				'value'       => self::YMD_SLASH,
			],
			'YMD_DASH'  => [
				'description' => static fn () => __( 'yyyy/mm/dd format.', 'wp-graphql-gravity-forms' ),
				'value'       => self::YMD_DASH,
			],
			'YMD_DOT'   => [
				'description' => static fn () => __( 'yyyy.mm.dd format.', 'wp-graphql-gravity-forms' ),
				'value'       => self::YMD_DOT,
			],
		];
	}
}
