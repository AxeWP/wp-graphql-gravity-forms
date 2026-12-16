<?php
/**
 * Mutation - validateGfForm
 *
 * Validates form values without creating an entry.
 *
 * @see https://docs.gravityforms.com/validating-forms-with-the-gfapi/
 *
 * @package WPGraphQL\GF\Mutation
 * @since @todo
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Mutation;

use GraphQL\Type\Definition\ResolveInfo;
use WPGraphQL\AppContext;
use WPGraphQL\GF\Data\EntryObjectMutation;
use WPGraphQL\GF\Type\Input\FormFieldValuesInput;
use WPGraphQL\GF\Utils\GFUtils;
use WPGraphQL\GF\Utils\Utils;

/**
 * Class - ValidateForm
 */
final class ValidateForm extends SubmitForm {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'validateGfForm';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Validate form values without creating an entry. Use this to validate a page of a multi-page form, or to check the values before submitting them.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_input_fields(): array {
		return [
			'id'          => [
				'type'        => [ 'non_null' => 'ID' ],
				'description' => static fn () => __( 'The form ID. Accepts either a global or Database ID.', 'wp-graphql-gravity-forms' ),
			],
			'fieldValues' => [
				'type'        => [ 'non_null' => [ 'list_of' => FormFieldValuesInput::get_type_name() ] ],
				'description' => static fn () => __( 'The field ids and their values.', 'wp-graphql-gravity-forms' ),
			],
			'sourcePage'  => [
				'type'        => 'Int',
				'description' => static fn () => __( 'For multi-page forms, the page the values are from. Only the fields on this page are validated. Defaults to `1`.', 'wp-graphql-gravity-forms' ),
			],
			'targetPage'  => [
				'type'        => 'Int',
				'description' => static fn () => __( 'For multi-page forms, the page that would be loaded next if the values pass validation. Use `0` (the default) to validate the values as a final submission, which also checks them for spam.', 'wp-graphql-gravity-forms' ),
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_output_fields(): array {
		return array_intersect_key( parent::get_output_fields(), array_flip( [ 'errors', 'isSpam' ] ) ) + [
			'isValid'          => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether the values passed validation.', 'wp-graphql-gravity-forms' ),
			],
			'targetPageNumber' => [
				'type'        => 'Int',
				'description' => static fn () => __( 'The page of the form to display next. This is the `targetPage` if the values are valid, or the last page with an error.', 'wp-graphql-gravity-forms' ),
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	protected function mutate_and_get_payload( array $input, AppContext $context, ResolveInfo $info ): array {
		$form_id = Utils::get_form_id_from_id( $input['id'] );

		$form = GFUtils::get_form( $form_id );

		$target_page = isset( $input['targetPage'] ) ? absint( $input['targetPage'] ) : 0;
		$source_page = ! empty( $input['sourcePage'] ) ? absint( $input['sourcePage'] ) : 1;

		try {
			$field_values = self::prepare_field_values( $input['fieldValues'], $form, false );

			$files        = EntryObjectMutation::initialize_files( $form['fields'], $input['fieldValues'], false, false );
			$input_values = self::get_input_values( false, $field_values, $files );

			$result = GFUtils::validate_form( $form_id, $input_values, [], $target_page, $source_page );
		} finally {
			GFUtils::flush_submission_state();
		}

		return [
			'errors'           => ! empty( $result['validation_messages'] ) ? EntryObjectMutation::get_submission_errors( $result['validation_messages'], $form_id ) : null,
			'isSpam'           => isset( $result['is_spam'] ) ? (bool) $result['is_spam'] : null,
			'isValid'          => (bool) $result['is_valid'],
			'targetPageNumber' => ! empty( $result['page_number'] ) ? (int) $result['page_number'] : null,
		];
	}
}
