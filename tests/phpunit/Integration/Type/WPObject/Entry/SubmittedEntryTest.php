<?php
/**
 * Test GraphQL Entry Queries.
 *
 * @package Tests\WPGraphQL\GF\Integration\Type\WPObject\Entry
 */

namespace Tests\WPGraphQL\GF\Integration\Type\WPObject\Entry;

use GraphQLRelay\Relay;
use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\Helper\GFHelpers\GFHelpers;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Data\Factory;
use WPGraphQL\GF\Data\Loader\EntriesLoader;
use WPGraphQL\GF\Data\Loader\FormFieldsLoader;
use WPGraphQL\GF\Model\SubmittedEntry as SubmittedEntryModel;
use WPGraphQL\GF\Type\Enum;
use WPGraphQL\GF\Type\Enum\EntryIdTypeEnum;
use WPGraphQL\GF\Type\Enum\EntryTransactionTypeEnum;
use WPGraphQL\GF\Type\Enum\SubmittedEntryIdTypeEnum;
use WPGraphQL\GF\Type\WPInterface\Entry;
use WPGraphQL\GF\Type\WPInterface\NodeWithForm;
use WPGraphQL\GF\Type\WPObject\Entry\SubmittedEntry;
use WPGraphQL\GF\Utils\Utils;

/**
 * Class - SubmittedEntryTest
 */
#[CoversClass( EntriesLoader::class )]
#[CoversClass( Entry::class )]
#[CoversClass( EntryIdTypeEnum::class )]
#[CoversClass( EntryTransactionTypeEnum::class )]
#[CoversClass( Factory::class )]
#[CoversClass( NodeWithForm::class )]
#[CoversClass( SubmittedEntry::class )]
#[CoversClass( SubmittedEntryIdTypeEnum::class )]
#[CoversClass( SubmittedEntryModel::class )]
#[CoversClass( Utils::class )]
class SubmittedEntryTest extends GFGraphQLTestCase {
	private $fields = [];
	private $form_id;
	private $entry_id;
	private $text_field_helper;

	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		parent::setUp();

		wp_set_current_user( $this->admin->ID );

		$this->text_field_helper = $this->tester->getPropertyHelper( 'TextField' );
		$this->fields[]          = $this->factory->field->create( $this->text_field_helper->values );

		$this->form_id = $this->factory->form->create(
			array_merge(
				[ 'fields' => $this->fields ],
				$this->tester->getFormDefaultArgs()
			)
		);

