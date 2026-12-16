<?php
/**
 * Utils
 *
 * Common utility functions
 *
 * @package WPGraphQL\GF\Utils
 * @since 0.2.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Utils;

use GF_Fields;
use GraphQL\Error\UserError;
use GraphQL\Type\Definition\EnumType;
use GraphQLRelay\Relay;
use WPGraphQL\GF\Data\Loader\DraftEntriesLoader;
use WPGraphQL\GF\Data\Loader\EntriesLoader;
use WPGraphQL\GF\Data\Loader\EntryNotesLoader;
use WPGraphQL\GF\Data\Loader\FormsLoader;
use WPGraphQL\GF\Type\WPObject\Entry\DraftEntry;
use WPGraphQL\GF\Type\WPObject\Entry\SubmittedEntry;

/**
 * Class - Utils
 */
final class Utils {
	/**
	 * Converts a string to snake_case.
	 *
	 * @since 0.4.0
	 *
	 * @param string $s the original string.
	 */
	public static function to_snake_case( $s ): string {
		return strtolower( (string) preg_replace( [ '/([a-z\d])([A-Z])/', '/([^_])([A-Z][a-z])/' ], '$1_$2', $s ) );
	}

	/**
	 * Converts a string to PascalCase.
	 *
	 * @since 0.10.0
	 *
	 * @param string $s the original string.
	 */
	public static function get_safe_form_field_type_name( $s ): string {
		// Shim to map fields with existing PascalCase.
		$fields_to_map = [
			'chainedselect'     => 'ChainedSelect',
			'creditcard'        => 'CreditCard',
			'fileupload'        => 'FileUpload',
			'multiselect'       => 'MultiSelect',
			'post_custom_field' => 'PostCustom',
			'singleproduct'     => 'ProductSingle',
			'textarea'          => 'TextArea',
			// Regular mapping.
			'-'                 => ' ',
			'_'                 => ' ',
		];

		/**
		 * Filter to map the Gravity Forms Field type to a safe GraphQL type (in PascalCase ).
		 *
		 * @param array $fields_to_map An array of GF field types to GraphQL type names. E.g. ` 'fileupload' => 'FileUpload'`.
		 */
		$fields_to_map = apply_filters( 'graphql_gf_form_fields_name_map', $fields_to_map );

		return str_replace( ' ', '', ucwords( str_replace( array_keys( $fields_to_map ), array_values( $fields_to_map ), $s ) ) );
	}

	/**
	 * Mimics Gravity Forms' GFFormsModel::truncate() method.
	 *
	 * @param string $str Original string.
	 * @param int    $length The maximum length of the string.
	 *
	 * @return string The string, possibly truncated.
	 */
	public static function truncate( string $str, int $length ): string {
		if ( strlen( $str ) > $length ) {
			$str = substr( $str, 0, $length );
		}

		return $str;
	}

	/**
	 * Tries to decode json.
	 *
	 * @param mixed $value the value to try to decode.
	 *
	 * @since 0.7.0
	 *
	 * @return array<mixed>|false
	 */
	public static function maybe_decode_json( $value ) {
		if ( is_array( $value ) ) {
			return $value;
		}

		if ( ! is_string( $value ) ) {
			return false;
		}

		$value_array = json_decode( $value, true );

		// If the value isnt JSON, then convert it to an array.
		if ( 0 !== json_last_error() ) {
			return [ $value ];
		}

		return $value_array;
	}

	/**
	 * Returns whether WPGraphQL Upload is enabled.
	 */
	public static function is_graphql_upload_enabled(): bool {
		return class_exists( 'WPGraphQL\Upload\Type\Upload' );
	}

	/**
	 * Gets an array of all GF type names paired with their GraphQL type names.
	 *
	 * E.g. `[ 'text' => 'TextField' ]`.
	 *
	 * @return array<string,string>
	 */
	public static function get_registered_form_field_types(): array {
		$types = [];

		$fields = GF_Fields::get_all();
		foreach ( $fields as $field ) {
			if ( ! in_array( $field->type, self::get_ignored_gf_field_types(), true ) ) {
				$types[ $field->type ] = self::get_safe_form_field_type_name( $field->type ) . 'Field';
			}
		}

		return $types;
	}

