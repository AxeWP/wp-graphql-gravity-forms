<?php
/**
 * Test FileUploadField.
 *
 * @package Tests\WPGraphQL\GF
 */

namespace Tests\WPGraphQL\GF\Integration;

use GFFormsModel;
use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\Helper\FooFileUploadMultiple;
use Tests\WPGraphQL\GF\TestCase\FormFieldTestCase;
use Tests\WPGraphQL\GF\TestCase\FormFieldTestCaseInterface;
use WPGraphQL\GF\Data\EntryObjectMutation;
use WPGraphQL\GF\Data\FieldValueInput\FileUploadValuesInput;
use WPGraphQL\GF\Model\FormField;
use WPGraphQL\GF\Registry\FormFieldRegistry;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithFileSize;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithMultipleFiles;
use WPGraphQL\GF\Type\WPObject\FormField\FieldValue\FieldValues;
use WPGraphQL\GF\Type\WPObject\FormField\FormFields;
use WPGraphQL\GF\Utils\GFUtils;

/**
 * Class -FileUploadMultipleFieldTest
 */
#[CoversClass( EntryObjectMutation::class )]
#[CoversClass( FieldValues::class )]
#[CoversClass( FieldWithFileSize::class )]
#[CoversClass( FieldWithMultipleFiles::class )]
#[CoversClass( FileUploadValuesInput::class )]
#[CoversClass( FormField::class )]
#[CoversClass( FormFieldRegistry::class )]
#[CoversClass( FormFields::class )]
class FileUploadMultipleFieldTest extends FormFieldTestCase implements FormFieldTestCaseInterface {
	/**
	 * Set up.
	 */
	public function setUp(): void {
		// Before...

		copy( __DIR__ . '/../Fixtures/files/img1.png', '/tmp/img1.png' );
		$stat  = stat( dirname( '/tmp/img1.png' ) );
		$perms = $stat['mode'] & 0000666;
		chmod( '/tmp/img1.png', $perms );
		copy( __DIR__ . '/../Fixtures/files/img2.png', '/tmp/img2.png' );
		$stat  = stat( dirname( '/tmp/img2.png' ) );
		$perms = $stat['mode'] & 0000666;
		chmod( '/tmp/img2.png', $perms );
		copy( __DIR__ . '/../Fixtures/files/img2.png', '/tmp/img3.png' );
		$stat  = stat( dirname( '/tmp/img3.png' ) );
		$perms = $stat['mode'] & 0000666;
		chmod( '/tmp/img3.png', $perms );
		copy( __DIR__ . '/../Fixtures/files/img2.png', '/tmp/img4.png' );
		$stat  = stat( dirname( '/tmp/img4.png' ) );
		$perms = $stat['mode'] & 0000666;
		chmod( '/tmp/img4.png', $perms );
		add_filter( 'gform_gf_field_create', [ $this, 'mock_file_upload_multiple_field' ], 10, 2 );

		parent::setUp();
	}

	public function mock_file_upload_multiple_field( $field, $properties ) {
		if ( 'fileupload' !== $field->type || $field instanceof FooFileUploadMultiple ) {
			return $field;
		}

		return new FooFileUploadMultiple( $properties );
	}

	public function tearDown(): void {
		GFFormsModel::delete_files( $this->entry_id, $this->factory->form->get_object_by_id( $this->form_id ) );
		remove_filter( 'gform_gf_field_create', [ $this, 'mock_file_upload_multiple_field' ] );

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
		$this->runtestSubmitForm();
	}

	/**
	 * Tests updating the field value with updateGfEntry.
	 */
	public function testUpdateEntry(): void {
		$folder = GFUtils::get_gravity_forms_upload_dir( $this->form_id )['path'];
		$files  = $this->create_previous_files();

		$this->runtestUpdateEntry();

		// The replaced files are deleted.
		$this->assertFileExists( $folder . '/img3.png' );
		$this->assertFileExists( $folder . '/img4.png' );
		$this->assertFileDoesNotExist( $files[0] );
		$this->assertFileDoesNotExist( $files[1] );
	}

	/**
	 * Tests that an empty list deletes the previous files.
	 */
	public function testUpdateEntryWithEmptyList(): void {
		$files = $this->create_previous_files();

		$this->update_files( [] );

		// Older Gravity Forms versions save an empty JSON array.
		$this->assertEmpty( json_decode( \GFAPI::get_entry( $this->entry_id )[ $this->field_id ] ) );
		$this->assertFileDoesNotExist( $files[0] );
		$this->assertFileDoesNotExist( $files[1] );
	}

