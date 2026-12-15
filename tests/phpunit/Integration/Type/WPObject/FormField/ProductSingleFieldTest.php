<?php
/**
 * Test ProductSingleField.
 *
 * @package Tests\WPGraphQL\GF\Integration\Type\WPObject\FormField
 */

namespace Tests\WPGraphQL\GF\Integration\Type\WPObject\FormField;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\FormFieldTestCase;
use Tests\WPGraphQL\GF\TestCase\FormFieldTestCaseInterface;
use WPGraphQL\GF\Data\EntryObjectMutation;
use WPGraphQL\GF\Data\FieldValueInput\ProductValueInput;
use WPGraphQL\GF\Model\FormField;
use WPGraphQL\GF\Registry\FieldInputRegistry;
use WPGraphQL\GF\Registry\FormFieldRegistry;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithDisableQuantity;
use WPGraphQL\GF\Type\WPObject\FormField\FieldValue\FieldValues;
use WPGraphQL\GF\Type\WPObject\FormField\FormFields;
/**
 * Class - ProductSingleFieldTest
 */
#[CoversClass( EntryObjectMutation::class )]
#[CoversClass( FieldInputRegistry::class )]
#[CoversClass( FieldValues::class )]
#[CoversClass( FieldWithDisableQuantity::class )]
#[CoversClass( FormField::class )]
#[CoversClass( FormFieldRegistry::class )]
#[CoversClass( FormFields::class )]
#[CoversClass( ProductValueInput::class )]
class ProductSingleFieldTest extends FormFieldTestCase implements FormFieldTestCaseInterface {
	/**
	 * Tests the field properties and values.
	 */
	public function testField(): void {
		$this->runTestField();
	}

	/**
	 * Tests that a quantity of zero isn't replaced with the default of 1.
	 */
	public function testZeroQuantity(): void {
		\GFAPI::update_entry_field( $this->entry_id, $this->fields[0]['inputs'][2]['id'], '0' );

		$actual = $this->graphql(
			[
				'query'     => 'query( $id: ID! ) { gfEntry( id: $id, idType: DATABASE_ID ) { formFields { nodes { ... on ProductSingleField { productValues { quantity } } } } } }',
				'variables' => [ 'id' => $this->entry_id ],
			]
		);

		$this->assertSame( 0.0, $actual['data']['gfEntry']['formFields']['nodes'][0]['productValues']['quantity'] );
	}

	/**
	 * Tests that the price is parsed with the currency format.
	 */
	public function testCurrencyPrice(): void {
		add_filter( 'gform_currency', static fn () => 'EUR' );

		$form                         = \GFAPI::get_form( $this->form_id );
		$form['fields'][0]->basePrice = '-1.234,50 &#8364;';
		\GFAPI::update_form( $form );

		$actual = $this->graphql(
			[
				'query'     => 'query( $id: ID! ) { gfForm( id: $id, idType: DATABASE_ID ) { formFields { nodes { ... on ProductSingleField { price } } } } }',
				'variables' => [ 'id' => $this->form_id ],
			]
		);

		$this->assertSame( -1234.5, $actual['data']['gfForm']['formFields']['nodes'][0]['price'] );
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
		return $this->tester->getPropertyHelper( 'ProductField' );
	}

	/**
	 * Generates the form fields from factory. Must be wrapped in an array.
	 */
	public function generate_fields(): array {
		return [
			$this->factory->field->create(
				array_merge(
					$this->property_helper->values,
					[ 'inputType' => 'singleproduct' ],
					[ 'disableQuantity' => false ],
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
			'price'    => $this->fields[0]->basePrice,
			'quantity' => $this->property_helper->dummy->number( 1, 9 ),
		];
	}

	/**
	 * The graphql field value input.
	 */
	public function field_value_input() {
		return (string) $this->field_value['quantity'];
	}

	/**
	 * The graphql field value input.
	 */
	public function updated_field_value_input() {
		return (string) $this->updated_field_value['quantity'];
	}

	/**
	 * The value as expected in GraphQL when updating from field_value().
	 */
	public function updated_field_value() {
		return [
			'name'     => $this->fields[0]->label,
			'price'    => $this->fields[0]->basePrice,
			'quantity' => $this->property_helper->dummy->number( 11, 14 ),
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
				... on ProductSingleField{
					errorMessage
					formattedPrice
					hasQuantity
					inputs {
						id
						label
						name
					}
					isRequired
					price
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
		$this->assertEquals( $this->field_value['price'], $actual_entry[ (string) $form['fields'][0]['inputs'][1]['id'] ] );
		$this->assertEquals( $this->field_value['quantity'], $actual_entry[ (string) $form['fields'][0]['inputs'][2]['id'] ] );
	}
}
