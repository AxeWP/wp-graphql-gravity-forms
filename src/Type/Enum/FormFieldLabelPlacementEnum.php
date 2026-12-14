<?php
/**
 * Enum Type - FormFieldLabelPlacementEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.4.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FormFieldLabelPlacementEnum
 */
final class FormFieldLabelPlacementEnum extends EnumType {
	// Individual elements.
	public const TOP     = 'top_label';
	public const LEFT    = 'left_label';
	public const RIGHT   = 'right_label';
	public const INHERIT = 'inherit';
	public const HIDDEN  = 'hidden_label';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormFieldLabelPlacementEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'The field label position. Empty when using the form defaults or a value of "hidden_label".', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'HIDDEN'  => [
				'description' => static fn () => __( 'Field label is hidden.', 'wp-graphql-gravity-forms' ),
				'value'       => self::HIDDEN,
			],
			'INHERIT' => [
				'description' => static fn () => __( 'Field label is inherited from the form defaults.', 'wp-graphql-gravity-forms' ),
				'value'       => self::INHERIT,
			],
			'LEFT'    => [
				'description' => static fn () => __( 'Field label is displayed beside the fields and aligned to the left.', 'wp-graphql-gravity-forms' ),
				'value'       => self::LEFT,
			],
			'RIGHT'   => [
				'description' => static fn () => __( 'Field label is displayed beside the fields and aligned to the right.', 'wp-graphql-gravity-forms' ),
				'value'       => self::RIGHT,
			],
			'TOP'     => [
				'description' => static fn () => __( 'Field label is displayed on top of the fields.', 'wp-graphql-gravity-forms' ),
				'value'       => self::TOP,
			],
		];
	}
}
