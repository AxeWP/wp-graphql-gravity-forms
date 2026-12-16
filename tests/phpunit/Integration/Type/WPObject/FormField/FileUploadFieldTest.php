<?php
/**
 * Test FileUploadField.
 *
 * @package Tests\WPGraphQL\GF\Integration\Type\WPObject\FormField
 */

namespace Tests\WPGraphQL\GF\Integration\Type\WPObject\FormField;

use GFFormsModel;
use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\Helper\FooFileUpload;
use Tests\WPGraphQL\GF\TestCase\FormFieldTestCase;
use Tests\WPGraphQL\GF\TestCase\FormFieldTestCaseInterface;
use WPGraphQL\GF\Data\EntryObjectMutation;
use WPGraphQL\GF\Data\FieldValueInput\FileUploadValuesInput;
use WPGraphQL\GF\Model\FormField;
use WPGraphQL\GF\Registry\FormFieldRegistry;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithFileExtensions;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithFileSize;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithMultipleFiles;
use WPGraphQL\GF\Type\WPObject\FormField\FieldValue\FieldValues;
use WPGraphQL\GF\Type\WPObject\FormField\FormFields;
use WPGraphQL\GF\Utils\GFUtils;

/**
 * Class - FileUploadFieldTest
 */
#[CoversClass( EntryObjectMutation::class )]
#[CoversClass( FieldValues::class )]
#[CoversClass( FieldWithFileExtensions::class )]
#[CoversClass( FieldWithFileSize::class )]
#[CoversClass( FieldWithMultipleFiles::class )]
#[CoversClass( FileUploadValuesInput::class )]
#[CoversClass( FormField::class )]
#[CoversClass( FormFieldRegistry::class )]
#[CoversClass( FormFields::class )]
class FileUploadFieldTest extends FormFieldTestCase implements FormFieldTestCaseInterface {
	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		copy( dirname( __DIR__, 4 ) . '/Fixtures/files/img1.png', '/tmp/img1.png' );
		$stat  = stat( dirname( '/tmp/img1.png' ) );
		$perms = $stat['mode'] & 0000666;
		chmod( '/tmp/img1.png', $perms );
		copy( dirname( __DIR__, 4 ) . '/Fixtures/files/img2.png', '/tmp/img2.png' );
		$stat  = stat( dirname( '/tmp/img2.png' ) );
		$perms = $stat['mode'] & 0000666;
		chmod( '/tmp/img2.png', $perms );
		add_filter( 'gform_gf_field_create', [ $this, 'mock_file_upload_field' ], 10, 2 );

