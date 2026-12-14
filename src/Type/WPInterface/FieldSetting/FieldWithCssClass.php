<?php
/**
 * GraphQL Interface for a FormField with the `css_class_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

/**
 * Class - FieldWithCssClass
 */
final class FieldWithCssClass extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'css_class_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithCssClassSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'cssClass' => [
				'type'        => 'String',
				'description' => static fn () => __( 'String containing the custom CSS classes to be added to the <li> tag that contains the field. Useful for applying custom formatting to specific fields.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source ) {
					return $source->cssClass;
				},
			],
		];
	}
}
