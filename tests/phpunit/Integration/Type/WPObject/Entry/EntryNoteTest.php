<?php
/**
 * Tests querying entry notes.
 *
 * @package Tests\WPGraphQL\GF\Integration\Type\WPObject\Entry
 */

namespace Tests\WPGraphQL\GF\Integration\Type\WPObject\Entry;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Data\Factory;
use WPGraphQL\GF\Data\Loader\EntryNotesLoader;
use WPGraphQL\GF\Model\EntryNote as EntryNoteModel;
use WPGraphQL\GF\Type\Enum\EntryNoteIdTypeEnum;
use WPGraphQL\GF\Type\WPObject\Entry\EntryNote;

/**
 * Tests querying entry notes.
 */
#[CoversClass( EntryNote::class )]
#[CoversClass( EntryNoteIdTypeEnum::class )]
#[CoversClass( EntryNoteModel::class )]
#[CoversClass( Factory::class )]
class EntryNoteTest extends GFGraphQLTestCase {
	private $entry_id;
	private $note_id;

	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		parent::setUp();

		$this->admin->add_cap( 'gravityforms_view_entry_notes' );
		$this->admin->add_cap( 'gravityforms_edit_entry_notes' );
		wp_set_current_user( $this->admin->ID );

		$this->entry_id = $this->factory->entry->create( [ 'form_id' => $this->create_form() ] );
		$this->note_id  = \GFAPI::add_note( $this->entry_id, $this->admin->ID, 'Admin', 'First note' );
	}

	/**
	 * Tests `gfEntryNote` and `node`.
	 */
	public function testEntryNoteQuery(): void {
		$global_id = $this->toRelayId( EntryNotesLoader::$name, (string) $this->note_id );

		$query = '
			query EntryNote( $id: ID!, $idType: EntryNoteIdTypeEnum ) {
				gfEntryNote( id: $id, idType: $idType ) {
					databaseId
					value
					entry {
						databaseId
					}
				}
			}
		';

		foreach ( [ [ $global_id, 'ID' ], [ $this->note_id, 'DATABASE_ID' ] ] as [ $id, $id_type ] ) {
			$variables = [
				'id'     => $id,
				'idType' => $id_type,
			];
			$actual    = $this->graphql( compact( 'query', 'variables' ) );

			$this->assertArrayNotHasKey( 'errors', $actual, $id_type );
			$this->assertSame( $this->note_id, $actual['data']['gfEntryNote']['databaseId'], $id_type );
			$this->assertSame( 'First note', $actual['data']['gfEntryNote']['value'], $id_type );
			$this->assertSame( $this->entry_id, $actual['data']['gfEntryNote']['entry']['databaseId'], $id_type );
		}

		// Node query.
		$query = '
			query Node( $id: ID! ) {
				node( id: $id ) {
					__typename
					... on GfEntryNote {
						databaseId
					}
				}
			}
		';

		$variables = [ 'id' => $global_id ];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( 'GfEntryNote', $actual['data']['node']['__typename'] );
		$this->assertSame( $this->note_id, $actual['data']['node']['databaseId'] );

		// Users without the capability can't see the note.
		wp_set_current_user( $this->factory()->user->create( [ 'role' => 'editor' ] ) );
		wp_get_current_user()->add_cap( 'gravityforms_view_entries' );

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertNull( $actual['data']['node'] );
	}
}
