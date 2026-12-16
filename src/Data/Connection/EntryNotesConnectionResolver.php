<?php
/**
 * ConnectionResolver - EntryNotes
 *
 * Resolves connections to Gravity Forms entry notes.
 *
 * @package WPGraphQL\GF\Data\Connection
 * @since @todo
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Data\Connection;

use GFAPI;
use GFCommon;
use WPGraphQL\Data\Connection\AbstractConnectionResolver;
use WPGraphQL\GF\Data\Loader\EntryNotesLoader;
use WPGraphQL\GF\Model\SubmittedEntry;
use WPGraphQL\GF\Utils\Utils;

/**
 * Class - EntryNotesConnectionResolver
 *
 * @internal
 *
 * @extends \WPGraphQL\Data\Connection\AbstractConnectionResolver<array<int,array<string,mixed>>>
 */
final class EntryNotesConnectionResolver extends AbstractConnectionResolver {
	/**
	 * {@inheritDoc}
	 */
	protected function loader_name(): string {
		return EntryNotesLoader::$name;
	}

	/**
	 * {@inheritDoc}
	 *
	 * @param mixed $offset The note ID.
	 */
	public function is_valid_offset( $offset ) {
		return ! is_wp_error( GFAPI::get_note( (int) $offset ) );
	}

	/**
	 * {@inheritDoc}
	 *
	 * @param mixed $model The model.
	 */
	protected function is_valid_model( $model ) {
		return ! empty( $model->databaseId );
	}

	/**
	 * {@inheritDoc}
	 *
	 * Notes of a visible entry can be queried. Otherwise, the user needs to be able to view entry notes, unless a site grants access with the `graphql_gf_can_view_entry_notes` filter.
	 */
	public function should_execute(): bool {
		return $this->source instanceof SubmittedEntry || GFCommon::current_user_can_any( 'gravityforms_view_entry_notes' ) || has_filter( 'graphql_gf_can_view_entry_notes' );
	}

	/**
	 * {@inheritDoc}
	 *
	 * @return array<string,mixed>
	 */
	protected function prepare_query_args( array $args ): array {
		$search_criteria = [];

		$entry_ids = $this->source instanceof SubmittedEntry ? [ $this->source->databaseId ] : ( $args['where']['entryIds'] ?? [] );
		if ( ! empty( $entry_ids ) ) {
			$search_criteria['entry_id'] = array_map( static fn ( $id ) => Utils::get_entry_id_from_id( $id ), (array) $entry_ids );
		}

		if ( ! empty( $args['where']['noteType'] ) ) {
			$search_criteria['note_type'] = sanitize_text_field( $args['where']['noteType'] );
		}

		if ( ! empty( $args['where']['subType'] ) ) {
			$search_criteria['sub_type'] = sanitize_text_field( $args['where']['subType'] );
		}

		if ( ! empty( $args['where']['userDatabaseId'] ) ) {
			$search_criteria['user_id'] = absint( $args['where']['userDatabaseId'] );
		}

		$sorting = [
			'key'        => 'id',
			'direction'  => 'ASC',
			'is_numeric' => true,
		];

		$query_args = [
			'search_criteria' => $search_criteria,
			'sorting'         => $sorting,
		];

		/**
		 * Filters the query args used to fetch entry notes.
		 *
		 * @since @todo
		 *
		 * @param array<string,mixed>                                         $query_args The `search_criteria` and `sorting` passed to `GFAPI::get_notes()`.
		 * @param \WPGraphQL\GF\Data\Connection\EntryNotesConnectionResolver $resolver   The connection resolver.
		 */
		return apply_filters( 'graphql_gf_entry_notes_connection_query_args', $query_args, $this );
	}

	/**
	 * {@inheritDoc}
	 *
	 * @param array<string,mixed> $query_args The query args.
	 *
	 * @return array<int,array<string,mixed>>
	 */
	protected function query( array $query_args ) {
		$notes = GFAPI::get_notes( $query_args['search_criteria'], $query_args['sorting'] );

		// `GFAPI::get_notes()` returns false when there are no notes.
		if ( ! is_array( $notes ) ) {
			return [];
		}

		$loader = $this->get_loader();

		$query = [];
		foreach ( $notes as $note ) {
			$note = (array) $note;

			// Cache the note in the dataloader.
			$loader->prime( $note['id'], $note );

			$query[ (int) $note['id'] ] = $note;
		}

		return $query;
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_ids_from_query() {
		return array_keys( $this->get_query() );
	}
}