	/**
	 * Filters out the form fields whose type or input type isn't supported by the schema.
	 *
	 * E.g. ignored types, fields from a deactivated add-on, or a Post Custom Field that uses a Consent input.
	 *
	 * @param \GF_Field[] $fields The form fields.
	 *
	 * @return \GF_Field[] The supported form fields, with their original keys.
	 */
	public static function get_supported_form_fields( array $fields ): array {
		$supported_types = self::get_registered_form_field_types();

		return array_filter(
			$fields,
			static function ( \GF_Field $field ) use ( $supported_types ): bool {
				$type = (string) $field->type;

				if ( isset( $supported_types[ $type ] ) ) {
					// Fields with child types only resolve if the schema has a type for their input type.
					$child_types = self::get_possible_form_field_child_types( $type );
					$input_type  = self::get_field_input_type( $field );

					if ( empty( $child_types ) || isset( $child_types[ $input_type ] ) ) {
						return true;
					}

					graphql_debug(
						sprintf(
							// translators: 1: The form field ID, 2: The Gravity Forms field type, 3: The Gravity Forms input type.
							__( 'Form field %1$d was skipped, because the schema does not support the "%3$s" input type for "%2$s" Gravity Forms fields. To add support, use the `graphql_gf_form_field_child_types` filter.', 'wp-graphql-gravity-forms' ),
							$field->id,
							$type,
							$input_type
						)
					);

					return false;
				}

				$message = sprintf(
					// translators: 1: The form field ID, 2: The Gravity Forms field type.
					__( 'Form field %1$d was skipped, because the "%2$s" Gravity Forms field type is not supported by the schema.', 'wp-graphql-gravity-forms' ),
					$field->id,
					$type
				);

				if ( in_array( $type, self::get_ignored_gf_field_types(), true ) ) {
					$message .= ' ' . __( 'To enable it, use the `graphql_gf_ignored_field_types` filter.', 'wp-graphql-gravity-forms' );
				}

				graphql_debug( $message );

				return false;
			}
		);
	}

	/**
	 * Gets an array of GF entry types paired with their GraphQL type names.
	 *
	 * E.g. `[ 'draft_entry' => 'GfDraftEntry' ]`
	 *
	 * @return array<string,string>
	 */
	public static function get_registered_entry_types(): array {
		$types = [
			EntriesLoader::$name      => SubmittedEntry::get_type_name(),
			DraftEntriesLoader::$name => DraftEntry::get_type_name(),
		];

		/**
		 * Filter for modifying the Gravity Forms Entry types supported by WPGraphQL.
		 *
		 * @param array<string,string> $entry_types An array of Data Loader names => GraphQL Types.
		 */
		return apply_filters( 'graphql_gf_registered_entry_types', $types );
	}

	/**
	 * Gets the input type used to resolve the GraphQL type of a field.
	 *
	 * @param \GF_Field|\WPGraphQL\GF\Model\FormField $field The field.
	 */
	public static function get_field_input_type( $field ): string {
		if ( $field instanceof \WPGraphQL\GF\Model\FormField ) {
			$field = $field->gfField;
		}

		$input_type = (string) $field->get_input_type();

		// A prototype.
		if ( empty( $field->id ) ) {
			return $input_type;
		}

		if ( in_array( $field->type, [ 'image_choice', 'multi_choice' ], true ) ) {
			// Already has a choice input type.
			if ( in_array( $input_type, [ 'checkbox', 'radio' ], true ) ) {
				return $input_type;
			}

			// GF treats a missing choice limit as a single choice.
			$choice_limit = empty( $field->choiceLimit ) ? 'single' : $field->choiceLimit;

			return 'single' === $choice_limit ? 'radio' : 'checkbox';
		}

		// Other saved fields without an input type (e.g. Post Tags fields added in the form editor) resolve to the input type Gravity Forms renders or defaults them to.
		if ( empty( $field->inputType ) ) {
			$default_input_types = [
				'option'            => 'select',
				'post_category'     => 'select',
				'post_custom_field' => 'text',
				'post_tags'         => 'text',
				'product'           => 'singleproduct',
				'quantity'          => 'number',
				'shipping'          => 'singleshipping',
			];

			return $default_input_types[ $field->type ] ?? $input_type;
		}

		return $input_type;
	}

