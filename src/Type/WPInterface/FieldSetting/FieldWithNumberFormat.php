<?php
/**
 * GraphQL Interface for a FormField with the `number_format_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

use WPGraphQL\GF\Type\Enum\NumberFieldFormatEnum;

/**
 * Class - FieldWithNumberFormat
 */
class FieldWithNumberFormat extends AbstractFieldSetting {
	/**
	 * Type registered in WPGraphQL.
	 *
	 * @var string
	 */
	public static string $type = 'GfFieldWithNumberFormatSetting';

	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'number_format_setting';

	/**
	 * {@inheritDoc}
	 */
	public static function get_fields(): array {
		return [
			'numberFormat' => [
				'type'        => NumberFieldFormatEnum::get_type_name(),
				'description' => static fn () => __( 'Specifies the format allowed for the number field.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
