<?php
/**
 * Test Signature type.
 *
 * @package Tests\WPGraphQL\GF\Integration\Type\WPObject\FormField
 */

namespace Tests\WPGraphQL\GF\Integration\Type\WPObject\FormField;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\FormFieldTestCase;
use Tests\WPGraphQL\GF\TestCase\FormFieldTestCaseInterface;
use WPGraphQL\GF\Extensions\GFSignature\Data\FieldValueInput\SignatureValuesInput;
use WPGraphQL\GF\Extensions\GFSignature\GFSignature;
use WPGraphQL\GF\Extensions\GFSignature\Type\Enum\SignatureFieldBorderStyleEnum;
use WPGraphQL\GF\Extensions\GFSignature\Type\Enum\SignatureFieldBorderWidthEnum;
use WPGraphQL\GF\Model\FormField;
use WPGraphQL\GF\Registry\FormFieldRegistry;
use WPGraphQL\GF\Type\WPObject\FormField\FieldValue\FieldValues;
use WPGraphQL\GF\Type\WPObject\FormField\FormFields;
use WPGraphQL\GF\Utils\GFUtils;

/**
 * Class - SignatureFieldTest
 */
#[\PHPUnit\Framework\Attributes\RequiresMethod( 'GFSignature', 'get_instance' )]
#[CoversClass( FieldValues::class )]
#[CoversClass( FormField::class )]
#[CoversClass( FormFieldRegistry::class )]
#[CoversClass( FormFields::class )]
#[CoversClass( GFSignature::class )]
#[CoversClass( SignatureFieldBorderStyleEnum::class )]
#[CoversClass( SignatureFieldBorderWidthEnum::class )]
#[CoversClass( SignatureValuesInput::class )]
class SignatureFieldTest extends FormFieldTestCase implements FormFieldTestCaseInterface {
	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		parent::setUp();

