<?php
/**
 * Test submitGfDraftEntry mutation .
 *
 * @package Tests\WPGraphQL\GF\Integration\Mutation
 */

namespace Tests\WPGraphQL\GF\Integration\Mutation;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Data\EntryObjectMutation;
use WPGraphQL\GF\Data\Loader\DraftEntriesLoader;
use WPGraphQL\GF\Mutation\UpdateDraftEntry;
use WPGraphQL\GF\Utils\GFUtils;

/**
 * Class - UpdateDraftEntryTest
 */
#[CoversClass( EntryObjectMutation::class )]
#[CoversClass( GFUtils::class )]
#[CoversClass( UpdateDraftEntry::class )]
class UpdateDraftEntryTest extends GFGraphQLTestCase {
	private $fields = [];
	private $form_id;
	private $draft_token;
	private $text_field_helper;
	private $client_mutation_id;

	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		parent::setUp();

		$this->text_field_helper  = $this->tester->getPropertyHelper( 'TextField' );
		$this->fields[]           = $this->factory->field->create( $this->text_field_helper->values );
		$this->form_id            = $this->factory->form->create( array_merge( [ 'fields' => $this->fields ], $this->tester->getFormDefaultArgs() ) );
		$this->draft_token        = $this->factory->draft_entry->create(
			[
				'form_id'      => $this->form_id,
				'input_values' => [
					'input_' . $this->fields[0]['id'] => 'value1',
				],
			]
		);
		$this->client_mutation_id = 'someUniqueId';
	}

	/**
	 * Tests `updateGfDraft
	 */
	public function testUpdateGfDraftEntry(): void {
		$query   = $this->update_mutation();
		$user_id = $this->factory()->user->create();

		$variables = [
			'id'          => $this->draft_token,
			'idType'      => 'RESUME_TOKEN',
			'entryMeta'   => [
				'createdById' => $user_id,
				'ip'          => '192.168.0.2',
				'sourceUrl'   => 'https://example.com/form',
				'userAgent'   => 'Mozilla/5.0 (Linux; Android 7.0; SM-G892A Build/NRD90M; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/60.0.3112.107 Mobile Safari/537.36',
			],
			'fieldValues' => [
				[
					'id'    => $this->fields[0]['id'],
					'value' => 'value2',
				],
			],
		];

		// Guests can't assign the draft to another user.
		$response = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayHasKey( 'errors', $response );

		// Users can assign it to themselves.
		wp_set_current_user( $user_id );
		$response = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $response, 'Update draft has errors.' );
		$this->assertEquals( $this->toRelayId( DraftEntriesLoader::$name, $this->draft_token ), $response['data']['updateGfDraftEntry']['draftEntry']['id'], 'IDs  dont match' );
		$this->assertEquals( $this->draft_token, $response['data']['updateGfDraftEntry']['draftEntry']['resumeToken'], 'DatabaseIds  dont match' );

		$this->assertEquals( $variables['entryMeta']['createdById'], $response['data']['updateGfDraftEntry']['draftEntry']['createdByDatabaseId'], 'Created by doesnt match' );
		$this->assertEquals( $variables['entryMeta']['ip'], $response['data']['updateGfDraftEntry']['draftEntry']['ip'], 'Resume tokens dont match' );
		$this->assertEquals( $variables['entryMeta']['sourceUrl'], $response['data']['updateGfDraftEntry']['draftEntry']['sourceUrl'], 'Source urls dont match' );
		$this->assertEquals( $variables['entryMeta']['userAgent'], $response['data']['updateGfDraftEntry']['draftEntry']['userAgent'], 'User agent doesnt match' );

		$this->assertEquals( GFUtils::get_resume_url( $this->draft_token, $variables['entryMeta']['sourceUrl'] ), $response['data']['updateGfDraftEntry']['resumeUrl'], 'Field values dont match' );
		$this->assertEquals( $variables['fieldValues'][0]['value'], $response['data']['updateGfDraftEntry']['draftEntry']['formFields']['nodes'][0]['value'], 'Field values dont match' );
	}

	/**
	 * Tests that the entry meta is sanitized, and invalid IP addresses are ignored.
	 */
	public function testUpdateDraftEntrySanitizesMeta(): void {
		$ip = GFUtils::get_draft_submission( $this->draft_token )['partial_entry']['ip'];

		$response = $this->graphql(
			[
				'query'     => $this->update_mutation(),
				'variables' => [
					'id'        => $this->draft_token,
					'idType'    => 'RESUME_TOKEN',
					'entryMeta' => [
						'ip'        => 'not-an-ip',
						'sourceUrl' => 'javascript:alert(1)',
						'userAgent' => '<script>alert(1)</script>Agent',
					],
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $response );

		$partial_entry = GFUtils::get_draft_submission( $this->draft_token )['partial_entry'];
		$this->assertSame( [ $ip, '', 'Agent' ], [ $partial_entry['ip'], $partial_entry['source_url'], $partial_entry['user_agent'] ] );
	}

	public function update_mutation(): string {
		return '
			mutation updateGfDraftEntry (
				$id: ID!,
				$entryMeta: UpdateDraftEntryMetaInput
				$idType: DraftEntryIdTypeEnum
				$fieldValues: [FormFieldValuesInput]
			) {
				updateGfDraftEntry (
					input: {
						id: $id
						idType: $idType
						entryMeta: $entryMeta
						fieldValues: $fieldValues
					}
				) {
					draftEntry {
						createdByDatabaseId
						id
						ip
						resumeToken
						sourceUrl
						userAgent
						formFields {
							nodes {
								... on TextField {
									value
								}
							}
						}
					}
					resumeUrl
				}
			}
		';
	}

	/**
	 * Tests that updating a draft saved by Gravity Forms saves the submitted values the way Gravity Forms does, keeps the values of the other fields, and can be submitted.
	 */
	public function testUpdateGravityFormsDraft(): void {
		$form_id = $this->create_form(
			[
				'fields' => [
					[
						'id'   => 1,
						'type' => 'text',
					],
					[
						'id'                => 2,
						'type'              => 'radio',
						'enableOtherChoice' => true,
						'validateState'     => true,
						'choices'           => [
							[
								'text'  => 'First',
								'value' => 'first',
							],
						],
					],
				],
			]
		);
		$token   = $this->factory->draft_entry->create(
			[
				'form_id'      => $form_id,
				'input_values' => [ 'input_1' => 'Saved' ],
			]
		);

		wp_set_current_user( $this->admin->ID );
		$actual = $this->graphql(
			[
				'query'     => 'mutation( $input: UpdateGfDraftEntryInput! ) { updateGfDraftEntry( input: $input ) { errors { message } } }',
				'variables' => [
					'input' => [
						'id'          => $token,
						'idType'      => 'RESUME_TOKEN',
						'fieldValues' => [
							[
								'id'    => 2,
								'value' => 'Other text',
							],
						],
					],
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );

		$submission = GFUtils::get_draft_submission( $token );
		$this->assertSame( 'Saved', $submission['submitted_values'][1] );
		$this->assertSame( 'Other text', $submission['submitted_values'][2] );
		$this->assertSame( [], $submission['field_values'] );

		$actual = $this->graphql(
			[
				'query'     => 'mutation( $input: SubmitGfDraftEntryInput! ) { submitGfDraftEntry( input: $input ) { entry { databaseId } errors { message } } }',
				'variables' => [
					'input' => [
						'id'     => $token,
						'idType' => 'RESUME_TOKEN',
					],
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );

		$entry = \GFAPI::get_entry( $actual['data']['submitGfDraftEntry']['entry']['databaseId'] );
		$this->assertSame( [ 'Saved', 'Other text' ], [ $entry[1], $entry[2] ] );
	}

	/**
	 * Tests that updated draft values are stored the way Gravity Forms saves them.
	 */
	public function testUpdateDraftStoresPreparedValues(): void {
		$form_id = $this->create_form(
			[
				'fields' => [
					[
						'id'                   => 1,
						'type'                 => 'post_category',
						'inputType'            => 'select',
						'label'                => 'Category',
						'displayAllCategories' => true,
					],
					[
						'id'            => 2,
						'type'          => 'consent',
						'label'         => 'Consent',
						'checkboxLabel' => 'I agree',
						'inputs'        => [
							[
								'id'    => '2.1',
								'label' => 'Consent',
							],
							[
								'id'    => '2.2',
								'label' => 'Text',
							],
							[
								'id'    => '2.3',
								'label' => 'Description',
							],
						],
					],
					[
						'id'    => 3,
						'type'  => 'total',
						'label' => 'Total',
					],
					[
						'id'        => 4,
						'type'      => 'product',
						'inputType' => 'singleproduct',
						'label'     => 'Product',
						'basePrice' => '$10.00',
						'inputs'    => [
							[
								'id'    => '4.1',
								'label' => 'Name',
							],
							[
								'id'    => '4.2',
								'label' => 'Price',
							],
							[
								'id'    => '4.3',
								'label' => 'Quantity',
							],
						],
					],
					[
						'id'    => 5,
						'type'  => 'password',
						'label' => 'Password',
					],
				],
			]
		);
		$token   = $this->factory->draft_entry->create( [ 'form_id' => $form_id ] );

		wp_set_current_user( $this->admin->ID );
		$actual = $this->graphql(
			[
				'query'     => 'mutation( $input: UpdateGfDraftEntryInput! ) { updateGfDraftEntry( input: $input ) { errors { message } } }',
				'variables' => [
					'input' => [
						'id'          => $token,
						'idType'      => 'RESUME_TOKEN',
						'fieldValues' => [
							[
								'id'    => 1,
								'value' => '1',
							],
							[
								'id'    => 2,
								'value' => 'true',
							],
							// The total is sent first, but prepared after the product it adds up.
							[
								'id'    => 3,
								'value' => '0',
							],
							[
								'id'            => 4,
								'productValues' => [ 'quantity' => 2 ],
							],
							[
								'id'             => 5,
								'passwordValues' => [
									'value'             => 'Secret1!',
									'confirmationValue' => 'Secret1!',
								],
							],
						],
					],
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual, wp_json_encode( $actual['errors'] ?? [] ) );
		$this->assertNull( $actual['data']['updateGfDraftEntry']['errors'] );

		$entry = GFUtils::get_draft_submission( $token )['partial_entry'];
		$this->assertSame( get_cat_name( 1 ) . ':1', $entry[1] );
		$this->assertSame( '1', $entry['2.1'] );
		$this->assertSame( 'I agree', $entry['2.2'] );
		$this->assertEquals( 20, $entry[3] );
		// Gravity Forms doesn't store the password in the entry.
		$this->assertSame( '', $entry[5] );
	}

	/**
	 * Tests that the entry meta saved to a draft is returned, and kept when the draft is submitted.
	 */
	public function testDraftEntryMeta(): void {
		$token = $this->factory->draft_entry->create(
			[
				'form_id'    => $this->form_id,
				'created_by' => 'NULL',
			]
		);

		$fields = 'createdById createdByDatabaseId dateCreatedGmt ip sourceUrl userAgent';

		wp_set_current_user( 0 );
		$query     = "query( \$id: ID! ) { gfDraftEntry( id: \$id, idType: RESUME_TOKEN ) { {$fields} } }";
		$variables = [ 'id' => $token ];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertNotNull( $actual['data']['gfDraftEntry'] );

		// Drafts created by guests have no user.
		$this->assertNull( $actual['data']['gfDraftEntry']['createdById'] );
		$this->assertNull( $actual['data']['gfDraftEntry']['createdByDatabaseId'] );

		wp_set_current_user( $this->admin->ID );
		$query     = "mutation( \$input: UpdateGfDraftEntryInput! ) { updateGfDraftEntry( input: \$input ) { draftEntry { {$fields} } errors { message } } }";
		$meta      = [
			'createdById'    => $this->admin->ID,
			'dateCreatedGmt' => '2024-03-15 01:02:03',
			'ip'             => '192.0.2.1',
			'sourceUrl'      => 'https://wordpress.org/form',
			'userAgent'      => 'Draft agent',
		];
		$variables = [
			'input' => [
				'id'          => $token,
				'idType'      => 'RESUME_TOKEN',
				'entryMeta'   => $meta,
				'fieldValues' => [
					[
						'id'    => $this->fields[0]['id'],
						'value' => 'Draft',
					],
				],
			],
		];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual, wp_json_encode( $actual['errors'] ?? [] ) );

		$draft = $actual['data']['updateGfDraftEntry']['draftEntry'];
		$this->assertSame( \GraphQLRelay\Relay::toGlobalId( 'user', (string) $this->admin->ID ), $draft['createdById'] );
		$this->assertSame( $this->admin->ID, $draft['createdByDatabaseId'] );
		$this->assertSame( $meta['dateCreatedGmt'], $draft['dateCreatedGmt'] );

		$query     = 'mutation( $input: SubmitGfDraftEntryInput! ) { submitGfDraftEntry( input: $input ) { entry { databaseId ip sourceUrl userAgent } errors { message } } }';
		$variables = [
			'input' => [
				'id'     => $token,
				'idType' => 'RESUME_TOKEN',
			],
		];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual, wp_json_encode( $actual['errors'] ?? [] ) );

		$entry = $actual['data']['submitGfDraftEntry']['entry'];
		$this->assertSame( [ $meta['ip'], $meta['sourceUrl'], $meta['userAgent'] ], [ $entry['ip'], $entry['sourceUrl'], $entry['userAgent'] ] );
	}

	/**
	 * Tests that the IP address of the draft isn't kept if the form now prevents it.
	 */
	public function testSubmitDraftEntryWithPreventedIp(): void {
		$token = $this->factory->draft_entry->create(
			[
				'form_id'      => $this->form_id,
				'input_values' => [
					'input_' . $this->fields[0]['id'] => 'value1',
				],
			]
		);
		$this->assertNotEmpty( GFUtils::get_draft_submission( $token )['partial_entry']['ip'] );

		$this->factory->form->update_object( $this->form_id, [ 'personalData' => [ 'preventIP' => true ] ] );

		wp_set_current_user( $this->admin->ID );

		$query     = 'mutation( $input: SubmitGfDraftEntryInput! ) { submitGfDraftEntry( input: $input ) { entry { databaseId } errors { message } } }';
		$variables = [
			'input' => [
				'id'     => $token,
				'idType' => 'RESUME_TOKEN',
			],
		];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual, wp_json_encode( $actual['errors'] ?? [] ) );

		$entry_id = $actual['data']['submitGfDraftEntry']['entry']['databaseId'];
		$this->assertEmpty( \GFAPI::get_entry( $entry_id )['ip'] );
	}
}
