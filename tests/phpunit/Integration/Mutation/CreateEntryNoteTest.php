<?php
/**
 * Tests the `createGfEntryNote` mutation.
 *
 * @package Tests\WPGraphQL\GF\Integration\Mutation
 */

namespace Tests\WPGraphQL\GF\Integration\Mutation;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Data\Loader\EntriesLoader;
use WPGraphQL\GF\Mutation\CreateEntryNote;

/**
 * Tests the `createGfEntryNote` mutation.
 */
#[CoversClass( CreateEntryNote::class )]
class CreateEntryNoteTest extends GFGraphQLTestCase {
	private $entry_id;

	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		parent::setUp();

		$this->admin->add_cap( 'gravityforms_view_entry_notes' );
		$this->admin->add_cap( 'gravityforms_edit_entry_notes' );
		wp_set_current_user( $this->admin->ID );

		$this->entry_id = $this->factory->entry->create( [ 'form_id' => $this->create_form() ] );
		\GFAPI::add_note( $this->entry_id, $this->admin->ID, 'Admin', 'Other entry note' );
	}

	/**
	 * Tests `createGfEntryNote`.
	 */
	public function testCreateEntryNote(): void {
		$query = '
			mutation CreateNote( $input: CreateGfEntryNoteInput! ) {
				createGfEntryNote( input: $input ) {
					note {
						databaseId
						entryDatabaseId
						noteType
						subType
						userDatabaseId
						userName
						value
					}
				}
			}
		';

		$variables = [
			'input' => [
				'entryId' => $this->toRelayId( EntriesLoader::$name, (string) $this->entry_id ),
				'value'   => 'A <strong>new</strong> note<script>alert(1)</script>',
			],
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );

		$note = $actual['data']['createGfEntryNote']['note'];
		$this->assertSame( $this->entry_id, $note['entryDatabaseId'] );
		$this->assertSame( 'user', $note['noteType'] );
		$this->assertNull( $note['subType'] );
		$this->assertSame( $this->admin->ID, $note['userDatabaseId'] );
		$this->assertSame( $this->admin->display_name, $note['userName'] );
		$this->assertSame( 'A <strong>new</strong> note', $note['value'], 'The note should be sanitized.' );

		$stored = \GFAPI::get_note( $note['databaseId'] );
		$this->assertSame( (string) $this->entry_id, (string) $stored->entry_id );

		// Custom type and sub-type.
		$variables['input'] = [
			'entryId'  => $this->entry_id,
			'value'    => 'Typed note',
			'noteType' => 'custom',
			'subType'  => 'success',
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( 'custom', $actual['data']['createGfEntryNote']['note']['noteType'] );
		$this->assertSame( 'success', $actual['data']['createGfEntryNote']['note']['subType'] );

		// Empty notes are rejected by Gravity Forms.
		$variables['input'] = [
			'entryId' => $this->entry_id,
			'value'   => '',
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayHasKey( 'errors', $actual );

		// Invalid entries are rejected.
		$variables['input'] = [
			'entryId' => 999999,
			'value'   => 'Orphan note',
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayHasKey( 'errors', $actual );

		// Users without the capability can't add notes.
		wp_set_current_user( $this->factory()->user->create( [ 'role' => 'editor' ] ) );
		wp_get_current_user()->add_cap( 'gravityforms_view_entries' );

		$variables['input'] = [
			'entryId' => $this->entry_id,
			'value'   => 'Unauthorized note',
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayHasKey( 'errors', $actual );
		$notes = \GFAPI::get_notes(
			[
				'entry_id'  => $this->entry_id,
				'note_type' => 'user',
			]
		);
		$this->assertSame( [ 'Other entry note', 'A <strong>new</strong> note' ], wp_list_pluck( $notes, 'value' ), 'Unauthorized notes should not be added.' );
	}
}
