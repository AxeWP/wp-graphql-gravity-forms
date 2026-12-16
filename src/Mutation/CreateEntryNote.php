<?php
/**
 * Mutation - createGfEntryNote
 *
 * Registers mutation to add a note to a Gravity Forms entry.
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
use WPGraphQL\GF\Type\WPObject\Entry\EntryNote;
use WPGraphQL\GF\Utils\Utils;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\MutationType;

/**
 * Class - CreateEntryNote
 */
final class CreateEntryNote extends MutationType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'createGfEntryNote';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Add a note to a Gravity Forms entry.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_input_fields(): array {
		return [
			'entryId'  => [
				'type'        => [ 'non_null' => 'ID' ],
				'description' => static fn () => __( 'The ID of the entry to add the note to. Accepts a global or database ID.', 'wp-graphql-gravity-forms' ),
			],
			'value'    => [
				'type'        => [ 'non_null' => 'String' ],
				'description' => static fn () => __( 'The note content.', 'wp-graphql-gravity-forms' ),
			],
			'noteType' => [
				'type'        => 'String',
				'description' => static fn () => __( 'The type of note. Defaults to `user`.', 'wp-graphql-gravity-forms' ),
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
				'description' => static fn () => __( 'The entry note that was created.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( array $payload, array $args, AppContext $context ) => ! empty( $payload['noteId'] ) ? Factory::resolve_entry_note( $payload['noteId'], $context ) : null,
			],
		];
	}

	/**
	 * {@inheritDoc}
	 *
	 * @throws \GraphQL\Error\UserError If the user can't add entry notes, or the note can't be added.
	 */
	protected function mutate_and_get_payload( array $input, AppContext $context, ResolveInfo $info ): array {
		if ( ! GFCommon::current_user_can_any( 'gravityforms_edit_entry_notes' ) ) {
			throw new UserError( esc_html__( 'Sorry, you are not allowed to add entry notes.', 'wp-graphql-gravity-forms' ) );
		}

		$entry_id = Utils::get_entry_id_from_id( $input['entryId'] );
		$user     = wp_get_current_user();

		$note_id = GFAPI::add_note(
			$entry_id,
			$user->ID,
			$user->display_name,
			$input['value'],
			! empty( $input['noteType'] ) ? $input['noteType'] : 'user',
			! empty( $input['subType'] ) ? $input['subType'] : null
		);

		if ( is_wp_error( $note_id ) ) {
			throw new UserError(
				sprintf(
					// translators: Gravity Forms error message.
					esc_html__( 'An error occurred while adding the entry note. Error: %s', 'wp-graphql-gravity-forms' ),
					esc_html( $note_id->get_error_message() )
				)
			);
		}

		if ( empty( $note_id ) ) {
			throw new UserError( esc_html__( 'An error occurred while adding the entry note.', 'wp-graphql-gravity-forms' ) );
		}

		return [ 'noteId' => (int) $note_id ];
	}
}
