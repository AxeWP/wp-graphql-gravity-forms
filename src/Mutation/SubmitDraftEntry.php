<?php
/**
 * Mutation - submitGfDraftEntry
 *
 * Registers mutation to submit a Gravity Forms draft entry so that it becomes a permanent entry.
 *
 * @package WPGraphQL\GF\Mutation
 * @since 0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Mutation;

use GFAPI;
use GFFormsModel;
use GraphQL\Type\Definition\ResolveInfo;
use WPGraphQL\AppContext;
use WPGraphQL\GF\Data\EntryObjectMutation;
use WPGraphQL\GF\Data\Factory;
use WPGraphQL\GF\Type\Enum\DraftEntryIdTypeEnum;
use WPGraphQL\GF\Type\WPObject\Entry\SubmittedEntry;
use WPGraphQL\GF\Type\WPObject\FieldError;
use WPGraphQL\GF\Type\WPObject\SubmissionConfirmation;
use WPGraphQL\GF\Utils\GFUtils;
use WPGraphQL\GF\Utils\Utils;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\MutationType;

/**
 * Class - SubmitDraftEntry
 */
final class SubmitDraftEntry extends MutationType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'submitGfDraftEntry';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Submits a Gravity Forms draft entry, turning it into a submitted entry.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_input_fields(): array {
		return [
			'id'     => [
				'type'        => [ 'non_null' => 'ID' ],
				'description' => static fn () => __( 'Either the global ID of the draft entry, or its resume token.', 'wp-graphql-gravity-forms' ),
			],
			'idType' => [
				'type'        => DraftEntryIdTypeEnum::get_type_name(),
				'description' => static fn () => __( 'The ID type for the draft entry. Defaults to `ID` .', 'wp-graphql-gravity-forms' ),
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_output_fields(): array {
		return [
			'confirmation' => [
				'type'        => SubmissionConfirmation::get_type_name(),
				'description' => static fn () => __( 'The form confirmation data. Null if the submission has `errors`', 'wp-graphql-gravity-forms' ),
			],
			'entry'        => [
				'type'        => SubmittedEntry::get_type_name(),
				'description' => static fn () => __( 'The entry that was created.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( array $payload, array $args, AppContext $context ) {
					if ( ! empty( $payload['errors'] ) || empty( $payload['entryId'] ) ) {
						return null;
					}

					return Factory::resolve_entry( (int) $payload['entryId'], $context );
				},
			],
			'errors'       => [
				'type'        => [ 'list_of' => FieldError::get_type_name() ],
				'description' => static fn () => __( 'Field errors.', 'wp-graphql-gravity-forms' ),
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	protected function mutate_and_get_payload( array $input, AppContext $context, ResolveInfo $info ): array {
		// Get the resume token.
		$id_type      = isset( $input['idType'] ) ? $input['idType'] : 'global_id';
		$resume_token = Utils::get_resume_token_from_id( $input['id'], $id_type );

		// Prepare the entry data.
		$submission = GFUtils::get_draft_submission( $resume_token );
		$form       = GFUtils::get_form( (int) $submission['partial_entry']['form_id'] );

		$submission['page_number'] = GFUtils::get_last_form_page( $form );

		$input_values = EntryObjectMutation::get_draft_input_values( $submission, $form );
		$input_values = EntryObjectMutation::add_missing_address_countries( $input_values, $form );

		// Gravity Forms restores the draft's uploaded files and unique ID when it resumes the draft.
		if ( ! empty( $submission['files'] ) ) {
			$input_values['gform_uploaded_files'] = wp_json_encode( $submission['files'], JSON_UNESCAPED_UNICODE );
		}
		if ( ! empty( $submission['gform_unique_id'] ) ) {
			$input_values['gform_unique_id'] = $submission['gform_unique_id'];
		}

		$result = GFUtils::submit_form(
			(int) $form['id'],
			$input_values,
			// Drafts saved by the browser store the dynamic population parameters as a string.
			is_array( $submission['field_values'] ?? null ) ? $submission['field_values'] : [],
		);

		if ( ! empty( $result['entry_id'] ) ) {
			self::update_entry_meta( (int) $result['entry_id'], $submission['partial_entry'], $form );

			GFFormsModel::delete_draft_submission( $resume_token );

			/**
			 * Fires after a draft entry is deleted by the `submitGfDraftEntry` or `deleteGfDraftEntry` mutation.
			 *
			 * @since @todo
			 *
			 * @param string $resume_token The resume token of the deleted draft entry.
			 */
			do_action( 'graphql_gf_after_delete_draft_entry', $resume_token );
			GFFormsModel::purge_expired_draft_submissions();
		}

		return [
			'confirmation' => isset( $result['confirmation_type'] ) ? EntryObjectMutation::get_submission_confirmation( $result ) : null,
			'entryId'      => ! empty( $result['entry_id'] ) ? absint( $result['entry_id'] ) : null,
			'errors'       => isset( $result['validation_messages'] ) ? EntryObjectMutation::get_submission_errors( $result['validation_messages'], (int) $form['id'] ) : null,
		];
	}

	/**
	 * Keeps the request data saved to the draft, instead of the data of the request that submits it.
	 *
	 * @param int                     $entry_id    The submitted entry ID.
	 * @param array<int|string,mixed> $draft_entry The entry data from the draft.
	 * @param array<string,mixed>     $form        The form object.
	 */
	private static function update_entry_meta( int $entry_id, array $draft_entry, array $form ): void {
		$properties = [ 'source_url', 'user_agent' ];

		if ( empty( $form['personalData']['preventIP'] ) ) {
			$properties[] = 'ip';
		}

		foreach ( $properties as $property ) {
			if ( ! empty( $draft_entry[ $property ] ) ) {
				GFAPI::update_entry_property( $entry_id, $property, $draft_entry[ $property ] );
			}
		}
	}
}
