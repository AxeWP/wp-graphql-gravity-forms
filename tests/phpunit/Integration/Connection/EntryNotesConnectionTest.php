<?php
/**
 * Tests the entry notes connections.
 *
 * @package Tests\WPGraphQL\GF\Integration\Connection
 */

namespace Tests\WPGraphQL\GF\Integration\Connection;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Connection\EntryNotesConnection;
use WPGraphQL\GF\Data\Connection\EntryNotesConnectionResolver;
use WPGraphQL\GF\Data\Loader\EntriesLoader;
use WPGraphQL\GF\Data\Loader\EntryNotesLoader;
use WPGraphQL\GF\Model\EntryNote as EntryNoteModel;
use WPGraphQL\GF\Type\WPObject\Entry\EntryNote;

/**
 * Tests the entry notes connections.
 */
#[CoversClass( EntryNote::class )]
#[CoversClass( EntryNoteModel::class )]
#[CoversClass( EntryNotesConnection::class )]
#[CoversClass( EntryNotesConnectionResolver::class )]
#[CoversClass( EntryNotesLoader::class )]
class EntryNotesConnectionTest extends GFGraphQLTestCase {
	private $entry_ids = [];
	private $note_ids  = [];

	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		parent::setUp();

		$this->admin->add_cap( 'gravityforms_view_entry_notes' );
		$this->admin->add_cap( 'gravityforms_edit_entry_notes' );
		wp_set_current_user( $this->admin->ID );

		$form_id = $this->create_form();

		foreach ( [ 0, 1 ] as $index ) {
			$this->entry_ids[] = $this->factory->entry->create(
				[
					'form_id' => $form_id,
					'1'       => 'Entry ' . $index,
				]
			);
		}

