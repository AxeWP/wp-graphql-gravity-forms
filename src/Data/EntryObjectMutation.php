<?php
/**
 * Helper functions for mutations handling form submissions
 *
 * @package WPGraphQL\GF\Data
 * @since 0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Data;

use Exception;
use GraphQL\Error\UserError;
use WPGraphQL\GF\Data\FieldValueInput;
use WPGraphQL\GF\Data\FieldValueInput\AbstractFieldValueInput;
use WPGraphQL\GF\Utils\GFUtils;
use WPGraphQL\GF\Utils\Utils;

/**
 * Class - EntryObjectMutation
 *
 * @internal
 */
final class EntryObjectMutation {
	/**
	 * Returns the FieldValueInput object relative to the field type.
	 *
	 * @param array<string,mixed>     $args     The GraphQL mutation input args for the field.
	 * @param array<string,mixed>     $form     The GF form object.
	 * @param bool                    $is_draft If the mutation is for a draft entry.
	 * @param array<int|string,mixed> $entry    The GF entry object. Used when updating.
	 *
	 * @throws \Exception .
	 */
	public static function get_field_value_input( array $args, array $form, bool $is_draft, ?array $entry = null ): FieldValueInput\AbstractFieldValueInput {
		$field = GFUtils::get_field_by_id( $form, $args['id'] );

		// Gravity Forms builds the choices and inputs of Post Category fields from the categories when it saves the entry.
		if ( 'post_category' === $field->type ) {
			$field = \GFCommon::add_categories_as_choices( clone $field, '' );
		}

		$input_type = Utils::get_field_input_type( $field );

		switch ( $input_type ) {
			case 'address':
				$field_value_input = FieldValueInput\AddressValuesInput::class;
				break;
			case 'captcha':
				$field_value_input = FieldValueInput\CaptchaValueInput::class;
				break;
			case 'checkbox':
				$field_value_input = FieldValueInput\CheckboxValuesInput::class;
				break;
			case 'consent':
				$field_value_input = FieldValueInput\ConsentValueInput::class;
				break;
			case 'creditcard':
				$field_value_input = FieldValueInput\CreditCardValuesInput::class;
				break;
			case 'email':
				$field_value_input = FieldValueInput\EmailValuesInput::class;
				break;
			case 'fileupload':
				$field_value_input = FieldValueInput\FileUploadValuesInput::class;
				break;
			case 'list':
				$field_value_input = FieldValueInput\ListValuesInput::class;
				break;
			case 'multiselect':
				$field_value_input = FieldValueInput\ValuesInput::class;
				break;
			case 'name':
				$field_value_input = FieldValueInput\NameValuesInput::class;
				break;
			case 'post_image':
				$field_value_input = FieldValueInput\ImageValuesInput::class;
				break;
			case 'hiddenproduct':
			case 'singleproduct':
			case 'calculation':
				$field_value_input = FieldValueInput\ProductValueInput::class;
				break;
			case 'radio':
				$field_value_input = FieldValueInput\RadioValueInput::class;
				break;
			case 'password':
				// Password fields with the Confirm Password input hidden can still be submitted with `value`.
				$field_value_input = isset( $args['passwordValues'] ) ? FieldValueInput\PasswordValuesInput::class : FieldValueInput\ValueInput::class;
				break;
			case 'date':
			case 'hidden':
			case 'number':
			case 'phone':
			case 'post_content':
			case 'post_excerpt':
			case 'post_title':
			case 'price':
			case 'select':
			case 'text':
			case 'textarea':
			case 'time':
			case 'website':
			default:
				$field_value_input = FieldValueInput\ValueInput::class;
		}

		/**
		 * Filters the FieldValueInput instance used to process form field submissions.
		 *
		 * Useful for adding mutation support for custom fields.
		 *
		 * @param string                   $field_value_input_class  The FieldValueInput class to use. The referenced class must extend AbstractFieldValueInput.
		 * @param array                    $args The GraphQL input args for the form field.
		 * @param \GF_Field                $field The current Gravity Forms field object.
		 * @param array<string,mixed>      $form The current Gravity Forms form object.
		 * @param ?array<int|string,mixed> $entry The current Gravity Forms entry object. Only available when using update (`gfUpdateEntry`, `gfUpdateDraftEntry`) mutations.
		 * @param bool                     $is_draft_mutation Whether the mutation is handling a Draft Entry (`gfUpdateDraftEntry`, or `gfSubmitForm` when `saveAsDraft` is `true`).
		 */
		$field_value_input = apply_filters( 'graphql_gf_field_value_input_class', $field_value_input, $args, $field, $form, $entry, $is_draft );

		if ( ! is_a( $field_value_input, AbstractFieldValueInput::class, true ) ) {
			throw new Exception( esc_html__( 'Invalid FieldValueInput class. Classes must extend AbstractFieldValueInput.', 'wp-graphql-gravity-forms' ) );
		}

		return new $field_value_input( $args, $form, $is_draft, $field, $entry );
	}

