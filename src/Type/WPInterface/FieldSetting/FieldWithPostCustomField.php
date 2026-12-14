<?php
/**
 * GraphQL Interface for a FormField with the `post_custom_field_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

/**
 * Class - FieldWithPostCustomField
 */
final class FieldWithPostCustomField extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'post_custom_field_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithPostCustomFieldSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'postMetaFieldName' => [
				'type'        => 'String',
				'description' => static fn () => __( 'The post meta key to which the value should be assigned.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => ! empty( $source->postCustomFieldName ) ? $source->postCustomFieldName : null,
			],
		];
	}
}
