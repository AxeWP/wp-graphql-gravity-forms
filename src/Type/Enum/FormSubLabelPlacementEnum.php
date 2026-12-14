<?php
/**
 * Enum Type - FormSubLabelPlacementEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.4.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FormSubLabelPlacementEnum
 */
final class FormSubLabelPlacementEnum extends EnumType {
	// Individual elements.
	public const ABOVE = 'above';
	public const BELOW = 'below';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormSubLabelPlacementEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Determines how sub-labels are aligned.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'ABOVE' => [
				'description' => static fn () => __( 'The sub-label is displayed above the sub-field input (i.e. immediately after the field label).', 'wp-graphql-gravity-forms' ),
				'value'       => self::ABOVE,
			],
			'BELOW' => [
				'description' => static fn () => __( 'The sub-label is displayed below the sub-field input.', 'wp-graphql-gravity-forms' ),
				'value'       => self::BELOW,
			],
		];
	}
}
