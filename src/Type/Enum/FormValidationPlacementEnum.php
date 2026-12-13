<?php
/**
 * Enum Type - FormValidationPlacementEnum
 *
 * @package WPGraphQL\GF\Type\Enum
 * @since   0.13.5
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

/**
 * Class - FormValidationPlacementEnum
 */
class FormValidationPlacementEnum extends AbstractEnum {
	// Individual elements.
	public const ABOVE = 'above';
	public const BELOW = 'below';

	/**
	 * Type registered in WPGraphQL.
	 *
	 * @var string
	 */
	public static string $type = 'FormValidationPlacementEnum';

	/**
	 * {@inheritDoc}
	 */
	public static function get_description(): string {
		return __( 'Where field validation messages are displayed in relation to the field input.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public static function get_values(): array {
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
