<?php
/**
 * Enum Type - FormLabelPlacementEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.4.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FormLabelPlacementEnum
 */
final class FormLabelPlacementEnum extends EnumType {
	// Individual elements.
	public const TOP   = 'top_label';
	public const LEFT  = 'left_label';
	public const RIGHT = 'right_label';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormLabelPlacementEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Determines where the field labels should be placed in relation to the field.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'TOP'   => [
				'description' => static fn () => __( 'Field labels are displayed on top of the fields.', 'wp-graphql-gravity-forms' ),
				'value'       => self::TOP,
			],
			'LEFT'  => [
				'description' => static fn () => __( 'Field labels are displayed beside the fields and aligned to the left.', 'wp-graphql-gravity-forms' ),
				'value'       => self::LEFT,
			],
			'RIGHT' => [
				'description' => static fn () => __( 'Field labels are displayed beside the fields and aligned to the right.', 'wp-graphql-gravity-forms' ),
				'value'       => self::RIGHT,
			],
		];
	}
}
