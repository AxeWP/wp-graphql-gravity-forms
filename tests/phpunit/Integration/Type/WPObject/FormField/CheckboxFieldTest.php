<?php
/**
 * Test CheckboxField.
 *
 * @package Tests\WPGraphQL\GF\Integration\Type\WPObject\FormField
 */

namespace Tests\WPGraphQL\GF\Integration\Type\WPObject\FormField;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\FormFieldTestCase;
use Tests\WPGraphQL\GF\TestCase\FormFieldTestCaseInterface;
use WPGraphQL\GF\Data\EntryObjectMutation;
use WPGraphQL\GF\Data\FieldValueInput\CheckboxValuesInput;
use WPGraphQL\GF\Model\FormField;
use WPGraphQL\GF\Registry\FieldChoiceRegistry;
use WPGraphQL\GF\Registry\FieldInputRegistry;
use WPGraphQL\GF\Registry\FormFieldRegistry;
use WPGraphQL\GF\Type\WPObject\FormField\FieldValue\CheckboxFieldValue;
use WPGraphQL\GF\Type\WPObject\FormField\FieldValue\FieldValues;
use WPGraphQL\GF\Type\WPObject\FormField\FormFields;
/**
 * Class - CheckboxFieldTest
 */
#[CoversClass( CheckboxFieldValue::class )]
#[CoversClass( CheckboxValuesInput::class )]
#[CoversClass( EntryObjectMutation::class )]
#[CoversClass( FieldChoiceRegistry::class )]
#[CoversClass( FieldInputRegistry::class )]
#[CoversClass( FieldValues::class )]
#[CoversClass( FormField::class )]
#[CoversClass( FormFieldRegistry::class )]
#[CoversClass( FormFields::class )]
class CheckboxFieldTest extends FormFieldTestCase implements FormFieldTestCaseInterface {
	/**
	 * Tests the field properties and values.
	 */
	public function testField(): void {
		$this->runTestField();
	}

