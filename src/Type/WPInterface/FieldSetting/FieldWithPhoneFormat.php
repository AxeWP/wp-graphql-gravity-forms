<?php
/**
 * GraphQL Interface for a FormField with the `phone_format_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

use WPGraphQL\GF\Model\FormField;
use WPGraphQL\GF\Type\Enum\PhoneFieldFormatEnum;
use WPGraphQL\GF\Type\WPObject\PhoneFormat;

/**
 * Class - FieldWithPhoneFormat
 */
final class FieldWithPhoneFormat extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'phone_format_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithPhoneFormatSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'phoneFormatType' => [
				'type'        => PhoneFieldFormatEnum::get_type_name(),
				'description' => static fn () => __( 'Determines the allowed format for phones. If the phone value does not conform with the specified format, the field will fail validation.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( FormField $field ) => PhoneFieldFormatEnum::normalize( $field->gfField->phoneFormat ),
			],
			'phoneFormat'     => [
				'type'        => PhoneFormat::get_type_name(),
				'description' => static fn () => __( 'The phone format properties, including the mask, validation regex and instruction. Supports custom formats registered with the `gform_phone_formats` filter.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( FormField $field ) => self::resolve_phone_format( $field ),
			],
		];
	}

	/**
	 * Resolves the phone format properties for the field.
	 *
	 * @param \WPGraphQL\GF\Model\FormField $field The field model.
	 *
	 * @return ?array{label:?string,mask:?string,regex:?string,instruction:?string,type:string}
	 */
	private static function resolve_phone_format( FormField $field ): ?array {
		$gf_field = $field->gfField;

		if ( empty( $gf_field->phoneFormat ) ) {
			return null;
		}

		if ( ! method_exists( $gf_field, 'get_phone_format' ) ) {
			return null;
		}

		$format = $gf_field->get_phone_format();

		if ( ! is_array( $format ) ) {
			return null;
		}

		// Normalize values: convert false to null for nullable GraphQL fields.
		return [
			'label'       => isset( $format['label'] ) && false !== $format['label'] ? (string) $format['label'] : null,
			'mask'        => isset( $format['mask'] ) && false !== $format['mask'] ? (string) $format['mask'] : null,
			'regex'       => isset( $format['regex'] ) && false !== $format['regex'] ? (string) $format['regex'] : null,
			'instruction' => isset( $format['instruction'] ) && false !== $format['instruction'] ? (string) $format['instruction'] : null,
			'type'        => (string) $gf_field->phoneFormat,
		];
	}
}