		parent::setUp();
	}

	/**
	 * {@inheritDoc}
	 */
	public function tearDown(): void {
		GFFormsModel::delete_files( $this->entry_id, $this->factory->form->get_object_by_id( $this->form_id ) );

		parent::tearDown();
	}

	/**
	 * Tests the field properties and values.
	 */
	public function testField(): void {
		$this->runTestField();
	}

	/**
	 * Tests submitting the field values as a draft entry with submitGfForm.
	 */
	public function testSubmitDraft(): void {
		$this->runTestSubmitDraft();
	}

	/**
	 * Tests submitting the field values as an entry with submitGfForm.
	 */
	public function testSubmitForm(): void {
		// These versions drop files that PHP didn't receive over HTTP, before the mutation can save them.
		if ( version_compare( \GFForms::$version, '3.1.1', '>=' ) && version_compare( \GFForms::$version, '3.2.2', '<' ) ) {
			$this->markTestSkipped( 'File uploads can only be tested over HTTP on Gravity Forms 3.1.1 - 3.2.1.' );
		}

		$this->runtestSubmitForm();
	}

	/**
	 * Tests that the file of one submission isn't added to the next submission in the same request.
	 */
	public function testSubmitFormAfterUpload(): void {
		if ( version_compare( \GFForms::$version, '3.1.1', '>=' ) && version_compare( \GFForms::$version, '3.2.2', '<' ) ) {
			$this->markTestSkipped( 'File uploads can only be tested over HTTP on Gravity Forms 3.1.1 - 3.2.1.' );
		}

		$query = '
			mutation ( $formId: ID!, $fieldId: Int!, $value: [Upload!] ) {
				withFile: submitGfForm( input: { id: $formId, fieldValues: { id: $fieldId, fileUploadValues: $value } } ) {
					entry { ... on GfSubmittedEntry { databaseId } }
				}
				withoutFile: submitGfForm( input: { id: $formId, fieldValues: [] } ) {
					entry { ... on GfSubmittedEntry { databaseId } }
				}
			}
		';

		$variables = [
			'formId'  => $this->form_id,
			'fieldId' => $this->field_id,
			'value'   => $this->field_value_input(),
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertNotEmpty( $actual['data']['withFile']['entry'] );
		$this->assertEmpty( $actual['data']['withoutFile']['entry'] ?? null );

		$entry_id = $actual['data']['withFile']['entry']['databaseId'];
		GFFormsModel::delete_files( $entry_id, $this->factory->form->get_object_by_id( $this->form_id ) );
	}

	/**
	 * Tests updating the field value with updateGfEntry.
	 */
	public function testUpdateEntry(): void {
		$folder = GFUtils::get_gravity_forms_upload_dir( $this->form_id )['path'];
		file_put_contents( $folder . '/img1.png', 'previous' );

		$this->runtestUpdateEntry();

		// The replaced file is deleted.
		$this->assertFileExists( $folder . '/img2.png' );
		$this->assertFileDoesNotExist( $folder . '/img1.png' );
	}

	/**
	 * Tests updating the draft field value with updateGfEntry.
	 */
	public function testUpdateDraft(): void {
		$this->runTestUpdateDraft();
	}

	/**
	 * Tests that the upload size and the allowed extensions are normalized.
	 */
	public function testFileSettings(): void {
		$upload_size = static fn (): int => (int) ( 2.5 * MB_IN_BYTES );
		add_filter( 'upload_size_limit', $upload_size );

		$form_id = $this->create_form(
			[
				'fields' => [
					[
						'id'                => 1,
						'type'              => 'fileupload',
						'label'             => 'File',
						'allowedExtensions' => '.jpg, png,',
					],
				],
			]
		);

		$actual = $this->query_form( $form_id, 'formFields { nodes { ... on FileUploadField { maxFileSize allowedExtensions } } }' );

		$this->assertSame( 2, $actual['formFields']['nodes'][0]['maxFileSize'] );
		$this->assertSame( [ 'jpg', 'png' ], $actual['formFields']['nodes'][0]['allowedExtensions'] );
	}

	/**
	 * Sets the correct Field Helper.
	 */
	public function field_helper() {
		return $this->tester->getPropertyHelper( 'FileUploadField' );
	}

	/**
	 * Generates the form fields from factory. Must be wrappend in an array.
	 */
	public function generate_fields(): array {
		return [ $this->factory->field->create( $this->property_helper->values ) ];
	}

	/**
	 * The value as expected in GraphQL.
	 */
	public function field_value() {
		$field_value_input = $this->field_value_input();
		return [
			[
				'baseUrl'  => GFUtils::get_gravity_forms_upload_dir( $this->form_id )['url'] . '/',
				'filename' => $field_value_input[0]['name'],
				'url'      => GFUtils::get_gravity_forms_upload_dir( $this->form_id )['url'] . '/' . $field_value_input[0]['name'],
			],
		];
	}

	public function draft_field_value() {
		return null;
	}

	/**
	 * The graphql field value input.
	 */
	public function field_value_input() {
		return [
			[
				'name'     => 'img1.png',
				'type'     => 'image/png',
				'size'     => filesize( '/tmp/img1.png' ),
				'tmp_name' => '/tmp/img1.png',
			],
		];
	}

	/**
	 * Sets the value as expected by Gravity Forms.
	 */
	public function value() {
		return [ $this->fields[0]['id'] => $this->field_value()[0]['url'] ];
	}

	/**
	 * The value as expected in GraphQL when updating from field_value().
	 */
	public function updated_field_value() {
		$field_value_input = $this->updated_field_value_input();
		return [
			[
				'baseUrl'  => GFUtils::get_gravity_forms_upload_dir( $this->form_id )['url'] . '/',
				'url'      => GFUtils::get_gravity_forms_upload_dir( $this->form_id )['url'] . '/' . $field_value_input[0]['name'],
				'filename' => $field_value_input[0]['name'],
			],
		];
	}

		/**
		 * The graphql field value input.
		 */
	public function updated_field_value_input() {
		return [
			[
				'name'     => 'img2.png',
				'type'     => 'image/png',
				'size'     => filesize( '/tmp/img2.png' ),
				'tmp_name' => '/tmp/img2.png',
			],
		];
	}

	/**
	 * The GraphQL query string.
	 */
	public function field_query(): string {
		return '
			... on FileUploadField {
				adminLabel
				allowedExtensions
				canAcceptMultipleFiles
				conditionalLogic {
					actionType
					logicType
					rules {
						fieldId
						operator
						value
					}
				}
				cssClass
				description
				descriptionPlacement
				errorMessage
				isRequired
				label
				labelPlacement
				maxFileSize
				maxFiles
				personalData {
					isIdentificationField
					shouldErase
					shouldExport
				}
				fileUploadValues {
					baseUrl
					filename
					url
				}
			}
		';
	}

	/**
	 * SubmitForm mutation string.
	 */
	public function submit_form_mutation(): string {
		return '
			mutation ($formId: ID!, $fieldId: Int!, $value: [Upload!], $draft: Boolean) {
				submitGfForm( input: { id: $formId, saveAsDraft: $draft, fieldValues: {id: $fieldId, fileUploadValues: $value}}) {
					errors {
						id
						message
						connectedFormField {
							databaseId
							type
						}
					}
					entry {
						formFields {
							nodes {
								... on FileUploadField {
									fileUploadValues {
										baseUrl
										filename
										url
									}
								}
							}
						}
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
	}

	/**
	 * Returns the UpdateEntry mutation string.
	 */
	public function update_entry_mutation(): string {
		return '
			mutation updateGfEntry( $entryId: ID!, $fieldId: Int!, $value: [Upload!] ){
				updateGfEntry( input: { id: $entryId, shouldValidate: true, fieldValues: {id: $fieldId, fileUploadValues: $value} }) {
					errors {
						id
						message
						connectedFormField {
							databaseId
							type
						}
					}
					entry {
						formFields {
							nodes {
								... on FileUploadField {
									fileUploadValues {
										baseUrl
										filename
										url
									}
								}
							}
						}
					}
				}
			}
		';
	}

	/**
	 * Returns the UpdateDraftEntry mutation string.
	 */
	public function update_draft_entry_mutation(): string {
		return '
			mutation updateGfDraftEntry( $resumeToken: ID!, $fieldId: Int!, $value: [Upload!] ){
				updateGfDraftEntry( input: {id: $resumeToken, idType: RESUME_TOKEN, shouldValidate: true, fieldValues: {id: $fieldId, fileUploadValues: $value} }) {
					errors {
						id
						message
						connectedFormField {
							databaseId
							type
						}
					}
					entry: draftEntry {
						formFields {
							nodes {
								... on FileUploadField {
									fileUploadValues {
										baseUrl
										filename
										url
									}
								}
							}
						}
					}
				}
			}
		';
	}

	/**
	 * {@inheritDoc}
	 */
	public function expected_field_response( array $form ): array {
		$expected = $this->getExpectedFormFieldValues( $form['fields'][0] );

		$expected_field_value    = $this->field_value;
		$expected_field_value[0] = array_merge(
			$expected_field_value[0],
			[
				'url' => $this->factory->entry->get_object_by_id( $this->entry_id )[ $form['fields'][0]->id ],
			]
		);

		// Draft entries have no uploaded files.
		$expected[] = $this->expected_field_value( 'fileUploadValues', ! $this->is_draft ? $expected_field_value : null );

		return [
			$this->expectedObject(
				'gfEntry',
				[
					$this->expectedObject(
						'formFields',
						[
							$this->expectedNode(
								'nodes',
								$expected,
								0
							),
						]
					),
				]
			),
		];
	}

	/**
	 * The expected WPGraphQL mutation response.
	 *
	 * @param string $mutationName .
	 * @param mixed  $value .
	 */
	public function expected_mutation_response( string $mutationName, $value ): array {
		$form = $this->factory->form->get_object_by_id( $this->form_id );

		$url = ! $this->is_draft ? $this->factory->entry->get_object_by_id( $this->entry_id )[ $form['fields'][0]->id ] : null;

		$expected = [];
		if ( $this->is_draft ) {
			$expected[] = $this->expected_field_value( 'fileUploadValues.0', null );
		} else {
			$value[0]   = array_merge(
				$value[0],
				[ 'url' => $url ?: self::IS_NULL ]
			);
			$expected[] = $this->expected_field_value( 'fileUploadValues.0', $value[0] );
		}

		return [
			$this->expectedObject(
				$mutationName,
				[
					$this->expectedObject(
						'entry',
						[
							$this->expectedObject(
								'formFields',
								[
									$this->expectedNode(
										'nodes',
										$expected,
										0
									),
								]
							),
						]
					),
				]
			),
		];
	}

	/**
	 * Checks if values submitted by GraphQL are the same as whats stored on the server.
	 *
	 * @param array $actual_entry .
	 * @param array $form .
	 */
	public function check_saved_values( $actual_entry, $form ): void {
		$ends_with = preg_replace( '/(.*?)gravity_forms\/(.*?)\/(.*?)/', '$3', $this->field_value[0]['url'] );
		$this->assertStringEndsWith( $ends_with, $actual_entry[ $form['fields'][0]['id'] ], 'Submit mutation entry value not equal.' );
	}

	public function mock_file_upload_field( $field, $properties ) {
		if ( 'fileupload' !== $field->type || $field instanceof FooFileUpload ) {
			return $field;
		}

		return new FooFileUpload( $properties );
	}
}
