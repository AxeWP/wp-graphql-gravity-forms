<?php
/**
 * Enum Type - FormFieldDescriptionPlacementEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.4.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FormFieldDescriptionPlacementEnum
 */
final class FormFieldDescriptionPlacementEnum extends EnumType {
	// Individual elements.
	public const ABOVE   = 'above';
	public const BELOW   = 'below';
	public const INHERIT = 'inherit';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormFieldDescriptionPlacementEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Determines where the field description is displayed relative to the field.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'ABOVE'   => [
				'description' => static fn () => __( 'The field description is displayed above the field input (i.e. immediately after the field label).', 'wp-graphql-gravity-forms' ),
				'value'       => self::ABOVE,
			],
			'BELOW'   => [
				'description' => static fn () => __( 'The field description is displayed below the field input.', 'wp-graphql-gravity-forms' ),
				'value'       => self::BELOW,
			],
			'INHERIT' => [
				'description' => static fn () => __( 'The field description is inherited from the form default settings.', 'wp-graphql-gravity-forms' ),
				'value'       => self::INHERIT,
			],
		];
	}
}