		$this->note_ids = [
			\GFAPI::add_note( $this->entry_ids[0], $this->admin->ID, 'Admin', 'First note' ),
			\GFAPI::add_note( $this->entry_ids[0], 0, 'Some Add-On', 'Payment failed', 'someaddon', 'error' ),
			\GFAPI::add_note( $this->entry_ids[0], $this->admin->ID, 'Admin', 'Third note' ),
			\GFAPI::add_note( $this->entry_ids[1], $this->admin->ID, 'Admin', 'Other entry note' ),
		];
	}

	/**
	 * Tests `GfSubmittedEntry.notes`.
	 */
	public function testEntryNotesConnection(): void {
		$query = '
			query EntryNotes( $id: ID!, $noteType: String, $last: Int ) {
				gfSubmittedEntry( id: $id, idType: DATABASE_ID ) {
					notes( last: $last, where: { noteType: $noteType } ) {
						nodes {
							databaseId
							dateCreated
							dateCreatedGmt
							entryDatabaseId
							entryId
							id
							noteType
							subType
							user {
								databaseId
							}
							userDatabaseId
							userName
							value
						}
					}
				}
			}
		';

		$variables = [ 'id' => $this->entry_ids[0] ];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );

		$nodes = $actual['data']['gfSubmittedEntry']['notes']['nodes'];
		$this->assertSame( array_slice( $this->note_ids, 0, 3 ), array_column( $nodes, 'databaseId' ), 'Notes should be in the order they were created.' );

		$this->assertSame( 'First note', $nodes[0]['value'] );
		$this->assertSame( 'user', $nodes[0]['noteType'] );
		$this->assertNull( $nodes[0]['subType'] );
		$this->assertSame( $this->admin->ID, $nodes[0]['userDatabaseId'] );
		$this->assertSame( $this->admin->ID, $nodes[0]['user']['databaseId'] );
		$this->assertSame( $this->entry_ids[0], $nodes[0]['entryDatabaseId'] );
		$this->assertSame( $this->toRelayId( EntriesLoader::$name, (string) $this->entry_ids[0] ), $nodes[0]['entryId'] );
		$this->assertSame( $this->toRelayId( EntryNotesLoader::$name, (string) $this->note_ids[0] ), $nodes[0]['id'] );
		$this->assertNotEmpty( $nodes[0]['dateCreated'] );
		$this->assertNotEmpty( $nodes[0]['dateCreatedGmt'] );

		$this->assertSame( 'someaddon', $nodes[1]['noteType'] );
		$this->assertSame( 'error', $nodes[1]['subType'] );
		$this->assertSame( 'Some Add-On', $nodes[1]['userName'] );
		$this->assertNull( $nodes[1]['user'] );

		// Filter by note type.
		$variables = [
			'id'       => $this->entry_ids[0],
			'noteType' => 'someaddon',
		];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( [ $this->note_ids[1] ], array_column( $actual['data']['gfSubmittedEntry']['notes']['nodes'], 'databaseId' ) );

		// Backwards pagination.
		$variables = [
			'id'   => $this->entry_ids[0],
			'last' => 2,
		];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( [ $this->note_ids[1], $this->note_ids[2] ], array_column( $actual['data']['gfSubmittedEntry']['notes']['nodes'], 'databaseId' ) );

		// Users without the capability can't see notes.
		wp_set_current_user( $this->factory()->user->create( [ 'role' => 'editor' ] ) );
		wp_get_current_user()->add_cap( 'gravityforms_view_entries' );

		$variables = [ 'id' => $this->entry_ids[0] ];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertNotNull( $actual['data']['gfSubmittedEntry'] );
		$this->assertEmpty( $actual['data']['gfSubmittedEntry']['notes']['nodes'] );
	}

	/**
	 * Tests `gfEntryNotes`.
	 */
	public function testRootEntryNotesConnection(): void {
		$query = '
			query EntryNotes( $entryIds: [ID], $first: Int, $after: String ) {
				gfEntryNotes( first: $first, after: $after, where: { entryIds: $entryIds } ) {
					pageInfo {
						hasNextPage
						endCursor
					}
					nodes {
						databaseId
					}
				}
			}
		';

		$actual = $this->graphql( [ 'query' => $query ] );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( $this->note_ids, array_column( $actual['data']['gfEntryNotes']['nodes'], 'databaseId' ) );

		// Filter by entry, using a global ID.
		$variables = [ 'entryIds' => [ $this->toRelayId( EntriesLoader::$name, (string) $this->entry_ids[1] ) ] ];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( [ $this->note_ids[3] ], array_column( $actual['data']['gfEntryNotes']['nodes'], 'databaseId' ) );

		// Forward pagination.
		$variables = [ 'first' => 2 ];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertTrue( $actual['data']['gfEntryNotes']['pageInfo']['hasNextPage'] );
		$this->assertSame( array_slice( $this->note_ids, 0, 2 ), array_column( $actual['data']['gfEntryNotes']['nodes'], 'databaseId' ) );

		$variables['after'] = $actual['data']['gfEntryNotes']['pageInfo']['endCursor'];
		$actual             = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertFalse( $actual['data']['gfEntryNotes']['pageInfo']['hasNextPage'] );
		$this->assertSame( array_slice( $this->note_ids, 2, 2 ), array_column( $actual['data']['gfEntryNotes']['nodes'], 'databaseId' ) );

		// Logged-out users don't query the notes.
		wp_set_current_user( 0 );

		$note_queries = 0;
		$count        = static function ( $sql ) use ( &$note_queries ) {
			if ( str_contains( $sql, \GFFormsModel::get_entry_notes_table_name() ) ) {
				++$note_queries;
			}

			return $sql;
		};
		add_filter( 'query', $count );

		$actual = $this->graphql( [ 'query' => $query ] );

		remove_filter( 'query', $count );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( [], $actual['data']['gfEntryNotes']['nodes'] );
		$this->assertSame( 0, $note_queries );

		// Sites can grant access with the filter.
		$entry_id = $this->entry_ids[1];
		$can_view = static fn ( $can_view, $note_entry_id ) => $entry_id === $note_entry_id;
		add_filter( 'graphql_gf_can_view_entry_notes', $can_view, 10, 2 );

		$actual = $this->graphql( [ 'query' => $query ] );

		remove_filter( 'graphql_gf_can_view_entry_notes', $can_view, 10 );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( [ $this->note_ids[3] ], array_column( $actual['data']['gfEntryNotes']['nodes'], 'databaseId' ) );
	}
}
