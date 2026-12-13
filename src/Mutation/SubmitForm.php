<?php
/**
 * Mutation - submitGfForm
 *
 * Submits a Gravity Forms form.
 *
 * @package WPGraphQL\GF\Mutation
 * @since 0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Mutation;

use GFAPI;
use GF_Field;
use GraphQL\Error\UserError;
use WPGraphQL\AppContext;
use WPGraphQL\GF\Data\EntryObjectMutation;
use WPGraphQL\GF\Data\Factory;
use WPGraphQL\GF\Model\SubmittedEntry;
use WPGraphQL\GF\Type\Input\FormFieldValuesInput;
use WPGraphQL\GF\Type\Input\SubmitFormMetaInput;
use WPGraphQL\GF\Type\WPInterface\Entry;
use WPGraphQL\GF\Type\WPObject\FieldError;
use WPGraphQL\GF\Type\WPObject\SubmissionConfirmation;
use WPGraphQL\GF\Utils\GFUtils;
use WPGraphQL\GF\Utils\Utils;

/**
 * Class - SubmitForm
 */
class SubmitForm extends AbstractMutation {
	/**
	 * Mutation Name
	 *
	 * @var string
	 */
	public static $name = 'SubmitGfForm';

	/**
	 * {@inheritDoc}
	 */
	public static function get_input_fields(): array {
		return [
			'id'          => [
				'type'        => [ 'non_null' => 'ID' ],
				'description' => static fn () => __( 'The form ID. Accepts either a global or Database ID.', 'wp-graphql-gravity-forms' ),
			],
			'entryMeta'   => [
				'type'        => SubmitFormMetaInput::get_type_name(),
				'description' => static fn () => __( 'The entry meta associated with the submission.', 'wp-graphql-gravity-forms' ),
			],
			'fieldValues' => [
				'type'        => [ 'non_null' => [ 'list_of' => FormFieldValuesInput::get_type_name() ] ],
				'description' => static fn () => __( 'The field ids and their values.', 'wp-graphql-gravity-forms' ),
			],
			'saveAsDraft' => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Set to `true` if submitting a draft entry. Defaults to `false`.', 'wp-graphql-gravity-forms' ),
			],
			'sourcePage'  => [
				'type'        => 'Int',
				'description' => static fn () => __( 'Useful for multi-page forms to indicate which page of the form was just submitted.', 'wp-graphql-gravity-forms' ),
			],
			'targetPage'  => [
				'type'        => 'Int',
				'description' => static fn () => __( 'Useful for multi-page forms to indicate which page is to be loaded if the current page passes validation.', 'wp-graphql-gravity-forms' ),
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	public static function get_output_fields(): array {
		return [
			'confirmation'     => [
				'type'        => SubmissionConfirmation::get_type_name(),
				'description' => static fn () => __( 'The form confirmation data. Null if the submission has `errors`', 'wp-graphql-gravity-forms' ),
			],
			'entry'            => [
				'type'        => Entry::get_type_name(),
				'description' => static fn () => __( 'The entry that was created.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( array $payload, array $args, AppContext $context ) {
					// Return early if bad or nonexistent entry.
					if ( ! empty( $payload['errors'] ) || ( ! $payload['entryId'] && ! $payload['resumeToken'] ) ) {
						return null;
					}

					if ( ! empty( $payload['resumeToken'] ) ) {
						return Factory::resolve_draft_entry( $payload['resumeToken'], $context );
					}

					if ( ! empty( $payload['entryId'] ) ) {
						/**
						 * Allow non-authenticated users to view their own entries.
						 *
						 * The callback checks if the model is for the current id, and then it's applied to the model as a filter.
						 */
						$is_private_callback = static function ( bool $can_view, int $form_id, ?array $entry ) use ( $payload ) {
							if ( isset( $entry['id'] ) && (int) $payload['entryId'] === (int) $entry['id'] ) {
								return true;
							}

							return $can_view;
						};
						add_filter( 'graphql_gf_can_view_form_entries', $is_private_callback, 10, 3 );

						// Create the model directly, since the filter will be removed by the time Deferred would resolve.
						$entry       = GFUtils::get_entry( $payload['entryId'] );
						$entry_model = new SubmittedEntry( $entry );

						remove_filter( 'graphql_gf_can_view_form_entries', $is_private_callback, 10 );

						return $entry_model;
					}
				},
			],
			'errors'           => [
				'type'        => [ 'list_of' => FieldError::get_type_name() ],
				'description' => static fn () => __( 'Field errors.', 'wp-graphql-gravity-forms' ),
			],
			'resumeUrl'        => [
				'type'        => 'String',
				'description' => static fn () => __( 'Draft resume URL. Null if submitting an entry. If the "Referer" header is not included in the request, this will be an empty string.', 'wp-graphql-gravity-forms' ),
			],
			'targetPageNumber' => [
				'type'        => 'Int',
				'description' => static fn () => __( 'The page number of the form that should be displayed after submission. This will be different than the `targetPage` provided to the mutation if a field on a previous field failed validation.', 'wp-graphql-gravity-forms' ),
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	public static function mutate_and_get_payload(): callable {
		return static function ( $input ): array {
			// Get the form database_id.
			$form_id = Utils::get_form_id_from_id( $input['id'] );

			$form = GFUtils::get_form( $form_id );

			// Set default values.
			$target_page   = isset( $input['targetPage'] ) ? absint( $input['targetPage'] ) : 0;
			$source_page   = isset( $input['sourcePage'] ) ? absint( $input['sourcePage'] ) : 0;
			$save_as_draft = ! empty( $input['saveAsDraft'] );

			try {
				// Prepare the entry data first, so nothing is submitted if it's invalid.
				$entry_data   = self::prepare_entry_data( $input, $form );
				$field_values = self::prepare_field_values( $input['fieldValues'], $form, $save_as_draft );

				$files        = EntryObjectMutation::initialize_files( $form['fields'], $input['fieldValues'], $save_as_draft, false );
				$input_values = self::get_input_values( $save_as_draft, $field_values, $files );

				$submission = GFUtils::submit_form(
					$form_id,
					$input_values,
					$field_values,
					$target_page,
					$source_page,
				);
			} finally {
				GFUtils::flush_submission_state();
			}

			if ( $submission['is_valid'] ) {
				self::update_entry_properties( $form, $submission, $entry_data );
			}
			return [
				'confirmation'     => isset( $submission['confirmation_type'] ) ? EntryObjectMutation::get_submission_confirmation( $submission ) : null,
				'entryId'          => ! empty( $submission['entry_id'] ) ? absint( $submission['entry_id'] ) : null,
				'errors'           => isset( $submission['validation_messages'] ) ? EntryObjectMutation::get_submission_errors( $submission['validation_messages'], $form_id ) : null,
				'form_id'          => $form_id,
				'resumeToken'      => $submission['resume_token'] ?? null,
				'resumeUrl'        => isset( $submission['resume_token'] ) ? GFUtils::get_resume_url( $submission['resume_token'], $entry_data['source_url'] ?? '', $form ) : null,
				'submission'       => $submission,
				'targetPageNumber' => self::get_target_page_number( $target_page, $submission ),
			];
		};
	}

	/**
	 * Prepares draft entry object for update.
	 *
	 * @param array<string|int,mixed> $input The input values.
	 * @param array<string,mixed>     $form  The form object.
	 *
	 * @return array{created_by?:int,date_created?:string,ip?:string,source_url?:string,user_agent?:string}
	 */
	private static function prepare_entry_data( array $input, array $form ): array {
		$data = [];

		// Update Created by id.
		if ( isset( $input['entryMeta']['createdById'] ) ) {
			$data['created_by'] = EntryObjectMutation::get_created_by_id( $input['entryMeta']['createdById'] );
		}

		// Update Date created.
		if ( isset( $input['entryMeta']['dateCreatedGmt'] ) ) {
			$data['date_created'] = sanitize_text_field( $input['entryMeta']['dateCreatedGmt'] );
		}
		// Update IP created.
		if ( isset( $input['entryMeta']['ip'] ) && empty( $form['personalData']['preventIP'] ) ) {
			$data['ip'] = GFUtils::get_ip( $input['entryMeta']['ip'] );
		}

		// Update source url.
		if ( isset( $input['entryMeta']['sourceUrl'] ) ) {
			$data['source_url'] = $input['entryMeta']['sourceUrl'];
		}

		// Update user agent.
		if ( isset( $input['entryMeta']['userAgent'] ) ) {
			$data['user_agent'] = $input['entryMeta']['userAgent'];
		}

		return $data;
	}

	/**
	 * Converts the provided field values into a format that Gravity Forms can understand.
	 *
	 * @param array<string,mixed>[] $field_values The field values.
	 * @param array<string,mixed>   $form The form object.
	 * @param bool                  $save_as_draft Whether to save the submission as a draft.
	 *
	 * @return array<string,mixed>
	 */
	private static function prepare_field_values( array $field_values, array $form, bool $save_as_draft ): array {
		$formatted_values = [];
		$honeypot_handler = self::get_honeypot_handler( $form );
		$honeypot_id      = null !== $honeypot_handler ? (int) $honeypot_handler->get_honeypot_field_id( $form ) : null;
		$honeypot_value   = null;

		// Prepares field values to a format GF can understand.
		foreach ( $field_values as $values ) {
			// The honeypot value is passed straight to Gravity Forms.
			if ( null !== $honeypot_id && $honeypot_id === $values['id'] ) {
				$honeypot_value = (string) ( $values['value'] ?? '' );
				continue;
			}

			$field_value_input = EntryObjectMutation::get_field_value_input( $values, $form, $save_as_draft );

			$field_value_input->add_value_to_submission( $formatted_values );
		}

		if ( ! $save_as_draft ) {
			$formatted_values = self::add_missing_product_values( $formatted_values, $form );
		}

		$formatted_values = EntryObjectMutation::rename_field_names_for_submission( $formatted_values );

		if ( ! $save_as_draft ) {
			$formatted_values = EntryObjectMutation::add_missing_address_countries( $formatted_values, $form );
		}

		if ( null !== $honeypot_handler && null !== $honeypot_value ) {
			// GF 2.9.16+ lets the input name be filtered.
			$input_name = method_exists( $honeypot_handler, 'get_input_name' ) // @phpstan-ignore function.alreadyNarrowedType (Missing before GF 2.9.16.)
				? $honeypot_handler->get_input_name( $form )
				: sprintf( 'input_%d', $honeypot_id );

			$formatted_values[ $input_name ] = $honeypot_value;
		}

		return $formatted_values;
	}

	/**
	 * Gets the Gravity Forms honeypot handler, if the honeypot is enabled for the form.
	 *
	 * @param array<string,mixed> $form The form object.
	 */
	private static function get_honeypot_handler( array $form ): ?\Gravity_Forms\Gravity_Forms\Honeypot\GF_Honeypot_Handler {
		if ( empty( $form['enableHoneypot'] ) || ! class_exists( '\Gravity_Forms\Gravity_Forms\Honeypot\GF_Honeypot_Service_Provider' ) ) {
			return null;
		}

		$handler = \GFForms::get_service_container()->get( \Gravity_Forms\Gravity_Forms\Honeypot\GF_Honeypot_Service_Provider::GF_HONEYPOT_HANDLER );

		return $handler instanceof \Gravity_Forms\Gravity_Forms\Honeypot\GF_Honeypot_Handler ? $handler : null;
	}

	/**
	 * Adds the fixed name and price inputs of any single and hidden product fields that weren't submitted.
	 *
	 * The browser always submits these (readonly) inputs, e.g. when only the separate Quantity or Option field is filled out, and Gravity Forms 3.0+ fails state validation when they're missing.
	 *
	 * @param array<int|string,mixed> $values The formatted field values.
	 * @param array<string,mixed>     $form   The form object.
	 *
	 * @return array<int|string,mixed>
	 */
	private static function add_missing_product_values( array $values, array $form ): array {
		foreach ( $form['fields'] as $field ) {
			if ( ! $field instanceof GF_Field || 'product' !== $field->type || ! in_array( $field->get_input_type(), [ 'singleproduct', 'hiddenproduct' ], true ) || empty( $field->inputs[1]['id'] ) ) {
				continue;
			}

			$name_input_id  = (string) $field->inputs[0]['id'];
			$price_input_id = (string) $field->inputs[1]['id'];

			if ( isset( $values[ $name_input_id ] ) || isset( $values[ $price_input_id ] ) ) {
				continue;
			}

			$values[ $name_input_id ]  = $field->label;
			$values[ $price_input_id ] = $field->basePrice;
		}

		return $values;
	}

	/**
	 * Updates entry properties that cannot be set with GFAPI::submit_form().
	 *
	 * @param array<string,mixed>     $form The Gravity Forms form array.
	 * @param array<int|string,mixed> $submission The Gravity Forms submission result array.
	 * @param array<string,mixed>     $entry_meta The entry meta data.
	 * @throws \GraphQL\Error\UserError .
	 */
	private static function update_entry_properties( array $form, array $submission, array $entry_meta ): void {
		if ( ! empty( $submission['resume_token'] ) ) {
			$decoded_submission = GFUtils::get_draft_submission( $submission['resume_token'] );

			$decoded_submission['partial_entry'] = array_replace( $decoded_submission['partial_entry'], $entry_meta );

			GFUtils::save_draft_submission(
				$form,
				$decoded_submission['partial_entry'],
				$decoded_submission['field_values'],
				$decoded_submission['page_number'] ?? 1,
				$decoded_submission['files'] ?? [],
				$decoded_submission['gform_unique_id'] ?? null,
				$decoded_submission['partial_entry']['ip'] ?? '',
				$decoded_submission['partial_entry']['source_url'] ?? '',
				$submission['resume_token'],
			);

			return;
		}

		if ( empty( $submission['entry_id'] ) ) {
			return;
		}

		foreach ( $entry_meta as $key => $value ) {
			$is_updated = GFAPI::update_entry_property( $submission['entry_id'], $key, $value );

			if ( false === $is_updated ) {
				throw new UserError(
					sprintf(
						// translators: Gravity Forms entry property.
						esc_html__( 'Unable to update the entry `%s` property.', 'wp-graphql-gravity-forms' ),
						esc_html( $key )
					)
				);
			}
		}
	}

	/**
	 * Creates the $input_values array required by GFAPI::submit_form().
	 *
	 * @param bool                $is_draft .
	 * @param array<string,mixed> $field_values Required so submit_form() can generate the $_POST object.
	 * @param array<string,mixed> $file_upload_values .
	 *
	 * @return array<string,mixed>
	 */
	private static function get_input_values( bool $is_draft, array $field_values, array $file_upload_values ): array {
		$input_values = [
			'gform_save' => $is_draft,
		];

		if ( ! empty( $file_upload_values ) ) {
			$input_values['gform_uploaded_files'] = wp_json_encode( $file_upload_values, JSON_UNESCAPED_UNICODE ); // Gravity Forms strips the slashes from escaped characters.
		}

		return $input_values + $field_values;
	}

	/**
	 * Get the target page number use to resolve the mutation.
	 *
	 * @param int                     $original_target_page The original target page number.
	 * @param array<int|string,mixed> $submission The Gravity Forms submission result array.
	 */
	private static function get_target_page_number( int $original_target_page, array $submission ): ?int {
		// Valid Draft submissions should pass through to the original target page.
		if ( ! empty( $submission['resume_token'] ) && ! empty( $submission['is_valid'] ) ) {
			return ! empty( $original_target_page ) ? $original_target_page : null;
		}

		// Regular submissions should return the target page.
		// In draft submissions, the target page is the source page, so this will work with invalid submissions.
		return ! empty( $submission['page_number'] ) ? (int) $submission['page_number'] : null;
	}
}
