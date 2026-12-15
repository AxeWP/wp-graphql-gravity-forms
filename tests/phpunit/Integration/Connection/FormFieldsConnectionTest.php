<?php
/**
 * Test GraphQL FormFieldConnection Queries.
 *
 * @package Tests\WPGraphQL\GF\Integration\Connection
 */

namespace Tests\WPGraphQL\GF\Integration\Connection;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\Helper\GFHelpers\GFHelpers;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Connection\FormFieldsConnection;
use WPGraphQL\GF\Data\Connection\FormFieldsConnectionResolver;
use WPGraphQL\GF\Data\Factory;
use WPGraphQL\GF\Registry\FormFieldRegistry;
use WPGraphQL\GF\Type\Enum\FormFieldTypeEnum;
use WPGraphQL\GF\Type\WPObject\FormField\FormFields;
use WPGraphQL\GF\Utils\Utils;

/**
 * Class - FormFieldsConnectionTest
 */
#[CoversClass( Factory::class )]
#[CoversClass( FormFieldRegistry::class )]
#[CoversClass( FormFields::class )]
#[CoversClass( FormFieldsConnection::class )]
#[CoversClass( FormFieldsConnectionResolver::class )]
#[CoversClass( FormFieldTypeEnum::class )]
#[CoversClass( Utils::class )]
class FormFieldsConnectionTest extends GFGraphQLTestCase {
	private $form_id;
	private $fields;

	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		parent::setUp();

		wp_set_current_user( $this->admin->ID );

