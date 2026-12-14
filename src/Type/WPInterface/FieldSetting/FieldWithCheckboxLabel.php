<?php
/**
 * GraphQL Interface for a FormField with the `checkbox_label_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

/**
 * Class - FieldWithCheckboxLabel
 */
final class FieldWithCheckboxLabel extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'checkbox_label_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithCheckboxLabelSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'checkboxLabel' => [
				'type'        => 'String',
				'description' => static fn () => __( 'Text of the consent checkbox.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
