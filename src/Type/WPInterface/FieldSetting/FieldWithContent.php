<?php
/**
 * GraphQL Interface for a FormField with the `content_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

/**
 * Class - FieldWithContent
 */
final class FieldWithContent extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'content_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithContentSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'content' => [
				'type'        => 'String',
				'description' => static fn () => __( 'Content of an HTML block field to be displayed on the form.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
