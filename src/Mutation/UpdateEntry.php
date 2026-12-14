<?php
/**
 * Mutation - UpdateGfEntry
 *
 * Updates a Gravity Forms entry.
 *
 * @package WPGraphQL\GF\Mutation
 * @since 0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Mutation;

use GFAPI;
use GFCommon;
use GFFormsModel;
use GraphQL\Error\UserError;
use GraphQL\Type\Definition\ResolveInfo;
use WPGraphQL\AppContext;
use WPGraphQL\GF\Data\EntryObjectMutation;
use WPGraphQL\GF\Data\Factory;
use WPGraphQL\GF\Type\Enum\EntryStatusEnum;
use WPGraphQL\GF\Type\Input\FormFieldValuesInput;
use WPGraphQL\GF\Type\Input\UpdateEntryMetaInput;
use WPGraphQL\GF\Type\WPObject\Entry\SubmittedEntry;
use WPGraphQL\GF\Type\WPObject\FieldError;
use WPGraphQL\GF\Utils\GFUtils;
use WPGraphQL\GF\Utils\Utils;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\MutationType;

/**
 * Class - UpdateEntry
 */
final class UpdateEntry extends MutationType {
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
		return 'updateGfEntry';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Updates a Gravity Forms entry.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_input_fields(): array {
		return [
			'id'             => [
				'type'        => [ 'non_null' => 'ID' ],
				'description' => static fn () => __( 'ID of the entry to update, either a global or database ID.', 'wp-graphql-gravity-forms' ),
			],
			'entryMeta'      => [
				'type'        => UpdateEntryMetaInput::get_type_name(),
				'description' => static fn () => __( 'The entry meta values to update.', 'wp-graphql-gravity-forms' ),
			],
			'fieldValues'    => [
				'type'        => [ 'list_of' => FormFieldValuesInput::get_type_name() ],
				'description' => static fn () => __( 'The field ids and their values to update.', 'wp-graphql-gravity-forms' ),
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
			'entry'  => [
				'type'        => SubmittedEntry::get_type_name(),
				'description' => static fn () => __( 'The entry that was created.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( array $payload, array $args, AppContext $context ) {
					if ( ! empty( $payload['errors'] ) || empty( $payload['entryId'] ) ) {
						return null;
					}

					return Factory::resolve_entry( (int) $payload['entryId'], $context );
				},
			],
			'errors' => [
				'type'        => [ 'list_of' => FieldError::get_type_name() ],
				'description' => static fn () => __( 'Field errors.', 'wp-graphql-gravity-forms' ),
			],
		];
	}

	/**
	 * {@inheritDoc}
	 *
	 * @throws \GraphQL\Error\UserError If the user can't edit the entry.
	 */
	protected function mutate_and_get_payload( array $input, AppContext $context, ResolveInfo $info ): array {
		// Reset the state from any previous mutation in the same request.
		self::$errors             = [];
		self::$field_value_inputs = [];

		// Check for required fields.
		self::check_required_inputs( $input );

		// Get the entry.
		$entry_id = Utils::get_entry_id_from_id( $input['id'] );
		$entry    = GFUtils::get_entry( $entry_id );

		// Users without the capability can only edit their own entries. Entries submitted by guests have no owner.
		$is_owner = is_user_logged_in() && get_current_user_id() === absint( $entry['created_by'] );

		if ( ! $is_owner && ! GFCommon::current_user_can_any( 'gravityforms_edit_entries' ) ) {
			throw new UserError( esc_html__( 'Sorry, you are not allowed to edit entries.', 'wp-graphql-gravity-forms' ) );
		}

		$new_status = self::get_status_change( $input, $entry );

		// Prepare the entry data.
		$form = GFUtils::get_form( (int) $entry['form_id'] );

		try {
			$entry_data = self::prepare_entry_data( $input, $entry, $form );

			// Return early if field errors.
			if ( ! empty( $entry_data['errors'] ) ) {
				return [ 'errors' => $entry_data['errors'] ];
			}

			$updated_entry_id = GFUtils::update_entry( $entry_data );

			// Run any after_update routines for the field value inputs.
			foreach ( self::$field_value_inputs as $field_value_input ) {
				$field_value_input->after_update();
			}

			if ( null !== $new_status ) {
				// Use GFAPI to ensure the status change triggers the appropriate Gravity Forms hooks.
				GFAPI::update_entry_property( $updated_entry_id, 'status', $new_status );
			}

			self::update_post( $updated_entry_id, $form, array_column( $input['fieldValues'] ?? [], 'id' ) );
		} finally {
			GFUtils::flush_submission_state();
		}

		return [
			'entryId' => $updated_entry_id,
		];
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

	/**
	 * Gets the new entry status, if the input changes it.
	 *
	 * Mirrors Gravity Forms: trashing or restoring an entry requires the `gravityforms_delete_entries` capability.
	 *
	 * @param array<string,mixed>     $input The GraphQL input.
	 * @param array<int|string,mixed> $entry The entry array.
	 *
	 * @throws \GraphQL\Error\UserError If the user can't trash or restore the entry.
	 */
	private static function get_status_change( array $input, array $entry ): ?string {
		// `ALL` is only meant for filtering, and isn't a status an entry can have.
		if ( empty( $input['entryMeta']['status'] ) || EntryStatusEnum::ALL === $input['entryMeta']['status'] ) {
			return null;
		}

		$new_status = sanitize_text_field( $input['entryMeta']['status'] );
		$old_status = (string) ( $entry['status'] ?? '' );

		if ( $new_status === $old_status ) {
			return null;
		}

		if ( ( 'trash' === $new_status || 'trash' === $old_status ) && ! GFCommon::current_user_can_any( 'gravityforms_delete_entries' ) ) {
			throw new UserError( esc_html__( 'Sorry, you are not allowed to trash or restore entries.', 'wp-graphql-gravity-forms' ) );
		}

		return $new_status;
	}

	/**
	 * Prepares entry object for update.
	 *
	 * @param array<string,mixed>     $input The GraphQL input.
	 * @param array<int|string,mixed> $entry The entry array.
	 * @param array<string,mixed>     $form The form array.
	 *
	 * @return array<int|string,mixed> The prepared entry data.
	 * @throws \GraphQL\Error\UserError .
	 */
	private static function prepare_entry_data( array $input, array $entry, array $form ): array {
		$should_validate = isset( $input['shouldValidate'] ) ? (bool) $input['shouldValidate'] : true;

		// Initialize files.
		$all_files = EntryObjectMutation::initialize_files( $form['fields'], $input['fieldValues'] ?? [], false );

		if ( ! empty( $all_files ) ) {
			$_POST['gform_uploaded_files'] = wp_json_encode( $all_files, JSON_UNESCAPED_UNICODE ); // Gravity Forms strips the slashes from escaped characters.
			GFFormsModel::set_uploaded_files( $form['id'] );
		}

		// Update Field values.
		$field_values = ! empty( $input['fieldValues'] ) ? self::prepare_field_values( $input['fieldValues'], $entry, $form, $should_validate ) : [];

		if ( ! empty( self::$errors ) ) {
			return [ 'errors' => self::$errors ];
		}

		// Update Created by id.
		if ( isset( $input['entryMeta']['createdById'] ) ) {
			if ( ! GFCommon::current_user_can_any( 'gravityforms_edit_entries' ) ) {
				throw new UserError( esc_html__( 'Sorry, you do not have permission to change the Entry user.', 'wp-graphql-gravity-forms' ) );
			}
			$entry['created_by'] = absint( $input['entryMeta']['createdById'] );
		}

		// Update Date created.
		if ( isset( $input['entryMeta']['dateCreatedGmt'] ) ) {
			$entry['date_created'] = sanitize_text_field( $input['entryMeta']['dateCreatedGmt'] );
		}

		// Update IP.
		if ( isset( $input['entryMeta']['ip'] ) ) {
			$ip          = empty( $form['personalData']['preventIP'] ) ? GFUtils::get_ip( $input['entryMeta']['ip'] ?? '' ) : '';
			$entry['ip'] = ! empty( $ip ) ? sanitize_text_field( $ip ) : $entry['ip'];
		}

		// Update isRead.
		if ( isset( $input['entryMeta']['isRead'] ) ) {
			$entry['is_read'] = ! empty( $input['entryMeta']['isRead'] );
		}

		// Update isStarred.
		if ( isset( $input['entryMeta']['isStarred'] ) ) {
			$entry['is_starred'] = ! empty( $input['entryMeta']['isStarred'] );
		}

		// Update source url.
		if ( isset( $input['entryMeta']['sourceUrl'] ) ) {
			$entry['source_url'] = sanitize_text_field( $input['entryMeta']['sourceUrl'] );
		}

		// Update user agent.
		if ( isset( $input['entryMeta']['userAgent'] ) ) {
			$entry['user_agent'] = sanitize_text_field( $input['entryMeta']['userAgent'] );
		}

		return array_replace(
			$entry,
			$field_values,
		);
	}

	/**
	 * Converts the provided field values into a format that Gravity Forms can understand.
	 *
	 * @param array<string,mixed>[]   $field_values .
	 * @param array<int|string,mixed> $entry The entry array.
	 * @param array<string,mixed>     $form The form array.
	 * @param bool                    $should_validate .
	 *
	 * @return array<int|string,mixed> The prepared field values.
	 */
	private static function prepare_field_values( array $field_values, array $entry, array $form, bool $should_validate ): array {
		$formatted_values = [];

		foreach ( $field_values as $values ) {
			$field_value_input = EntryObjectMutation::get_field_value_input( $values, $form, false, $entry );

			self::$field_value_inputs[] = $field_value_input;

			if ( $should_validate ) {
				$field_value_input->validate_value( self::$errors );
			}

			$field_value_input->add_value_to_submission( $formatted_values );
		}

		return self::prepare_field_values_for_save( $formatted_values, $entry, $form );
	}

	/**
	 * Prepares field values before saving it to the entry.
	 *
	 * @param array<int|string,mixed> $values the field values.
	 * @param array<int|string,mixed> $entry the existing entry.
	 * @param array<string,mixed>     $form The form array.
	 *
	 * @return array<int|string,mixed> The prepared values.
	 */
	private static function prepare_field_values_for_save( array $values, array $entry, array $form ): array {
		// We need the entry fresh to prepare the values.
		$entry = array_merge( $entry, $values );

		foreach ( $values as $id => &$value ) {
			$input_name = 'input_' . str_replace( '.', '_', (string) $id );
			$field_id   = strtok( (string) $id, '.' );
			$field      = GFUtils::get_field_by_id( $form, (int) $field_id );

			// Radio fields use the `_other` field for the other choice.
			if ( 'radio' === $field->get_input_type() && 'gf_other_choice' === $value ) {
				$value = $values[ $id . '_other' ];
			}

			// File upload values are already prepared by Initialize_files() in prepare_entry_data().
			if ( 'post_image' !== $field->type && 'fileupload' !== $field->type ) {
				$value = GFUtils::get_value_save_input( $form, $field, $value, $input_name, (int) $entry['id'], $entry );
			}
		}

		return $values;
	}

	/**
	 * Updates the post linked to the entry with the values of the updated post fields.
	 *
	 * @param int                 $entry_id  The entry ID.
	 * @param array<string,mixed> $form      The form array.
	 * @param ?int[]              $field_ids The IDs of the updated form fields. Defaults to all the fields on the form.
	 */
	private static function update_post( int $entry_id, array $form, ?array $field_ids = null ): void {
		$updated_fields = array_filter(
			$form['fields'],
			static fn ( $field ) => GFCommon::is_post_field( $field ) && ( null === $field_ids || in_array( (int) $field->id, $field_ids, true ) )
		);

		// Bail if there's no post to update.
		if ( empty( $updated_fields ) ) {
			return;
		}

		$entry = GFUtils::get_entry( $entry_id );
		$post  = ! empty( $entry['post_id'] ) ? get_post( (int) $entry['post_id'], ARRAY_A ) : null;

		// Bail if the entry has no linked post.
		if ( ! is_array( $post ) ) {
			return;
		}

		$set_post_data = static fn ( array $post_data ): array => self::merge_post_data( $post_data, $post, $updated_fields );

		// GFFormsModel::create_post() first saves the post as a draft, and always applies the title and content templates.
		$keep_keys      = array_diff(
			[ 'post_title', 'post_name', 'post_content', 'post_status' ],
			wp_list_pluck( $updated_fields, 'type' )
		);
		$keep_post_data = static function ( $data, $postarr ) use ( $post, $keep_keys ) {
			if ( (int) ( $postarr['ID'] ?? 0 ) === (int) $post['ID'] ) {
				$data = array_merge( $data, wp_slash( array_intersect_key( $post, array_flip( $keep_keys ) ) ) );
			}

			return $data;
		};

		// The post format is a form setting, so it's never updated.
		unset( $form['postFormat'] );

		add_filter( 'gform_post_data', $set_post_data );
		add_filter( 'wp_insert_post_data', $keep_post_data, 10, 2 );

		GFFormsModel::create_post( $form, $entry );

		remove_filter( 'gform_post_data', $set_post_data );
		remove_filter( 'wp_insert_post_data', $keep_post_data );
	}

	/**
	 * Merges the updated post fields into the existing post
	 *
	 * This ensures GFFormsModel::create_post() updates it instead of creating a new one.
	 *
	 * @param array<string,mixed> $post_data      The post data generated from the entry.
	 * @param array<string,mixed> $post           The existing post.
	 * @param \GF_Field[]         $updated_fields The updated post fields.
	 *
	 * @return array<string,mixed>
	 */
	private static function merge_post_data( array $post_data, array $post, array $updated_fields ): array {
		$types      = wp_list_pluck( $updated_fields, 'type' );
		$field_ids  = wp_list_pluck( $updated_fields, 'id' );
		$meta_names = array_filter( wp_list_pluck( $updated_fields, 'postCustomFieldName' ) );

		$updated_data = array_intersect_key(
			$post_data,
			array_flip( str_replace( 'post_tags', 'tags_input', $types ) )
		);

		$merged = array_merge( wp_slash( $post ), $updated_data );

		// wp_insert_post() fails if the theme no longer has the post's template.
		unset( $merged['page_template'] );

		// These are added to the post, so we only include the ones that changed.
		$merged['images']             = array_filter( $post_data['images'] ?? [], static fn ( $image ) => in_array( $image['field_id'], $field_ids, true ) );
		$merged['post_custom_fields'] = array_intersect_key( $post_data['post_custom_fields'] ?? [], array_flip( $meta_names ) );

		// Remove the existing meta, so it's replaced instead of duplicated.
		foreach ( [ '_gform-form-id', '_gform-entry-id', ...array_values( $meta_names ) ] as $meta_name ) {
			delete_post_meta( $post['ID'], $meta_name );
		}

		return $merged;
	}
}