		$this->entry_id = $this->factory->entry->create(
			[
				'form_id'              => $this->form_id,
				'created_by'           => $this->admin->ID,
				$this->fields[0]['id'] => 'This is a default Text entry.',
			]
		);
	}

	/**
	 * Returns the full entry query for reuse.
	 */
	private function get_entry_query(): string {
		return '
			query getEntry($id: ID!, $idType: EntryIdTypeEnum) {
				gfEntry(id: $id, idType: $idType) {
					createdBy {
						databaseId
					}
					createdById
					createdByDatabaseId
					dateCreated
					dateUpdated
					dateCreatedGmt
					dateUpdatedGmt
					formDatabaseId
					form {
						databaseId
					}
					formFields {
						nodes {
							id
							databaseId
						}
					}
					id
					ip
					isDraft
					isSubmitted
					sourceUrl
					userAgent
					... on GfDraftEntry {
						resumeToken
					}
					... on GfSubmittedEntry {
						databaseId
						isStarred
						isRead
						postDatabaseId
						status
					}
				}
			}
		';
	}

	/**
	 * Tests `gfEntry`.
	 */
	public function testEntryQuery(): void {
		wp_set_current_user( $this->admin->ID );

		$global_id = Relay::toGlobalId( EntriesLoader::$name, $this->entry_id );
		$entry     = $this->factory->entry->get_object_by_id( $this->entry_id );
		$form      = $this->factory->form->get_object_by_id( $this->form_id );

		$query = $this->get_entry_query();

		// Test with bad ID.
		$variables = [
			'id'     => 99999999,
			'idType' => 'DATABASE_ID',
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );
		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertNull( $actual['data']['gfEntry'] );

		// Test with Database ID.
		$variables['id'] = $this->entry_id;

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$expected = $this->expected_field_response( $entry, $form );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertQuerySuccessful( $actual, $expected );

		// Test with bad global ID.
		$variables = [
			'id'     => 'not-a-real-id',
			'idType' => 'ID',
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );
		$this->assertArrayHasKey( 'errors', $actual );

		// Test with Global Id.
		$variables['id'] = $global_id;
		$actual          = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertQuerySuccessful( $actual, $expected );
	}

	/**
	 * Tests the payment properties of an entry.
	 */
	public function testEntryPaymentProperties(): void {
		// Use a timezone with an offset, so the local and GMT dates differ.
		update_option( 'timezone_string', 'America/New_York' );

		$entry_id = (int) \GFAPI::add_entry(
			[
				'form_id'          => $this->form_id,
				'currency'         => 'EUR',
				'payment_status'   => 'Paid',
				'payment_date'     => '2026-01-02 03:04:05',
				'payment_amount'   => '12.50',
				'payment_method'   => 'Visa',
				'transaction_id'   => 'txn_123',
				'transaction_type' => 2,
			]
		);

		$query = '
			query( $id: ID! ) {
				gfEntry( id: $id, idType: DATABASE_ID ) {
					... on GfSubmittedEntry {
						currency
						paymentAmount
						paymentDate
						paymentDateGmt
						paymentMethod
						paymentStatus
						transactionId
						transactionType
					}
				}
			}
		';

		$actual = $this->graphql(
			[
				'query'     => $query,
				'variables' => [ 'id' => $entry_id ],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame(
			[
				'currency'        => 'EUR',
				'paymentAmount'   => 12.5,
				'paymentDate'     => '2026-01-01 22:04:05',
				'paymentDateGmt'  => '2026-01-02 03:04:05',
				'paymentMethod'   => 'Visa',
				'paymentStatus'   => 'Paid',
				'transactionId'   => 'txn_123',
				'transactionType' => 'SUBSCRIPTION',
			],
			$actual['data']['gfEntry']
		);
	}

	/**
	 * Tests that payment properties need a Gravity Forms capability, even on entries anyone can view.
	 */
	public function testEntryPaymentPropertiesAccess(): void {
		$entry_id = (int) \GFAPI::add_entry(
			[
				'form_id'          => $this->form_id,
				'currency'         => 'EUR',
				'payment_status'   => 'Paid',
				'payment_date'     => '2026-01-02 03:04:05',
				'payment_amount'   => '12.50',
				'payment_method'   => 'Visa',
				'transaction_id'   => 'txn_123',
				'transaction_type' => 1,
			]
		);

		$query     = '
			query( $id: ID! ) {
				gfSubmittedEntry( id: $id, idType: DATABASE_ID ) {
					databaseId
					currency
					paymentAmount
					paymentDate
					paymentDateGmt
					paymentMethod
					paymentStatus
					transactionId
					transactionType
				}
			}
		';
		$variables = [ 'id' => $entry_id ];

		add_filter( 'graphql_gf_can_view_form_entries', '__return_true' );

		// Logged-out users can view the entry, but not its payment data.
		wp_set_current_user( 0 );
		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame(
			[
				'databaseId'      => $entry_id,
				'currency'        => 'EUR',
				'paymentAmount'   => null,
				'paymentDate'     => null,
				'paymentDateGmt'  => null,
				'paymentMethod'   => null,
				'paymentStatus'   => null,
				'transactionId'   => null,
				'transactionType' => null,
			],
			$actual['data']['gfSubmittedEntry']
		);

		// Sites can change the capability for a field.
		$allow_status = static fn ( $capability, $field_name ) => 'paymentStatus' === $field_name ? '' : $capability;
		add_filter( 'graphql_model_field_capability', $allow_status, 10, 2 );
		$actual       = $this->graphql( compact( 'query', 'variables' ) );
		remove_filter( 'graphql_model_field_capability', $allow_status );

		$this->assertSame( 'Paid', $actual['data']['gfSubmittedEntry']['paymentStatus'] );
		$this->assertNull( $actual['data']['gfSubmittedEntry']['transactionId'] );

		remove_filter( 'graphql_gf_can_view_form_entries', '__return_true' );

		// Users who can view entries in Gravity Forms can view the payment data.
		$user = self::factory()->user->create_and_get( [ 'role' => 'subscriber' ] );
		$user->add_cap( 'gravityforms_view_entries' );
		wp_set_current_user( $user->ID );
		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( 'Paid', $actual['data']['gfSubmittedEntry']['paymentStatus'] );
		$this->assertSame( 'txn_123', $actual['data']['gfSubmittedEntry']['transactionId'] );
	}

	/**
	 * Tests that a stored currency that Gravity Forms no longer supports resolves to null.
	 */
	public function testEntryUnsupportedCurrency(): void {
		$entry_id = (int) \GFAPI::add_entry(
			[
				'form_id'  => $this->form_id,
				'currency' => 'XXX',
			]
		);

		$actual = $this->graphql(
			[
				'query'     => '
					query( $id: ID! ) {
						gfSubmittedEntry( id: $id, idType: DATABASE_ID ) {
							databaseId
							currency
						}
					}
				',
				'variables' => [ 'id' => $entry_id ],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( $entry_id, $actual['data']['gfSubmittedEntry']['databaseId'] );
		$this->assertNull( $actual['data']['gfSubmittedEntry']['currency'] );
	}

	/**
	 * Tests `gfEntry` with no setup variables.
	 */
	public function testEmptyEntryQuery() {
		wp_set_current_user( $this->admin->ID );

		$entry_id = $this->factory->entry->create(
			[ 'form_id' => $this->form_id ]
		);
		$entry    = $this->factory->entry->get_object_by_id( $entry_id );
		$form     = $this->factory->form->get_object_by_id( $this->form_id );

		$query = $this->get_entry_query();

		$variables = [
			'id'     => $entry_id,
			'idType' => 'DATABASE_ID',
		];
		$response  = $this->graphql( compact( 'query', 'variables' ) );

		$expected = $this->expected_field_response( $entry, $form );
		$this->assertArrayNotHasKey( 'errors', $response );
		$this->assertQuerySuccessful( $response, $expected );
	}

	/**
	 * Tests that `gfEntry` only accepts the global IDs of entries.
	 */
	public function testEntryQueryRejectsOtherGlobalIds(): void {
		wp_set_current_user( $this->admin->ID );

		$actual = $this->graphql(
			[
				'query'     => 'query( $id: ID! ) { gfEntry( id: $id ) { id } }',
				'variables' => [ 'id' => Relay::toGlobalId( 'post', (string) $this->factory->post->create() ) ],
			]
		);

		$this->assertSame( 'A valid global ID must be provided.', $actual['errors'][0]['message'] ?? null );
	}

	/**
	 * Tests that `gfEntry` loads the global IDs of entry types registered with `graphql_gf_registered_entry_types`.
	 */
	public function testEntryQueryWithRegisteredEntryType(): void {
		add_filter( 'graphql_gf_registered_entry_types', static fn ( array $types ): array => $types + [ 'custom_gf_entry' => 'GfSubmittedEntry' ] );
		add_filter( 'graphql_data_loader_classes', static fn ( array $classes ): array => $classes + [ 'custom_gf_entry' => EntriesLoader::class ] );

		$actual = $this->graphql(
			[
				'query'     => 'query( $id: ID! ) { gfEntry( id: $id ) { ... on GfSubmittedEntry { databaseId } } }',
				'variables' => [ 'id' => Relay::toGlobalId( 'custom_gf_entry', (string) $this->entry_id ) ],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( $this->entry_id, $actual['data']['gfEntry']['databaseId'] );
	}

	/**
	 * {@inheritDoc}
	 */
	public function expected_field_response( array $entry, array $form ): array {
		return [
			$this->expectedObject(
				'gfEntry',
				[
					$this->expectedField( 'createdByDatabaseId', ! empty( $entry['created_by'] ) ? (int) $entry['created_by'] : self::IS_NULL ),
					$this->expectedField( 'createdById', ! empty( $entry['created_by'] ) ? $this->toRelayId( 'user', $entry['created_by'] ) : self::IS_NULL ),
					$this->expectedObject(
						'createdBy',
						[
							$this->expectedField( 'databaseId', ! empty( $entry['created_by'] ) ? (int) $entry['created_by'] : self::IS_NULL ),
						]
					),
					$this->expectedField( 'databaseId', ! empty( $entry['id'] ) ? (int) $entry['id'] : self::IS_NULL ),
					$this->expectedField( 'dateCreated', ! empty( $entry['date_created'] ) ? get_date_from_gmt( $entry['date_created'] ) : self::IS_NULL ),
					$this->expectedField( 'dateCreatedGmt', ! empty( $entry['date_created'] ) ? $entry['date_created'] : self::IS_NULL ),
					$this->expectedField( 'dateUpdated', ! empty( $entry['date_updated'] ) ? get_date_from_gmt( $entry['date_updated'] ) : self::IS_NULL ),
					$this->expectedField( 'dateUpdatedGmt', ! empty( $entry['date_updated'] ) ? $entry['date_updated'] : self::IS_NULL ),
					$this->expectedField( 'formDatabaseId', ! empty( $form['id'] ) ? (int) $form['id'] : self::IS_NULL ),
					$this->expectedObject(
						'form',
						[
							$this->expectedField( 'databaseId', isset( $form['id'] ) ? (int) $form['id'] : self::IS_NULL ),
						]
					),
					$this->expectedObject(
						'formFields',
						[
							$this->expectedNode(
								'nodes',
								[
									$this->expectedField( 'id', Relay::toGlobalId( FormFieldsLoader::$name, (string) $form['id'] . ':' . (string) $form['fields'][0]['id'] ) ),
									$this->expectedField( 'databaseId', (int) $form['fields'][0]['id'] ),
								]
							),
						]
					),
					$this->expectedField( 'id', $this->toRelayId( EntriesLoader::$name, $entry['id'] ) ),
					$this->expectedField( 'ip', ! empty( $entry['ip'] ) ? $entry['ip'] : self::IS_NULL ),
					$this->expectedField( 'isDraft', ! empty( $entry['resume_token'] ) ),
					$this->expectedField( 'isSubmitted', ! empty( $entry['id'] ) ),
					$this->expectedField( 'isRead', ! empty( $entry['is_read'] ) ),
					$this->expectedField( 'isStarred', ! empty( $entry['isStarred'] ) ),
					$this->expectedField( 'resumeToken', ! empty( $entry['resumeToken'] ) ? $entry['resumeToken'] : self::IS_NULL ),
					$this->expectedField( 'sourceUrl', ! empty( $entry['source_url'] ) ? $entry['source_url'] : self::IS_NULL ),
					$this->expectedField( 'status', ! empty( $entry['status'] ) ? GFHelpers::get_enum_for_value( Enum\EntryStatusEnum::get_type_name(), $entry['status'] ) : self::IS_NULL ),
					$this->expectedField( 'userAgent', ! empty( $entry['user_agent'] ) ? $entry['user_agent'] : self::IS_NULL ),
				]
			),
		];
	}

	/**
	 * Tests that users can view the entries they submitted.
	 */
	public function testEntryOwnerCanViewEntry(): void {
		$user_id       = $this->factory->user->create( [ 'role' => 'subscriber' ] );
		$other_user_id = $this->factory->user->create( [ 'role' => 'subscriber' ] );
		$form_id       = $this->form_id;
		$entry_id      = $this->factory->entry->create(
			[
				'form_id'    => $form_id,
				'created_by' => $user_id,
			]
		);
		wp_set_current_user( 0 );
		$guest_entry = $this->factory->entry->create( [ 'form_id' => $form_id ] );

		$query    = 'query( $id: ID! ) { gfEntry( id: $id, idType: DATABASE_ID ) { ... on GfSubmittedEntry { databaseId } } }';
		$can_view = function ( int $viewer_id, int $entry_id ) use ( $query ): bool {
			wp_set_current_user( $viewer_id );
			$variables = [ 'id' => $entry_id ];
			$actual    = $this->graphql( compact( 'query', 'variables' ) );

			return ! empty( $actual['data']['gfEntry']['databaseId'] );
		};

		$this->assertTrue( $can_view( $user_id, $entry_id ) );
		$this->assertFalse( $can_view( $other_user_id, $entry_id ) );
		$this->assertFalse( $can_view( 0, $entry_id ) );
		$this->assertFalse( $can_view( 0, $guest_entry ) );
	}

	/**
	 * Tests that `graphql_gf_can_view_form_entries` grants access to entries and entry connections one form at a time.
	 */
	public function testCanViewFormEntriesFilter(): void {
		$other_form_id  = $this->factory->form->create(
			array_merge(
				[ 'fields' => $this->fields ],
				$this->tester->getFormDefaultArgs()
			)
		);
		$other_entry_id = $this->factory->entry->create( [ 'form_id' => $other_form_id ] );
		$query          = '
			query( $id: ID!, $otherId: ID!, $formIds: [ID] ) {
				entry: gfSubmittedEntry( id: $id, idType: DATABASE_ID ) { databaseId }
				otherEntry: gfSubmittedEntry( id: $otherId, idType: DATABASE_ID ) { databaseId }
				formEntries: gfEntries( where: { formIds: $formIds } ) { nodes { ... on GfSubmittedEntry { databaseId } } }
				allEntries: gfEntries { nodes { ... on GfSubmittedEntry { databaseId } } }
			}
		';
		$variables      = [
			'id'      => $this->entry_id,
			'otherId' => $other_entry_id,
			'formIds' => [ $this->form_id, $other_form_id ],
		];
		$form_id        = $this->form_id;
		$allow_form     = static fn ( bool $can_view, int $filtered_form_id ): bool => $form_id === $filtered_form_id ?: $can_view;

		wp_set_current_user( 0 );
		add_filter( 'graphql_gf_can_view_form_entries', $allow_form, 10, 2 );
		$actual = $this->graphql( compact( 'query', 'variables' ) );
		remove_filter( 'graphql_gf_can_view_form_entries', $allow_form, 10 );

		$this->assertArrayNotHasKey( 'errors', $actual, wp_json_encode( $actual['errors'] ?? [] ) );
		$this->assertSame( $this->entry_id, $actual['data']['entry']['databaseId'] );
		$this->assertNull( $actual['data']['otherEntry'] );
		// Connections only return the entries of the allowed forms.
		$this->assertSame( [ [ 'databaseId' => $this->entry_id ] ], $actual['data']['formEntries']['nodes'] );
		$this->assertSame( [ [ 'databaseId' => $this->entry_id ] ], $actual['data']['allEntries']['nodes'] );
	}
}