	/**
	 * Returns an array of possible form field input types for GraphQL object generation.
	 *
	 * @param string $type The current GF field type.
	 *
	 * @return array<string,string>
	 */
	public static function get_possible_form_field_child_types( string $type ): array {
		$prefix = self::get_safe_form_field_type_name( $type );

		switch ( $type ) {
			case 'post_category':
				$child_types = [
					'checkbox'    => $prefix . 'CheckboxField',
					'multiselect' => $prefix . 'MultiSelectField',
					'radio'       => $prefix . 'RadioField',
					'select'      => $prefix . 'SelectField',
				];
				break;
			case 'post_custom_field':
				$child_types = [
					'checkbox'    => $prefix . 'CheckboxField',
					'date'        => $prefix . 'DateField',
					'email'       => $prefix . 'EmailField',
					'fileupload'  => $prefix . 'FileUploadField',
					'hidden'      => $prefix . 'HiddenField',
					'list'        => $prefix . 'ListField',
					'multiselect' => $prefix . 'MultiSelectField',
					'number'      => $prefix . 'NumberField',
					'phone'       => $prefix . 'PhoneField',
					'radio'       => $prefix . 'RadioField',
					'select'      => $prefix . 'SelectField',
					'text'        => $prefix . 'TextField',
					'textarea'    => $prefix . 'TextAreaField',
					'time'        => $prefix . 'TimeField',
					'website'     => $prefix . 'WebsiteField',
				];
				break;
			case 'post_tags':
				$child_types = [
					'checkbox'    => $prefix . 'CheckboxField',
					'multiselect' => $prefix . 'MultiSelectField',
					'radio'       => $prefix . 'RadioField',
					'select'      => $prefix . 'SelectField',
					'text'        => $prefix . 'TextField',
				];
				break;
			case 'product':
				$child_types = [
					'calculation'   => $prefix . 'CalculationField',
					'hiddenproduct' => $prefix . 'HiddenField',
					'price'         => $prefix . 'PriceField',
					'radio'         => $prefix . 'RadioField',
					'select'        => $prefix . 'SelectField',
					'singleproduct' => $prefix . 'SingleField',
				];
				break;
			case 'shipping':
				$child_types = [
					'radio'          => $prefix . 'RadioField',
					'select'         => $prefix . 'SelectField',
					'singleshipping' => $prefix . 'SingleField',
				];
				break;
			case 'option':
				$child_types = [
					'checkbox' => $prefix . 'CheckboxField',
					'radio'    => $prefix . 'RadioField',
					'select'   => $prefix . 'SelectField',
				];
				break;
			case 'donation':
				$child_types = [
					'donation' => $prefix . 'DonationField',
					'radio'    => $prefix . 'RadioField',
					'select'   => $prefix . 'SelectField',
				];
				break;
			case 'image_choice':
			case 'multi_choice':
				$child_types = [
					'checkbox' => $prefix . 'CheckboxField',
					'radio'    => $prefix . 'RadioField',
				];
				break;
			case 'quantity':
				$child_types = [
					'number' => $prefix . 'NumberField',
					'hidden' => $prefix . 'HiddenField',
					'select' => $prefix . 'SelectField',
				];
				break;
			default:
				$child_types = [];
				break;
		}

		/**
		 * Filter for altering the child types of a specific GF_Field.
		 *
		 * @param array<string,string> $child_types An array of GF_Field::$type => GraphQL type names.
		 * @param string               $field_type  The 'parent' GF_Field type.
		 */
		return apply_filters( 'graphql_gf_form_field_child_types', $child_types, $type );
	}

	/**
	 * Gets a filterable list of Gravity Forms field types that should be disabled for this instance.
	 *
	 * @return string[]
	 */
	public static function get_ignored_gf_field_types(): array {
		$ignored_fields = [
			'donation', // These fields are no longer supported by GF.
			'repeater', // Not yet supported. Nested fields need their own design.
			'submit', // This is not technically a form field.
		];

		// These fields are experimental, and don't have unit testing in place.
		if ( ! defined( 'WPGRAPHQL_GF_EXPERIMENTAL_FIELDS' ) || false === WPGRAPHQL_GF_EXPERIMENTAL_FIELDS ) {
			$ignored_fields[] = 'creditcard';
		}

		/**
		 * Filters the list of ignored field types.
		 *
		 * Useful for adding/removing support for a specific Gravity Forms field.
		 *
		 * @param string[] $ignored_fields An array of GF_Field $type names to be ignored by WPGraphQL.
		 */
		$ignored_fields = apply_filters( 'graphql_gf_ignored_field_types', $ignored_fields );

		return $ignored_fields;
	}

	/**
	 * Returns an array of Gravity Forms field settings to ignore.
	 *
	 * @return string[]
	 */
	public static function get_ignored_gf_settings(): array {
		return [
			'default_input_values_setting',
			'enable_multiple_selections_setting',
			'input_placeholders_setting',
			'name_prefix_choices_setting',
			'post_author_setting',
			'post_category_field_type_setting',
			'post_category_setting',
			'post_content_template_setting',
			'post_custom_field_type_setting',
			'post_format_setting',
			'post_status_setting',
			'post_tag_type_setting',
			'post_title_template_setting',
			'quantity_field_type_setting',
			'sub_labels_setting',
			'visibility_setting',
		];
	}

	/**
	 * Gets the entry databaseId from an indeterminate GraphQL ID.
	 *
	 * @param int|string $id .
	 * @throws \GraphQL\Error\UserError .
	 *
	 * @since 0.12.2
	 */
	public static function get_entry_id_from_id( $id ): int {
		return self::get_database_id_from_id( $id, EntriesLoader::$name );
	}

