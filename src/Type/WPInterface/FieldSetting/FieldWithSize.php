<?php
/**
 * GraphQL Interface for a FormField with the `size_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

use WPGraphQL\GF\Type\Enum\FormFieldSizeEnum;

/**
 * Class - FieldWithSize
 */
class FieldWithSize extends AbstractFieldSetting {
	/**
	 * Type registered in WPGraphQL.
	 *
	 * @var string
	 */
	public static string $type = 'GfFieldWithSizeSetting';

	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'size_setting';

	/**
	 * {@inheritDoc}
	 */
	public static function get_fields(): array {
		return [
			'size' => [
				'type'        => FormFieldSizeEnum::get_type_name(),
				'description' => static fn () => __( 'Determines the size of the field when displayed on the page.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ): ?string => ! empty( $source->size ) ? $source->size : null,
			],
		];
	}
}
