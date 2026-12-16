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
use WPGraphQL\GF\Data\FieldValueInput\ValueInput;
use WPGraphQL\GF\Model\FormField;
use WPGraphQL\GF\Registry\FieldChoiceRegistry;
use WPGraphQL\GF\Registry\FormFieldRegistry;
use WPGraphQL\GF\Type\WPObject\FormField\FieldValue\FieldValues;
use WPGraphQL\GF\Type\WPObject\FormField\FormFields;
/**
 * Class - PostCategorySelectFieldTest
 */
#[CoversClass( FieldChoiceRegistry::class )]
#[CoversClass( FieldValues::class )]
#[CoversClass( FormField::class )]
#[CoversClass( FormFieldRegistry::class )]
#[CoversClass( FormFields::class )]
#[CoversClass( ValueInput::class )]
class PostCategorySelectFieldTest extends FormFieldTestCase implements FormFieldTestCaseInterface {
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
	 * Tests that the choices of an "all categories" field are built from the categories, like Gravity Forms renders them.
	 */
	public function testAllCategoriesChoices(): void {
		// The form editor saves new Category fields with all categories and no choices.
		$actual = $this->query_category_choices(
			[
				'displayAllCategories'       => true,
				'categoryInitialItemEnabled' => true,
				'categoryInitialItem'        => 'Pick one',
				'choices'                    => [],
			]
		);

		$categories = get_terms(
			[
				'taxonomy'   => 'category',
				'hide_empty' => false,
				'orderby'    => 'name',
			]
		);

		$expected = [
			[
				'text'  => 'Pick one',
				'value' => '',
			],
		];
		foreach ( $categories as $category ) {
			$expected[] = [
				'text'  => $category->name,
				'value' => (string) $category->term_id,
			];
		}

		$this->assertSame( $expected, $actual );
	}

	/**
	 * Tests that the choices of a field with selected categories use the categories' current names.
	 */
	public function testSelectedCategoriesChoicesUseCurrentNames(): void {
		$actual = $this->query_category_choices(
			[
				'displayAllCategories' => false,
				'choices'              => [
					[
						'text'  => 'Old name',
						'value' => (string) $this->cat_id_2,
					],
				],
			]
		);

		$this->assertSame(
			[
				[
					'text'  => get_term( $this->cat_id_2 )->name,
					'value' => (string) $this->cat_id_2,
				],
			],
			$actual
		);
	}

	/**
	 * Creates a form with a Post Category select field and queries its choices.
	 *
	 * @param array<string,mixed> $args The field properties.
	 *
	 * @return array<int,array<string,string>>
	 */
	private function query_category_choices( array $args ): array {
		$form_id = $this->create_form(
			[
				'fields' => [
					array_merge(
						[
							'id'        => 1,
							'type'      => 'post_category',
							'label'     => 'Category',
							'inputType' => 'select',
						],
						$args
					),
				],
			]
		);

		$actual = $this->query_form(
			$form_id,
			'formFields {
				nodes {
					... on PostCategorySelectField {
						choices { text value }
					}
				}
			}'
		);

		return $actual['formFields']['nodes'][0]['choices'];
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
					[ 'inputType' => 'select' ],
					[
						'choices' => [
							[
								'text'       => self::factory()->category->get_object_by_id( $this->cat_id_1 )->name,
								'value'      => (string) self::factory()->category->get_object_by_id( $this->cat_id_1 )->term_id,
								'isSelected' => false,
							],
							[
								'text'       => self::factory()->category->get_object_by_id( $this->cat_id_2 )->name,
								'value'      => (string) self::factory()->category->get_object_by_id( $this->cat_id_2 )->term_id,
								'isSelected' => false,
							],
							[
								'text'       => 'Uncategorized',
								'value'      => '1',
								'isSelected' => true,
							],
						],
					],
				)
			),
		];
	}

	/**
	 * The value as expected in GraphQL.
	 */
	public function field_value() {
		return $this->fields[0]['choices'][0]['text'] . ':' . $this->fields[0]['choices'][0]['value'];
	}

	/**
	 * The graphql field value input.
	 */
	public function field_value_input() {
		return $this->fields[0]['choices'][0]['value'];
	}

	/**
	 * The graphql field value input.
	 */
	public function updated_field_value_input() {
		return $this->fields[0]['choices'][2]['value'];
	}

	/**
	 * The value as expected in GraphQL when updating from field_value().
	 */
	public function updated_field_value() {
		return $this->fields[0]['choices'][2]['text'] . ':' . $this->fields[0]['choices'][2]['value'];
	}

	/**
	 * The value as expected by Gravity Forms.
	 */
	public function value() {
		return [ (string) $this->fields[0]['id'] => $this->field_value_input ];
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
				... on PostCategorySelectField {
					autocompleteAttribute
					defaultValue
					hasAutocomplete
					hasEnhancedUI
					placeholder
					value
				}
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
								... on PostCategorySelectField {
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
								... on PostCategorySelectField {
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
								... on PostCategorySelectField {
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
		$expected   = $this->getExpectedFormFieldValues( $form['fields'][0] );
		$expected[] = $this->expected_field_value( 'value', $this->field_value_input );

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
											$this->expectedField( 'value', self::NOT_FALSY ),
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
		$this->assertEquals( $this->field_value, $actual_entry[ $form['fields'][0]->id ], 'Submit mutation entry value not equal' );
	}
}
