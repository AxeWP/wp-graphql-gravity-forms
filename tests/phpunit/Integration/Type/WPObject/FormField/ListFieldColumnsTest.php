<?php
/**
 * Test List type with columns enabled
 *
 * @package Tests\WPGraphQL\GF\Integration\Type\WPObject\FormField
 */

namespace Tests\WPGraphQL\GF\Integration\Type\WPObject\FormField;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\FormFieldTestCase;
use Tests\WPGraphQL\GF\TestCase\FormFieldTestCaseInterface;
use WPGraphQL\GF\Data\FieldValueInput\ListValuesInput;
use WPGraphQL\GF\Model\FormField;
use WPGraphQL\GF\Registry\FieldChoiceRegistry;
use WPGraphQL\GF\Registry\FormFieldRegistry;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithColumns;
use WPGraphQL\GF\Type\WPObject\FormField\FieldValue\FieldValues;
use WPGraphQL\GF\Type\WPObject\FormField\FormFields;

/**
 * Class - ListFieldColumnsTest
 */
#[CoversClass( FieldChoiceRegistry::class )]
#[CoversClass( FieldValues::class )]
#[CoversClass( FieldWithColumns::class )]
#[CoversClass( FormField::class )]
#[CoversClass( FormFieldRegistry::class )]
#[CoversClass( FormFields::class )]
#[CoversClass( ListValuesInput::class )]
class ListFieldColumnsTest extends FormFieldTestCase implements FormFieldTestCaseInterface {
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
	 * Sets the correct Field Helper.
	 */
	public function field_helper() {
		return $this->tester->getPropertyHelper(
			'ListField',
			[
				'enableColumns' => true,
				'choices'       => [
					[
						'text'  => 'firstCol',
						'value' => 'firstCol',
					],
					[
						'text'  => 'secondCol',
						'value' => 'secondCol',
					],
				],
			]
		);
	}

	public function generate_form_args() {
		$args = [
			'confirmations' => null,
			'notifications' => null,
			'button'        => [
				'conditionalLogic' => null,
			],
		];
		return $this->tester->getFormDefaultArgs( $args );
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
			[ 'values' => [ 'first', 'second' ] ],
			[ 'values' => [ 'third', 'fourth' ] ],
		];
	}

	public function field_value_input() {
		$field_value = $this->field_value;
		return [
			[
				'rowValues' => $field_value[0]['values'],
			],
			[
				'rowValues' => $field_value[1]['values'],
			],
		];
	}

	/**
	 * The value as expected in GraphQL when updating from field_value().
	 */
	public function updated_field_value() {
		return [
			[ 'values' => [ 'fifth', 'sixth' ] ],
			[ 'values' => [ 'seventh', 'eight' ] ],
		];
	}

	public function updated_field_value_input() {
		$field_value = $this->updated_field_value;
		return [
			[
				'rowValues' => $field_value[0]['values'],
			],
			[
				'rowValues' => $field_value[1]['values'],
			],
		];
	}

	/**
	 * The value as expected by Gravity Forms.
	 */
	public function value() {
		$field_value = $this->field_value;

		return [
			(string) $this->fields[0]->id => maybe_serialize(
				[
					[
						'firstCol'  => $field_value[0]['values'][0],
						'secondCol' => $field_value[0]['values'][1],
					],
					[
						'firstCol'  => $field_value[1]['values'][0],
						'secondCol' => $field_value[1]['values'][1],
					],
				]
			),
		];
	}

	/**
	 * The GraphQL query string.
	 */
	public function field_query(): string {
		return '
			... on ListField {
				addIconUrl
				adminLabel
				canPrepopulate
				choices {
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
				deleteIconUrl
				description
				descriptionPlacement
				errorMessage
				hasColumns
				inputName
				isRequired
				label
				labelPlacement
				listValues {
					values
				}
				maxRows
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
			mutation ($formId: ID!, $fieldId: Int!, $value: [ListFieldInput]!, $draft: Boolean) {
				submitGfForm( input: { id: $formId, saveAsDraft: $draft, fieldValues: {id: $fieldId, listValues: $value}}) {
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
								... on ListField {
									listValues {
										values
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
			mutation updateGfEntry( $entryId: ID!, $fieldId: Int!, $value: [ListFieldInput] ){
				updateGfEntry( input: { id: $entryId, shouldValidate: true, fieldValues: {id: $fieldId, listValues: $value} }) {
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
								... on ListField {
									listValues {
										values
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
			mutation updateGfDraftEntry( $resumeToken: ID!, $fieldId: Int!, $value: [ListFieldInput]! ){
				updateGfDraftEntry( input: {id: $resumeToken, idType: RESUME_TOKEN, shouldValidate: true, fieldValues: {id: $fieldId, listValues: $value} }) {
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
								... on ListField {
									listValues {
										values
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
		$expected[] = $this->expected_field_value( 'listValues', $this->field_value );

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
											$this->expected_field_value( 'listValues', $value ),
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
		$actual_value = maybe_unserialize( $actual_entry[ $form['fields'][0]->id ], true );

		// Convert to GraphQL ListFieldInput.
		$converted_value = array_map( static fn ( $value ) => [ 'values' => array_values( $value ) ], $actual_value );

		$this->assertEquals( $this->field_value, $converted_value, 'Submit mutation entry value not equal' );
	}
}
