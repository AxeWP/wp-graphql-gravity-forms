<?php
/**
 * GraphQL Interface for a FormField with the `file_extensions_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

use GFCommon;

/**
 * Class - FieldWithFileExtensions
 */
final class FieldWithFileExtensions extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'file_extensions_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithFileExtensionsSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'allowedExtensions' => [
				'type'        => [ 'list_of' => 'String' ],
				'description' => static fn () => __( 'A comma-delimited list of the file extensions which may be uploaded.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => GFCommon::clean_extensions( $source->allowedExtensions ) ?: null,
			],
		];
	}
}
