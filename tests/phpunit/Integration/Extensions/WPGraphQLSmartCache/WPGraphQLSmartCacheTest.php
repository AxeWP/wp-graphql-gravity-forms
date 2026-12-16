<?php
/**
 * Tests the support for WPGraphQL Smart Cache.
 *
 * @package Tests\WPGraphQL\GF\Integration\Extensions\WPGraphQLSmartCache
 */

namespace Tests\WPGraphQL\GF\Integration\Extensions\WPGraphQLSmartCache;

use GFAPI;
use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Data\Loader\DraftEntriesLoader;
use WPGraphQL\GF\Data\Loader\EntriesLoader;
use WPGraphQL\GF\Data\Loader\EntryNotesLoader;
use WPGraphQL\GF\Data\Loader\FormsLoader;
use WPGraphQL\GF\Extensions\WPGraphQLSmartCache\WPGraphQLSmartCache;
use WPGraphQL\GF\Mutation\DeleteDraftEntry;
use WPGraphQL\GF\Mutation\SubmitDraftEntry;
use WPGraphQL\GF\Mutation\UpdateEntryNote;
use WPGraphQL\GF\Type\WPObject\Entry\DraftEntry;
use WPGraphQL\GF\Type\WPObject\Entry\SubmittedEntry;

/**
 * Class - WPGraphQLSmartCacheTest
 */
#[CoversClass( DeleteDraftEntry::class )]
#[CoversClass( DraftEntry::class )]
#[CoversClass( SubmitDraftEntry::class )]
#[CoversClass( SubmittedEntry::class )]
#[CoversClass( UpdateEntryNote::class )]
#[CoversClass( WPGraphQLSmartCache::class )]
class WPGraphQLSmartCacheTest extends GFGraphQLTestCase {
	/**
	 * The purged keys.
	 *
	 * @var string[]
	 */
	public $purged = [];

	/**
	 * Mocks \WPGraphQL\SmartCache\Cache\Invalidation::purge_nodes().
	 *
	 * @param string $id_prefix The loader name.
	 * @param int    $id        The database ID.
	 */
	public function purge_nodes( $id_prefix, $id ): void {
		$this->purged[] = $this->toRelayId( $id_prefix, (string) $id );
	}

	/**
	 * Mocks \WPGraphQL\SmartCache\Cache\Invalidation::purge().
	 *
	 * @param string $key The key.
	 */
	public function purge( $key ): void {
		$this->purged[] = $key;
	}

	/**
	 * Runs a query and returns its query analyzer.
	 *
	 * @param string              $query     The query.
	 * @param array<string,mixed> $variables The variables.
	 */
	private function analyze( string $query, array $variables = [] ): \WPGraphQL\Utils\QueryAnalyzer {
		// Smart Cache enables the query analyzer on every site.
		add_filter( 'graphql_should_analyze_queries', '__return_true' );

		$request = new \WPGraphQL\Request(
			[
				'query'     => $query,
				'variables' => $variables,
			]
		);
		$request->execute();

		return $request->get_query_analyzer();
	}

	/**
	 * Tests that the form is tracked, and purged when it changes.
	 */
	public function testFormKeys(): void {
		do_action( 'graphql_cache_invalidation_init', $this );

		$form_id = (int) GFAPI::add_form(
			[
				'title'  => 'Cached form',
				'fields' => [],
			]
		);
		$keys    = [ $this->toRelayId( FormsLoader::$name, (string) $form_id ), 'list:gfform' ];

		$this->assertSame( $keys, array_values( array_unique( $this->purged ) ) );

		// Check that the same keys are added to the responses.
		$this->clearSchema();
		$analyzer = $this->analyze( 'query( $id: ID! ) { gfForm( id: $id, idType: DATABASE_ID ) { title } }', [ 'id' => $form_id ] );
		$this->assertContains( $keys[0], $analyzer->get_runtime_nodes() );

		$analyzer = $this->analyze( '{ gfForms { nodes { title } } }' );
		$this->assertContains( $keys[0], $analyzer->get_runtime_nodes() );
		$this->assertContains( $keys[1], $analyzer->get_list_types() );

		$actions = [
			static fn () => \GFFormsModel::update_form_active( $form_id, false ),
			static fn () => \GFFormsModel::update_form_active( $form_id, true ),
			static fn () => GFAPI::update_form( [ 'title' => 'Updated' ] + GFAPI::get_form( $form_id ) ),
			static fn () => do_action( 'gform_after_save_form', GFAPI::get_form( $form_id ), false, [] ),
			static fn () => \GFFormsModel::trash_form( $form_id ),
			static fn () => \GFFormsModel::restore_form( $form_id ),
			static fn () => GFAPI::delete_form( $form_id ),
		];

		foreach ( $actions as $index => $action ) {
			$this->purged = [];
			$action();
			$this->assertSame( $keys, array_values( array_unique( $this->purged ) ), "Action #{$index}" );
		}
	}

