<?php
/**
 * GraphQL Interface for a FormField with the `delete_icon_url_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

/**
 * Class - FieldWithDeleteIconUrl
 */
final class FieldWithDeleteIconUrl extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'delete_icon_url_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithDeleteIconUrlSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'deleteIconUrl' => [
				'type'        => 'String',
				'description' => static fn () => __( 'The URL of the image to be used for the delete row button.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
