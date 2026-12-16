<?php
/**
 * Tests the GfDraftEntry type.
 *
 * @package Tests\WPGraphQL\GF\Integration\Type\WPObject\Entry
 */

namespace Tests\WPGraphQL\GF\Integration\Type\WPObject\Entry;

use GraphQLRelay\Relay;
use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Data\Factory;
use WPGraphQL\GF\Data\Loader\DraftEntriesLoader;
use WPGraphQL\GF\Data\Loader\EntriesLoader;
use WPGraphQL\GF\Model\DraftEntry as DraftEntryModel;
use WPGraphQL\GF\Type\WPObject\Entry\DraftEntry;

/**
 * Class - DraftEntryTest
 */
#[CoversClass( DraftEntriesLoader::class )]
#[CoversClass( DraftEntry::class )]
#[CoversClass( DraftEntryModel::class )]
#[CoversClass( Factory::class )]
class DraftEntryTest extends GFGraphQLTestCase {
	private $form_id;

	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		parent::setUp();

		$this->form_id = $this->factory->form->create(
			array_merge(
				[ 'fields' => [ $this->factory->field->create( $this->tester->getPropertyHelper( 'TextField' )->values ) ] ],
				$this->tester->getFormDefaultArgs()
			)
		);
	}

	/**
	 * Tests `gfEntry` with draft entry.
	 */
	public function testDraftEntryQuery(): void {
		wp_set_current_user( $this->admin->ID );

		$draft_token = $this->factory->draft_entry->create(
			[
				'form_id'    => $this->form_id,
				'created_by' => $this->admin->ID,
			]
		);

		$query = '
			query( $id: ID!, $idType: EntryIdTypeEnum) {
				gfEntry( id: $id, idType: $idType ) {
					... on GfDraftEntry {
						resumeToken
					}
				}
			}
		';

		// Test with bad resume token.
		$variables = [
			'id'     => 'not-a-real-id',
			'idType' => 'RESUME_TOKEN',
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );
		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertNull( $actual['data']['gfEntry'] );

		// Test with draft token.
		$variables['id'] = $draft_token;
		$actual          = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEquals( $draft_token, $actual['data']['gfEntry']['resumeToken'] );

		// Test with bad global ID.
		$variables = [
			'id'     => 'not-a-real-id',
			'idType' => 'ID',
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );
		$this->assertArrayHasKey( 'errors', $actual );

		// Test with Global Id.
		$variables['id'] = Relay::toGlobalId( DraftEntriesLoader::$name, $draft_token );
		$actual          = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEquals( $draft_token, $actual['data']['gfEntry']['resumeToken'] );
	}

	/**
	 * Tests `gfDraftEntry` with each ID type, and with global IDs that aren't for a draft entry.
	 */
	public function testDraftEntryRootQuery(): void {
		wp_set_current_user( $this->admin->ID );

		$draft_token = $this->factory->draft_entry->create(
			[
				'form_id'    => $this->form_id,
				'created_by' => $this->admin->ID,
			]
		);

		$query = 'query( $id: ID!, $idType: DraftEntryIdTypeEnum ) { gfDraftEntry( id: $id, idType: $idType ) { resumeToken } }';

		$cases = [
			'resume token' => [ $draft_token, 'RESUME_TOKEN' ],
			'global ID'    => [ Relay::toGlobalId( DraftEntriesLoader::$name, $draft_token ), 'ID' ],
		];

		foreach ( $cases as $label => [ $id, $id_type ] ) {
			$variables = [
				'id'     => $id,
				'idType' => $id_type,
			];
			$actual    = $this->graphql( compact( 'query', 'variables' ) );

			$this->assertArrayNotHasKey( 'errors', $actual, $label );
			$this->assertSame( $draft_token, $actual['data']['gfDraftEntry']['resumeToken'], $label );
		}

		$invalid_ids = [
			'not a global ID' => 'not-a-global-id',
			'entry global ID' => Relay::toGlobalId( EntriesLoader::$name, '1' ),
		];

		foreach ( $invalid_ids as $label => $id ) {
			$variables = [
				'id'     => $id,
				'idType' => 'ID',
			];
			$actual    = $this->graphql( compact( 'query', 'variables' ) );

			$this->assertSame( 'The ID passed is not for a valid Gravity Forms draft entry.', $actual['errors'][0]['message'] ?? null, $label );
		}
	}
}
