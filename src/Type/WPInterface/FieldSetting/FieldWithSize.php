<?php
/**
 * GraphQL Interface for a FormField with the `size_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

use GF_Field;
use GF_Fields;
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
	public static function register_hooks(): void {
		add_filter( 'graphql_gf_form_field_setting_fields', [ self::class, 'add_fields_to_child_type' ], 10, 4 );

		parent::register_hooks();
	}

	/**
	 * {@inheritDoc}
	 */
	public static function get_fields(): array {
		return [
			'size' => [
				'type'        => FormFieldSizeEnum::get_type_name(),
				'description' => static fn () => __( 'Determines the size of the field when displayed on the page.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source ): ?string {
					// Gravity Forms 3.0+ stores the height of textarea fields in `textareaHeight` instead of `size`.
					if ( ! empty( $source->textareaHeight ) ) {
						return $source->textareaHeight;
					}

					return ! empty( $source->size ) ? $source->size : null;
				},
			],
		];
	}

	/**
	 * Deprecates `size` on the types that use `textareaHeight` instead.
	 *
	 * @todo Remove when Gravity Forms < 3.0 is no longer supported.
	 *
	 * @param array<string,array<string,mixed>> $fields An array of GraphQL field configs.
	 * @param \GF_Field                         $field The Gravity Forms Field object.
	 * @param string[]                          $settings The `form_editor_field_settings()` keys.
	 * @param string[]                          $interfaces The list of interfaces for the GraphQL type.
	 *
	 * @return array<string,array<string,mixed>>
	 */
	public static function add_fields_to_child_type( array $fields, GF_Field $field, array $settings, array $interfaces ): array {
		$size = self::get_fields()['size'];

		$size['deprecationReason'] = static fn () => __( 'Gravity Forms 3.0 replaced the Field Size setting with Field Height. Use `textareaHeight` instead. This field will be removed in the next breaking release.', 'wp-graphql-gravity-forms' );

		// PostCustomField deprecates `size`, so each of its input types needs to set whether it does too.
		if ( 'post_custom_field' === $field->type && ! empty( $field->inputType ) ) {
			$input_field = GF_Fields::get( $field->inputType );

			// Only textareas use `textareaHeight`. The other inputs with a Field Size setting still use `size`.
			if ( 'textarea' !== $field->inputType && $input_field instanceof GF_Field && in_array( self::$field_setting, $input_field->get_form_editor_field_settings(), true ) ) {
				// WPGraphQL inherits the reason from PostCustomField if this is empty, so it needs to be a callback.
				$size['deprecationReason'] = static fn () => null;
				$size['resolve']           = static fn ( $source ): ?string => ! empty( $source->size ) ? $source->size : null;
			}

			$fields['size'] = $size;

			return $fields;
		}

		// Bail early.
		if ( ! in_array( self::get_type_name(), $interfaces, true ) || ! in_array( FieldWithTextareaHeight::get_type_name(), $interfaces, true ) ) {
			return $fields;
		}

		$fields['size'] = $size;

		return $fields;
	}
}