	/**
	 * Gets the entry note databaseId from an indeterminate GraphQL ID.
	 *
	 * @param int|string $id The global or database ID.
	 * @throws \GraphQL\Error\UserError If the ID is not a valid entry note ID.
	 *
	 * @since @todo
	 */
	public static function get_entry_note_id_from_id( $id ): int {
		return self::get_database_id_from_id( $id, EntryNotesLoader::$name );
	}

	/**
	 * Gets the entry databaseId from an indeterminate GraphQL ID.
	 *
	 * @param int|string $id .
	 * @throws \GraphQL\Error\UserError .
	 *
	 * @since 0.12.2
	 */
	public static function get_form_id_from_id( $id ): int {
		return self::get_database_id_from_id( $id, FormsLoader::$name );
	}

	/**
	 * Gets the draft entry resume token from an indeterminate GraphQL ID.
	 *
	 * @param int|string $id      The provided ID.
	 * @param string     $id_type The ID type, from DraftEntryIdTypeEnum.
	 *
	 * @throws \GraphQL\Error\UserError If the ID isn't for a draft entry.
	 */
	public static function get_resume_token_from_id( $id, string $id_type ): string {
		if ( 'resume_token' === $id_type ) {
			$resume_token = $id;
		} else {
			$id_parts = Relay::fromGlobalId( $id );

			if ( empty( $id_parts['id'] ) || DraftEntriesLoader::$name !== $id_parts['type'] ) {
				throw new UserError( esc_html__( 'The ID passed is not a for a valid Gravity Forms draft entry.', 'wp-graphql-gravity-forms' ) );
			}

			$resume_token = $id_parts['id'];
		}

		return sanitize_text_field( $resume_token );
	}

	/**
	 * Gets the databaseId from an indeterminate GraphQL ID, ensuring it's the correct type.
	 *
	 * @since 0.12.2
	 *
	 * @param int|string $id The provided ID.
	 * @param string     $type The expected dataloader type.
	 *
	 * @throws \GraphQL\Error\UserError If the ID is not a valid Global ID.
	 */
	protected static function get_database_id_from_id( $id, $type ): int {
		// If we already have the database ID, send it back as an integer.
		if ( is_numeric( $id ) ) {
			return absint( $id );
		}

		$id_parts = Relay::fromGlobalId( $id );

		if ( empty( $id_parts['id'] ) || empty( $id_parts['type'] ) ) {
			throw new UserError( esc_html__( 'The ID passed is not a valid Global ID.', 'wp-graphql-gravity-forms' ) );
		}

		if ( $type !== $id_parts['type'] ) {
			throw new UserError( esc_html__( 'The ID passed is not a valid Global ID for this type.', 'wp-graphql-gravity-forms' ) );
		}

		return absint( $id_parts['id'] );
	}

	/**
	 * Gets a stored value if the GraphQL enum supports it, or null if it doesn't.
	 *
	 * Checks the registered enum, so values added with the `graphql_{$type_name}_values` filter are supported.
	 *
	 * @param string $type_name The GraphQL enum type name.
	 * @param mixed  $value     The stored value.
	 */
	public static function get_supported_enum_value( string $type_name, $value ): ?string {
		if ( ! is_string( $value ) || '' === $value ) {
			return null;
		}

		$type = \WPGraphQL::get_type_registry()->get_type( $type_name );

		if ( $type instanceof EnumType && in_array( $value, array_column( $type->getValues(), 'value' ), true ) ) {
			return $value;
		}

		graphql_debug(
			sprintf(
				// translators: 1: The stored value, 2: The GraphQL enum type name, 3: The filter name.
				__( 'The value "%1$s" is not supported by `%2$s`, so it was resolved to null. To support it, register it to the WPGraphQL enum with `add_filter( \'%3$s\', ... )`.', 'wp-graphql-gravity-forms' ),
				$value,
				$type_name,
				'graphql_' . $type_name . '_values'
			)
		);

		return null;
	}

	/**
	 * Overloads the field type of an existing GraphQL field.
	 *
	 * This is necessary because register_graphql_field() doesn't have a way to check inheritance.
	 *
	 * @see https://github.com/wp-graphql/wp-graphql/issues/3096
	 *
	 * @param string                      $object_type The WPGraphQL object type name where the field is located.
	 * @param string                      $field_name  The field name to overload.
	 * @param string|array<string|string> $new_type_name The new GraphQL type name to use.
	 */
	public static function overload_graphql_field_type( string $object_type, string $field_name, $new_type_name ): void {
		add_filter(
			'graphql_' . $object_type . '_fields',
			static function ( array $fields ) use ( $field_name, $new_type_name ) {
				if ( isset( $fields[ $field_name ] ) ) {
					$fields[ $field_name ]['type'] = $new_type_name;
				}

				return $fields;
			},
			10,
			1
		);
	}
}
