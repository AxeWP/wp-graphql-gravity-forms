<?php
/**
 * Test PostCategoryField.
 *
 * @package Tests\WPGraphQL\GF\Integration\Type\WPObject\FormField
 */

namespace Tests\WPGraphQL\GF\Integration\Type\WPObject\FormField;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\FormFieldTestCase;
use Tests\WPGraphQL\GF\TestCase\FormFieldTestCaseInterface;
use WPGraphQL\GF\Data\FieldValueInput\CheckboxValuesInput;
use WPGraphQL\GF\Model\FormField;
use WPGraphQL\GF\Registry\FieldChoiceRegistry;
use WPGraphQL\GF\Registry\FieldInputRegistry;
use WPGraphQL\GF\Registry\FormFieldRegistry;
use WPGraphQL\GF\Type\WPObject\FormField\FieldValue\CheckboxFieldValue;
use WPGraphQL\GF\Type\WPObject\FormField\FieldValue\FieldValues;
use WPGraphQL\GF\Type\WPObject\FormField\FormFields;
/**
 * Class - PostCategoryCheckboxFieldTest
 */
#[CoversClass( CheckboxFieldValue::class )]
#[CoversClass( CheckboxValuesInput::class )]
#[CoversClass( FieldChoiceRegistry::class )]
#[CoversClass( FieldInputRegistry::class )]
#[CoversClass( FieldValues::class )]
#[CoversClass( FormField::class )]
#[CoversClass( FormFieldRegistry::class )]
#[CoversClass( FormFields::class )]
class PostCategoryCheckboxFieldTest extends FormFieldTestCase implements FormFieldTestCaseInterface {
	public int $cat_id_1;
	public int $cat_id_2;

	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		$this->cat_id_1 = self::factory()->category->create();
		$this->cat_id_2 = self::factory()->category->create();