	/**
	 * Tests that the previous files are kept if Gravity Forms can't save some of the new ones.
	 *
	 * @param int $count The number of new files. The first one always fails.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'failedUploadProvider' )]
	public function testUpdateEntryWithFailedUpload( int $count ): void {
		$files = $this->create_previous_files();

		// Gravity Forms can't move a file if its name is too long.
		$set_long_name = static fn ( string $name ): string => 'img3.png' === $name ? str_repeat( 'a', 300 ) . '.png' : $name;
		add_filter( 'sanitize_file_name', $set_long_name );
		set_error_handler( static fn (): bool => true, E_WARNING ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_set_error_handler -- PHPUnit turns the rename() warning into an error.

		$this->update_files( array_slice( $this->updated_field_value_input(), 0, $count ) );

		restore_error_handler();
		remove_filter( 'sanitize_file_name', $set_long_name );

		$this->assertStringNotContainsString( 'img3.png', \GFAPI::get_entry( $this->entry_id )[ $this->field_id ] );
		$this->assertFileExists( $files[0] );
		$this->assertFileExists( $files[1] );
	}

	/**
	 * Data provider for testUpdateEntryWithFailedUpload().
	 *
	 * @return array<string,int[]>
	 */
	public static function failedUploadProvider(): array {
		return [
			'only file fails'        => [ 1 ],
			'one of two files fails' => [ 2 ],
		];
	}

	/**
	 * Tests that files used by another entry are kept.
	 *
	 * @param callable(string):string $get_value Gets the value that the other entry stores for the file URL.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'sharedFileProvider' )]
	public function testUpdateEntryKeepsFilesOfOtherEntries( callable $get_value ): void {
		$folder = GFUtils::get_gravity_forms_upload_dir( $this->form_id );
		$names  = [ '日本_1.png', '日本_2.png' ];
		$urls   = [];

		foreach ( $names as $name ) {
			file_put_contents( $folder['path'] . '/' . $name, 'previous' );
			$urls[] = $folder['url'] . '/' . $name;
		}

		\GFAPI::update_entry_field( $this->entry_id, $this->field_id, wp_json_encode( $urls ) );

		// A trashed entry of another form uses the first file.
		$value          = $get_value( $urls[0] );
		$other_form_id  = $this->factory->form->create( [ 'fields' => $this->fields ] );
		$other_entry_id = $this->factory->entry->create(
			[
				'form_id'       => $other_form_id,
				$this->field_id => $value,
			]
		);
		\GFAPI::update_entry_property( $other_entry_id, 'status', 'trash' );

		$this->assertSame( $value, \GFAPI::get_entry( $other_entry_id )[ $this->field_id ] );

		$this->update_files( $this->updated_field_value_input() );

		$this->assertFileExists( $folder['path'] . '/' . $names[0] );
		$this->assertFileDoesNotExist( $folder['path'] . '/' . $names[1] );

		$this->factory->entry->delete( $other_entry_id );
		$this->factory->form->delete( $other_form_id );
	}

	/**
	 * Data provider for testUpdateEntryKeepsFilesOfOtherEntries().
	 *
	 * @return array<string,array{0:callable}>
	 */
	public static function sharedFileProvider(): array {
		return [
			'single file' => [ static fn ( string $url ): string => $url ],
			'post image'  => [ static fn ( string $url ): string => $url . '|:|Title|:|Caption|:|Description|:|Alt' ],
			'JSON'        => [ static fn ( string $url ): string => wp_json_encode( [ $url ] ) ],
		];
	}

	/**
	 * Tests that the previous files are kept if checking the other entries fails.
	 */
	public function testUpdateEntryWithFailedQuery(): void {
		global $wpdb;

		$files = $this->create_previous_files();

		$break_query = static fn ( string $query ): string => false !== strpos( $query, 'meta_value LIKE' ) ? 'SELECT invalid_column' : $query;
		add_filter( 'query', $break_query );
		$suppress    = $wpdb->suppress_errors();

		$this->update_files( $this->updated_field_value_input() );

		$wpdb->suppress_errors( $suppress );
		remove_filter( 'query', $break_query );

		$this->assertFileExists( $files[0] );
		$this->assertFileExists( $files[1] );
	}

