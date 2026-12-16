<?php
/**
 * Mutation - updateGfEntryNote
 *
 * Registers mutation to update a Gravity Forms entry note.
 *
 * @package WPGraphQL\GF\Mutation
 * @since @todo
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Mutation;

use GFAPI;
use GFCommon;
use GraphQL\Error\UserError;
use GraphQL\Type\Definition\ResolveInfo;
use WPGraphQL\AppContext;
use WPGraphQL\GF\Data\Factory;
use WPGraphQL\GF\Data\Loader\EntryNotesLoader;
use WPGraphQL\GF\Type\WPObject\Entry\EntryNote;
use WPGraphQL\GF\Utils\Utils;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\MutationType;

/**
 * Class - UpdateEntryNote
 */
final class UpdateEntryNote extends MutationType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'updateGfEntryNote';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Update a Gravity Forms entry note.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_input_fields(): array {
		return [
			'id'       => [
				'type'        => [ 'non_null' => 'ID' ],
				'description' => static fn () => __( 'The ID of the note to update. Accepts a global or database ID.', 'wp-graphql-gravity-forms' ),
			],
			'value'    => [
				'type'        => 'String',
				'description' => static fn () => __( 'The note content.', 'wp-graphql-gravity-forms' ),
			],
			'noteType' => [
				'type'        => 'String',
				'description' => static fn () => __( 'The type of note.', 'wp-graphql-gravity-forms' ),
			],
			'subType'  => [
				'type'        => 'String',
				'description' => static fn () => __( 'The note sub-type, such as `success` or `error`.', 'wp-graphql-gravity-forms' ),
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_output_fields(): array {
		return [
			'note' => [
				'type'        => EntryNote::get_type_name(),
				'description' => static fn () => __( 'The updated entry note.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( array $payload, array $args, AppContext $context ) {
					if ( empty( $payload['noteId'] ) ) {
						return null;
					}

					// Clear the note from the loader cache, so the updated values are returned.
					$context->get_loader( EntryNotesLoader::$name )->clear( [ $payload['noteId'] ] );

					return Factory::resolve_entry_note( $payload['noteId'], $context );
				},
			],
		];
	}

	/**
	 * {@inheritDoc}
	 *
	 * @throws \GraphQL\Error\UserError If the user can't edit entry notes, or the note can't be updated.
	 */
	protected function mutate_and_get_payload( array $input, AppContext $context, ResolveInfo $info ): array {
		if ( ! GFCommon::current_user_can_any( 'gravityforms_edit_entry_notes' ) ) {
			throw new UserError( esc_html__( 'Sorry, you are not allowed to edit entry notes.', 'wp-graphql-gravity-forms' ) );
		}

		$note_id = Utils::get_entry_note_id_from_id( $input['id'] );

		$note = [];
		if ( isset( $input['value'] ) ) {
			if ( '' === trim( $input['value'] ) ) {
				throw new UserError( esc_html__( 'The note content cannot be empty.', 'wp-graphql-gravity-forms' ) );
			}

			$note['value'] = wp_kses_post( $input['value'] );
		}

		if ( isset( $input['noteType'] ) ) {
			$note['note_type'] = sanitize_text_field( $input['noteType'] );
		}

		if ( isset( $input['subType'] ) ) {
			$note['sub_type'] = sanitize_text_field( $input['subType'] );
		}

		if ( empty( $note ) ) {
			throw new UserError( esc_html__( 'Mutation not processed. No note data was provided to update.', 'wp-graphql-gravity-forms' ) );
		}

		$result = GFAPI::update_note( $note, $note_id );

		if ( is_wp_error( $result ) ) {
			throw new UserError(
				sprintf(
					// translators: Gravity Forms error message.
					esc_html__( 'An error occurred while updating the entry note. Error: %s', 'wp-graphql-gravity-forms' ),
					esc_html( $result->get_error_message() )
				)
			);
		}

		/**
		 * Fires after an entry note is updated with `updateGfEntryNote`.
		 *
		 * Gravity Forms doesn't have an action for note updates.
		 *
		 * @since @todo
		 *
		 * @param int                 $note_id The ID of the updated note.
		 * @param array<string,mixed> $note    The note properties that were updated.
		 */
		do_action( 'graphql_gf_after_update_entry_note', $note_id, $note );

		return [ 'noteId' => $note_id ];
	}
}
