<?php
/**
 * Test GraphQL EntryConnection Queries.
 *
 * @package .
 */

namespace Tests\WPGraphQL\GF\Integration;

use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;

/**
 * Class - EntryConnectionQueriesTest
 */
class EntryConnectionQueriesTest extends GFGraphQLTestCase {
	private $fields = [];
	private $form_id;
	private $entry_ids;
	private $text_field_helper;

	/**
	 * Run before each test.
	 */
	public function setUp(): void {
		// Before...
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

		// Create entries with deterministic timestamps to avoid flaky tests.
		$this->entry_ids = [];
		$base_time       = strtotime( '2000-01-01 00:00:00' );
		for ( $i = 0; $i < 6; $i++ ) {
			$this->entry_ids[] = $this->factory->entry->create(
				[
					'form_id'              => $this->form_id,
					'created_by'           => $this->admin->ID,
					$this->fields[0]['id'] => 'This is a default Text entry.',
					'date_created'         => gmdate( 'Y-m-d H:i:s', $base_time + $i ),
				]
			);
		}

		$this->clearSchema();
	}

	/**
	 * Run after each test.
	 */
	public function tearDown(): void {
		// Your tear down methods here.
		$this->factory->entry->delete( $this->entry_ids );
		$this->factory->form->delete( $this->form_id );

		// Then...
		parent::tearDown();
	}

	/**
	 * Tests that each entry resolves its own form field values.
	 */
	public function testEntriesWithFormFieldValues(): void {
		// Use another field ID, so values can't be read from the wrong form.
		$other_field    = $this->factory->field->create( array_merge( $this->text_field_helper->values, [ 'id' => 7 ] ) );
		$other_form_id  = $this->factory->form->create( array_merge( [ 'fields' => [ $other_field ] ], $this->tester->getFormDefaultArgs() ) );
		$other_entry_id = $this->factory->entry->create(
			[
				'form_id' => $other_form_id,
				'7'       => 'Other form',
			]
		);

		foreach ( $this->entry_ids as $index => $entry_id ) {
			\GFAPI::update_entry_field( $entry_id, $this->fields[0]['id'], "Entry {$index}" );
		}

		$query = '
			query {
				gfEntries( first: 20 ) {
					nodes {
						... on GfSubmittedEntry {
							databaseId
						}
						formFields {
							nodes {
								databaseId
								... on TextField {
									value
								}
							}
						}
					}
				}
			}
		';

		$actual = $this->graphql( compact( 'query' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );

		$values = [];
		foreach ( $actual['data']['gfEntries']['nodes'] as $node ) {
			$values[ $node['databaseId'] ] = array_column( $node['formFields']['nodes'], 'value', 'databaseId' );
		}

		$expected = [ $other_entry_id => [ 7 => 'Other form' ] ];
		foreach ( $this->entry_ids as $index => $entry_id ) {
			$expected[ $entry_id ] = [ $this->fields[0]['id'] => "Entry {$index}" ];
		}

		$this->assertEquals( $expected, $values );

		$this->factory->entry->delete( $other_entry_id );
		$this->factory->form->delete( $other_form_id );
	}

	/**
	 * Tests that form fields still resolve values from the deprecated `gfEntry` AppContext key.
	 */
	public function testFormFieldValuesFromDeprecatedContextEntry(): void {
		// Resolves the form fields like extensions did before `$entry` was added to the Factory.
		add_action(
			'graphql_register_types',
			static function () {
				register_graphql_connection(
					[
						'fromType'      => 'GfSubmittedEntry',
						'toType'        => 'FormField',
						'fromFieldName' => 'legacyFormFields',
						'resolve'       => static function ( $source, array $args, \WPGraphQL\AppContext $context, \GraphQL\Type\Definition\ResolveInfo $info ) {
							\WPGraphQL\GF\Utils\Compat::set_app_context( $context, 'gfEntry', $source );

							$form = $context->get_loader( \WPGraphQL\GF\Data\Loader\FormsLoader::$name )->load( $source->formDatabaseId );

							return \WPGraphQL\GF\Data\Factory::resolve_form_fields_connection( $form, $args, $context, $info );
						},
					]
				);
			}
		);

		$query     = '
			query( $id: ID! ) {
				gfSubmittedEntry( id: $id, idType: DATABASE_ID ) {
					legacyFormFields {
						nodes {
							... on TextField {
								value
							}
						}
					}
				}
			}
		';
		$variables = [ 'id' => $this->entry_ids[0] ];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( 'This is a default Text entry.', $actual['data']['gfSubmittedEntry']['legacyFormFields']['nodes'][0]['value'] );
		$this->assertStringContainsString( '`gfEntry` AppContext key, which is deprecated', wp_json_encode( array_column( $actual['extensions']['debug'] ?? [], 'message' ) ) );
	}

	/**
	 * Tests `gfEntries`.
	 */
	public function testEntriesQuery(): void {
		wp_set_current_user( $this->admin->ID );

		$query = '
			query {
				gfEntries {
					nodes {
						... on GfSubmittedEntry {
							databaseId
						}
						... on GfDraftEntry {
							resumeToken
						}
					}
				}
			}
		';

		$actual = $this->graphql( [ 'query' => $query ] );
		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 6, $actual['data']['gfEntries']['nodes'] );
	}

