<?php
/**
 * Test deleteGfDraftEntry mutation .
 *
 * @package Tests\WPGraphQL\GF\Integration\Mutation
 */

namespace Tests\WPGraphQL\GF\Integration\Mutation;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Data\Loader\DraftEntriesLoader;
use WPGraphQL\GF\Mutation\DeleteDraftEntry;
use WPGraphQL\GF\Type\Enum\DraftEntryIdTypeEnum;
use WPGraphQL\GF\Utils\Utils;

/**
 * Class - DeleteDraftEntryTest
 */
#[CoversClass( DeleteDraftEntry::class )]
#[CoversClass( DraftEntryIdTypeEnum::class )]
#[CoversClass( Utils::class )]
class DeleteDraftEntryTest extends GFGraphQLTestCase {
	private $fields = [];
	private $form_id;
	private $draft_token;
	private $text_field_helper;

	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		parent::setUp();

		wp_set_current_user( $this->admin->ID );

		$this->text_field_helper = $this->tester->getPropertyHelper( 'TextField' );
		$this->fields[]          = $this->factory->field->create( $this->text_field_helper->values );

		$this->form_id     = $this->factory->form->create( array_merge( [ 'fields' => $this->fields ], $this->tester->getFormDefaultArgs() ) );
		$this->draft_token = $this->factory->draft_entry->create(
			[
				'form_id'    => $this->form_id,
				'created_by' => $this->admin->ID,
			]
		);
	}

	/**
	 * Tests `deleteGfDraftEntry`.
	 */
	public function testDeleteGfDraftEntry(): void {
		$query = $this->delete_mutation();

		$variables = [
			'id'     => $this->draft_token,
			'idType' => 'RESUME_TOKEN',
		];

		// Test as guest.
		wp_set_current_user( 0 );
		$response = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayHasKey( 'errors', $response, 'Delete without permissions should fail' );

		// Test database ID.
		wp_set_current_user( $this->admin->ID );
		$response = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $response, 'Delete with resume_token has errors' );
		$this->assertEquals( $this->toRelayId( DraftEntriesLoader::$name, $this->draft_token ), $response['data']['deleteGfDraftEntry']['deletedId'], 'Delete with resume_token id mismatch' );
		$this->assertEquals( $this->draft_token, $response['data']['deleteGfDraftEntry']['draftEntry']['resumeToken'], 'Delete with resume_token token mismatch' );

		$actual_draft = \GFFormsModel::get_draft_submission_values( $response['data']['deleteGfDraftEntry']['draftEntry']['resumeToken'] );

		$this->assertNull( $actual_draft, 'delete with resume_token failed' );
	}

	/**
	 * Tests `deleteGfDraftEntry`.
	 */
	public function testDeleteGfDraftEntry_globalId(): void {
		$query = $this->delete_mutation();

		// Test Global Id.
		$variables = [
			'id'     => $this->toRelayId( DraftEntriesLoader::$name, $this->draft_token ),
			'idType' => 'ID',
		];

		$response = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $response, 'Delete with id has errors' );
		$this->assertEquals( $this->toRelayId( DraftEntriesLoader::$name, $this->draft_token ), $response['data']['deleteGfDraftEntry']['deletedId'], 'Delete with id id mismatch' );
		$this->assertEquals( $this->draft_token, $response['data']['deleteGfDraftEntry']['draftEntry']['resumeToken'], 'Delete with id token mismatch' );

		$actual_draft = \GFFormsModel::get_draft_submission_values( $response['data']['deleteGfDraftEntry']['draftEntry']['resumeToken'] );

		$this->assertNull( $actual_draft, 'delete with id failed' );
	}

	/**
	 * Tests `deleteGfDraftEntry` when a bad resumeToken is supplied.
	 */
	public function testDeleteGfDraftEntry_badToken(): void {
		wp_set_current_user( $this->admin->ID );

		$query = $this->delete_mutation();

		$variables = [
			'id'     => 'not4RealT0ke3n',
			'idType' => 'RESUME_TOKEN',
		];

		$response = graphql( compact( 'query', 'variables' ) );

		$this->assertArrayHasKey( 'errors', $response );
	}

	/**
	 * Creates the mutation.
	 */
	public function delete_mutation(): string {
		return '
			mutation deleteGfDraftEntry(
				$id: ID!,
				$idType: DraftEntryIdTypeEnum
			) {
				deleteGfDraftEntry(
					input: {
						id: $id
						idType: $idType
					}
				) {
					deletedId
					draftEntry{
						id
						resumeToken
					}
  			}
			}
		';
	}
}
