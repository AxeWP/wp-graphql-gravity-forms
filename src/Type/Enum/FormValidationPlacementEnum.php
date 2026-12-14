<?php
/**
 * Enum Type - FormValidationPlacementEnum
 *
 * @package WPGraphQL\GF\Type\Enum
 * @since   0.13.5
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FormValidationPlacementEnum
 */
final class FormValidationPlacementEnum extends EnumType {
	// Individual elements.
	public const ABOVE = 'above';
	public const BELOW = 'below';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormValidationPlacementEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Where field validation messages are displayed in relation to the field input.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'ABOVE' => [
				'description' => static fn () => __( 'Above the field input.', 'wp-graphql-gravity-forms' ),
				'value'       => self::ABOVE,
			],
			'BELOW' => [
				'description' => static fn () => __( 'Below the field input.', 'wp-graphql-gravity-forms' ),
				'value'       => self::BELOW,
			],
		];
	}
}
