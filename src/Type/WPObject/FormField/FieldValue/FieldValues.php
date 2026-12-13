<?php
/**
 * Array configs for all field properties.
 *
 * @package WPGraphQL\GF\Type\WPObject\FormField\FieldValue;
 * @since   0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPObject\FormField\FieldValue;

use GFAPI;
use GFCommon;
use GF_Field;
use GF_Field_FileUpload;
use WPGraphQL\AppContext;
use WPGraphQL\GF\Data\Loader\FormsLoader;
use WPGraphQL\GF\Model\FormField;
use WPGraphQL\GF\Registry\FieldChoiceRegistry;
use WPGraphQL\GF\Registry\FieldInputRegistry;
use WPGraphQL\GF\Type\WPObject\FormField\FieldValue\ValueProperty;
use WPGraphQL\GF\Utils\Compat;
use WPGraphQL\GF\Utils\Utils;

/**
 * Class - FieldValues
 */
class FieldValues {
	/**
	 * Get `value` property.
	 *
	 * @return array{value:array<string,mixed>}
	 */
	public static function value(): array {
		return [
			'value' => [
				'type'        => 'String',
				'description' => static fn () => __( 'The string-formatted entry value for the `formField`. For complex fields this might be a JSON-encoded or serialized array.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source, array $args, AppContext $context ) {
					$gf_entry = self::get_entry( $source, $context );
					if ( ! $source instanceof FormField || ! isset( $gf_entry ) ) {
						return null;
					}

					// If its a radio field with a "other" choice on a draft entry, the value is stored in a different field.
					if ( 'radio' === $source->inputType && isset( $gf_entry->entry[ $source->databaseId ] ) && 'gf_other_choice' === $gf_entry->entry[ $source->databaseId ] && isset( $gf_entry->entry[ $source->databaseId . '_other' ] ) ) {
						return $gf_entry->entry[ $source->databaseId . '_other' ];
					}

					return self::null_if_blank( $source->gfField->get_value_export( $gf_entry->entry, (string) $source->databaseId ) );
				},
			],
		];
	}

	/**
	 * Get `addressValues` property.
	 *
	 * @return array{addressValues:array<string,mixed>}
	 */
	public static function address_values(): array {
		return [
			'addressValues' => [
				'type'        => ValueProperty\AddressFieldValue::get_type_name(),
				'description' => static fn () => __( 'Address field value.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source, array $args, AppContext $context ) {
					$gf_entry = self::get_entry( $source, $context );
					if ( ! $source instanceof FormField || ! isset( $gf_entry ) ) {
						return null;
					}

					// Gravity Forms 3.0.3+ stores the country code instead of the country name.
					$country   = (string) $gf_entry->entry[ $source->inputs[5]['id'] ];
					$countries = $source->gfField instanceof \GF_Field_Address ? $source->gfField->get_default_countries() : [];
					$country   = $countries[ $country ] ?? $country;

					return [
						'street'  => self::null_if_blank( $gf_entry->entry[ $source->inputs[0]['id'] ] ),
						'lineTwo' => self::null_if_blank( $gf_entry->entry[ $source->inputs[1]['id'] ] ),
						'city'    => self::null_if_blank( $gf_entry->entry[ $source->inputs[2]['id'] ] ),
						'state'   => self::null_if_blank( $gf_entry->entry[ $source->inputs[3]['id'] ] ),
						'zip'     => self::null_if_blank( $gf_entry->entry[ $source->inputs[4]['id'] ] ),
						// Countries that aren't in the enum (e.g. added with the `gform_countries` filter) can't be serialized.
						'country' => in_array( $country, $countries, true ) ? $country : null,
					];
				},
			],
		];
	}

	/**
	 * Get `checkboxValues` property.
	 *
	 * @return array{checkboxValues:array<string,mixed>}
	 */
	public static function checkbox_values(): array {
		return [
			'checkboxValues' => [
				'type'        => [ 'list_of' => ValueProperty\CheckboxFieldValue::get_type_name() ],
				'description' => static fn () => __( 'Checkbox field value.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source, array $args, AppContext $context ) {
					$gf_entry = self::get_entry( $source, $context );
					if ( ! $source instanceof FormField || ! isset( $gf_entry ) ) {
						return null;
					}

					// Category choices aren't saved to the field by default.
					if ( 'post_category' === $source->gfField->type ) {
						GFCommon::add_categories_as_choices( $source->gfField, '' );
					}

					$field_input_ids = wp_list_pluck( $source->inputs, 'id' );
					$checkboxValues  = [];

					foreach ( $field_input_ids as $input_id ) {
						$input_key = (int) array_search( $input_id, array_column( $source->inputs, 'id' ), true );

						$value = self::null_if_blank( $gf_entry->entry[ $input_id ] ?? null );
						$text  = $source->choices[ $input_key ]['text'] ?: $value;

						$checkboxValues[] = [
							'inputId'         => $input_id,
							'value'           => $value,
							'text'            => $text,
							'connectedInput'  => self::prepare_connected_input( $source->gfField, $input_key ),
							'connectedChoice' => self::prepare_connected_choice( $source->gfField, $input_key ),
						];
					}

					return $checkboxValues;
				},
			],
		];
	}