		$this->fields  = $this->generate_fields( 6 );
		$this->form_id = $this->factory->form->create(
			array_merge(
				[ 'fields' => $this->fields ],
				$this->tester->getFormDefaultArgs()
			)
		);
	}

	private function generate_fields( int $count = 1 ): array {
		$fields = [];

		for ( $i = 0; $i < $count; $i++ ) {
			// Fields should cycle between text, number, and radio fields.
			$property_helper_type = '';

			switch ( $i % 3 ) {
				case 1:
					$property_helper_type = 'NumberField';
					break;
				case 2:
					$property_helper_type = 'RadioField';
					break;
				case 0:
				default:
					$property_helper_type = 'TextField';
					break;
			}

			$fields[] = $this->factory->field->create(
				array_merge(
					$this->tester->getPropertyHelper( $property_helper_type )->values,
					[
						'id'         => $i + 1,
						'adminLabel' => lcfirst( $property_helper_type ),
					]
				)
			);
		}

		return $fields;
	}

	public function getQuery(): string {
		return '
			query FormFields($formId: ID!, $first: Int, $last: Int, $after: String, $before: String, $where: GfFormToFormFieldConnectionWhereArgs) {
				gfForm(id: $formId, idType: DATABASE_ID) {
					formFields(
						first: $first
						last: $last
						after: $after
						before: $before
						where: $where
					) {
						pageInfo {
							hasNextPage
							hasPreviousPage
							startCursor
							endCursor
						}
						edges {
							cursor
							node {
								id
								databaseId
							}
						}
						nodes {
							id
							databaseId
							type
							... on GfFieldWithAdminLabelSetting {
								adminLabel
							}
						}
					}
				}
			}
		';
	}

	public function testForwardPagination(): void {
		$query = $this->getQuery();

		$form     = \GFAPI::get_form( $this->form_id );
		$wp_query = $form['fields'];

		/**
		 * Test the first two results.
		 */

		// Set the variables to use in the GraphQL query.
		$variables = [
			'formId' => $this->form_id,
			'first'  => 2,
		];

		// Run the GraphQL Query.
		$expected = array_slice( $wp_query, 0, 2, false );
		$actual   = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertValidPagination( $expected, $actual );
		$this->assertEquals( false, $actual['data']['gfForm']['formFields']['pageInfo']['hasPreviousPage'] );
		$this->assertEquals( true, $actual['data']['gfForm']['formFields']['pageInfo']['hasNextPage'] );

		/**
		 * Test with empty offset.
		 */
		$variables['after'] = '';
		$expected           = $actual;

		$actual = $this->graphql( compact( 'query', 'variables' ) );
		$this->assertEqualSets( $expected, $actual );

		/**
		 * Test the next two results.
		 */

		// Set the variables to use in the GraphQL query.
		$variables['after'] = $actual['data']['gfForm']['formFields']['pageInfo']['endCursor'];

		// Run the GraphQL Query.
		$expected = array_slice( $wp_query, 2, 2, false );
		$actual   = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertValidPagination( $expected, $actual );
		$this->assertEquals( true, $actual['data']['gfForm']['formFields']['pageInfo']['hasPreviousPage'] );
		$this->assertEquals( true, $actual['data']['gfForm']['formFields']['pageInfo']['hasNextPage'] );

		/**
		 * Test the last two results.
		 */

		// Set the variables to use in the GraphQL query.
		$variables['after'] = $actual['data']['gfForm']['formFields']['pageInfo']['endCursor'];

		// Run the GraphQL Query.
		$expected = array_slice( $wp_query, 4, 2, false );
		$actual   = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertValidPagination( $expected, $actual );
		$this->assertEquals( true, $actual['data']['gfForm']['formFields']['pageInfo']['hasPreviousPage'] );
		$this->assertEquals( false, $actual['data']['gfForm']['formFields']['pageInfo']['hasNextPage'] );

		/**
		 * Test the last two results are equal to `last:2`.
		 */
		$variables = [
			'formId' => $this->form_id,
			'last'   => 2,
		];
		$expected  = $actual;

		$actual = $this->graphql( compact( 'query', 'variables' ) );
		$this->assertEqualSets( $expected, $actual );
	}

	public function testBackwardPagination() {
		$query = $this->getQuery();

		$form     = \GFAPI::get_form( $this->form_id );
		$wp_query = $form['fields'];
		$wp_query = array_reverse( $wp_query );

		/**
		 * Test the first two results.
		 */

		// Set the variables to use in the GraphQL query.
		$variables = [
			'formId' => $this->form_id,
			'last'   => 2,
		];

		// Run the GraphQL Query.
		$expected = array_slice( $wp_query, 0, 2, false );
		$expected = array_reverse( $expected );

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertValidPagination( $expected, $actual );
		$this->assertEquals( true, $actual['data']['gfForm']['formFields']['pageInfo']['hasPreviousPage'] );
		$this->assertEquals( false, $actual['data']['gfForm']['formFields']['pageInfo']['hasNextPage'] );

		/**
		 * Test with empty offset.
		 */
		$variables['before'] = '';
		$expected            = $actual;

		$actual = $this->graphql( compact( 'query', 'variables' ) );
		$this->assertEqualSets( $expected, $actual );

		/**
		 * Test the next two results.
		 */

		// Set the variables to use in the GraphQL query.
		$variables['before'] = $actual['data']['gfForm']['formFields']['pageInfo']['startCursor'];

		// Run the GraphQL Query.
		$expected = array_slice( $wp_query, 2, 2, false );
		$expected = array_reverse( $expected );

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertValidPagination( $expected, $actual );
		$this->assertEquals( true, $actual['data']['gfForm']['formFields']['pageInfo']['hasPreviousPage'] );
		$this->assertEquals( true, $actual['data']['gfForm']['formFields']['pageInfo']['hasNextPage'] );

		/**
		 * Test the last two results.
		 */

		// Set the variables to use in the GraphQL query.
		$variables['before'] = $actual['data']['gfForm']['formFields']['pageInfo']['startCursor'];

		// Run the GraphQL Query.
		$expected = array_slice( $wp_query, 4, 2, false );
		$expected = array_reverse( $expected );

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertValidPagination( $expected, $actual );
		$this->assertEquals( false, $actual['data']['gfForm']['formFields']['pageInfo']['hasPreviousPage'] );
		$this->assertEquals( true, $actual['data']['gfForm']['formFields']['pageInfo']['hasNextPage'] );

		/**
		 * Test the first two results are equal to `first:2`.
		 */
		$variables = [
			'formId' => $this->form_id,
			'first'  => 2,
		];
		$expected  = $actual;

		$actual = $this->graphql( compact( 'query', 'variables' ) );
		$this->assertEqualSets( $expected, $actual );
	}

	/**
	 * Tests that unsupported fields are skipped, without affecting the fields around them.
	 *
	 * @param array<string,mixed> $field           The unsupported field.
	 * @param string[]            $ignored_types   Additional field types to ignore.
	 * @param ?string             $expected_filter The filter the debug message should suggest, if any.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'unsupportedFieldProvider' )]
	public function testUnsupportedFields( array $field, array $ignored_types, ?string $expected_filter ): void {
		add_filter( 'graphql_gf_ignored_field_types', static fn ( array $types ): array => array_merge( $types, $ignored_types ) );

		// Place the unsupported field between the supported ones.
		$form           = \GFAPI::get_form( $this->form_id );
		$form['fields'] = [
			$this->fields[0],
			\GF_Fields::create( $field + [ 'id' => 10 ] ),
			$this->fields[1],
			$this->fields[2],
		];
		$this->assertTrue( \GFAPI::update_form( $form ) );

		$query  = $this->getQuery();
		$actual = $this->graphql(
			[
				'query'     => $query,
				'variables' => [ 'formId' => $this->form_id ],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( [ 1, 2, 3 ], array_column( $actual['data']['gfForm']['formFields']['nodes'], 'databaseId' ) );

		// The skipped field should be explained.
		$debug_messages = wp_json_encode( array_column( $actual['extensions']['debug'] ?? [], 'message' ) );

		$this->assertStringContainsString( 'Form field 10 was skipped', $debug_messages );
		$this->assertStringContainsString( $field['type'], $debug_messages );

		foreach ( [ 'graphql_gf_ignored_field_types', 'graphql_gf_form_field_child_types' ] as $filter ) {
			if ( $filter === $expected_filter ) {
				$this->assertStringContainsString( $filter, $debug_messages );
			} else {
				$this->assertStringNotContainsString( $filter, $debug_messages );
			}
		}

		// Paginate across the skipped field.
		$variables = [
			'formId' => $this->form_id,
			'first'  => 2,
		];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( [ 1, 2 ], array_column( $actual['data']['gfForm']['formFields']['nodes'], 'databaseId' ) );
		$this->assertTrue( $actual['data']['gfForm']['formFields']['pageInfo']['hasNextPage'] );

		$variables['after'] = $actual['data']['gfForm']['formFields']['pageInfo']['endCursor'];
		$actual             = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( [ 3 ], array_column( $actual['data']['gfForm']['formFields']['nodes'], 'databaseId' ) );
		$this->assertFalse( $actual['data']['gfForm']['formFields']['pageInfo']['hasNextPage'] );
	}

	/**
	 * Data provider for testUnsupportedFields().
	 *
	 * @return array<string,array{array<string,mixed>,string[],?string}>
	 */
	public static function unsupportedFieldProvider(): array {
		return [
			'ignored by default'             => [
				[
					'type'   => 'repeater',
					'label'  => 'Attendees',
					'fields' => [
						[
							'id'    => 11,
							'type'  => 'text',
							'label' => 'Name',
						],
					],
				],
				[],
				'graphql_gf_ignored_field_types',
			],
			'ignored by a filter'            => [
				[
					'type'  => 'website',
					'label' => 'Website',
				],
				[ 'website' ],
				'graphql_gf_ignored_field_types',
			],
			'from a deactivated addon'       => [
				[
					'type'  => 'my_addon_field',
					'label' => 'Add-on field',
				],
				[],
				null,
			],
			'unsupported custom field input' => [
				[
					'type'      => 'post_custom_field',
					'inputType' => 'consent',
					'label'     => 'Custom field',
				],
				[],
				'graphql_gf_form_field_child_types',
			],
			'unsupported product input'      => [
				[
					'type'      => 'product',
					'inputType' => 'my_addon_input',
					'label'     => 'Product',
				],
				[],
				'graphql_gf_form_field_child_types',
			],
		];
	}

	public function testIdsWhereArgs() {
		$form_field_id_four = $this->fields[3]->id;
		$form_field_id_five = $this->fields[4]->id;

		$query = $this->getQuery();

		$variables = [
			'formId' => $this->form_id,
			'where'  => [
				'ids' => [ $form_field_id_four, $form_field_id_five ],
			],
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertResponseIsValid( $actual );
		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 2, $actual['data']['gfForm']['formFields']['edges'] );
		$this->assertEquals( $form_field_id_four, $actual['data']['gfForm']['formFields']['edges'][0]['node']['databaseId'] );
		$this->assertEquals( $form_field_id_five, $actual['data']['gfForm']['formFields']['edges'][1]['node']['databaseId'] );
	}

	public function testAdminLabelsWhereArgs() {
		$query = $this->getQuery();

		$variables = [
			'formId' => $this->form_id,
			'where'  => [
				'adminLabels' => [ 'numberField' ],
			],
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertResponseIsValid( $actual );
		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 2, $actual['data']['gfForm']['formFields']['edges'] );
		$this->assertEquals( 'numberField', $actual['data']['gfForm']['formFields']['nodes'][0]['adminLabel'] );

		// Test with multiple admin labels.
		$variables['where']['adminLabels'] = [ 'numberField', 'radioField' ];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertResponseIsValid( $actual );
		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 4, $actual['data']['gfForm']['formFields']['edges'] );
		$this->assertEquals( 'numberField', $actual['data']['gfForm']['formFields']['nodes'][0]['adminLabel'] );
		$this->assertEquals( 'radioField', $actual['data']['gfForm']['formFields']['nodes'][1]['adminLabel'] );
	}

	public function testFieldTypesWhereArgs() {
		$query = $this->getQuery();

		$variables = [
			'formId' => $this->form_id,
			'where'  => [
				'fieldTypes' => [ 'NUMBER' ],
			],
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertResponseIsValid( $actual );
		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 2, $actual['data']['gfForm']['formFields']['edges'] );
		$this->assertEquals( 'NUMBER', $actual['data']['gfForm']['formFields']['nodes'][0]['type'] );

		// Test with multiple admin labels.
		$variables['where']['fieldTypes'] = [ 'NUMBER', 'RADIO' ];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertResponseIsValid( $actual );
		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 4, $actual['data']['gfForm']['formFields']['edges'] );
		$this->assertEquals( 'NUMBER', $actual['data']['gfForm']['formFields']['nodes'][0]['type'] );
		$this->assertEquals( 'RADIO', $actual['data']['gfForm']['formFields']['nodes'][1]['type'] );
	}

	/**
	 * Common assertions for testing pagination.
	 *
	 * @param array $expected Expected results from GFAPI.
	 * @param array $actual Actual results from GraphQL.
	 */
	private function assertValidPagination( array $expected, array $actual ): void {
		$this->assertResponseIsValid( $actual );
		$this->assertArrayNotHasKey( 'errors', $actual );

		$this->assertArrayHasKey( 'data', $actual );

		$first_field_id  = $expected[0]['id'];
		$second_field_id = $expected[1]['id'];

		$start_cursor = $this->toRelayId( 'arrayconnection', $first_field_id );
		$end_cursor   = $this->toRelayId( 'arrayconnection', $second_field_id );

		$this->assertCount( 2, $actual['data']['gfForm']['formFields']['edges'] );
		$this->assertCount( 2, $actual['data']['gfForm']['formFields']['nodes'] );

		$this->assertEquals( $first_field_id, $actual['data']['gfForm']['formFields']['edges'][0]['node']['databaseId'] );
		$this->assertEquals( $first_field_id, $actual['data']['gfForm']['formFields']['nodes'][0]['databaseId'] );
		$this->assertEquals( $start_cursor, $actual['data']['gfForm']['formFields']['edges'][0]['cursor'] );
		$this->assertEquals( $start_cursor, $actual['data']['gfForm']['formFields']['pageInfo']['startCursor'] );

		$this->assertEquals( $second_field_id, $actual['data']['gfForm']['formFields']['edges'][1]['node']['databaseId'] );
		$this->assertEquals( $second_field_id, $actual['data']['gfForm']['formFields']['nodes'][1]['databaseId'] );
		$this->assertEquals( $end_cursor, $actual['data']['gfForm']['formFields']['edges'][1]['cursor'] );
		$this->assertEquals( $end_cursor, $actual['data']['gfForm']['formFields']['pageInfo']['endCursor'] );
	}

	private function generate_form_pages( int $count = 1 ): array {
		$fields   = [];
		$field_id = 1;

		for ( $i = 0; $i < $count; $i++ ) {
			// Fields should cycle between text, number, and radio fields.
			$property_helper_type = '';

			switch ( $i % 3 ) {
				case 1:
					$property_helper_type = 'NumberField';
					break;
				case 2:
					$property_helper_type = 'RadioField';
					break;
				case 0:
				default:
					$property_helper_type = 'TextField';
					break;
			}

			// Add the form field.
			$fields[] = $this->factory->field->create(
				array_merge(
					$this->tester->getPropertyHelper( $property_helper_type )->values,
					[
						'id'         => $field_id++,
						'pageNumber' => $i + 1,
					]
				)
			);

			// Each page ends with a page field.
			$fields[] = $this->factory->field->create(
				array_merge(
					$this->tester->getPropertyHelper( 'PageField' )->values,
					[
						'id'         => $field_id++,
						'pageNumber' => $i + 2,
					]
				)
			);
		}

		return $fields;
	}

	public function get_page_query(): string {
		return '
			query FormFields($formId: ID!, $pageNumber: Int!) {
				gfForm(id: $formId, idType: DATABASE_ID) {
					formFields(
						where: {
							pageNumber: $pageNumber
						}
					) {
						pageInfo {
							hasNextPage
							hasPreviousPage
						}
						nodes {
							id
							databaseId
							type
							pageNumber
							... on PageField {
								nextButton{
									text
								}
								previousButton{
									text
								}
							}
						}
					}
				}
			}
		';
	}

	public function testFilterByPageNumber(): void {
		$form_id = $this->factory->form->create(
			array_merge(
				[ 'fields' => $this->generate_form_pages( 3 ) ],
				$this->tester->getFormDefaultArgs()
			)
		);

		$query = $this->get_page_query();

		$form     = \GFAPI::get_form( $form_id );
		$wp_query = $form['fields'];

		/**
		 * Test that page 0 returns all fields.
		 */
		$variables = [
			'formId'     => $form_id,
			'pageNumber' => 0,
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertResponseIsValid( $actual );
		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertCount( 6, $actual['data']['gfForm']['formFields']['nodes'] );

		// Set the variables to use in the GraphQL query.
		$variables['pageNumber'] = 1;

		// Run the GraphQL Query.
		$expected = array_slice( $wp_query, 0, 2, false );
		$actual   = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertValidPageFields( $expected, $actual );

		/**
		 * Test the next two results.
		 */

		// Set the variables to use in the GraphQL query.
		$variables['pageNumber'] = 2;

		// Run the GraphQL Query.
		$expected = array_slice( $wp_query, 2, 2, false );
		$actual   = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertValidPageFields( $expected, $actual );

		/**
		 * Test the last two results.
		 */

		// Set the variables to use in the GraphQL query.
		$variables['pageNumber'] = 3;

		// Run the GraphQL Query.
		$expected = array_slice( $wp_query, 4, 2, false );
		$actual   = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertValidPageFields( $expected, $actual );
	}

	/**
	 * Common assertions for testing pagination.
	 *
	 * @param array $expected Expected results from GFAPI.
	 * @param array $actual Actual results from GraphQL.
	 */
	private function assertValidPageFields( array $expected, array $actual ): void {
		$this->assertResponseIsValid( $actual );
		$this->assertArrayNotHasKey( 'errors', $actual );

		$this->assertArrayHasKey( 'data', $actual );
		$this->assertCount( 2, $actual['data']['gfForm']['formFields']['nodes'] );

		$this->assertEquals( $expected[0]['id'], $actual['data']['gfForm']['formFields']['nodes'][0]['databaseId'] );
		$this->assertEquals( $expected[0]['pageNumber'], $actual['data']['gfForm']['formFields']['nodes'][0]['pageNumber'] );
		$this->assertEquals( $expected[1]['id'], $actual['data']['gfForm']['formFields']['nodes'][1]['databaseId'] );
		$this->assertEquals( $expected[1]['pageNumber'], $actual['data']['gfForm']['formFields']['nodes'][1]['pageNumber'] );
		$this->assertEquals( GFHelpers::get_enum_for_value( FormFieldTypeEnum::get_type_name(), $expected[1]['type'] ), $actual['data']['gfForm']['formFields']['nodes'][1]['type'] );
		$this->assertEquals( $expected[1]['nextButton']['text'], $actual['data']['gfForm']['formFields']['nodes'][1]['nextButton']['text'] );
		$this->assertEquals(
			$expected[1]['previousButton']['text'],
			$actual['data']['gfForm']['formFields']['nodes'][1]['previousButton']['text']
		);
	}
}
