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
use WPGraphQL\GF\Mutation\SubmitDraftEntry;
use WPGraphQL\GF\Type\WPObject\SubmissionConfirmation;
use WPGraphQL\GF\Utils\GFUtils;

/**
 * Class - SubmitDraftEntryTest
 */
#[CoversClass( EntryObjectMutation::class )]
#[CoversClass( GFUtils::class )]
#[CoversClass( SubmissionConfirmation::class )]
#[CoversClass( SubmitDraftEntry::class )]
class SubmitDraftEntryTest extends GFGraphQLTestCase {
	private $fields = [];
	private $form_id;
	private $draft_token;
	private $text_field_helper;

	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		parent::setUp();

		$this->text_field_helper = $this->tester->getPropertyHelper( 'TextField' );
		$this->fields[]          = $this->factory->field->create( $this->text_field_helper->values );
		$this->form_id           = $this->factory->form->create( array_merge( [ 'fields' => $this->fields ], $this->tester->getFormDefaultArgs() ) );
		$this->draft_token       = $this->factory->draft_entry->create(
			[
				'form_id'      => $this->form_id,
				'input_values' => [
					'input_' . $this->fields[0]['id'] => 'value1',
				],
			]
		);
	}

	/**
	 * The fields and input values of drafts saved by Gravity Forms.
	 */
	public static function draftValuesProvider(): array {
		$choices = [
			[
				'text'  => 'First',
				'value' => 'first',
			],
			[
				'text'  => 'Second',
				'value' => 'second',
			],
			[
				'text'  => 'Third',
				'value' => 'third',
			],
		];

		return [
			'checkbox'              => [
				[
					'type'    => 'checkbox',
					'choices' => $choices,
					'inputs'  => [
						[ 'id' => '1.1' ],
						[ 'id' => '1.2' ],
						[ 'id' => '1.3' ],
					],
				],
				[
					'input_1_1' => 'first',
					'input_1_3' => 'third',
				],
			],
			'radio "other" choice'  => [
				[
					'type'              => 'radio',
					'choices'           => $choices,
					'enableOtherChoice' => true,
					'validateState'     => true,
				],
				[
					'input_1'       => 'gf_other_choice',
					'input_1_other' => 'Something else',
				],
			],
			'list'                  => [
				[ 'type' => 'list' ],
				[ 'input_1' => [ 'one', 'two' ] ],
			],
			'list with columns'     => [
				[
					'type'          => 'list',
					'enableColumns' => true,
					'choices'       => [
						[
							'text'  => 'A',
							'value' => 'A',
						],
						[
							'text'  => 'B',
							'value' => 'B',
						],
					],
				],
				[ 'input_1' => [ 'a1', 'b1', 'a2', 'b2' ] ],
			],
			'multiselect'           => [
				[
					'type'    => 'multiselect',
					'choices' => $choices,
				],
				[ 'input_1' => [ 'first', 'third' ] ],
			],
			'email with confirm'    => [
				[
					'type'                => 'email',
					'emailConfirmEnabled' => true,
					'inputs'              => [
						[ 'id' => '1' ],
						[ 'id' => '1.2' ],
					],
				],
				[
					'input_1'   => 'user@wordpress.org',
					'input_1_2' => 'user@wordpress.org',
				],
			],
			'password with confirm' => [
				[
					'type'   => 'password',
					'inputs' => [
						[ 'id' => '1' ],
						[ 'id' => '1.2' ],
					],
				],
				[
					'input_1'   => 'Secret password 1!',
					'input_1_2' => 'Secret password 1!',
				],
			],
			'address'               => [
				[
					'type'        => 'address',
					'addressType' => 'international',
					'inputs'      => [
						[ 'id' => '1.1' ],
						[ 'id' => '1.2' ],
						[ 'id' => '1.3' ],
						[ 'id' => '1.4' ],
						[ 'id' => '1.5' ],
						[ 'id' => '1.6' ],
					],
				],
				[
					'input_1_1' => '1 Main St',
					'input_1_3' => 'Toronto',
					'input_1_6' => 'Canada',
				],
			],
			'decimal comma number'  => [
				[
					'type'         => 'number',
					'numberFormat' => 'decimal_comma',
				],
				[ 'input_1' => '1.234,5' ],
			],
			'time'                  => [
				[
					'type'       => 'time',
					'timeFormat' => '12',
				],
				[ 'input_1' => [ '10', '30', 'pm' ] ],
			],
		];
	}

	/**
	 * Tests that a draft saved by Gravity Forms is submitted with the same values as a direct submission.
	 *
	 * @param array<string,mixed> $field        The field.
	 * @param array<string,mixed> $input_values The submitted input values.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'draftValuesProvider' )]
	public function testSubmitGravityFormsDraftValues( array $field, array $input_values ): void {
		$form_id = $this->create_form( [ 'fields' => [ $field + [ 'id' => 1 ] ] ] );

		$expected = GFUtils::submit_form( $form_id, $input_values );
		$this->assertTrue( $expected['is_valid'], wp_json_encode( $expected['validation_messages'] ?? [] ) );

		$token = $this->factory->draft_entry->create(
			[
				'form_id'      => $form_id,
				'input_values' => $input_values,
			]
		);

		wp_set_current_user( $this->admin->ID );
		$actual = $this->graphql(
			[
				'query'     => $this->submit_mutation(),
				'variables' => [
					'id'     => $token,
					'idType' => 'RESUME_TOKEN',
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEmpty( $actual['data']['submitGfDraftEntry']['errors'] );

		$is_field_value = static fn ( $key ) => is_numeric( $key );
		$this->assertSame(
			array_filter( \GFAPI::get_entry( $expected['entry_id'] ), $is_field_value, ARRAY_FILTER_USE_KEY ),
			array_filter( \GFAPI::get_entry( $actual['data']['submitGfDraftEntry']['entry']['databaseId'] ), $is_field_value, ARRAY_FILTER_USE_KEY )
		);
	}

	/**
	 * Tests submitting a draft saved by a browser, which stores the dynamic population parameters as a string.
	 */
	public function testSubmitGravityFormsDraftWithStringFieldValues(): void {
		$form_id = $this->create_form();
		$token   = $this->factory->draft_entry->create(
			[
				'form_id'      => $form_id,
				'input_values' => [ 'input_1' => 'Saved value' ],
			]
		);

		$draft                      = \GFFormsModel::get_draft_submission_values( $token );
		$submission                 = json_decode( $draft['submission'], true );
		$submission['field_values'] = '';
		\GFFormsModel::update_draft_submission( $token, \GFAPI::get_form( $form_id ), $draft['date_created'], '', $draft['source_url'], (string) wp_json_encode( $submission ) );

		wp_set_current_user( $this->admin->ID );
		$actual = $this->graphql(
			[
				'query'     => $this->submit_mutation(),
				'variables' => [
					'id'     => $token,
					'idType' => 'RESUME_TOKEN',
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( 'Saved value', \GFAPI::get_entry( $actual['data']['submitGfDraftEntry']['entry']['databaseId'] )[1] );
	}

	/**
	 * Tests that the files uploaded to a draft saved by Gravity Forms are saved to the entry.
	 */
	public function testSubmitGravityFormsDraftWithUpload(): void {
		$form_id = $this->create_form(
			[
				'fields' => [
					[
						'id'                => 1,
						'type'              => 'fileupload',
						'multipleFiles'     => true,
						'allowedExtensions' => 'txt',
					],
				],
			]
		);

		$field   = \GFAPI::get_form( $form_id )['fields'][0];
		$details = $field->get_tmp_file_details(
			[
				'name'  => 'draft.txt',
				'error' => UPLOAD_ERR_OK,
			]
		);
		$tmp_dir = \GFFormsModel::get_tmp_upload_location( $form_id )['path'];
		wp_mkdir_p( $tmp_dir );
		file_put_contents( $tmp_dir . $details['temp_filename'], 'draft' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents

		$token = $this->factory->draft_entry->create(
			[
				'form_id'      => $form_id,
				'input_values' => [ 'gform_uploaded_files' => wp_json_encode( [ 'input_1' => [ $details ] ] ) ],
			]
		);

		$this->assertNotEmpty( GFUtils::get_draft_submission( $token )['files']['input_1'] );

		wp_set_current_user( $this->admin->ID );

		// The draft's files are temporary until it's submitted.
		$actual = $this->graphql(
			[
				'query'     => 'query( $id: ID! ) { gfDraftEntry( id: $id, idType: RESUME_TOKEN ) { formFields { nodes { ... on FileUploadField { fileUploadValues { url } } } } } }',
				'variables' => [ 'id' => $token ],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual, wp_json_encode( $actual['errors'] ?? [] ) );
		$this->assertNull( $actual['data']['gfDraftEntry']['formFields']['nodes'][0]['fileUploadValues'] );
		$actual = $this->graphql(
			[
				'query'     => $this->submit_mutation(),
				'variables' => [
					'id'     => $token,
					'idType' => 'RESUME_TOKEN',
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );

		$files = json_decode( \GFAPI::get_entry( $actual['data']['submitGfDraftEntry']['entry']['databaseId'] )[1], true );
		$this->assertCount( 1, $files );
		$this->assertStringEndsWith( 'draft.txt', $files[0] );
	}

	/**
	 * Tests `submitGfDraft
	 */
	public function testSubmitGravityFormsDraftEntry(): void {
		$query = $this->submit_mutation();

		$variables = [
			'id'     => $this->draft_token,
			'idType' => 'RESUME_TOKEN',
		];

		wp_set_current_user( $this->admin->ID );
		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );

		$expected = $this->factory->entry->get_object_by_id( $actual['data']['submitGfDraftEntry']['entry']['databaseId'] ?? null );

		$this->assertEquals( $expected['id'], $actual['data']['submitGfDraftEntry']['entry']['databaseId'] );

		$this->assertEquals( 'value1', $actual['data']['submitGfDraftEntry']['entry']['formFields']['nodes'][0]['value'] );
		$this->assertEquals( 'MESSAGE', $actual['data']['submitGfDraftEntry']['confirmation']['type'] );
		$this->assertNotEmpty( $actual['data']['submitGfDraftEntry']['confirmation']['message'] );
	}

	public function testSubmitWithUrlConfirmation(): void {
		$form = \GFAPI::get_form( $this->form_id );

		$confirmation_id = array_keys( $form['confirmations'] )[0];

		$expected_url = 'https://example.com/test';

		$form['confirmations'][ $confirmation_id ]['type']        = 'REDIRECT';
		$form['confirmations'][ $confirmation_id ]['url']         = $expected_url;
		$form['confirmations'][ $confirmation_id ]['queryString'] = 'foo=bar';

		\GFAPI::update_form( $form, $this->form_id );

		$query = $this->submit_mutation();

		$variables = [
			'id'     => $this->draft_token,
			'idType' => 'RESUME_TOKEN',
		];

		wp_set_current_user( $this->admin->ID );

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );

		$expected = $this->factory->entry->get_object_by_id( $actual['data']['submitGfDraftEntry']['entry']['databaseId'] ?? null );

		$this->assertEquals( $expected['id'], $actual['data']['submitGfDraftEntry']['entry']['databaseId'] );

		$this->assertEquals( 'value1', $actual['data']['submitGfDraftEntry']['entry']['formFields']['nodes'][0]['value'] );
		$this->assertEquals( 'REDIRECT', $actual['data']['submitGfDraftEntry']['confirmation']['type'] );
		$this->assertStringContainsString( $expected_url, $actual['data']['submitGfDraftEntry']['confirmation']['url'] );
	}

	public function testSubmitWithPageConfirmation(): void {
		$form    = \GFAPI::get_form( $this->form_id );
		$page_id = $this->factory()->post->create(
			[
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_title'  => 'Testing Submit with Page Confirmation',
			]
		);

		$confirmation_id = array_keys( $form['confirmations'] )[0];

		$form['confirmations'][ $confirmation_id ]['type']        = 'page';
		$form['confirmations'][ $confirmation_id ]['pageId']      = $page_id;
		$form['confirmations'][ $confirmation_id ]['queryString'] = 'foo=bar';

		\GFAPI::update_form( $form, $this->form_id );

		$query = $this->submit_mutation();

		$variables = [
			'id'     => $this->draft_token,
			'idType' => 'RESUME_TOKEN',
		];

		wp_set_current_user( $this->admin->ID );

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );

		$expected = $this->factory->entry->get_object_by_id( $actual['data']['submitGfDraftEntry']['entry']['databaseId'] ?? null );

		$this->assertEquals( $expected['id'], $actual['data']['submitGfDraftEntry']['entry']['databaseId'] );

		$this->assertEquals( 'value1', $actual['data']['submitGfDraftEntry']['entry']['formFields']['nodes'][0]['value'] );
		$this->assertEquals( 'REDIRECT', $actual['data']['submitGfDraftEntry']['confirmation']['type'] );
		$this->assertEquals( $page_id, $actual['data']['submitGfDraftEntry']['confirmation']['pageId'] );
		$this->assertEquals( $page_id, $actual['data']['submitGfDraftEntry']['confirmation']['page']['node']['databaseId'] );
	}

	/**
	 * Creates the mutation.
	 */
	public function submit_mutation(): string {
		return '
			mutation submitGfDraftEntry (
				$id: ID!
				$idType: DraftEntryIdTypeEnum
			) {
				submitGfDraftEntry (
					input: {
						id: $id
						idType: $idType
					}
				) {
					entry {
						databaseId
						formFields {
							nodes {
								... on TextField {
									value
								}
							}
						}
					}
					errors {
						id
						message
						connectedFormField {
							databaseId
							type
						}
					}
					confirmation {
						message
						type
						url
						page {
							node {
								databaseId
							}
						}
						pageId
						queryString
					}
				}
			}
		';
	}
}