		$this->skip_if_addon_unsupported( \GFSignature::get_instance() );
	}

	/**
	 * Tests the field properties and values.
	 */
	public function testField(): void {
		$this->runTestField();
	}

	/**
	 * Tests that the border style and width resolve to their enum names.
	 */
	public function testBorderSettings(): void {
		$form_id = $this->create_form(
			[
				'fields' => [
					[
						'id'          => 1,
						'type'        => 'signature',
						'label'       => 'Signature',
						'borderStyle' => 'dashed',
						'borderWidth' => '3',
					],
				],
			]
		);

		$actual = $this->query_form( $form_id, 'formFields { nodes { ... on SignatureField { borderStyle borderWidth } } }' );

		$this->assertSame(
			[
				'borderStyle' => 'DASHED',
				'borderWidth' => 'LARGE',
			],
			$actual['formFields']['nodes'][0]
		);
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
		$this->runtestUpdateEntry();
	}

	/**
	 * Tests updating the draft field value with updateGfEntry.
	 */
	public function testUpdateDraft(): void {
		$this->runTestUpdateDraft();
	}

	/**
	 * Tests that updateGfEntry only deletes the previous signature once the entry is updated.
	 */
	public function testUpdateEntryDeletesPreviousSignature(): void {
		$previous = \GFSignature::get_signatures_folder() . 'previous.png';
		wp_mkdir_p( dirname( $previous ) );
		file_put_contents( $previous, 'previous' );
		\GFAPI::update_entry_field( $this->entry_id, $this->field_id, 'previous.png' );

		$query     = $this->update_entry_mutation();
		$variables = [
			'entryId' => $this->entry_id,
			'fieldId' => $this->field_id,
			'value'   => '',
		];

		// The field is required, so an empty value fails validation.
		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertEquals( $this->field_id, $actual['data']['updateGfEntry']['errors'][0]['id'] );
		$this->assertSame( 'previous.png', \GFAPI::get_entry( $this->entry_id )[ $this->field_id ] );
		$this->assertFileExists( $previous );

		// Update it with a valid value.
		$variables['value'] = $this->updated_field_value_input;

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEmpty( $actual['data']['updateGfEntry']['errors'] );
		$this->assertFileDoesNotExist( $previous );
		$this->assertFileExists( \GFSignature::get_signatures_folder() . \GFAPI::get_entry( $this->entry_id )[ $this->field_id ] );
	}

	/**
	 * Tests that updateGfDraftEntry only deletes the previous signature once the draft is updated.
	 */
	public function testUpdateDraftDeletesPreviousSignature(): void {
		$previous = \GFSignature::get_signatures_folder() . 'previous.png';
		wp_mkdir_p( dirname( $previous ) );
		file_put_contents( $previous, 'previous' );

		// createDraftEntry() also stores the GraphQL field values in the draft, which would still mention the previous image.
		$this->factory->draft_entry->delete( $this->draft_token );
		$this->draft_token = $this->factory->draft_entry->create_object(
			[
				'form_id'    => $this->form_id,
				'entry'      => [ $this->field_id => 'previous.png' ],
				'created_by' => $this->admin->ID,
			]
		);

		$query     = $this->update_draft_entry_mutation();
		$variables = [
			'resumeToken' => $this->draft_token,
			'fieldId'     => $this->field_id,
			'value'       => '',
		];

		// The field is required, so an empty value fails validation.
		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertEquals( $this->field_id, $actual['data']['updateGfDraftEntry']['errors'][0]['id'] );
		$this->assertSame( 'previous.png', GFUtils::get_draft_submission( $this->draft_token )['partial_entry'][ $this->field_id ] );
		$this->assertFileExists( $previous );

		// Update it with a valid value.
		$variables['value'] = $this->updated_field_value_input;

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEmpty( $actual['data']['updateGfDraftEntry']['errors'] );
		$this->assertFileDoesNotExist( $previous );
		$this->assertFileExists( \GFSignature::get_signatures_folder() . GFUtils::get_draft_submission( $this->draft_token )['partial_entry'][ $this->field_id ] );
	}

	/**
	 * Sets the correct Field Helper.
	 */
	public function field_helper() {
		return $this->tester->getPropertyHelper( 'SignatureField' );
	}

	/**
	 * Generates the form fields from factory. Must be wrappend in an array.
	 */
	public function generate_fields(): array {
		return [
			$this->factory->field->create(
				array_merge(
					$this->property_helper->values,
					[ 'isRequired' => true ]
				)
			),
		];
	}

	/**
	 * The value as expected in GraphQL.
	 */
	public function field_value() {
		return '.png';
	}

	public function field_value_input() {
		return 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAASwAAAC0CAYAAAAuPxHvAAAACXBIWXMAAA7EAAAOxAGVKw4bAAAETUlEQVR4nO3d23KbOgBAUdw5///LnKdME0/TYgeQNqz1ngxIaA++ID/WdV0XgIBfow8AYCvBAjIEC8gQLCBDsIAMwQIyBAvIECwgQ7CADMECMgQLyBAsIEOwgAzBAjIEC8gQLCBDsIAMwQIyBAvIECwgQ7CADMECMgQLyBAsIEOwgAzBAjIEC8gQLCBDsIAMwQIyBAvIECwgQ7CADMECMgQLyBAsIEOwgAzBAjIEC8gQLCBDsIAMwQIyBAvIECwgQ7CADMECMgQLyBAsIEOwgAzBAjIEC8gQLCBDsIAMwQIyBAvIECwgQ7CADMECMgQLyBAsIEOwgAzBAjL+G30AR3g8HqMPYVmWZVnXdfQhwKVcIlizBOrZn45LxOB9yWDNGqgtRAzelwhWOVBbfHd+QgZfTRmsqwdqK3dj8NUUwToiUCMX9pHBFTHu7LEOuNqvFqgtzr5rnH084B2nBmvPRXuFBSli8JpTgrXHwrzTYjszZHcaV/oOD9a7i89C+uqsiBl3ZnZosF5ZZBbK686ImHlhJocF61+LyUI4xtERM2+MdEiw/rZoXPDnOzJi5pMznfY9LBf2OB9jf0S4nv+neeZIU3xxlOP96/GfvWImYBxJsG5gy7OKz2ERsO99PqcrnE+JYF3cuw9WnxGw4mJ/HofH45E8j6rTgmViz7fnLhBHBKweL87nDuuijt6yZu+AXfGlI/s7JFjrutoiZqAR+2sdGTDx4oM7rAuZ6ftvewZMvPhwarC8j3WMwlMFn49hr3g9/9+jedUw3ul3WKK1ny0LaMax3itez38/4lxnHN8rG/rws8l+z9ZFXhzfWfdMs+/+HIZvL2PCt7vb7hez7EwrVvOYYgM/E/93dwvVn8z4/tFVx3pmp22RLFqvE6rvjQ7Y3cZ7FtPt6X73C+HVhXj38VoWe+PfydS/mnOHC8MW0vuz/9d1DQnWsrx3UV3lYvnJgrrKGJztpxEz7nMYFqxluc/C9atBsI+hwVqW/W/fR53OUS9DhAp+Gx6sD7O9cTryU6hJpgSmM02wPhv9kfXZJpwCmNKUuzUctdvlTEQKXjdlsJ7t+bDsKAIFP5cI1mffLfwZQiZKcKxcsL6zNRYed4GuywRrKxGCrl+jDwBgK8ECMgQLyBAsIEOwgAzBAjIEC8gQLCBDsIAMwQIyBAvIECwgQ7CADMECMgQLyBAsIEOwgAzBAjIEC8gQLCBDsIAMwQIyBAvIECwgQ7CADMECMgQLyBAsIEOwgAzBAjIEC8gQLCBDsIAMwQIyBAvIECwgQ7CADMECMgQLyBAsIEOwgAzBAjIEC8gQLCBDsIAMwQIyBAvIECwgQ7CADMECMgQLyBAsIEOwgAzBAjIEC8gQLCBDsIAMwQIyBAvIECwgQ7CADMECMgQLyBAsIEOwgAzBAjIEC8gQLCBDsIAMwQIyBAvIECwgQ7CADMECMgQLyBAsIEOwgAzBAjL+B69XbUab8vDaAAAAAElFTkSuQmCC';
	}

	/**
	 * The value as expected in GraphQL when updating from field_value().
	 */
	public function updated_field_value() {
		return '.png';
	}

	public function updated_field_value_input() {
		return 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAASwAAAC0CAYAAAAuPxHvAAAACXBIWXMAAA7EAAAOxAGVKw4bAAAETUlEQVR4nO3d23KbOgBAUdw5///LnKdME0/TYgeQNqz1ngxIaA++ID/WdV0XgIBfow8AYCvBAjIEC8gQLCBDsIAMwQIyBAvIECwgQ7CADMECMgQLyBAsIEOwgAzBAjIEC8gQLCBDsIAMwQIyBAvIECwgQ7CADMECMgQLyBAsIEOwgAzBAjIEC8gQLCBDsIAMwQIyBAvIECwgQ7CADMECMgQLyBAsIEOwgAzBAjIEC8gQLCBDsIAMwQIyBAvIECwgQ7CADMECMgQLyBAsIEOwgAzBAjIEC8gQLCBDsIAMwQIyBAvIECwgQ7CADMECMgQLyBAsIEOwgAzBAjL+G30AR3g8HqMPYVmWZVnXdfQhwKVcIlizBOrZn45LxOB9yWDNGqgtRAzelwhWOVBbfHd+QgZfTRmsqwdqK3dj8NUUwToiUCMX9pHBFTHu7LEOuNqvFqgtzr5rnH084B2nBmvPRXuFBSli8JpTgrXHwrzTYjszZHcaV/oOD9a7i89C+uqsiBl3ZnZosF5ZZBbK686ImHlhJocF61+LyUI4xtERM2+MdEiw/rZoXPDnOzJi5pMznfY9LBf2OB9jf0S4nv+neeZIU3xxlOP96/GfvWImYBxJsG5gy7OKz2ERsO99PqcrnE+JYF3cuw9WnxGw4mJ/HofH45E8j6rTgmViz7fnLhBHBKweL87nDuuijt6yZu+AXfGlI/s7JFjrutoiZqAR+2sdGTDx4oM7rAuZ6ftvewZMvPhwarC8j3WMwlMFn49hr3g9/9+jedUw3ul3WKK1ny0LaMax3itez38/4lxnHN8rG/rws8l+z9ZFXhzfWfdMs+/+HIZvL2PCt7vb7hez7EwrVvOYYgM/E/93dwvVn8z4/tFVx3pmp22RLFqvE6rvjQ7Y3cZ7FtPt6X73C+HVhXj38VoWe+PfydS/mnOHC8MW0vuz/9d1DQnWsrx3UV3lYvnJgrrKGJztpxEz7nMYFqxluc/C9atBsI+hwVqW/W/fR53OUS9DhAp+Gx6sD7O9cTryU6hJpgSmM02wPhv9kfXZJpwCmNKUuzUctdvlTEQKXjdlsJ7t+bDsKAIFP5cI1mffLfwZQiZKcKxcsL6zNRYed4GuywRrKxGCrl+jDwBgK8ECMgQLyBAsIEOwgAzBAjIEC8gQLCBDsIAMwQIyBAvIECwgQ7CADMECMgQLyBAsIEOwgAzBAjIEC8gQLCBDsIAMwQIyBAvIECwgQ7CADMECMgQLyBAsIEOwgAzBAjIEC8gQLCBDsIAMwQIyBAvIECwgQ7CADMECMgQLyBAsIEOwgAzBAjIEC8gQLCBDsIAMwQIyBAvIECwgQ7CADMECMgQLyBAsIEOwgAzBAjIEC8gQLCBDsIAMwQIyBAvIECwgQ7CADMECMgQLyBAsIEOwgAzBAjIEC8gQLCBDsIAMwQIyBAvIECwgQ7CADMECMgQLyBAsIEOwgAzBAjL+B69XbUab8vDaAAAAAElFTkSuQmCC';
	}

	/**
	 * The value as expected by Gravity Forms.
	 */
	public function value() {
		return [ $this->fields[0]['id'] => $this->field_value ];
	}

	/**
	 * The GraphQL query string.
	 */
	public function field_query(): string {
		return '
			... on SignatureField {
				adminLabel
				backgroundColor
				borderColor
				borderStyle
				borderWidth
				boxWidth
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
				personalData {
					isIdentificationField
					shouldErase
					shouldExport
				}
				penColor
				penSize
				value
			}
		';
	}

	/**
	 * SubmitForm mutation string.
	 */
	public function submit_form_mutation(): string {
		return '
			mutation ($formId: ID!, $fieldId: Int!, $value: String!, $draft: Boolean) {
				submitGfForm( input: { id: $formId, saveAsDraft: $draft, fieldValues: {id: $fieldId, value: $value}}) {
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
								... on SignatureField {
									value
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
			mutation updateGfEntry( $entryId: ID!, $fieldId: Int!, $value: String! ){
				updateGfEntry( input: { id: $entryId, shouldValidate: true, fieldValues: {id: $fieldId, value: $value} }) {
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
								... on SignatureField {
									value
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
			mutation updateGfDraftEntry( $resumeToken: ID!, $fieldId: Int!, $value: String! ){
				updateGfDraftEntry( input: {id: $resumeToken, idType: RESUME_TOKEN, shouldValidate: true, fieldValues: {id: $fieldId, value: $value} }) {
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
								... on SignatureField {
									value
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
		// $expected[] = $this->expected_field_value( 'value', $this->factory->entry->get_object_by_id( $this->entry_id )[ $form['fields'][0]->id ] );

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
										[
											$this->expected_field_value( 'value', self::NOT_FALSY ),
										]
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
		$this->assertStringEndsWith( $this->field_value, $actual_entry[ $form['fields'][0]->id ], 'Submit mutation entry value not equal' );
	}
}
