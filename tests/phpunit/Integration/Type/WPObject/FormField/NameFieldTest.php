<?php
/**
 * Test NameField.
 *
 * @package Tests\WPGraphQL\GF\Integration\Type\WPObject\FormField
 */

namespace Tests\WPGraphQL\GF\Integration\Type\WPObject\FormField;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\FormFieldTestCase;
use Tests\WPGraphQL\GF\TestCase\FormFieldTestCaseInterface;
use WPGraphQL\GF\Data\EntryObjectMutation;
use WPGraphQL\GF\Data\FieldValueInput\NameValuesInput;
use WPGraphQL\GF\Model\FormField;
use WPGraphQL\GF\Registry\FieldChoiceRegistry;
use WPGraphQL\GF\Registry\FieldInputRegistry;
use WPGraphQL\GF\Registry\FormFieldRegistry;
use WPGraphQL\GF\Type\WPInterface\FieldChoiceSetting\ChoiceWithName;
use WPGraphQL\GF\Type\WPInterface\FieldInputSetting\InputWithName;
use WPGraphQL\GF\Type\WPObject\FormField\FieldValue\FieldValues;
use WPGraphQL\GF\Type\WPObject\FormField\FormFields;
/**
 * Class - NameFieldTest
 */
#[CoversClass( ChoiceWithName::class )]
#[CoversClass( EntryObjectMutation::class )]
#[CoversClass( FieldChoiceRegistry::class )]
#[CoversClass( FieldInputRegistry::class )]
#[CoversClass( FieldValues::class )]
#[CoversClass( FormField::class )]
#[CoversClass( FormFieldRegistry::class )]
#[CoversClass( FormFields::class )]
#[CoversClass( InputWithName::class )]
#[CoversClass( NameValuesInput::class )]
class NameFieldTest extends FormFieldTestCase implements FormFieldTestCaseInterface {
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
		$this->runtestUpdateEntry();
	}

	/**
	 * Tests updating the draft field value with updateGfEntry.
	 */
	public function testUpdateDraft(): void {
		$this->runTestUpdateDraft();
	}

	/**
	 * Tests that `hasChoiceValue` is read from each input.
	 */
	public function testInputHasChoiceValue(): void {
		$form_id = $this->create_form(
			[
				'fields' => [
					[
						'id'     => 2,
						'type'   => 'name',
						'label'  => 'Name',
						'inputs' => array_map(
							static fn ( string $label, int $index ): array => [
								'id'                => '2.' . $index,
								'label'             => $label,
								'enableChoiceValue' => 2 === $index,
							],
							[ 'Prefix', 'First', 'Middle', 'Last', 'Suffix' ],
							[ 2, 3, 4, 6, 8 ]
						),
					],
				],
			]
		);

		$actual = $this->query_form( $form_id, 'formFields { nodes { ... on NameField { inputs { ... on NameInputProperty { hasChoiceValue } } } } }' );

		$this->assertSame( [ true, false, false, false, false ], array_column( $actual['formFields']['nodes'][0]['inputs'], 'hasChoiceValue' ) );
	}

	/**
	 * Sets the correct Field Helper.
	 */
	public function field_helper() {
		return $this->tester->getPropertyHelper( 'NameField' );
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
			'first'  => 'Martin',
			'last'   => 'King',
			'middle' => 'Luthor',
			'prefix' => 'Dr.',
			'suffix' => 'Jr.',
		];
	}

	/**
	 * The graphql field value input.
	 */
	public function field_value_input() {
		return $this->field_value;
	}

	/**
	 * Sets the value as expected by Gravity Forms.
	 */
	public function value() {
		return [
			$this->fields[0]['inputs'][0]['id'] => $this->field_value['prefix'],
			$this->fields[0]['inputs'][1]['id'] => $this->field_value['first'],
			$this->fields[0]['inputs'][2]['id'] => $this->field_value['middle'],
			$this->fields[0]['inputs'][3]['id'] => $this->field_value['last'],
			$this->fields[0]['inputs'][4]['id'] => $this->field_value['suffix'],
		];
	}

	/**
	 * The value as expected in GraphQL when updating from field_value().
	 */
	public function updated_field_value() {
			return [
				'first'  => 'Martina',
				'last'   => 'Queen',
				'middle' => 'Lucia',
				'prefix' => 'Prof.',
				'suffix' => 'Sr.',
			];
	}

	/**
	 * The GraphQL query string.
	 */
	public function field_query(): string {
		return '
			... on NameField {
				adminLabel
				canPrepopulate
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
				hasAutocomplete
				inputName
				inputs {
					autocompleteAttribute
					choices {
						isSelected
						text
						value
					}
					customLabel
					defaultValue
					hasChoiceValue
					id
					isHidden
					key
					label
					name
					placeholder
				}
				isRequired
				labelPlacement
				label
				personalData {
					isIdentificationField
					shouldErase
					shouldExport
				}
				subLabelPlacement
				nameValues {
					first
					last
					middle
					prefix
					suffix
				}
			}
		';
	}

	/**
	 * SubmitForm mutation string.
	 */
	public function submit_form_mutation(): string {
		return '
			mutation ($formId: ID!, $fieldId: Int!, $value: NameFieldInput!, $draft: Boolean) {
				submitGfForm( input: { id: $formId, saveAsDraft: $draft, fieldValues: {id: $fieldId, nameValues: $value}}) {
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
								... on NameField {
									nameValues {
										first
										last
										middle
										prefix
										suffix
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
			mutation updateGfEntry( $entryId: ID!, $fieldId: Int!, $value: NameFieldInput! ){
				updateGfEntry( input: { id: $entryId, shouldValidate: true, fieldValues: {id: $fieldId, nameValues: $value} }) {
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
								... on NameField {
									nameValues {
										first
										last
										middle
										prefix
										suffix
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
			mutation updateGfDraftEntry( $resumeToken: ID!, $fieldId: Int!, $value: NameFieldInput! ){
				updateGfDraftEntry( input: {id: $resumeToken, idType: RESUME_TOKEN, shouldValidate: true, fieldValues: {id: $fieldId, nameValues: $value} }) {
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
								... on NameField {
									nameValues {
										first
										last
										middle
										prefix
										suffix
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
		$expected[] = $this->expected_field_value( 'nameValues', $this->field_value );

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
											$this->expected_field_value( 'nameValues', $value ),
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
		$this->assertEquals( $this->field_value['prefix'], $actual_entry[ $form['fields'][0]['inputs'][0]['id'] ], 'Submit mutation entry value 1 not equal' );
		$this->assertEquals( $this->field_value['first'], $actual_entry[ $form['fields'][0]['inputs'][1]['id'] ], 'Submit mutation entry value 2 not equal' );
		$this->assertEquals( $this->field_value['middle'], $actual_entry[ $form['fields'][0]['inputs'][2]['id'] ], 'Submit mutation entry value 3 not equal' );
		$this->assertEquals( $this->field_value['last'], $actual_entry[ $form['fields'][0]['inputs'][3]['id'] ], 'Submit mutation entry value 4 not equal' );
		$this->assertEquals( $this->field_value['suffix'], $actual_entry[ $form['fields'][0]['inputs'][4]['id'] ], 'Submit mutation entry value 5 not equal' );
	}
}
