<?php
/**
 * GraphQL Interface for a FormField with the `add_icon_url` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

/**
 * Class - FieldWithAddIconUrl
 */
final class FieldWithAddIconUrl extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'add_icon_url_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithAddIconUrlSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'addIconUrl' => [
				'type'        => 'String',
				'description' => static fn () => __( 'The URL of the image to be used for the add row button.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