	/**
	 * Tests updating the draft field value with updateGfEntry.
	 */
	public function testUpdateDraft(): void {
		$this->runTestUpdateDraft();
	}

	/**
	 * Tests that files with spaces in their names are saved to the entry.
	 *
	 * @see https://github.com/AxeWP/wp-graphql-gravity-forms/issues/446
	 */
	public function testSubmitFormWithSpacesInFileNames(): void {
		$value            = $this->field_value_input();
		$value[0]['name'] = 'my file 1.png';
		$value[1]['name'] = 'my other  file 2.png';

		$actual = $this->submit_files( $value );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEmpty( $actual['data']['submitGfForm']['errors'] );

		$entry_id = $actual['data']['submitGfForm']['entry']['databaseId'];
		$files    = $actual['data']['submitGfForm']['entry']['formFields']['nodes'][0]['fileUploadValues'];

		$this->assertSame( [ 'my-file-1.png', 'my-other-file-2.png' ], array_column( $files, 'filename' ) );

		$upload_dir = GFUtils::get_gravity_forms_upload_dir( $this->form_id );
		foreach ( $files as $file ) {
			$this->assertFileExists( $upload_dir['path'] . '/' . $file['filename'] );
		}

		GFFormsModel::delete_files( $entry_id, $this->factory->form->get_object_by_id( $this->form_id ) );
		$this->factory->entry->delete( $entry_id );
	}

	/**
	 * Tests that a file missing from the server returns a readable error.
	 *
	 * @see https://github.com/AxeWP/wp-graphql-gravity-forms/issues/446
	 */
	public function testSubmitFormWithMissingFile(): void {
		$value                = $this->field_value_input();
		$value[1]['name']     = 'missing file.png';
		$value[1]['tmp_name'] = '';

		$actual = $this->submit_files( $value );

		$this->assertSame( 'The file could not be uploaded: missing file.png', $actual['errors'][0]['message'] );
		$this->assertNull( $actual['data']['submitGfForm'] );
	}