	/**
	 * Tests that entries are tracked, and purged when they change.
	 */
	public function testEntryKeys(): void {
		wp_set_current_user( $this->admin->ID );

		$form_id = (int) GFAPI::add_form(
			[
				'title'  => 'Cached entries',
				// Submitting a draft needs a field.
				'fields' => [
					[
						'id'    => 1,
						'type'  => 'text',
						'label' => 'Text',
					],
				],
			]
		);

		do_action( 'graphql_cache_invalidation_init', $this );

		$entry_id = (int) GFAPI::add_entry( [ 'form_id' => $form_id ] );
		$keys     = [ $this->toRelayId( EntriesLoader::$name, (string) $entry_id ), 'list:gfsubmittedentry' ];

		$this->assertSame( [], array_diff( $keys, $this->purged ) );

		// Check that the same key is added to the response.
		$this->clearSchema();
		$analyzer = $this->analyze( 'query( $id: ID! ) { gfEntry( id: $id, idType: DATABASE_ID ) { id } }', [ 'id' => $entry_id ] );
		$this->assertContains( $keys[0], $analyzer->get_runtime_nodes() );

		$actions = [
			static fn () => GFAPI::update_entry( GFAPI::get_entry( $entry_id ) ),
			static fn () => GFAPI::update_entry_property( $entry_id, 'status', 'spam' ),
			static fn () => GFAPI::update_entry_property( $entry_id, 'is_starred', 1 ),
			static fn () => GFAPI::delete_entry( $entry_id ),
		];

		foreach ( $actions as $index => $action ) {
			$this->purged = [];
			$action();
			$this->assertSame( $keys, array_values( array_unique( $this->purged ) ), "Action #{$index}" );
		}

		$this->purged = [];
		$token        = \GFFormsModel::save_draft_submission( GFAPI::get_form( $form_id ), [ 'form_id' => $form_id ], [], 1, [], '', '127.0.0.1', '' );

		$draft_keys = [ $this->toRelayId( DraftEntriesLoader::$name, $token ), 'list:gfdraftentry' ];
		$this->assertSame( $draft_keys, array_values( array_unique( $this->purged ) ) );

		$analyzer = $this->analyze( 'query( $id: ID! ) { gfDraftEntry( id: $id, idType: RESUME_TOKEN ) { id } }', [ 'id' => $token ] );
		$this->assertContains( $draft_keys[0], $analyzer->get_runtime_nodes() );

		$this->purged = [];
		$actual       = $this->graphql(
			[
				'query'     => 'mutation( $input: DeleteGfDraftEntryInput! ) { deleteGfDraftEntry( input: $input ) { deletedId } }',
				'variables' => [
					'input' => [
						'id'     => $token,
						'idType' => 'RESUME_TOKEN',
					],
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( $draft_keys, array_values( array_unique( $this->purged ) ) );

		// Submitting a draft deletes it.
		$token        = \GFFormsModel::save_draft_submission(
			GFAPI::get_form( $form_id ),
			[
				'form_id' => $form_id,
				'1'       => 'value',
			],
			[ 'input_1' => 'value' ],
			1,
			[],
			'',
			'127.0.0.1',
			''
		);
		$this->purged = [];
		$actual       = $this->graphql(
			[
				'query'     => 'mutation( $input: SubmitGfDraftEntryInput! ) { submitGfDraftEntry( input: $input ) { entry { databaseId } } }',
				'variables' => [
					'input' => [
						'id'     => $token,
						'idType' => 'RESUME_TOKEN',
					],
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( [], array_diff( [ $this->toRelayId( DraftEntriesLoader::$name, $token ), 'list:gfdraftentry' ], $this->purged ) );
	}

	/**
	 * Tests that entry notes are purged when they change.
	 */
	public function testEntryNoteKeys(): void {
		wp_set_current_user( $this->admin->ID );

		$form_id  = (int) GFAPI::add_form(
			[
				'title'  => 'Cached notes',
				'fields' => [],
			]
		);
		$entry_id = (int) GFAPI::add_entry( [ 'form_id' => $form_id ] );

		do_action( 'graphql_cache_invalidation_init', $this );

		$note_id = (int) GFAPI::add_note( $entry_id, 0, 'Test', 'A note' );
		$keys    = [ $this->toRelayId( EntryNotesLoader::$name, (string) $note_id ), 'list:gfentrynote' ];

		// Queries of the entry don't track new notes, so adding one purges the entry too.
		$this->assertSame( array_merge( $keys, [ $this->toRelayId( EntriesLoader::$name, (string) $entry_id ) ] ), $this->purged );

		// Queries of the entry's notes track the existing notes.
		$this->clearSchema();
		$analyzer = $this->analyze( 'query( $id: ID! ) { gfEntry( id: $id, idType: DATABASE_ID ) { ... on GfSubmittedEntry { notes { nodes { id } } } } }', [ 'id' => $entry_id ] );
		$this->assertContains( $keys[0], $analyzer->get_runtime_nodes() );

		$this->purged = [];
		$this->graphql(
			[
				'query'     => 'mutation( $input: UpdateGfEntryNoteInput! ) { updateGfEntryNote( input: $input ) { note { id } } }',
				'variables' => [
					'input' => [
						'id'    => $note_id,
						'value' => 'Updated',
					],
				],
			]
		);
		$this->assertSame( $keys, $this->purged );

		$this->purged = [];
		GFAPI::delete_note( $note_id );
		$this->assertSame( $keys, $this->purged );

		// Deleting the entry removes its notes without firing the note hooks.
		$note_id = (int) GFAPI::add_note( $entry_id, 0, 'Test', 'Another note' );

		$this->purged = [];
		GFAPI::delete_entry( $entry_id );
		$this->assertContains( $this->toRelayId( EntryNotesLoader::$name, (string) $note_id ), $this->purged );
		$this->assertContains( 'list:gfentrynote', $this->purged );
	}
}