	/**
	 * Test entries count.
	 */
	public function testEntriesCount() {
		wp_set_current_user( $this->admin->ID );

		$entry_ids = array_reverse( $this->entry_ids );

		$query = '
			query testEntryCount( $status: EntryStatusEnum ) {
				gfForms {
					nodes {
						entries( where: {status: $status} ) {
							count
						}
					}
				}
			}
		';

		$response = $this->graphql( compact( 'query' ) );

		$this->assertArrayNotHasKey( 'errors', $response, 'First array has errors' );

		$this->assertSame( count( $entry_ids ), $response['data']['gfForms']['nodes'][0]['entries']['count'] );

		\GFAPI::update_entry_property( $entry_ids[0], 'status', 'trash' );

		$variables = [
			'status' => 'TRASH',
		];

		$response = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $response, 'Second array has errors' );

		$this->assertSame( 1, $response['data']['gfForms']['nodes'][0]['entries']['count'] );
	}

	/**
	 * Tests the form->entries connection only contains entries on the form.
	 */
	public function testFormOnlyContainsRelatedEntries(): void {
		$form_id = $this->factory->form->create(
			array_merge(
				[ 'fields' => $this->fields ],
				$this->tester->getFormDefaultArgs()
			)
		);

		$entry_id = $this->factory->entry->create(
			[
				'form_id'              => $form_id,
				'created_by'           => $this->admin->ID,
				$this->fields[0]['id'] => 'This is a default Text entry.',
			]
		);

		$query = '
			query( $id: ID!) {
				gfForm( id: $id, idType: DATABASE_ID ) {
					entries {
						nodes {
							... on GfSubmittedEntry {
								databaseId
								formDatabaseId
							}
						}
					}
				}
			}
		';

		$variables = [
			'id' => $form_id,
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 1, $actual['data']['gfForm']['entries']['nodes'] );
		$this->assertEquals( $entry_id, $actual['data']['gfForm']['entries']['nodes'][0]['databaseId'] );

		// cleanup.
		$this->factory->entry->delete( $entry_id );
		$this->factory->form->delete( $form_id );
	}

	/**
	 * Tests `gfEntries` with `status` connection arg.
	 */
	public function testEntriesQueryWithStatusFilter(): void {
		wp_set_current_user( $this->admin->ID );

		// Trash one entry.
		\GFAPI::update_entry_property( $this->entry_ids[0], 'status', 'trash' );

		$query = '
			query testStatusFilter( $status: EntryStatusEnum ) {
				gfEntries( where: { status: $status } ) {
					nodes {
						... on GfSubmittedEntry {
							databaseId
							status
						}
					}
				}
			}
		';

		// Test without filter - should return active entries (default).
		$variables = [];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 5, $actual['data']['gfEntries']['nodes'] );

		// Test filtering for active entries.
		$variables = [ 'status' => 'ACTIVE' ];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 5, $actual['data']['gfEntries']['nodes'] );

		// Test filtering for trashed entries.
		$variables = [ 'status' => 'TRASH' ];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 1, $actual['data']['gfEntries']['nodes'] );

		// Test without filtering by status.
		$variables = [ 'status' => 'ALL' ];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 6, $actual['data']['gfEntries']['nodes'] );
	}

	/**
	 * Tests `gfEntries` with `formIds` connection arg.
	 */
	public function testEntriesQueryWithFormIdsFilter(): void {
		wp_set_current_user( $this->admin->ID );

		// Create another form with entries.
		$other_form_id  = $this->factory->form->create(
			array_merge(
				[ 'fields' => $this->fields ],
				$this->tester->getFormDefaultArgs()
			)
		);
		$other_entry_id = $this->factory->entry->create(
			[
				'form_id'              => $other_form_id,
				'created_by'           => $this->admin->ID,
				$this->fields[0]['id'] => 'Entry on other form',
			]
		);

		$query = '
			query testFormIdsFilter( $formIds: [ID] ) {
				gfEntries( where: { formIds: $formIds } ) {
					nodes {
						... on GfSubmittedEntry {
							databaseId
							formDatabaseId
						}
					}
				}
			}
		';

		// Test without filter - should return all entries.
		$variables = [];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 7, $actual['data']['gfEntries']['nodes'] );

		// Test filtering by form ID.
		$variables = [ 'formIds' => [ $this->form_id ] ];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 6, $actual['data']['gfEntries']['nodes'] );
		foreach ( $actual['data']['gfEntries']['nodes'] as $node ) {
			$this->assertEquals( $this->form_id, $node['formDatabaseId'] );
		}

		// Test filtering by other form ID.
		$variables = [ 'formIds' => [ $other_form_id ] ];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 1, $actual['data']['gfEntries']['nodes'] );
		$this->assertEquals( $other_form_id, $actual['data']['gfEntries']['nodes'][0]['formDatabaseId'] );

		// Cleanup.
		$this->factory->entry->delete( $other_entry_id );
		$this->factory->form->delete( $other_form_id );
	}

	/**
	 * Tests `gfEntries` with `isRead` connection arg.
	 */
	public function testEntriesQueryWithIsReadFilter(): void {
		wp_set_current_user( $this->admin->ID );

		// Mark 2 entries as read.
		\GFAPI::update_entry_property( $this->entry_ids[0], 'is_read', 1 );
		\GFAPI::update_entry_property( $this->entry_ids[1], 'is_read', 1 );

		$query = '
			query testIsReadFilter( $isRead: Boolean ) {
				gfEntries( where: { isRead: $isRead } ) {
					nodes {
						... on GfSubmittedEntry {
							databaseId
							isRead
						}
					}
				}
			}
		';

		// Test without filter - should return all entries.
		$variables = [];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 6, $actual['data']['gfEntries']['nodes'] );

		// Test filtering for read entries.
		$variables = [ 'isRead' => true ];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 2, $actual['data']['gfEntries']['nodes'] );
		foreach ( $actual['data']['gfEntries']['nodes'] as $node ) {
			$this->assertTrue( $node['isRead'] );
		}

		// Test filtering for unread entries.
		$variables = [ 'isRead' => false ];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 4, $actual['data']['gfEntries']['nodes'] );
		foreach ( $actual['data']['gfEntries']['nodes'] as $node ) {
			$this->assertFalse( $node['isRead'] );
		}
	}

	/**
	 * Tests `gfEntries` with `isStarred` connection arg.
	 */
	public function testEntriesQueryWithIsStarredFilter(): void {
		wp_set_current_user( $this->admin->ID );

		// Mark 3 entries as starred.
		\GFAPI::update_entry_property( $this->entry_ids[0], 'is_starred', 1 );
		\GFAPI::update_entry_property( $this->entry_ids[1], 'is_starred', 1 );
		\GFAPI::update_entry_property( $this->entry_ids[2], 'is_starred', 1 );

		$query = '
			query testIsStarredFilter( $isStarred: Boolean ) {
				gfEntries( where: { isStarred: $isStarred } ) {
					nodes {
						... on GfSubmittedEntry {
							databaseId
							isStarred
						}
					}
				}
			}
		';

		// Test without filter - should return all entries.
		$variables = [];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 6, $actual['data']['gfEntries']['nodes'] );

		// Test filtering for starred entries.
		$variables = [ 'isStarred' => true ];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 3, $actual['data']['gfEntries']['nodes'] );
		foreach ( $actual['data']['gfEntries']['nodes'] as $node ) {
			$this->assertTrue( $node['isStarred'] );
		}

		// Test filtering for unstarred entries.
		$variables = [ 'isStarred' => false ];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 3, $actual['data']['gfEntries']['nodes'] );
		foreach ( $actual['data']['gfEntries']['nodes'] as $node ) {
			$this->assertFalse( $node['isStarred'] );
		}
	}

	/**
	 * Tests `gfEntries` with `dateFilters` connection arg.
	 */
	public function testEntriesQueryWithDateFilters(): void {
		wp_set_current_user( $this->admin->ID );

		// Get the date of the first entry.
		$first_entry = \GFAPI::get_entry( $this->entry_ids[0] );
		$entry_date  = $first_entry['date_created']; // Format: Y-m-d H:i:s.

		$query = '
			query testDateFilters( $startDate: String, $endDate: String ) {
				gfEntries( where: { dateFilters: { startDate: $startDate, endDate: $endDate } } ) {
					nodes {
						... on GfSubmittedEntry {
							databaseId
							dateCreated
						}
					}
				}
			}
		';

		// Test without filter - should return all entries.
		$variables = [];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 6, $actual['data']['gfEntries']['nodes'] );

		// Test filtering with start date (tomorrow relative to the first entry - should return 0 entries).
		$tomorrow  = gmdate( 'Y-m-d H:i:s', strtotime( $entry_date . ' +1 day' ) );
		$variables = [ 'startDate' => $tomorrow ];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 0, $actual['data']['gfEntries']['nodes'] );

		// Test filtering with end date (yesterday relative to the first entry - should return 0 entries).
		$yesterday = gmdate( 'Y-m-d H:i:s', strtotime( $entry_date . ' -1 day' ) );
		$variables = [ 'endDate' => $yesterday ];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 0, $actual['data']['gfEntries']['nodes'] );

		// Test filtering with start date in the past relative to the first entry - should return all entries.
		$past_date = gmdate( 'Y-m-d H:i:s', strtotime( $entry_date . ' -1 week' ) );
		$variables = [ 'startDate' => $past_date ];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 6, $actual['data']['gfEntries']['nodes'] );
	}

	/**
	 * Tests `gfEntries` with `fieldFilters` connection arg.
	 */
	public function testEntriesQueryWithFieldFilters(): void {
		wp_set_current_user( $this->admin->ID );

		$field_id = (string) $this->fields[0]['id'];

		$query = '
			query testFieldFilters( $fieldFilters: [EntriesFieldFiltersInput] ) {
				gfEntries( where: { fieldFilters: $fieldFilters } ) {
					nodes {
						... on GfSubmittedEntry {
							databaseId
						}
					}
				}
			}
		';

		// Test without filter - should return all entries.
		$variables = [];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 6, $actual['data']['gfEntries']['nodes'] );

		// Test filtering by field value (contains).
		$variables = [
			'fieldFilters' => [
				[
					'key'          => $field_id,
					'operator'     => 'CONTAINS',
					'stringValues' => [ 'default Text' ],
				],
			],
		];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 6, $actual['data']['gfEntries']['nodes'] );

		// Test filtering by field value (not contains).
		$variables = [
			'fieldFilters' => [
				[
					'key'          => $field_id,
					'operator'     => 'IS_NOT',
					'stringValues' => [ 'This is a default Text entry.' ],
				],
			],
		];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 0, $actual['data']['gfEntries']['nodes'] );

		// Test filtering by field value (like). `%de` also looks like a URL-encoded character.
		\GFAPI::update_entry_field( $this->entry_ids[0], $field_id, 'Another value' );

		$variables = [
			'fieldFilters' => [
				[
					'key'          => $field_id,
					'operator'     => 'LIKE',
					'stringValues' => [ '%default Text%' ],
				],
			],
		];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 5, $actual['data']['gfEntries']['nodes'] );

		// Test filtering by field value (not like).
		$variables['fieldFilters'][0]['operator'] = 'NOT_LIKE';

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( [ $this->entry_ids[0] ], array_column( $actual['data']['gfEntries']['nodes'], 'databaseId' ) );
	}

	/**
	 * Tests `fieldFilters` on Number fields, which are compared numerically.
	 */
	public function testEntriesQueryWithNumberFieldFilters(): void {
		$helper  = $this->tester->getPropertyHelper( 'NumberField' );
		$field   = $this->factory->field->create( $helper->values );
		$form_id = $this->factory->form->create(
			array_merge(
				[ 'fields' => [ $field ] ],
				$this->tester->getFormDefaultArgs()
			)
		);

		$entry_ids = [];
		foreach ( [ 2, 10, 30, 40 ] as $value ) {
			$entry_ids[ $value ] = $this->factory->entry->create(
				[
					'form_id'    => $form_id,
					'created_by' => $this->admin->ID,
					$field['id'] => $value,
				]
			);
		}

		// Trashed entries should never match.
		\GFAPI::update_entry_property( $entry_ids[40], 'status', 'trash' );

		$query = '
			query testNumberFieldFilters( $formIds: [ID], $fieldFilters: [EntriesFieldFiltersInput], $mode: FieldFiltersModeEnum ) {
				gfEntries( where: { formIds: $formIds, fieldFilters: $fieldFilters, fieldFiltersMode: $mode } ) {
					nodes {
						... on GfSubmittedEntry {
							databaseId
						}
					}
				}
			}
		';

		$number_filter = static fn ( string $operator, array $values ) => [
			'key'       => (string) $field['id'],
			'operator'  => $operator,
			'intValues' => $values,
		];
		$first_entry   = [
			'key'       => 'id',
			'intValues' => [ $entry_ids[2] ],
		];

		// The comparison operators would match different entries if the values were compared as text.
		$cases = [
			'GREATER_THAN'          => [ [ $number_filter( 'GREATER_THAN', [ 9 ] ) ], 'ALL', [ 10, 30 ] ],
			'GREATER_THAN_OR_EQUAL' => [ [ $number_filter( 'GREATER_THAN_OR_EQUAL', [ 10 ] ) ], 'ALL', [ 10, 30 ] ],
			'LESS_THAN'             => [ [ $number_filter( 'LESS_THAN', [ 9 ] ) ], 'ALL', [ 2 ] ],
			'LESS_THAN_OR_EQUAL'    => [ [ $number_filter( 'LESS_THAN_OR_EQUAL', [ 10 ] ) ], 'ALL', [ 2, 10 ] ],
			'IN'                    => [ [ $number_filter( 'IN', [ 10, 40 ] ) ], 'ALL', [ 10 ] ],
			'NOT_IN'                => [ [ $number_filter( 'NOT_IN', [ 10, 40 ] ) ], 'ALL', [ 2, 30 ] ],
			'IN and another filter' => [ [ $number_filter( 'IN', [ 10, 40 ] ), $first_entry ], 'ALL', [] ],
			'IN or another filter'  => [ [ $number_filter( 'IN', [ 10, 40 ] ), $first_entry ], 'ANY', [ 2, 10 ] ],
		];

		foreach ( $cases as $label => [ $field_filters, $mode, $expected ] ) {
			$variables = [
				'formIds'      => [ $form_id ],
				'fieldFilters' => $field_filters,
				'mode'         => $mode,
			];

			$actual = $this->graphql( compact( 'query', 'variables' ) );

			$this->assertArrayNotHasKey( 'errors', $actual, $label );

			$matches = array_column( $actual['data']['gfEntries']['nodes'], 'databaseId' );
			$this->assertSame( $expected, array_keys( array_intersect( $entry_ids, $matches ) ), $label );
		}

		// Comparison operators only accept a single value.
		$variables = [
			'formIds'      => [ $form_id ],
			'fieldFilters' => [ $number_filter( 'GREATER_THAN', [ 1, 2 ] ) ],
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayHasKey( 'errors', $actual );
		$this->assertStringContainsString( 'requires passing only a single value', $actual['errors'][0]['message'] );

		$this->factory->entry->delete( $entry_ids );
		$this->factory->form->delete( $form_id );
	}

	/**
	 * Tests `GfForm.entries` with the `statusIn` connection arg.
	 */
	public function testFormEntriesWithStatusInFilter(): void {
		\GFAPI::update_entry_property( $this->entry_ids[0], 'status', 'trash' );
		\GFAPI::update_entry_property( $this->entry_ids[1], 'status', 'spam' );

		$actual = $this->graphql(
			[
				'query'     => '
					query( $id: ID! ) {
						gfForm( id: $id, idType: DATABASE_ID ) {
							entries( where: { statusIn: [ SPAM, TRASH ] } ) {
								count
							}
						}
					}
				',
				'variables' => [ 'id' => $this->form_id ],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( 2, $actual['data']['gfForm']['entries']['count'] );
	}

	/**
	 * Tests `gfEntries` with the `statusIn` connection arg.
	 */
	public function testEntriesQueryWithStatusInFilter(): void {
		wp_set_current_user( $this->admin->ID );

		\GFAPI::update_entry_property( $this->entry_ids[0], 'status', 'trash' );
		\GFAPI::update_entry_property( $this->entry_ids[1], 'status', 'spam' );

		$query = '
			query testStatusInFilter( $status: EntryStatusEnum, $statusIn: [EntryStatusEnum!] ) {
				gfEntries( where: { status: $status, statusIn: $statusIn } ) {
					nodes {
						... on GfSubmittedEntry {
							databaseId
						}
					}
				}
			}
		';

		$cases = [
			'trash and spam'   => [ [ 'statusIn' => [ 'TRASH', 'SPAM' ] ], 2 ],
			'single status'    => [ [ 'statusIn' => [ 'SPAM' ] ], 1 ],
			'active and trash' => [ [ 'statusIn' => [ 'ACTIVE', 'TRASH' ] ], 5 ],
			'includes ALL'     => [ [ 'statusIn' => [ 'SPAM', 'ALL' ] ], 6 ],
			'takes precedence' => [
				[
					'status'   => 'ACTIVE',
					'statusIn' => [ 'TRASH' ],
				],
				1,
			],
			'empty falls back' => [ [ 'statusIn' => [] ], 4 ],
		];

		foreach ( $cases as $label => [ $variables, $expected ] ) {
			$actual = $this->graphql( compact( 'query', 'variables' ) );

			$this->assertArrayNotHasKey( 'errors', $actual, $label );
			$this->assertCount( $expected, $actual['data']['gfEntries']['nodes'], $label );
		}
	}

	/**
	 * Tests `gfEntries` with `orderby` connection arg.
	 */
	public function testEntriesQueryWithOrderby(): void {
		wp_set_current_user( $this->admin->ID );

		$query = '
			query testOrderby( $orderby: EntriesConnectionOrderbyInput ) {
				gfEntries( where: { orderby: $orderby } ) {
					nodes {
						... on GfSubmittedEntry {
							databaseId
						}
					}
				}
			}
		';

		// Test without orderby - should return entries in default order.
		$variables = [];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 6, $actual['data']['gfEntries']['nodes'] );

		// Test ordering by date_created ascending.
		$variables = [
			'orderby' => [
				'field' => 'date_created',
				'order' => 'ASC',
			],
		];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 6, $actual['data']['gfEntries']['nodes'] );
		// First entry should be the first created.
		$this->assertEquals( $this->entry_ids[0], $actual['data']['gfEntries']['nodes'][0]['databaseId'] );

		// Test ordering by date_created descending.
		$variables = [
			'orderby' => [
				'field' => 'date_created',
				'order' => 'DESC',
			],
		];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 6, $actual['data']['gfEntries']['nodes'] );
		// First entry should be the last created.
		$this->assertEquals( $this->entry_ids[5], $actual['data']['gfEntries']['nodes'][0]['databaseId'] );
	}

	/**
	 * Tests `gfSubmittedEntries` with combined connection args.
	 */
	public function testSubmittedEntriesQueryWithCombinedFilters(): void {
		wp_set_current_user( $this->admin->ID );

		// Mark 1 entry as read and starred.
		\GFAPI::update_entry_property( $this->entry_ids[0], 'is_read', 1 );
		\GFAPI::update_entry_property( $this->entry_ids[0], 'is_starred', 1 );

		$query = '
			query testCombinedFilters( $formIds: [ID], $isRead: Boolean, $isStarred: Boolean ) {
				gfSubmittedEntries( where: { formIds: $formIds, isRead: $isRead, isStarred: $isStarred } ) {
					nodes {
						databaseId
						isRead
						isStarred
					}
				}
			}
		';

		// Test filtering for read AND starred entries.
		$variables = [
			'formIds'   => [ $this->form_id ],
			'isRead'    => true,
			'isStarred' => true,
		];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 1, $actual['data']['gfSubmittedEntries']['nodes'] );
		$this->assertTrue( $actual['data']['gfSubmittedEntries']['nodes'][0]['isRead'] );
		$this->assertTrue( $actual['data']['gfSubmittedEntries']['nodes'][0]['isStarred'] );
	}

	/**
	 * Tests that `orderby` sorts by the field, instead of by the entry ID.
	 */
	public function testEntriesQueryWithOrderbyField(): void {
		wp_set_current_user( $this->admin->ID );

		$field_id = $this->fields[0]['id'];

		// Pairs of entries have the same value, and the values are in the opposite order of the IDs.
		foreach ( $this->entry_ids as $index => $entry_id ) {
			\GFAPI::update_entry_field( $entry_id, $field_id, (string) ( 9 - intdiv( $index, 2 ) ) );
			\GFAPI::update_entry_property( $entry_id, 'date_created', sprintf( '2020-01-0%d 00:00:00', 9 - intdiv( $index, 2 ) ) );
		}

		$query = '
			query testOrderby( $formIds: [ID], $orderby: EntriesConnectionOrderbyInput, $last: Int ) {
				gfSubmittedEntries( last: $last, where: { formIds: $formIds, orderby: $orderby } ) {
					nodes { databaseId }
				}
			}
		';

		[ $a, $b, $c, $d, $e, $f ] = $this->entry_ids;
		$ascending                 = [ $e, $f, $c, $d, $a, $b ];

		foreach ( [ 'date_created', (string) $field_id ] as $field ) {
			foreach ( [ 'ASC', 'DESC' ] as $order ) {
				$expected = 'ASC' === $order ? $ascending : array_reverse( $ascending );

				$variables = [
					'formIds' => [ $this->form_id ],
					'orderby' => compact( 'field', 'order' ),
				];

				$actual = $this->graphql( compact( 'query', 'variables' ) );
				$this->assertEquals( $expected, array_column( $actual['data']['gfSubmittedEntries']['nodes'], 'databaseId' ) );

				$variables['last'] = 2;
				$actual            = $this->graphql( compact( 'query', 'variables' ) );
				$this->assertEquals( array_slice( $expected, -2 ), array_column( $actual['data']['gfSubmittedEntries']['nodes'], 'databaseId' ) );
			}
		}
	}

	/**
	 * Tests that `fieldFiltersMode: ANY` only applies to the field filters.
	 */
	public function testIsReadWithAnyFieldFilter(): void {
		wp_set_current_user( $this->admin->ID );

		$field_id = $this->fields[0]['id'];

		\GFAPI::update_entry_field( $this->entry_ids[0], $field_id, 'one' );
		\GFAPI::update_entry_field( $this->entry_ids[1], $field_id, 'two' );
		\GFAPI::update_entry_property( $this->entry_ids[1], 'is_read', 1 );
		\GFAPI::update_entry_property( $this->entry_ids[2], 'is_read', 1 );

		$query = '
			query( $where: RootQueryToGfEntryConnectionWhereArgs ) {
				gfEntries( where: $where ) {
					nodes { ... on GfSubmittedEntry { databaseId } }
				}
			}
		';

		$variables = [
			'where' => [
				'formIds'          => [ $this->form_id ],
				'isRead'           => true,
				'fieldFiltersMode' => 'ANY',
				'fieldFilters'     => [
					[
						'key'          => (string) $field_id,
						'operator'     => 'IS',
						'stringValues' => [ 'one' ],
					],
					[
						'key'          => (string) $field_id,
						'operator'     => 'IS',
						'stringValues' => [ 'two' ],
					],
				],
			],
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEquals( [ $this->entry_ids[1] ], array_column( $actual['data']['gfEntries']['nodes'], 'databaseId' ) );
	}

	/**
	 * Tests that unsupported entry types return an error, instead of submitted entries.
	 */
	public function testUnsupportedEntryType(): void {
		wp_set_current_user( $this->admin->ID );

		$query = 'query( $type: EntryTypeEnum ) { gfEntries( where: { entryType: $type } ) { nodes { id } } }';

		$variables = [ 'type' => 'DRAFT' ];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );
		$this->assertSame( 'Only lists of `SUBMITTED` entries may currently be queried.', $actual['errors'][0]['message'] );

		$variables = [ 'type' => 'SUBMITTED' ];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );
		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 6, $actual['data']['gfEntries']['nodes'] );
	}
}