		parent::setUp();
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
		$this->runtestUpdateEntry();
	}

	/**
	 * Tests updating the draft field value with updateGfEntry.
	 */
	public function testUpdateDraft(): void {
		$this->runTestUpdateDraft();
	}

	/**
	 * Tests that the choices and inputs of an "all categories" field are built from the categories, like Gravity Forms renders them.
	 */
	public function testAllCategoriesChoicesAndInputs(): void {
		// The form editor saves new Category fields with all categories and no choices.
		$form_id = $this->create_form(
			[
				'fields' => [
					[
						'id'                   => 1,
						'type'                 => 'post_category',
						'label'                => 'Category',
						'inputType'            => 'checkbox',
						'displayAllCategories' => true,
						'choices'              => [],
					],
				],
			]
		);

		$actual = $this->query_form(
			$form_id,
			'formFields {
				nodes {
					... on PostCategoryCheckboxField {
						choices { text value }
						inputs { id label }
					}
				}
			}'
		);

		$categories = get_terms(
			[
				'taxonomy'   => 'category',
				'hide_empty' => false,
				'orderby'    => 'name',
			]
		);

		$expected_choices = [];
		foreach ( $categories as $category ) {
			$expected_choices[] = [
				'text'  => $category->name,
				'value' => (string) $category->term_id,
			];
		}

		$inputs = $actual['formFields']['nodes'][0]['inputs'];

		$this->assertSame( $expected_choices, $actual['formFields']['nodes'][0]['choices'] );
		$this->assertSame( wp_list_pluck( $expected_choices, 'text' ), wp_list_pluck( $inputs, 'label' ) );
		$this->assertSame( 1.1, $inputs[0]['id'] );
	}

	/**
	 * Sets the correct Field Helper.
	 */
	public function field_helper() {
		return $this->tester->getPropertyHelper( 'PostCategoryField' );
	}

	/**
	 * Generates the form fields from factory. Must be wrapped in an array.
	 */
	public function generate_fields(): array {
		return [
			$this->factory->field->create(
				array_merge(
					$this->property_helper->values,
					[ 'inputType' => 'checkbox' ],
					[
						'choices' => [
							[
								'text'       => self::factory()->category->get_object_by_id( $this->cat_id_1 )->name,
								'value'      => (string) ( self::factory()->category->get_object_by_id( $this->cat_id_1 )->term_id ),
								'isSelected' => false,
							],
							[
								'text'       => self::factory()->category->get_object_by_id( $this->cat_id_2 )->name,
								'value'      => (string) ( self::factory()->category->get_object_by_id( $this->cat_id_2 )->term_id ),
								'isSelected' => false,
							],
							[
								'text'       => 'Uncategorized',
								'value'      => '1',
								'isSelected' => true,
							],
						],
					],
					[
						'inputs' => [
							[
								'label' => self::factory()->category->get_object_by_id( $this->cat_id_1 )->name,
								'name'  => null,
								'id'    => '1.1',
							],
							[
								'label' => self::factory()->category->get_object_by_id( $this->cat_id_2 )->name,
								'name'  => null,
								'id'    => '1.2',
							],
							[
								'label' => 'Uncategorized',
								'name'  => null,
								'id'    => '1.3',
							],
						],
					],
				)
			),
		];
	}

	/**
	 * The value as expected in GraphQL.
	 *
	 * Gravity Forms builds the choices and inputs from the selected categories, without `isSelected` or input names.
	 */
	public function field_value() {
		return [
			[
				'inputId'         => (float) $this->fields[0]['inputs'][0]['id'],
				'text'            => $this->fields[0]['choices'][0]['text'],
				'value'           => (string) $this->fields[0]['choices'][0]['text'] . ':' . $this->fields[0]['choices'][0]['value'],
				'connectedChoice' => [
					'text'       => $this->fields[0]['choices'][0]['text'],
					'value'      => (string) $this->fields[0]['choices'][0]['value'],
					'isSelected' => null,
				],
				'connectedInput'  => [
					'id'    => (float) $this->fields[0]['inputs'][0]['id'],
					'label' => $this->fields[0]['inputs'][0]['label'],
					'name'  => '',
				],
			],
			[
				'inputId'         => (float) $this->fields[0]['inputs'][1]['id'],
				'text'            => $this->fields[0]['choices'][1]['text'],
				'value'           => null,
				'connectedChoice' => [
					'text'       => $this->fields[0]['choices'][1]['text'],
					'value'      => (string) $this->fields[0]['choices'][1]['value'],
					'isSelected' => null,
				],
				'connectedInput'  => [
					'id'    => (float) $this->fields[0]['inputs'][1]['id'],
					'label' => $this->fields[0]['inputs'][1]['label'],
					'name'  => '',
				],
			],
			[
				'inputId'         => (float) $this->fields[0]['inputs'][2]['id'],
				'text'            => $this->fields[0]['choices'][2]['text'],
				'value'           => (string) $this->fields[0]['choices'][2]['text'] . ':' . $this->fields[0]['choices'][2]['value'],
				'connectedChoice' => [
					'text'       => $this->fields[0]['choices'][2]['text'],
					'value'      => (string) $this->fields[0]['choices'][2]['value'],
					'isSelected' => null,
				],
				'connectedInput'  => [
					'id'    => (float) $this->fields[0]['inputs'][2]['id'],
					'label' => $this->fields[0]['inputs'][2]['label'],
					'name'  => '',
				],
			],
		];
	}

	/**
	 * The graphql field value input.
	 */
	public function field_value_input() {
		$field_value = $this->field_value();
		return [
			[
				'inputId' => $field_value[0]['inputId'],
				'value'   => (string) $this->fields[0]['choices'][0]['value'],
			],
			[
				'inputId' => $field_value[1]['inputId'],
				'value'   => (string) $field_value[1]['value'],
			],
			[
				'inputId' => $field_value[2]['inputId'],
				'value'   => (string) $this->fields[0]['choices'][2]['value'],
			],
		];
	}

	/**
	 * The graphql field value input.
	 */
	public function updated_field_value_input() {
		$field_value = $this->updated_field_value();
		return [
			[
				'inputId' => $field_value[0]['inputId'],
				'value'   => $field_value[0]['value'],
			],
			[
				'inputId' => $field_value[1]['inputId'],
				'value'   => (string) $this->fields[0]['choices'][1]['value'],
			],
			[
				'inputId' => $field_value[2]['inputId'],
				'value'   => (string) $this->fields[0]['choices'][2]['value'],
			],
		];
	}

	public function updated_draft_field_value() {
		return [
			[
				'inputId' => (float) $this->fields[0]['inputs'][0]['id'],
				'text'    => $this->fields[0]['choices'][0]['text'],
				'value'   => null,
			],
			[
				'inputId' => (float) $this->fields[0]['inputs'][1]['id'],
				'text'    => $this->fields[0]['choices'][1]['text'],
				'value'   => (string) $this->fields[0]['choices'][1]['value'],
			],
			[
				'inputId' => (float) $this->fields[0]['inputs'][2]['id'],
				'text'    => $this->fields[0]['choices'][2]['text'],
				'value'   => (string) $this->fields[0]['choices'][2]['value'],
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
				'value'   => (string) $this->fields[0]['choices'][1]['text'] . ':' . (string) $this->fields[0]['choices'][1]['value'],
			],
			[
				'inputId' => (float) $this->fields[0]['inputs'][2]['id'],
				'text'    => $this->fields[0]['choices'][2]['text'],
				'value'   => (string) $this->fields[0]['choices'][2]['text'] . ':' . (string) $this->fields[0]['choices'][2]['value'],
			],
		];
	}

	/**
	 * The value as expected by Gravity Forms.
	 */
	public function value() {
		return [
			(string) $this->field_value[0]['inputId'] => (string) $this->field_value[0]['value'],
			(string) $this->field_value[2]['inputId'] => (string) $this->field_value[2]['value'],
		];
	}

	/**
	 * The GraphQL query string.
	 */
	public function field_query(): string {
		return '... on PostCategoryField {
				adminLabel
				canPrepopulate
				choices {
					isSelected
					text
					value
				}
				conditionalLogic {
					actionType
					logicType
					rules{
						fieldId
						operator
						value
					}
				}
				cssClass
				description
				descriptionPlacement
				dropdownPlaceholder
				errorMessage
				hasAllCategories
				hasChoiceValue
				inputName
				isRequired
				label
				labelPlacement
				pageNumber
				personalData {
					isIdentificationField
					shouldErase
					shouldExport
				}
				shouldAllowDuplicates
				size
				... on PostCategoryCheckboxField {
					checkboxValues {
						inputId
						text
						value
						connectedChoice {
							text
							value
							... on PostCategoryFieldChoice {
								isSelected
							}
						}
						connectedInput {
							id
							label
							... on PostCategoryCheckboxInputProperty {
								name
							}
						}
					}
					hasSelectAll
					inputs {
						id
						label
						name
					}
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
								... on PostCategoryCheckboxField {
									checkboxValues {
										inputId
										text
										value
										connectedChoice {
											text
											value
											... on PostCategoryFieldChoice {
												isSelected
											}
										}
										connectedInput {
											id
											label
											... on PostCategoryCheckboxInputProperty {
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
								... on PostCategoryCheckboxField {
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
								... on PostCategoryCheckboxField {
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
		$this->assertEquals( (string) $this->field_value[0]['value'], $actual_entry[ $form['fields'][0]['inputs'][0]['id'] ] );
		$this->assertEquals( (string) $this->field_value[1]['value'], $actual_entry[ $form['fields'][0]['inputs'][1]['id'] ] );
		$this->assertEquals( (string) $this->field_value[2]['value'], $actual_entry[ $form['fields'][0]['inputs'][2]['id'] ] );
	}
}