	/**
	 * Generates array of field errors from the submission.
	 *
	 * @param array<int|string,string|string[]> $messages The Gravity Forms submission validation messages.
	 * @param int                               $form_id  The ID of the form.
	 *
	 * @return array{message:string,id:int|string}[]
	 */
	public static function get_submission_errors( array $messages, int $form_id ): array {
		return array_map(
			static function ( $id, $message ) use ( $form_id ): array {
				return [
					'id'      => $id,
					// Multi-file upload fields return an array of per-file messages.
					'message' => is_array( $message ) ? implode( ' ', $message ) : $message,
					'formId'  => $form_id,
				];
			},
			array_keys( $messages ),
			$messages
		);
	}

	/**
	 * Gets the submission confirmation information in an array formatted for WPGraphQL.
	 *
	 * @param array<string,mixed> $payload the submission response.
	 *
	 * @return ?array{type:string,message:?string,url:?string}
	 */
	public static function get_submission_confirmation( array $payload ): ?array {
		if ( empty( $payload['confirmation_type'] ) ) {
			return null;
		}

		return [
			'type'    => $payload['confirmation_type'],
			'message' => $payload['confirmation_message'] ?? null,
			'url'     => $payload['confirmation_redirect'] ?? null,
		];
	}

	/**
	 * Renames $field_value keys to input_{id}_{sub_id}, so Gravity Forms can read them.
	 *
	 * @param array<int|string,mixed> $field_values .
	 *
	 * @return array<string,mixed> $formatted .
	 * */
	public static function rename_field_names_for_submission( array $field_values ): array {
		$formatted = [];

		foreach ( $field_values as $key => $value ) {
			$formatted[ 'input_' . str_replace( '.', '_', (string) $key ) ] = $value;
		}

		return $formatted;
	}

	/**
	 * Adds the country of any Address fields with a fixed country (e.g. the US and Canadian address types), if it wasn't submitted.
	 *
	 * Gravity Forms submits it in a hidden input, and fails state validation when it's missing.
	 *
	 * @param array<string,mixed> $values The field values, keyed by input name.
	 * @param array<string,mixed> $form   The form object.
	 *
	 * @return array<string,mixed>
	 */
	public static function add_missing_address_countries( array $values, array $form ): array {
		foreach ( $form['fields'] as $field ) {
			if ( ! $field instanceof \GF_Field_Address || empty( $field->inputs[5]['id'] ) ) {
				continue;
			}

			$country    = $field->get_selected_address_type()['country'] ?? null;
			$input_name = 'input_' . str_replace( '.', '_', (string) $field->inputs[5]['id'] );

			if ( empty( $country ) || ! empty( $values[ $input_name ] ) ) {
				continue;
			}

			$values[ $input_name ] = $field->get_country_code( $country );
		}

		return $values;
	}