	/**
	 * Get `consentValue` property.
	 *
	 * @return array{consentValue:array<string,mixed>}
	 */
	public static function consent_value(): array {
		return [
			'consentValue' => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Consent field value. This is `true` when consent is given, `false` when it is not.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source, array $args, AppContext $context ) {
					$gf_entry = self::get_entry( $source, $context );
					if ( ! $source instanceof FormField || ! isset( $gf_entry ) ) {
						return null;
					}

					$input_key = $source->inputs[0]['id'];
					return isset( $gf_entry->entry[ $input_key ] ) ? (bool) $gf_entry->entry[ $input_key ] : null;
				},
			],
		];
	}

	/**
	 * Get `fileUploadValue` property.
	 *
	 * @return array{fileUploadValues:array<string,mixed>}
	 */
	public static function file_upload_values(): array {
		return [
			'fileUploadValues' => [
				'type'        => [ 'list_of' => ValueProperty\FileUploadFieldValue::get_type_name() ],
				'description' => static fn () => __( 'File upload value', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source, array $args, AppContext $context ) {
					$gf_entry = self::get_entry( $source, $context );
					$form     = self::get_form( $source, $context );
					if (
						! $source instanceof FormField ||
						! $source->gfField instanceof \GF_Field_FileUpload ||
						! isset( $gf_entry, $form )
					) {
						return null;
					}

					return self::get_file_upload_extra_entry_metadata( $source->gfField, $gf_entry->entry, $form ) ?: null;
				},
			],
		];
	}

	/**
	 * Get `imageValues` property.
	 *
	 * @return array{imageValues:array<string,mixed>}
	 */
	public static function image_values(): array {
		return [
			'imageValues' => [
				'type'        => ValueProperty\ImageFieldValue::get_type_name(),
				'description' => static fn () => __( 'Image field value.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source, array $args, AppContext $context ) {
					$gf_entry = self::get_entry( $source, $context );
					$form     = self::get_form( $source, $context );
					if (
						! $source instanceof FormField ||
						! $source->gfField instanceof \GF_Field_FileUpload ||
						! isset( $gf_entry, $form )
					) {
						return null;
					}

					$image_data = array_pad( explode( '|:|', $gf_entry->entry[ $source->databaseId ] ), 5, false );

					$values_to_return = [
						'altText'     => $image_data[4] ?: null,
						'caption'     => $image_data[2] ?: null,
						'description' => $image_data[3] ?: null,
						'title'       => $image_data[1] ?: null,
						'url'         => $image_data[0] ?: null,
					];

					/**
					 * Strip out the meta from the entry value.
					 *
					 * @see GF_Field_PostImage::get_extra_entry_metadata().
					 */
					$file_values = [];

					// Draft entries don't upload files.
					if ( ! $gf_entry->isDraft ) {
						$entry                        = $gf_entry->entry;
						$entry[ $source->databaseId ] = $image_data[0];
						$file_values                  = self::get_file_upload_extra_entry_metadata( $source->gfField, $entry, $form );
						// Add the file values if they exist.
						$values_to_return = array_merge( $file_values[ $image_data[0] ] ?? [], $values_to_return );
					}

					return $values_to_return;
				},
			],
		];
	}

	/**
	 * Get `listValues` property.
	 *
	 * @return array{listValues:array<string,mixed>}
	 */
	public static function list_values(): array {
		return [
			'listValues' => [
				'type'        => [ 'list_of' => ValueProperty\ListFieldValue::get_type_name() ],
				'description' => static fn () => __( 'List field value.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source, array $args, AppContext $context ) {
					$gf_entry = self::get_entry( $source, $context );
					if ( ! $source instanceof FormField || ! $source->gfField instanceof \GF_Field_List || ! isset( $gf_entry ) ) {
						return null;
					}

					$values = $gf_entry->entry[ $source->databaseId ] ?: null;

					if ( empty( $values ) ) {
						return null;
					}

					$values = is_string( $values ) ? maybe_unserialize( $values ) : $source->gfField->create_list_array_recursive( $values );

					// If no columns, entry values can be mapped directly to 'value'.
					if ( empty( $source->gfField->enableColumns ) ) {
						return array_map(
							static function ( $single_value ): array {
								return [
									'values' => [ $single_value ], // $single_value must be Iteratable.
								];
							},
							$values
						);
					}

					// If columns are enabled, save each row-value pair.
					return array_map(
						static function ( $row ): array {
							$row_values = [];

							foreach ( $row as $single_value ) {
								$row_values[] = $single_value;
							}

							return [
								'values' => $row_values,
							];
						},
						$values
					);
				},
			],
		];
	}

	/**
	 * Get `nameValues` property.
	 *
	 * @return array{nameValues:array<string,mixed>}
	 */
	public static function name_values(): array {
		return [
			'nameValues' => [
				'type'        => ValueProperty\NameFieldValue::get_type_name(),
				'description' => static fn () => __( 'Name field value.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source, array $args, AppContext $context ) {
					$gf_entry = self::get_entry( $source, $context );
					if ( ! $source instanceof FormField || ! isset( $gf_entry ) ) {
						return null;
					}

					return [
						'prefix' => self::null_if_blank( $gf_entry->entry[ $source->inputs[0]['id'] ] ),
						'first'  => self::null_if_blank( $gf_entry->entry[ $source->inputs[1]['id'] ] ),
						'middle' => self::null_if_blank( $gf_entry->entry[ $source->inputs[2]['id'] ] ),
						'last'   => self::null_if_blank( $gf_entry->entry[ $source->inputs[3]['id'] ] ),
						'suffix' => self::null_if_blank( $gf_entry->entry[ $source->inputs[4]['id'] ] ),
					];
				},
			],
		];
	}

	/**
	 * Get `productValues` property.
	 *
	 * @return array{productValues:array<string,mixed>}
	 */
	public static function product_values(): array {
		return [
			'productValues' => [
				'type'        => ValueProperty\ProductFieldValue::get_type_name(),
				'description' => static fn () => __( 'Product field values.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source, array $args, AppContext $context ) {
					$gf_entry = self::get_entry( $source, $context );
					$form     = self::get_form( $source, $context );
					if ( ! $source instanceof FormField || ! isset( $gf_entry, $form ) ) {
						return null;
					}

					// Initialize values.
					$product_name = null;
					$price        = null;
					$quantity     = null;

					switch ( true ) {
						case $source->gfField instanceof \GF_Field_SingleProduct:
						case $source->gfField instanceof \GF_Field_HiddenProduct:
							$product_name = isset( $gf_entry->entry[ $source->databaseId . '.1' ] ) ? trim( (string) $gf_entry->entry[ $source->databaseId . '.1' ] ) : '';
							$price        = isset( $gf_entry->entry[ $source->databaseId . '.2' ] ) ? trim( (string) $gf_entry->entry[ $source->databaseId . '.2' ] ) : '';
							$quantity     = isset( $gf_entry->entry[ $source->databaseId . '.3' ] ) ? trim( (string) $gf_entry->entry[ $source->databaseId . '.3' ] ) : '';
							break;
						case $source->gfField instanceof \GF_Field_Calculation:
							$product_name = isset( $gf_entry->entry[ $source->databaseId . '.1' ] ) ? trim( (string) $gf_entry->entry[ $source->databaseId . '.1' ] ) : '';
							$price        = GFCommon::calculate( $source, $form, $gf_entry->entry );
							$quantity     = isset( $gf_entry->entry[ $source->databaseId . '.3' ] ) ? trim( (string) $gf_entry->entry[ $source->databaseId . '.3' ] ) : '';
							break;

						case $source->gfField instanceof \GF_Field_Select:
						case $source->gfField instanceof \GF_Field_Radio:
							$raw_value = (string) ( $gf_entry->entry[ $source->databaseId ] ?? '' );

							// No product was selected.
							if ( '' === $raw_value ) {
								return null;
							}

							// The price comes after the last pipe.
							$value = preg_split( '/\|(?=[^|]*$)/', $raw_value ) ?: [ $raw_value ];

							$choice_key = array_search( $value[0], array_column( $source->choices, 'value' ), true );
							$choice     = false !== $choice_key ? $source->choices[ $choice_key ] : [];

							// The choice can be removed from the form after the entry was submitted.
							$product_name = $choice['text'] ?? $value[0];
							$price        = $choice['price'] ?? $value[1] ?? null;
							break;

						case $source->gfField instanceof \GF_Field_Price:
							$product_name = $source->label ?? '';
							$price        = trim( $gf_entry->entry[ $source->databaseId ] ?? '' );
					}

					// Get quantity from quantity field.
					if ( empty( $quantity ) ) {
						$quantity_fields = GFAPI::get_fields_by_type( $form, 'quantity' );

						foreach ( $quantity_fields as $field ) {
							if ( ! isset( $field->productField ) || (int) $field->productField !== $source->databaseId ) {
								continue;
							}

							if ( isset( $gf_entry->entry[ $field->id ] ) ) {
								$quantity = $gf_entry->entry[ $field->id ];
							}
						}
					}

					return [
						'name'     => $product_name ?: null,
						'price'    => GFCommon::format_number( $price, 'currency', $gf_entry->entry['currency'] ?? '' ) ?: null,
						'quantity' => rgblank( $quantity ) ? 1 : $quantity,
					];
				},
			],
		];
	}

	/**
	 * Get `timeValues` property.
	 *
	 * @return array{timeValues:array<string,mixed>}
	 */
	public static function time_values(): array {
		return [
			'timeValues' => [
				'type'        => ValueProperty\TimeFieldValue::get_type_name(),
				'description' => static fn () => __( 'Time field value.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source, array $args, AppContext $context ) {
					$gf_entry = self::get_entry( $source, $context );
					if ( ! $source instanceof FormField || ! isset( $gf_entry ) ) {
						return null;
					}

					$display_value = $gf_entry->entry[ $source->databaseId ];

					$parts_by_colon = explode( ':', $display_value );
					$parts_by_space = explode( ' ', $parts_by_colon[1] ?? '' );

					$hours   = $parts_by_colon[0] ?? '';
					$minutes = $parts_by_space[0] ?? '';
					$am_pm   = $parts_by_space[1] ?? '';

					return [
						'displayValue' => $display_value ?: null,
						'hours'        => $hours ?: null,
						'minutes'      => $minutes ?: null,
						'amPm'         => $am_pm ?: null,
					];
				},
			],
		];
	}

	/**
	 * Get `values` property.
	 *
	 * @return array{values:array<string,mixed>}
	 */
	public static function values(): array {
		return [
			'values' => [
				'type'        => [ 'list_of' => 'String' ],
				'description' => static fn () => __( 'An array of field values.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source, array $args, AppContext $context ) {
					$gf_entry = self::get_entry( $source, $context );
					if ( ! $source instanceof FormField || ! isset( $gf_entry ) ) {
						return null;
					}

					$values = ! empty( $gf_entry->entry[ $source->databaseId ] ) ? $gf_entry->entry[ $source->databaseId ] : null;

					if ( null === $values ) {
						return $values;
					}

					if ( 'multiselect' === $source->gfField->inputType && method_exists( $source->gfField, 'to_array' ) ) {
						$values = $source->gfField->to_array( $values );
					}

					$values = Utils::maybe_decode_json( $values );

					// Sometimes GF likes to nest their JSONs twice.
					if ( is_string( $values ) ) {
						$values = Utils::maybe_decode_json( $values );
					}

					return $values ?: null;
				},
			],
		];
	}

	/**
	 * Gets the file data meta saved to the entry.
	 *
	 * Shim GF_Field_FileUpload::get_extra_entry_metadata().
	 *
	 * @param \GF_Field_FileUpload    $field .
	 * @param array<int|string,mixed> $entry .
	 * @param array<string,mixed>     $form The form array.
	 *
	 * @return array<int|string,array<string,string>>
	 */
	protected static function get_file_upload_extra_entry_metadata( GF_Field_FileUpload $field, array $entry, array $form ): array {
		$file_values = $entry[ $field->id ] ?? null;

		// Bail if no files.
		if ( empty( $file_values ) ) {
			return [];
		}

		// Corerce files into an array.
		$file_values = $field->multipleFiles ? json_decode( $file_values, true ) : [ $file_values ];

		$info = [];

		// Generate the file info for all files.
		foreach ( $file_values as $file_value ) {
			$stored_path_info = gform_get_meta( $entry['id'], $field::get_file_upload_path_meta_key_hash( $file_value ) );

			if ( empty( $stored_path_info ) ) {
				// Use the filtered path to get the actual file path.
				$upload_root_info = $field::get_upload_root_info( rgar( $form, 'id' ) );

				// Default upload path to fall back to.
				$default_upload_root_info = $field::get_default_upload_roots( rgar( $form, 'id' ) );

				$url              = rgar( $upload_root_info, 'url', $default_upload_root_info['url'] );
				$path             = rgar( $upload_root_info, 'path', $default_upload_root_info['path'] );
				$stored_path_info = [
					'path'      => $path,
					'url'       => $url,
					'file_name' => wp_basename( $file_value ),
				];
			}

			$info[ $file_value ] = [
				'basePath' => $stored_path_info['path'] ?? null,
				'baseUrl'  => $stored_path_info['url'] ?? null,
				'filename' => $stored_path_info['file_name'] ?? null,
				'hash'     => $field::get_file_upload_path_meta_key_hash( $file_value ),
				'url'      => $file_value,
			];
		}

		return $info;
	}

	/**
	 * Prepares the selected choice for concumption for the FieldChoice interface by adding the GraphQL object type to the return array.
	 *
	 * @param \GF_Field $field The gravity forms field object.
	 * @param int       $input_key The input key that represents field's selected choice.
	 *
	 * @return array<string,mixed>
	 */
	public static function prepare_connected_choice( GF_Field $field, int $input_key ): array {
		$type = FieldChoiceRegistry::get_type_name( $field );

		$choice                 = $field->choices[ $input_key ] ?? [];
		$choice['graphql_type'] = $type;
		$choice['gf_field']     = $field;

		return $choice;
	}

	/**
	 * Prepares the selected input for concumption for the FieldInput interface by adding the GraphQL object type to the return array.
	 *
	 * @param \GF_Field $field The gravity forms field object.
	 * @param int       $input_key The input key that represents field's selected input.
	 *
	 * @return array<string,mixed>
	 */
	public static function prepare_connected_input( GF_Field $field, int $input_key ): array {
		$type = FieldInputRegistry::get_type_name( $field );

		$input                 = $field->inputs[ $input_key ] ?? [];
		$input['graphql_type'] = $type;

		return $input;
	}

	/**
	 * Converts empty values to null, except for zeros.
	 *
	 * @template T
	 *
	 * @param T $value The entry value.
	 *
	 * @return T|null
	 */
	protected static function null_if_blank( $value ) {
		return rgblank( $value ) ? null : $value;
	}

	/**
	 * Gets the entry to resolve the field's values from.
	 *
	 * @since 0.13.5
	 * @todo Remove the `gfEntry` fallback in the next breaking release, and use `FormField::get_source_entry()` instead.
	 *
	 * @param mixed                 $source  The form field model.
	 * @param \WPGraphQL\AppContext $context The AppContext object.
	 *
	 * @return \WPGraphQL\GF\Model\SubmittedEntry|\WPGraphQL\GF\Model\DraftEntry|null
	 */
	protected static function get_entry( $source, AppContext $context ) {
		$entry = $source instanceof FormField ? $source->get_source_entry() : null;

		if ( isset( $entry ) ) {
			return $entry;
		}

		$entry = Compat::get_app_context( $context, 'gfEntry' );

		if ( isset( $entry ) ) {
			graphql_debug( __( 'A form field resolved its value from the `gfEntry` AppContext key, which is deprecated. In the next breaking release, form fields will only resolve values from the entry they were queried from. To query form fields from an entry, pass it to `Factory::resolve_form_fields_connection()` or `FormField::with_entry()`.', 'wp-graphql-gravity-forms' ) );
		}

		return $entry;
	}

	/**
	 * Gets the form the field belongs to.
	 *
	 * Uses the request's loader, so forms modified with the `graphql_gf_form_object` filter are used.
	 *
	 * @param mixed                 $source  The form field model.
	 * @param \WPGraphQL\AppContext $context The AppContext object.
	 *
	 * @return ?array<string,mixed>
	 */
	protected static function get_form( $source, AppContext $context ): ?array {
		if ( ! $source instanceof FormField ) {
			return null;
		}

		/** @var ?\WPGraphQL\GF\Model\Form $form */
		$form = $context->get_loader( FormsLoader::$name )->load( (int) $source->formId );

		return null !== $form ? $form->form : null;
	}

	/**
	 * Checks that the necessary values to retrieve the values are set in the resolver.
	 *
	 * @param mixed                 $source .
	 * @param \WPGraphQL\AppContext $context .
	 *
	 * @deprecated 0.13.0
	 */
	protected static function is_field_and_entry( $source, AppContext $context ): bool {
		_deprecated_function( __METHOD__, '0.13.0' );
		$gf_entry = self::get_entry( $source, $context );
		return $source instanceof FormField
			&& isset( $gf_entry )
			&& isset( $gf_entry->entry );
	}
}
