<?php
/**
 * Model - Gravity Forms entry note.
 *
 * @package WPGraphQL\GF\Model
 * @since @todo
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Model;

use GFCommon;
use GraphQLRelay\Relay;
use WPGraphQL\GF\Data\Loader\EntriesLoader;
use WPGraphQL\GF\Data\Loader\EntryNotesLoader;
use WPGraphQL\Model\Model;

/**
 * Class - EntryNote
 *
 * @property ?int    $databaseId
 * @property ?string $dateCreated
 * @property ?string $dateCreatedGmt
 * @property ?int    $entryDatabaseId
 * @property ?string $entryId
 * @property string  $id
 * @property ?string $noteType
 * @property ?string $subType
 * @property ?int    $userDatabaseId
 * @property ?string $userId
 * @property ?string $userName
 * @property ?string $value
 *
 * @extends \WPGraphQL\Model\Model<array<string,mixed>>
 */
class EntryNote extends Model {
	/**
	 * Stores the incoming entry note data.
	 *
	 * @var array<string,mixed>
	 */
	protected $data;

	/**
	 * Initializes an EntryNote object.
	 *
	 * @param array<string,mixed> $note The note data.
	 */
	public function __construct( array $note ) {
		$this->data = $note;

		parent::__construct();
	}

	/**
	 * {@inheritDoc}
	 */
	protected function is_private(): bool {
		$can_view = GFCommon::current_user_can_any( 'gravityforms_view_entry_notes' );

		/**
		 * Filters whether the current user can view the entry note.
		 *
		 * @since @todo
		 *
		 * @param bool                $can_view Whether the current user can view the note.
		 * @param int                 $entry_id The ID of the entry the note belongs to.
		 * @param array<string,mixed> $note     The note data.
		 */
		$can_view = (bool) apply_filters( 'graphql_gf_can_view_entry_notes', $can_view, (int) ( $this->data['entry_id'] ?? 0 ), $this->data );

		return ! $can_view;
	}

	/**
	 * {@inheritDoc}
	 */
	protected function init(): void {
		if ( empty( $this->fields ) ) {
			$this->fields = [
				'databaseId'      => fn (): ?int => ! empty( $this->data['id'] ) ? (int) $this->data['id'] : null,
				'dateCreated'     => fn (): ?string => ! empty( $this->data['date_created'] ) ? get_date_from_gmt( $this->data['date_created'] ) : null,
				'dateCreatedGmt'  => fn (): ?string => ! empty( $this->data['date_created'] ) ? $this->data['date_created'] : null,
				'entryDatabaseId' => fn (): ?int => ! empty( $this->data['entry_id'] ) ? (int) $this->data['entry_id'] : null,
				'entryId'         => fn (): ?string => ! empty( $this->data['entry_id'] ) ? Relay::toGlobalId( EntriesLoader::$name, (string) $this->data['entry_id'] ) : null,
				'id'              => fn (): string => Relay::toGlobalId( EntryNotesLoader::$name, (string) $this->data['id'] ),
				'noteType'        => fn (): ?string => ! empty( $this->data['note_type'] ) ? $this->data['note_type'] : null,
				'subType'         => fn (): ?string => ! empty( $this->data['sub_type'] ) ? $this->data['sub_type'] : null,
				'userDatabaseId'  => fn (): ?int => ! empty( $this->data['user_id'] ) ? (int) $this->data['user_id'] : null,
				'userId'          => fn (): ?string => ! empty( $this->data['user_id'] ) ? Relay::toGlobalId( 'user', (string) $this->data['user_id'] ) : null,
				'userName'        => fn (): ?string => ! empty( $this->data['user_name'] ) ? $this->data['user_name'] : null,
				'value'           => fn (): ?string => isset( $this->data['value'] ) && '' !== $this->data['value'] ? (string) $this->data['value'] : null,
			];
		}
	}
}
