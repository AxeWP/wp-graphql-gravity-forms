<?php
/**
 * Tests the `updateGfEntryNote` mutation.
 *
 * @package Tests\WPGraphQL\GF\Integration\Mutation
 */

namespace Tests\WPGraphQL\GF\Integration\Mutation;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Data\Loader\EntriesLoader;
use WPGraphQL\GF\Data\Loader\EntryNotesLoader;
use WPGraphQL\GF\Mutation\UpdateEntryNote;

/**
 * Tests the `updateGfEntryNote` mutation.
 */
#[CoversClass( UpdateEntryNote::class )]
class UpdateEntryNoteTest extends GFGraphQLTestCase {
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
		$this->note_id = \GFAPI::add_note( $entry_id, 0, 'Some Add-On', 'Payment failed', 'someaddon', 'error' );
	}

	/**
	 * Tests `updateGfEntryNote`.
	 */
	public function testUpdateEntryNote(): void {
		$query = '
			mutation UpdateNote( $input: UpdateGfEntryNoteInput! ) {
				updateGfEntryNote( input: $input ) {
					note {
						databaseId
						noteType
						subType
						userDatabaseId
						value
					}
				}
			}
		';

		// Load the note first, to make sure the loader cache is cleared.
		$this->graphql(
			[
				'query'     => 'query( $id: ID! ) { gfEntryNote( id: $id, idType: DATABASE_ID ) { value } }',
				'variables' => [ 'id' => $this->note_id ],
			]
		);

		$variables = [
			'input' => [
				'id'    => $this->toRelayId( EntryNotesLoader::$name, (string) $this->note_id ),
				'value' => 'Payment succeeded',
			],
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );

		$note = $actual['data']['updateGfEntryNote']['note'];
		$this->assertSame( 'Payment succeeded', $note['value'] );
		$this->assertSame( 'someaddon', $note['noteType'], 'Unchanged properties should be kept.' );
		$this->assertSame( 'error', $note['subType'], 'Unchanged properties should be kept.' );

		// Update only the sub-type.
		$variables['input'] = [
			'id'      => $this->note_id,
			'subType' => 'success',
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( 'Payment succeeded', $actual['data']['updateGfEntryNote']['note']['value'] );
		$this->assertSame( 'success', $actual['data']['updateGfEntryNote']['note']['subType'] );

		// No data.
		$variables['input'] = [ 'id' => $this->note_id ];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayHasKey( 'errors', $actual );

		// Empty value.
		$variables['input'] = [
			'id'    => $this->note_id,
			'value' => ' ',
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayHasKey( 'errors', $actual );

		// Missing note.
		$variables['input'] = [
			'id'    => 999999,
			'value' => 'Missing',
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayHasKey( 'errors', $actual );

		// Wrong global ID type.
		$variables['input'] = [
			'id'    => $this->toRelayId( EntriesLoader::$name, (string) $this->note_id ),
			'value' => 'Wrong type',
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayHasKey( 'errors', $actual );

		// Users without the capability can't update notes.
		wp_set_current_user( $this->factory()->user->create( [ 'role' => 'editor' ] ) );
		wp_get_current_user()->add_cap( 'gravityforms_view_entries' );

		$variables['input'] = [
			'id'    => $this->note_id,
			'value' => 'Unauthorized',
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayHasKey( 'errors', $actual );
		$this->assertSame( 'Payment succeeded', \GFAPI::get_note( $this->note_id )->value );
	}
}