	/**
	 * Tests that zeros aren't treated as empty values.
	 */
	public function testZeroValue(): void {
		\GFAPI::update_entry_field( $this->entry_id, $this->fields[0]['inputs'][0]['id'], '0' );

		$actual = $this->graphql(
			[
				'query'     => 'query( $id: ID! ) { gfEntry( id: $id, idType: DATABASE_ID ) { formFields { nodes { ... on CheckboxField { checkboxValues { value } } } } } }',
				'variables' => [ 'id' => $this->entry_id ],
			]
		);

		$this->assertSame( '0', $actual['data']['gfEntry']['formFields']['nodes'][0]['checkboxValues'][0]['value'] );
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
	 * Sets the correct Field Helper.
	 */
	public function field_helper() {
		return $this->tester->getPropertyHelper( 'CheckboxField' );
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
		return [
			[
				'inputId'         => (float) $this->fields[0]['inputs'][0]['id'],
				'text'            => $this->fields[0]['choices'][0]['text'],
				'value'           => $this->fields[0]['choices'][0]['value'],
				'connectedChoice' => [
					'text'       => $this->fields[0]['choices'][0]['text'],
					'value'      => $this->fields[0]['choices'][0]['value'],
					'isSelected' => $this->fields[0]['choices'][0]['isSelected'],
				],
				'connectedInput'  => [
					'id'    => (float) $this->fields[0]['inputs'][0]['id'],
					'label' => $this->fields[0]['inputs'][0]['label'],
					'name'  => $this->fields[0]['inputs'][0]['name'],
				],
			],
			[
				'inputId'         => (float) $this->fields[0]['inputs'][1]['id'],
				'text'            => $this->fields[0]['choices'][1]['text'],
				'value'           => null,
				'connectedChoice' => [
					'text'       => $this->fields[0]['choices'][1]['text'],
					'value'      => $this->fields[0]['choices'][1]['value'],
					'isSelected' => $this->fields[0]['choices'][1]['isSelected'],
				],
				'connectedInput'  => [
					'id'    => (float) $this->fields[0]['inputs'][1]['id'],
					'label' => $this->fields[0]['inputs'][1]['label'],
					'name'  => $this->fields[0]['inputs'][1]['name'],
				],
			],
			[
				'inputId'         => (float) $this->fields[0]['inputs'][2]['id'],
				'text'            => $this->fields[0]['choices'][2]['text'],
				'value'           => $this->fields[0]['choices'][2]['value'],
				'connectedChoice' => [
					'text'       => $this->fields[0]['choices'][2]['text'],
					'value'      => $this->fields[0]['choices'][2]['value'],
					'isSelected' => $this->fields[0]['choices'][2]['isSelected'],
				],
				'connectedInput'  => [
					'id'    => (float) $this->fields[0]['inputs'][2]['id'],
					'label' => $this->fields[0]['inputs'][2]['label'],
					'name'  => $this->fields[0]['inputs'][2]['name'],
				],
			],
		];
	}

	public function field_value_input() {
		$field_value = $this->field_value();
		return [
			[
				'inputId' => $field_value[0]['inputId'],
				'value'   => $field_value[0]['value'],
			],
			[
				'inputId' => $field_value[1]['inputId'],
				'value'   => $field_value[1]['value'],
			],
			[
				'inputId' => $field_value[2]['inputId'],
				'value'   => $field_value[2]['value'],
			],
		];
	}

	/**
	 * The value as expected in GraphQL when updating from field_value().
	 */
	public function updated_field_value() {
		return [
			[
				'inputId' => (float) $this->fields[0]['inputs'][0]['id'],
				'text'    => $this->fields[0]['choices'][0]['text'],
				'value'   => null,
			],
			[
				'inputId' => (float) $this->fields[0]['inputs'][1]['id'],
				'text'    => $this->fields[0]['choices'][1]['text'],
				'value'   => $this->fields[0]['choices'][1]['value'],
			],
			[
				'inputId' => (float) $this->fields[0]['inputs'][2]['id'],
				'text'    => $this->fields[0]['choices'][2]['text'],
				'value'   => $this->fields[0]['choices'][2]['value'],
			],
		];
	}

	public function updated_field_value_input() {
		$field_value = $this->updated_field_value();
		return [
			[
				'inputId' => $field_value[0]['inputId'],
				'value'   => $field_value[0]['value'],
			],
			[
				'inputId' => $field_value[1]['inputId'],
				'value'   => $field_value[1]['value'],
			],
			[
				'inputId' => $field_value[2]['inputId'],
				'value'   => $field_value[2]['value'],
			],
		];
	}

	/**
	 * The value as expected by Gravity Forms.
	 */
	public function value() {
		return [
			(string) $this->field_value[0]['inputId'] => $this->field_value[0]['value'],
			(string) $this->field_value[2]['inputId'] => $this->field_value[2]['value'],
		];
	}

	/**
	 * The GraphQL query string.
	 */
	public function field_query(): string {
		return '
			... on CheckboxField {
				adminLabel
				canPrepopulate
				checkboxValues {
					inputId
					text
					value
					connectedChoice {
						text
						value
						... on CheckboxFieldChoice {
							isSelected
						}
					}
					connectedInput {
						id
						label
						... on CheckboxInputProperty {
							name
						}
					}
				}
				choices {
					isSelected
					text
					value
				}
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
				displayOnly
				errorMessage
				hasChoiceValue
				hasSelectAll
				inputName
				inputs {
					id
					label
					name
				}
				isRequired
				label
				labelPlacement
				personalData {
					isIdentificationField
					shouldErase
					shouldExport
				}
			}
		';
	}

	/**
	 * SubmitForm mutation string.
	 */
	public function submit_form_mutation(): string {
		return '
			mutation ($formId: ID!, $fieldId: Int!, $value: [CheckboxFieldInput]!, $draft: Boolean) {
				submitGfForm( input: { id: $formId, saveAsDraft: $draft, fieldValues: {id: $fieldId, checkboxValues: $value}}) {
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
								... on CheckboxField {
									checkboxValues {
										inputId
										text
										value
										connectedChoice {
											text
											value
											... on CheckboxFieldChoice {
												isSelected
											}
										}
										connectedInput {
											id
											label
											... on CheckboxInputProperty {
												name
											}
										}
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
			mutation updateGfEntry( $entryId: ID!, $fieldId: Int!, $value: [CheckboxFieldInput]! ){
				updateGfEntry( input: { id: $entryId, shouldValidate: true, fieldValues: {id: $fieldId, checkboxValues: $value} }) {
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
								... on CheckboxField {
									checkboxValues {
										inputId
										text
										value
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
			mutation updateGfDraftEntry( $resumeToken: ID!, $fieldId: Int!, $value: [CheckboxFieldInput]! ){
				updateGfDraftEntry( input: {id: $resumeToken, idType: RESUME_TOKEN, shouldValidate: true, fieldValues: {id: $fieldId, checkboxValues: $value} }) {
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
								... on CheckboxField {
									checkboxValues {
										inputId
										text
										value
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
		$expected   = $this->getExpectedFormFieldValues( $form['fields'][0] );
		$expected[] = $this->expected_field_value( 'checkboxValues', $this->field_value );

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
											$this->expected_field_value( 'checkboxValues', $value ),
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
		$this->assertEquals( $this->field_value[0]['value'], $actual_entry[ $form['fields'][0]['inputs'][0]['id'] ] );
		$this->assertEquals( $this->field_value[1]['value'], $actual_entry[ $form['fields'][0]['inputs'][1]['id'] ] );
		$this->assertEquals( $this->field_value[2]['value'], $actual_entry[ $form['fields'][0]['inputs'][2]['id'] ] );
	}
}
