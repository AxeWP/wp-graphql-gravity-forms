<?php
/**
 * Enum Type - FormColumnLayoutEnum
 *
 * @package WPGraphQL\GF\Type\Enum
 * @since   0.13.5
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FormColumnLayoutEnum
 */
final class FormColumnLayoutEnum extends EnumType {
	// Individual elements.
	public const FILL  = 'fill';
	public const FIXED = 'fixed';
	public const SLIDE = 'slide';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormColumnLayoutEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'How fields fill empty space in a row when other fields in the row are hidden by conditional logic.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'FILL'  => [
				'description' => static fn () => __( 'Fields slide left or move up a row to fill empty space.', 'wp-graphql-gravity-forms' ),
				'value'       => self::FILL,
			],
			'FIXED' => [
				'description' => static fn () => __( 'Fields do not move into empty space.', 'wp-graphql-gravity-forms' ),
				'value'       => self::FIXED,
			],
			'SLIDE' => [
				'description' => static fn () => __( 'Fields slide left to fill empty space in the same row, but do not move between rows.', 'wp-graphql-gravity-forms' ),
				'value'       => self::SLIDE,
			],
		];
	}
}