	/**
	 * Tests that the files of one submission aren't added to the next submission in the same request.
	 */
	public function testSubmitFormAfterUpload(): void {
		$query = '
			mutation ( $formId: ID!, $fieldId: Int!, $value: [Upload!] ) {
				withFiles: submitGfForm( input: { id: $formId, fieldValues: { id: $fieldId, fileUploadValues: $value } } ) {
					entry { ... on GfSubmittedEntry { databaseId } }
				}
				withoutFiles: submitGfForm( input: { id: $formId, fieldValues: [] } ) {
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

		$this->assertNotEmpty( $actual['data']['withFiles']['entry'] );
		$this->assertEmpty( $actual['data']['withoutFiles']['entry'] ?? null );

		$entry_id = $actual['data']['withFiles']['entry']['databaseId'];
		GFFormsModel::delete_files( $entry_id, $this->factory->form->get_object_by_id( $this->form_id ) );
		$this->factory->entry->delete( $entry_id );
	}

	/**
	 * Tests that a file that wasn't uploaded with the request is rejected.
	 */
	public function testSubmitFormWithFileNotUploaded(): void {
		$value                = $this->field_value_input();
		$value[1]['name']     = 'local.png';
		$value[1]['tmp_name'] = __DIR__ . '/../Fixtures/files/img1.png';

		$entry_count = \GFAPI::count_entries( $this->form_id );

		$actual = $this->submit_files( $value );

		$this->assertSame( 'The file could not be uploaded: local.png', $actual['errors'][0]['message'] );
		$this->assertNull( $actual['data']['submitGfForm'] );
		$this->assertSame( $entry_count, \GFAPI::count_entries( $this->form_id ) );
	}

	/**
	 * Submits the form with the provided files.
	 *
	 * @param array<string,mixed>[] $value The uploaded files.
	 *
	 * @return array<string,mixed> The GraphQL response.
	 */
	private function submit_files( array $value ): array {
		return $this->graphql(
			[
				'query'     => $this->submit_form_mutation(),
				'variables' => [
					'draft'   => false,
					'formId'  => $this->form_id,
					'fieldId' => $this->field_id,
					'value'   => $value,
				],
			]
		);
	}

	/**
	 * Creates the files that the test entry points to.
	 *
	 * @return string[] The file paths.
	 */
	private function create_previous_files(): array {
		$folder = GFUtils::get_gravity_forms_upload_dir( $this->form_id )['path'];
		$files  = [ $folder . '/img1.png', $folder . '/img2.png' ];

		foreach ( $files as $file ) {
			file_put_contents( $file, 'previous' );
		}

		return $files;
	}

	/**
	 * Updates the entry with the provided files.
	 *
	 * @param array<string,mixed>[] $value The uploaded files.
	 */
	private function update_files( array $value ): void {
		$actual = $this->graphql(
			[
				'query'     => $this->update_entry_mutation(),
				'variables' => [
					'entryId' => $this->entry_id,
					'fieldId' => $this->field_id,
					'value'   => $value,
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEmpty( $actual['data']['updateGfEntry']['errors'] );
	}

	/**
	 * Sets the correct Field Helper.
	 */
	public function field_helper() {
		return $this->tester->getPropertyHelper( 'FileUploadField', [ 'multipleFiles' => true ] );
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
			[
				'baseUrl'  => GFUtils::get_gravity_forms_upload_dir( $this->form_id )['url'] . '/',
				'filename' => $field_value_input[1]['name'],
				'url'      => GFUtils::get_gravity_forms_upload_dir( $this->form_id )['url'] . '/' . $field_value_input[1]['name'],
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
			[
				'name'     => 'img2.png',
				'type'     => 'image/png',
				'size'     => filesize( '/tmp/img2.png' ),
				'tmp_name' => '/tmp/img2.png',
			],
		];
	}

	/**
	 * Sets the value as expected by Gravity Forms.
	 */
	public function value() {
		return [
			$this->fields[0]['id'] => wp_json_encode(
				[
					$this->field_value()[0]['url'],
					$this->field_value()[1]['url'],
				]
			),
		];
	}

	/**
	 * The value as expected in GraphQL when updating from field_value().
	 */
	public function updated_field_value() {
		$field_value_input = $this->updated_field_value_input();
		return [
			[
				'baseUrl'  => GFUtils::get_gravity_forms_upload_dir( $this->form_id )['url'] . '/',
				'filename' => $field_value_input[0]['name'],
				'url'      => GFUtils::get_gravity_forms_upload_dir( $this->form_id )['url'] . '/' . $field_value_input[0]['name'],
			],
			[
				'baseUrl'  => GFUtils::get_gravity_forms_upload_dir( $this->form_id )['url'] . '/',
				'filename' => $field_value_input[1]['name'],
				'url'      => GFUtils::get_gravity_forms_upload_dir( $this->form_id )['url'] . '/' . $field_value_input[1]['name'],
			],
		];
	}

		/**
		 * The graphql field value input.
		 */
	public function updated_field_value_input() {
		return [
			[
				'name'     => 'img3.png',
				'type'     => 'image/png',
				'size'     => filesize( '/tmp/img3.png' ),
				'tmp_name' => '/tmp/img3.png',
			],
			[
				'name'     => 'img4.png',
				'type'     => 'image/png',
				'size'     => filesize( '/tmp/img4.png' ),
				'tmp_name' => '/tmp/img4.png',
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

		$urls = json_decode( $this->factory->entry->get_object_by_id( $this->entry_id )[ $form['fields'][0]->id ] );

		$expected_field_value    = $this->field_value;
		$expected_field_value[0] = array_merge(
			$expected_field_value[0],
			[
				'url' => $urls[0],
			]
		);
		$expected[]              = $this->expected_field_value(
			'fileUploadValues',
			$expected_field_value
		);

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

		$urls = ! $this->is_draft ? json_decode( $this->factory->entry->get_object_by_id( $this->entry_id )[ $form['fields'][0]->id ] ) : [];

		$expected = [];
		if ( $this->is_draft ) {
			$expected[] = $this->expected_field_value( 'fileUploadValues.0', null );
		} else {
			$value[0]   = array_merge(
				$value[0],
				[ 'url' => ! empty( $urls[0] ) ? $urls[0] : self::IS_NULL ]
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

		$actual_files = json_decode( $actual_entry[ $form['fields'][0]['id'] ], true );

		$this->assertStringEndsWith( $ends_with, $actual_files[0], 'Submit mutation entry value not equal.' );
	}
}
