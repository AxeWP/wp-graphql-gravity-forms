<?php
/**
 * Mutation - deleteGfEntryNote
 *
 * Registers mutation to delete a Gravity Forms entry note.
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
use WPGraphQL\GF\Model\EntryNote as EntryNoteModel;
use WPGraphQL\GF\Type\WPObject\Entry\EntryNote;
use WPGraphQL\GF\Utils\Utils;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\MutationType;

/**
 * Class - DeleteEntryNote
 */
final class DeleteEntryNote extends MutationType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'deleteGfEntryNote';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Delete a Gravity Forms entry note.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_input_fields(): array {
		return [
			'id' => [
				'type'        => [ 'non_null' => 'ID' ],
				'description' => static fn () => __( 'The ID of the note to delete. Accepts a global or database ID.', 'wp-graphql-gravity-forms' ),
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_output_fields(): array {
		return [
			'deletedId' => [
				'type'        => 'ID',
				'description' => static fn () => __( 'The global ID of the entry note that was deleted.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( array $payload ) => $payload['note'] instanceof EntryNoteModel ? $payload['note']->id : null,
			],
			'note'      => [
				'type'        => EntryNote::get_type_name(),
				'description' => static fn () => __( 'The entry note object before it was deleted.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( array $payload ) => $payload['note'] ?? null,
			],
		];
	}

	/**
	 * {@inheritDoc}
	 *
	 * @throws \GraphQL\Error\UserError If the user can't delete entry notes, or the note can't be deleted.
	 */
	protected function mutate_and_get_payload( array $input, AppContext $context, ResolveInfo $info ): array {
		if ( ! GFCommon::current_user_can_any( 'gravityforms_edit_entry_notes' ) ) {
			throw new UserError( esc_html__( 'Sorry, you are not allowed to delete entry notes.', 'wp-graphql-gravity-forms' ) );
		}

		$note_id = Utils::get_entry_note_id_from_id( $input['id'] );

		$note = GFAPI::get_note( $note_id );

		if ( is_wp_error( $note ) ) {
			throw new UserError( esc_html__( 'The entry note does not exist.', 'wp-graphql-gravity-forms' ) );
		}

		$result = GFAPI::delete_note( $note_id );

		if ( is_wp_error( $result ) ) {
			throw new UserError(
				sprintf(
					// translators: Gravity Forms error message.
					esc_html__( 'An error occurred while deleting the entry note. Error: %s', 'wp-graphql-gravity-forms' ),
					esc_html( $result->get_error_message() )
				)
			);
		}

		return [ 'note' => new EntryNoteModel( (array) $note ) ];
	}
}
