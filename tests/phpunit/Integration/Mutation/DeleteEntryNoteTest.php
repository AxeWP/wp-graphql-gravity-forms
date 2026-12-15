<?php
/**
 * Tests the `deleteGfEntryNote` mutation.
 *
 * @package Tests\WPGraphQL\GF\Integration\Mutation
 */

namespace Tests\WPGraphQL\GF\Integration\Mutation;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Data\Loader\EntryNotesLoader;
use WPGraphQL\GF\Mutation\DeleteEntryNote;

/**
 * Tests the `deleteGfEntryNote` mutation.
 */
#[CoversClass( DeleteEntryNote::class )]
class DeleteEntryNoteTest extends GFGraphQLTestCase {
	private $note_id;

	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		parent::setUp();

		$this->admin->add_cap( 'gravityforms_view_entry_notes' );
		$this->admin->add_cap( 'gravityforms_edit_entry_notes' );
		wp_set_current_user( $this->admin->ID );

		$entry_id      = $this->factory->entry->create( [ 'form_id' => $this->create_form() ] );
		$this->note_id = \GFAPI::add_note( $entry_id, $this->admin->ID, 'Admin', 'Third note' );
	}

	/**
	 * Tests `deleteGfEntryNote`.
	 */
	public function testDeleteEntryNote(): void {
		$query = '
			mutation DeleteNote( $input: DeleteGfEntryNoteInput! ) {
				deleteGfEntryNote( input: $input ) {
					deletedId
					note {
						databaseId
						value
					}
				}
			}
		';

		$variables = [ 'input' => [ 'id' => $this->note_id ] ];

		// Users without the capability can't delete notes.
		wp_set_current_user( $this->factory()->user->create( [ 'role' => 'editor' ] ) );
		wp_get_current_user()->add_cap( 'gravityforms_view_entries' );

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayHasKey( 'errors', $actual );
		$this->assertFalse( is_wp_error( \GFAPI::get_note( $this->note_id ) ) );

		wp_set_current_user( $this->admin->ID );

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( $this->toRelayId( EntryNotesLoader::$name, (string) $this->note_id ), $actual['data']['deleteGfEntryNote']['deletedId'] );
		$this->assertSame( 'Third note', $actual['data']['deleteGfEntryNote']['note']['value'] );
		$this->assertTrue( is_wp_error( \GFAPI::get_note( $this->note_id ) ) );

		// Deleting it again fails.
		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayHasKey( 'errors', $actual );
	}
}