	/**
	 * Gets the input values of a draft entry, keyed by input name.
	 *
	 * @param array<int|string,mixed> $submission The draft submission.
	 * @param array<string,mixed>     $form       The form object.
	 *
	 * @return array<string,mixed>
	 */
	public static function get_draft_input_values( array $submission, array $form ): array {
		$values = [];

		foreach ( $form['fields'] as $field ) {
			$value = $submission['submitted_values'][ $field->id ] ?? null;

			if ( null === $value || '' === $value ) {
				continue;
			}

			$input_name = 'input_' . $field->id;
			$input_type = $field->get_input_type();

			// Multi-input fields are keyed by input ID.
			if ( is_array( $value ) && ! array_is_list( $value ) ) {
				foreach ( $value as $input_id => $input_value ) {
					$values[ 'input_' . str_replace( '.', '_', (string) $input_id ) ] = $input_value;
				}

				continue;
			}

			// Email fields save the confirmation as the second value.
			if ( is_array( $value ) && 'email' === $input_type ) {
				$values[ $input_name ]        = $value[0] ?? null;
				$values[ $input_name . '_2' ] = $value[1] ?? null;

				continue;
			}

			// List fields with columns save each row keyed by column.
			if ( is_array( $value ) && 'list' === $input_type && $field->enableColumns ) {
				$values[ $input_name ] = array_merge( ...array_map( 'array_values', $value ) );

				continue;
			}

			// Gravity Forms selects the "Other" choice when it resumes a draft whose value matches no choice.
			if ( 'radio' === $input_type && $field->enableOtherChoice && ! \GFFormsModel::choices_value_match( $field, $field->choices, $value ) ) {
				$values[ $input_name ]            = 'gf_other_choice';
				$values[ $input_name . '_other' ] = $value;

				continue;
			}

			// Gravity Forms doesn't save the password confirmation, which the user enters again when the draft is resumed. Drafts are submitted without input, so the stored password is its own confirmation.
			if ( 'password' === $input_type ) {
				$values[ $input_name . '_2' ] = $value;
			}

			// Number fields save the cleaned number, which Gravity Forms formats again when it displays the draft.
			if ( 'number' === $input_type ) {
				$value = \GFCommon::format_number( $value, $field->numberFormat, $submission['partial_entry']['currency'] ?? '' );
			}

			$values[ $input_name ] = $value;
		}

		return $values;
	}

