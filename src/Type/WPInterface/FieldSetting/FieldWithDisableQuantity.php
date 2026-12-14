<?php
/**
 * GraphQL Interface for a FormField with the `disable_quantity_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

/**
 * Class - FieldWithDisableQuantity
 */
final class FieldWithDisableQuantity extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'disable_quantity_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithDisableQuantitySetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'hasQuantity' => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether the field has the quantity property enabled.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => empty( $source->disableQuantity ),
			],
		];
	}
}
