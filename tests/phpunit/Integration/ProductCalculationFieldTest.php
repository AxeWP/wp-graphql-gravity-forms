<?php
/**
 * Test ProductCalculationField.
 *
 * @package Tests\WPGraphQL\GF
 */

namespace Tests\WPGraphQL\GF\Integration;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\FormFieldTestCase;
use Tests\WPGraphQL\GF\TestCase\FormFieldTestCaseInterface;
use WPGraphQL\GF\Data\FieldValueInput\ProductValueInput;
use WPGraphQL\GF\Model\FormField;
use WPGraphQL\GF\Registry\FormFieldRegistry;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithDisableQuantity;
use WPGraphQL\GF\Type\WPObject\FormField\FieldValue\FieldValues;
use WPGraphQL\GF\Type\WPObject\FormField\FormFields;
/**
 * Class -ProductCalculationFieldTest
 */
#[CoversClass( FieldValues::class )]
#[CoversClass( FieldWithDisableQuantity::class )]
#[CoversClass( FormField::class )]
#[CoversClass( FormFieldRegistry::class )]
#[CoversClass( FormFields::class )]
#[CoversClass( ProductValueInput::class )]
class ProductCalculationFieldTest extends FormFieldTestCase implements FormFieldTestCaseInterface {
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
	 * Tests that each calculated price uses the form of its own entry.
	 */
	public function testCalculatedPriceForMultipleForms(): void {
		// Use a field ID that isn't on the other form, since Gravity Forms calculates fields missing from the form as 0.
		$fields                        = $this->generate_fields();
		$fields[0]->id                 = 5;
		$fields[0]->inputs             = [ [ 'id' => '5.1' ], [ 'id' => '5.2' ], [ 'id' => '5.3' ] ];
		$fields[0]->calculationFormula = '{:5.3} * 3';

		$form_id  = $this->factory->form->create( array_merge( [ 'fields' => $fields ], $this->form_args ) );
		$entry_id = $this->factory->entry->create(
			[
				'form_id' => $form_id,
				'5.1'     => 'Other product',
				'5.2'     => '$3.00',
				'5.3'     => '1',
			]
		);

		$query = '
			query {
				gfEntries {
					nodes {
						... on GfSubmittedEntry {
							databaseId
						}
						formFields {
							nodes {
								... on ProductCalculationField {
									productValues {
										price
									}
								}
							}
						}
					}
				}
			}
		';

		$actual = $this->graphql( compact( 'query' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );

		$prices = [];
		foreach ( $actual['data']['gfEntries']['nodes'] as $node ) {
			$prices[ $node['databaseId'] ] = $node['formFields']['nodes'][0]['productValues']['price'];
		}

		$this->assertEquals(
			[
				$this->entry_id => '$2.00',
				$entry_id       => '$3.00',
			],
			$prices
		);

		$this->factory->entry->delete( $entry_id );
		$this->factory->form->delete( $form_id );
	}

	/**
	 * Sets the correct Field Helper.
	 */
	public function field_helper() {
		return $this->tester->getPropertyHelper( 'ProductField' );
	}

	/**
	 * Generates the form fields from factory. Must be wrapped in an array.
	 */
	public function generate_fields(): array {
		$label = $this->property_helper->dummy->words( 2 );
		return [
			$this->factory->field->create(
				array_merge(
					$this->property_helper->values,
					[ 'inputType' => 'calculation' ],
					[ 'adminLabel' => 'calc' ],
					[ 'calculationFormula' => '{ ' . $label . ' (Quantity):1.3} * 2' ],
					[ 'basePrice' => null ],
					[ 'enableCalculation' => true ],
					[ 'enableChoiceValue' => true ],
					[ 'label' => $label ],
					[
						'inputs' => [
							[
								'id'    => 1.1,
								'label' => 'Name',
								'name'  => null,
							],
							[
								'id'    => 1.2,
								'label' => 'Price',
								'name'  => null,
							],
							[
								'id'    => 1.3,
								'label' => 'Quantity',
								'name'  => null,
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
		return [
			'name'     => $this->fields[0]->label,
			'price'    => '$2.00',
			'quantity' => 1.0,
		];
	}

	/**
	 * The graphql field value input.
	 */
	public function field_value_input() {
		return [
			'price'    => 2.0,
			'quantity' => 1.0,
		];
	}

	/**
	 * The graphql field value input.
	 */
	public function updated_field_value_input() {
		return [
			'price'    => 4.0,
			'quantity' => 2.0,
		];
	}

	/**
	 * The value as expected in GraphQL when updating from field_value().
	 */
	public function updated_field_value() {
		return [
			'name'     => $this->fields[0]->label,
			'price'    => '$4.00',
			'quantity' => 2.0,
		];
	}

	/**
	 * The value as expected by Gravity Forms.
	 */
	public function value() {
		return [
			(string) $this->fields[0]['inputs'][0]['id'] => $this->field_value['name'],
			(string) $this->fields[0]['inputs'][1]['id'] => $this->field_value['price'],
			(string) $this->fields[0]['inputs'][2]['id'] => $this->field_value['quantity'],
		];
	}

	/**
	 * The GraphQL query string.
	 */
	public function field_query(): string {
		return '... on ProductField {
				adminLabel
				canPrepopulate
				cssClass
				description
				descriptionPlacement
				displayOnly
				inputName
				inputType
				label
				labelPlacement
				personalData {
					isIdentificationField
					shouldErase
					shouldExport
				}
				visibility
				... on ProductCalculationField {
					isRequired
					calculationFormula
					calculationRounding
					hasQuantity
					isCalculation
					shouldAllowDuplicates
				}
				productValues {
					name
					price
					quantity
				}
			}
		';
	}

	/**
	 * SubmitForm mutation string.
	 */
	public function submit_form_mutation(): string {
		return '
			mutation ($formId: ID!, $fieldId: Int!, $value: ProductFieldInput!, $draft: Boolean) {
				submitGfForm( input: { id: $formId, saveAsDraft: $draft, fieldValues: {id: $fieldId, productValues: $value}}) {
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
								... on ProductField {
									productValues {
										name
										price
										quantity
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
			mutation updateGfEntry( $entryId: ID!, $fieldId: Int!, $value: ProductFieldInput! ){
				updateGfEntry( input: { id: $entryId, shouldValidate: true, fieldValues: {id: $fieldId, productValues: $value} }) {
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
								... on ProductField {
									productValues {
										name
										price
										quantity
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
			mutation updateGfDraftEntry( $resumeToken: ID!, $fieldId: Int!, $value: ProductFieldInput! ){
				updateGfDraftEntry( input: {id: $resumeToken, idType: RESUME_TOKEN, shouldValidate: true, fieldValues: {id: $fieldId, productValues: $value} }) {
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
								... on ProductField {
									productValues {
										name
										price
										quantity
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
		$expected[] = $this->expected_field_value( 'productValues', $this->field_value );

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
											$this->expected_field_value( 'productValues', $value ),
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
		$this->assertEquals( $this->field_value['name'], $actual_entry[ (string) $form['fields'][0]['inputs'][0]['id'] ] );
		// $this->assertEquals( $this->field_value['price'], $actual_entry[(string) $form['fields'][0]['inputs'][1]['id'] ] );
		$this->assertEquals( $this->field_value['quantity'], $actual_entry[ (string) $form['fields'][0]['inputs'][2]['id'] ] );
	}
}