	/**
	 * Initializes the globals needed for file uploads to work.
	 * This prevents any notices about missing array keys.
	 *
	 * @param \GF_Field[]           $form_fields .
	 * @param array<string,mixed>[] $input_field_values .
	 * @param bool                  $save_as_draft .
	 * @param bool                  $include_single_files .
	 *
	 * @return array<string,array<string,mixed>[]>
	 *
	 * @throws \GraphQL\Error\UserError .
	 */
	public static function initialize_files( array $form_fields, array $input_field_values, bool $save_as_draft, bool $include_single_files = true ): array {
		$files = [];

		// Loop through all the fields to see if there are any upload types.
		foreach ( $form_fields as $field ) {
			// Bail early if not a file field.
			if ( ! $field instanceof \GF_Field_FileUpload || ! in_array( $field->get_input_type(), [ 'fileupload', 'post_image' ], true ) ) {
				continue;
			}

			$input_name = 'input_' . $field->id;

			// Even though draft entries don't upload anything, GF still needs the $_FILES array.
			if ( $save_as_draft ) {
				if ( ! $field->multipleFiles ) {
					// Initialize $_FILES array if it doesn't exist to prevent notices.
					if ( ! isset( $_FILES[ $input_name ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
						$_FILES[ $input_name ] = [
							'name'     => null,
							'type'     => null,
							'size'     => null,
							'tmp_name' => null,
							'error'    => null,
						];
					}
				}
				continue;
			}

			if ( ! $field->multipleFiles && ! $include_single_files ) {
				continue;
			}

			// Build multiupload filedata so the parent can save them to $_POST[`gform_uploaded_files`].
			$file_payloads = [];
			$target_dir    = \GFFormsModel::get_upload_path( $field->formId ) . DIRECTORY_SEPARATOR . 'tmp' . DIRECTORY_SEPARATOR;

			if ( ! is_dir( $target_dir ) ) {
				if ( ! wp_mkdir_p( $target_dir ) ) {
					throw new UserError( esc_html__( 'Unable to create directory for file uploads.', 'wp-graphql-gravity-forms' ) );
				}
			}
			foreach ( $input_field_values as $value ) {
				if ( (int) $value['id'] !== (int) $field->id ) {
					continue;
				}

				$files_input = [];
				if ( ! empty( $value['fileUploadValues'] ) ) {
					$files_input = $value['fileUploadValues'];
				} elseif ( ! empty( $value['imageValues']['image'] ) ) {
					$files_input = [ $value['imageValues']['image'] ];
				}

				if ( empty( $files_input ) ) {
					continue;
				}

				foreach ( $files_input as $file ) {
					// The temporary file is missing when the upload failed, e.g. because it was too large.
					if ( empty( $file['tmp_name'] ) || ! is_uploaded_file( $file['tmp_name'] ) || ! is_readable( $file['tmp_name'] ) ) {
						throw new UserError(
							sprintf(
								// translators: %s: The name of the uploaded file.
								esc_html__( 'The file could not be uploaded: %s', 'wp-graphql-gravity-forms' ),
								esc_html( $file['name'] )
							)
						);
					}

					$file_payload = self::get_tmp_file_payload( $field, $file['name'] );

					// Uploads the files to the GF temp directory.
					$target_file = $target_dir . wp_basename( $file_payload['temp_filename'] );
					$is_success  = copy( $file['tmp_name'], $target_file );
					if ( $is_success && file_exists( $target_file ) ) {
						\GFFormsModel::set_permissions( $target_file );
					}

					$file_payloads[] = $file_payload;
				}
			}

			if ( ! empty( $file_payloads ) ) {
				$files[ $input_name ] = $file_payloads;
			}
		}

		return $files;
	}

	/**
	 * Prepares the `entryMeta` input of the entry mutations, keyed by the entry property.
	 *
	 * @param array<string,mixed> $meta The `entryMeta` input.
	 * @param array<string,mixed> $form The form object.
	 *
	 * @return array{created_by?:int,date_created?:string,ip?:string,source_url?:string,user_agent?:string}
	 *
	 * @throws \GraphQL\Error\UserError If the user can't set the `createdById`.
	 */
	public static function prepare_entry_meta( array $meta, array $form ): array {
		$data = [];

		if ( isset( $meta['createdById'] ) ) {
			$data['created_by'] = self::get_created_by_id( $meta['createdById'] );
		}

		if ( isset( $meta['dateCreatedGmt'] ) ) {
			$data['date_created'] = sanitize_text_field( $meta['dateCreatedGmt'] );
		}

		// Invalid IP addresses are ignored.
		$ip = isset( $meta['ip'] ) && empty( $form['personalData']['preventIP'] ) ? GFUtils::get_ip( $meta['ip'] ) : '';
		if ( '' !== $ip ) {
			$data['ip'] = $ip;
		}

		if ( isset( $meta['sourceUrl'] ) ) {
			$data['source_url'] = esc_url_raw( $meta['sourceUrl'] );
		}

		if ( isset( $meta['userAgent'] ) ) {
			$data['user_agent'] = sanitize_text_field( $meta['userAgent'] );
		}

		return $data;
	}

	/**
	 * Gets the user ID to save as the entry's creator.
	 *
	 * Users without the `gravityforms_edit_entries` capability can only use their own ID.
	 *
	 * @param int $user_id The `createdById` input value.
	 *
	 * @throws \GraphQL\Error\UserError If the user can't set the ID.
	 */
	public static function get_created_by_id( int $user_id ): int {
		$user_id = absint( $user_id );

		if ( get_current_user_id() !== $user_id && ! \GFCommon::current_user_can_any( 'gravityforms_edit_entries' ) ) {
			throw new UserError( esc_html__( 'Sorry, you do not have permission to change the Entry user.', 'wp-graphql-gravity-forms' ) );
		}

		return $user_id;
	}

	/**
	 * Gets the `gform_uploaded_files` payload for a file moved to the Gravity Forms temp directory.
	 *
	 * Gravity Forms generates the temp filename, and the `hash` it requires (since 3.1.2) to accept the file.
	 *
	 * @param \GF_Field_FileUpload $field     The file upload field.
	 * @param string               $file_name The original file name.
	 *
	 * @return array{temp_filename:string,uploaded_filename:string,hash?:string,id?:string}
	 */
	private static function get_tmp_file_payload( \GF_Field_FileUpload $field, string $file_name ): array {
		/** @var array{temp_filename:string,uploaded_filename:string,hash?:string,id?:string} $details */
		$details = $field->get_tmp_file_details(
			[
				'name'  => $file_name,
				'error' => UPLOAD_ERR_OK,
			]
		);

		return $details;
	}
}
