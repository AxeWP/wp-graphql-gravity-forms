<?php
/**
 * GraphQL Interface for a FormField with the `input_mask_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

/**
 * Class - FieldWithInputMask
 */
final class FieldWithInputMask extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'input_mask_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithInputMaskSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'inputMaskValue' => [
				'type'        => 'String',
				'description' => static fn () => __( 'The pattern used for the input mask.', 'wp-graphql-gravity-forms' ),
			],
			'hasInputMask'   => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether the field has an input mask.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => ! empty( $source->inputMask ),
			],
		];
	}
}
