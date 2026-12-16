<?php
/**
 * Mutation - UpdateGfDraftEntry
 *
 * Updates a Gravity Forms draft entry.
 *
 * @package WPGraphQL\GF\Mutation
 * @since 0.4.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Mutation;

use GraphQL\Error\UserError;
use GraphQL\Type\Definition\ResolveInfo;
use WPGraphQL\AppContext;
use WPGraphQL\GF\Data\EntryObjectMutation;
use WPGraphQL\GF\Data\Factory;
use WPGraphQL\GF\Type\Enum\DraftEntryIdTypeEnum;
use WPGraphQL\GF\Type\Input\FormFieldValuesInput;
use WPGraphQL\GF\Type\Input\UpdateDraftEntryMetaInput;
use WPGraphQL\GF\Type\WPObject\Entry\DraftEntry;
use WPGraphQL\GF\Type\WPObject\FieldError;
use WPGraphQL\GF\Utils\GFUtils;
use WPGraphQL\GF\Utils\Utils;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\MutationType;

/**
 * Class - UpdateDraftEntry
 */
final class UpdateDraftEntry extends MutationType {
	/**
	 * Gravity Forms field validation errors.
	 *
	 * @var array{id:int,message:string}[]
	 */
	protected static array $errors = [];

	/**
	 * The field value inputs of the current mutation.
	 *
	 * @var \WPGraphQL\GF\Data\FieldValueInput\AbstractFieldValueInput[]
	 */
	private static array $field_value_inputs = [];

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'updateGfDraftEntry';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Updates a Gravity Forms draft entry.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_input_fields(): array {
		return [
			'id'             => [
				'type'        => [ 'non_null' => 'ID' ],
				'description' => static fn () => __( 'Either the global ID of the draft entry, or its resume token.', 'wp-graphql-gravity-forms' ),
			],
			'idType'         => [
				'type'        => DraftEntryIdTypeEnum::get_type_name(),
				'description' => static fn () => __( 'The ID type for the draft entry. Defaults to `ID` .', 'wp-graphql-gravity-forms' ),
			],
			'entryMeta'      => [
				'type'        => UpdateDraftEntryMetaInput::get_type_name(),
				'description' => static fn () => __( 'The entry meta values to update.', 'wp-graphql-gravity-forms' ),
			],
			'fieldValues'    => [
				'type'        => [ 'list_of' => FormFieldValuesInput::get_type_name() ],
				'description' => static fn () => __( 'The field ids and their values.', 'wp-graphql-gravity-forms' ),
			],
			'shouldValidate' => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether the field values should be validated on submission. Defaults to true.', 'wp-graphql-gravity-forms' ),
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_output_fields(): array {
		return [
			'draftEntry' => [
				'type'        => DraftEntry::get_type_name(),
				'description' => static fn () => __( 'The draft entry after the update mutation has been applied. If a validation error occurred, the draft entry will NOT have been updated with the invalid value provided.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( array $payload, array $args, AppContext $context ) {
					if ( ! empty( $payload['errors'] ) || empty( $payload['resumeToken'] ) ) {
						return null;
					}
					return Factory::resolve_draft_entry( $payload['resumeToken'], $context );
				},
			],
			'errors'     => [
				'type'        => [ 'list_of' => FieldError::get_type_name() ],
				'description' => static fn () => __( 'Field validation errors.', 'wp-graphql-gravity-forms' ),
			],
			'resumeUrl'  => [
				'type'        => 'String',
				'description' => static fn () => __( 'Draft resume URL. If the "Referer" header is not included in the request, this will be an empty string.', 'wp-graphql-gravity-forms' ),
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	protected function mutate_and_get_payload( array $input, AppContext $context, ResolveInfo $info ): array {
		// Reset the state from any previous mutation in the same request.
		self::$errors             = [];
		self::$field_value_inputs = [];

		// Check for required fields.
		self::check_required_inputs( $input );

		// Get the resume token.
		$id_type      = isset( $input['idType'] ) ? $input['idType'] : 'global_id';
		$resume_token = Utils::get_resume_token_from_id( $input['id'], $id_type );

		// Prepare the entry data.
		$submission = GFUtils::get_draft_submission( $resume_token );
		$form       = GFUtils::get_form( (int) $submission['partial_entry']['form_id'] );

		try {
			$entry_data = self::prepare_draft_entry_data( $input, $submission, $form );

			// Return early if field errors or doesn't compile.
			if ( isset( $entry_data['errors'] ) || ! isset( $entry_data['form'] ) ) {
				return $entry_data;
			}

			// Update the entry.
			$resume_token = GFUtils::save_draft_submission(
				$entry_data['form'],
				$entry_data['partial_entry'],
				$entry_data['field_values'],
				$entry_data['page_number'],
				$entry_data['files'],
				$entry_data['gform_unique_id'],
				$entry_data['ip'],
				$entry_data['source_url'],
				$resume_token
			);

			foreach ( self::$field_value_inputs as $field_value_input ) {
				$field_value_input->after_update();
			}
		} finally {
			GFUtils::flush_submission_state();
		}

		return [
			'resumeToken' => $resume_token,
			'resumeUrl'   => GFUtils::get_resume_url( $resume_token, $entry_data['source_url'], $form ),
		];
	}

	/**
	 * Prepares draft entry object for update.
	 *
	 * @param array<string,mixed>     $input GraphQL mutation input.
	 * @param array<int|string,mixed> $submission .
	 * @param array<string,mixed>     $form The form object.
	 *
	 * @return array{errors:array{id:int,message:string}[]}|array{form:array<string,mixed>,partial_entry:array<int|string,mixed>,field_values:array<string,mixed>,page_number:int,files:array<int|string,mixed>,gform_unique_id:?string,ip:string,source_url:string}
	 */
	private static function prepare_draft_entry_data( array $input, array $submission, array $form ): array {
		$should_validate = isset( $input['shouldValidate'] ) ? (bool) $input['shouldValidate'] : true;

		$input_values = [];

		// Update field values.
		if ( ! empty( $input['fieldValues'] ) ) {
			$values = self::prepare_field_values( $input['fieldValues'], $form, $submission['partial_entry'], $should_validate );
			if ( ! empty( self::$errors ) ) {
				return [ 'errors' => self::$errors ];
			}

			$submission['partial_entry'] = array_replace( $submission['partial_entry'], self::parse_number_values( $values, $form ) );
			$input_values                = EntryObjectMutation::rename_field_names_for_submission( $values );
		}

		// Gravity Forms saves the submitted values of the draft from $_POST.
		$_POST = array_replace( EntryObjectMutation::get_draft_input_values( $submission, $form ), $_POST, $input_values, [ 'is_submit_' . $form['id'] => '1' ] ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- $_POST only holds the values the field inputs set during validation, not a request.

		$submission['partial_entry'] = array_replace( $submission['partial_entry'], EntryObjectMutation::prepare_entry_meta( $input['entryMeta'] ?? [], $form ) );

		return [
			'form'            => $form,
			'partial_entry'   => $submission['partial_entry'],
			'field_values'    => is_array( $submission['field_values'] ?? null ) ? $submission['field_values'] : [],
			'page_number'     => $submission['page_number'] ?? 1, // @todo: Maybe get from request.
			'files'           => $submission['files'] ?? [],
			'gform_unique_id' => $submission['gform_unique_id'] ?? null,
			'ip'              => $submission['partial_entry']['ip'] ?? '',
			'source_url'      => $submission['partial_entry']['source_url'] ?? '',
		];
	}

	/**
	 * Converts the provided field values into a format that Gravity Forms can understand.
	 *
	 * @param array<string,mixed>[]   $field_values .
	 * @param array<string,mixed>     $form The form object.
	 * @param array<int|string,mixed> $entry The entry object.
	 * @param bool                    $should_validate .
	 *
	 * @return array<int|string,mixed>
	 */
	private static function prepare_field_values( array $field_values, array $form, array $entry, bool $should_validate ): array {
		$formatted_values = [];

		foreach ( $field_values as $values ) {
			$field_value_input = EntryObjectMutation::get_field_value_input( $values, $form, true, $entry );

			self::$field_value_inputs[] = $field_value_input;

			if ( $should_validate ) {
				$field_value_input->validate_value( self::$errors );
			}

			$field_value_input->add_value_to_submission( $formatted_values );
		}

		return $formatted_values;
	}

	/**
	 * Parses the formatted numbers, the same way Gravity Forms does when it saves the draft.
	 *
	 * @param array<int|string,mixed> $values The field values.
	 * @param array<string,mixed>     $form   The form object.
	 *
	 * @return array<int|string,mixed>
	 */
	private static function parse_number_values( array $values, array $form ): array {
		foreach ( $form['fields'] as $field ) {
			if ( $field instanceof \GF_Field_Number && isset( $values[ $field->id ] ) ) {
				$values[ $field->id ] = (string) $field->clean_value( trim( $values[ $field->id ] ) );
			}
		}

		return $values;
	}

	/**
	 * Checks that the input has data to update.
	 *
	 * @param array<string,mixed> $input The mutation input.
	 *
	 * @throws \GraphQL\Error\UserError If there's nothing to update.
	 */
	private static function check_required_inputs( array $input ): void {
		if ( empty( $input['entryMeta'] ) && empty( $input['fieldValues'] ) ) {
			throw new UserError( esc_html__( 'Mutation not processed. No data provided to update.', 'wp-graphql-gravity-forms' ) );
		}
	}
}
