<?php
/**
 * Test AddressField.
 *
 * @package Tests\WPGraphQL\GF\Integration\Type\WPObject\FormField
 */

namespace Tests\WPGraphQL\GF\Integration\Type\WPObject\FormField;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\FormFieldTestCase;
use Tests\WPGraphQL\GF\TestCase\FormFieldTestCaseInterface;
use WPGraphQL\GF\Data\EntryObjectMutation;
use WPGraphQL\GF\Data\FieldValueInput\AddressValuesInput;
use WPGraphQL\GF\Model\FormField;
use WPGraphQL\GF\Registry\FieldInputRegistry;
use WPGraphQL\GF\Registry\FormFieldRegistry;
use WPGraphQL\GF\Type\Enum\AddressFieldCountryEnum;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithAddress;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithCopyValuesOption;
use WPGraphQL\GF\Type\WPObject\FormField\FieldValue\FieldValues;
use WPGraphQL\GF\Type\WPObject\FormField\FormFields;

/**
 * Class - AddressFieldTest
 */
#[CoversClass( AddressFieldCountryEnum::class )]
#[CoversClass( AddressValuesInput::class )]
#[CoversClass( EntryObjectMutation::class )]
#[CoversClass( FieldInputRegistry::class )]
#[CoversClass( FieldValues::class )]
#[CoversClass( FieldWithAddress::class )]
#[CoversClass( FieldWithCopyValuesOption::class )]
#[CoversClass( FormField::class )]
#[CoversClass( FormFieldRegistry::class )]
#[CoversClass( FormFields::class )]
class AddressFieldTest extends FormFieldTestCase implements FormFieldTestCaseInterface {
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
	 * Tests that stored country codes resolve, along with the country names stored before Gravity Forms 3.0.3.
	 */
	public function testCountryCodeValue(): void {
		$query = '
			query( $id: ID! ) {
				gfEntry( id: $id, idType: DATABASE_ID ) {
					formFields {
						nodes {
							... on AddressField {
								addressValues {
									country
								}
							}
						}
					}
				}
			}
		';

		$cases = [
			'US'            => 'US',
			'United States' => 'US',
			'Atlantis'      => null,
		];

		foreach ( $cases as $stored => $expected ) {
			$entry_id = \GFAPI::add_entry(
				[
					'form_id'                           => $this->form_id,
					$this->fields[0]['inputs'][0]['id'] => '1 Main St.',
					$this->fields[0]['inputs'][5]['id'] => $stored,
				]
			);

			$actual = $this->graphql(
				[
					'query'     => $query,
					'variables' => [ 'id' => $entry_id ],
				]
			);

			$this->assertArrayNotHasKey( 'errors', $actual, $stored );
			$address = $actual['data']['gfEntry']['formFields']['nodes'][0]['addressValues'];
			$this->assertSame( $expected, $address['country'], $stored );
		}
	}

	/**
	 * Data provider for submissions to an Address field with a fixed country.
	 *
	 * @return array<string,array{0:?array<string,string>,1:bool}>
	 */
	public static function fixedCountryProvider(): array {
		$address = [
			'street' => '123 Main St.',
			'city'   => 'Rochester Hills',
			'state'  => 'Michigan',
			'zip'    => '48306',
		];

		return [
			'with country'           => [ $address + [ 'country' => 'US' ], false ],
			'without country'        => [ $address, false ],
			'without address'        => [ null, false ],
			'draft, with country'    => [ $address + [ 'country' => 'US' ], true ],
			'draft, without country' => [ $address, true ],
			'draft, without address' => [ null, true ],
		];
	}

	/**
	 * Tests that the country passes Gravity Forms state validation, which the form editor enables by default.
	 *
	 * @param ?array<string,string> $address  The submitted address, or null to leave it out.
	 * @param bool                  $is_draft Whether to submit the entry from a draft.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'fixedCountryProvider' )]
	public function testSubmitFixedCountry( ?array $address, bool $is_draft ): void {
		$field = $this->factory->field->create(
			array_merge(
				$this->property_helper->values,
				[
					'addressType'       => 'us',
					'allowsPrepopulate' => false,
					'defaultCountry'    => '',
					'defaultState'      => '',
					'validateState'     => true,
				]
			)
		);

		// The factory generates random defaults for the inputs, which would be used as the expected state.
		$field['inputs'] = array_map(
			static function ( array $input ): array {
				unset( $input['defaultValue'], $input['isHidden'] );
				return $input;
			},
			$field['inputs']
		);

		$text_field = $this->factory->field->create( array_merge( $this->tester->getPropertyHelper( 'TextField' )->values, [ 'id' => 50 ] ) );
		$form_id    = $this->factory->form->create( array_merge( $this->tester->getFormDefaultArgs(), [ 'fields' => [ $field, $text_field ] ] ) );

		$field_values = [
			[
				'id'    => 50,
				'value' => 'Test',
			],
		];

		if ( null !== $address ) {
			$field_values[] = [
				'id'            => $field['id'],
				'addressValues' => $address,
			];
		}

		$actual = $this->graphql(
			[
				'query'     => '
					mutation( $input: SubmitGfFormInput! ) {
						submitGfForm( input: $input ) {
							errors {
								id
								message
							}
							entry {
								... on GfSubmittedEntry {
									databaseId
								}
								... on GfDraftEntry {
									resumeToken
								}
							}
						}
					}
				',
				'variables' => [
					'input' => [
						'id'          => $form_id,
						'saveAsDraft' => $is_draft,
						'fieldValues' => $field_values,
					],
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEmpty( $actual['data']['submitGfForm']['errors'] );

		$submitted = $actual['data']['submitGfForm'];

		if ( $is_draft ) {
			$actual = $this->graphql(
				[
					'query'     => '
						mutation( $id: ID! ) {
							submitGfDraftEntry( input: { id: $id, idType: RESUME_TOKEN } ) {
								errors {
									id
									message
								}
								entry {
									databaseId
								}
							}
						}
					',
					'variables' => [ 'id' => $submitted['entry']['resumeToken'] ],
				]
			);

			$this->assertArrayNotHasKey( 'errors', $actual );
			$this->assertEmpty( $actual['data']['submitGfDraftEntry']['errors'] );

			$submitted = $actual['data']['submitGfDraftEntry'];
		}

		$entry_id = $submitted['entry']['databaseId'];
		$entry    = \GFAPI::get_entry( $entry_id );

		$this->assertSame( 'US', $entry[ $field['inputs'][5]['id'] ] );
	}

	/**
	 * Sets the correct Field Helper.
	 */
	public function field_helper() {
		return $this->tester->getPropertyHelper( 'AddressField' );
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
			'street'  => '123 Main St.',
			'lineTwo' => 'Apt. 456',
			'city'    => 'Rochester Hills',
			'state'   => 'Michigan',
			'zip'     => '48306',
			'country' => 'US',
		];
	}

	/**
	 * Sets the value as expected by Gravity Forms.
	 */
	public function value() {
		return [
			$this->fields[0]['inputs'][0]['id'] => $this->field_value['street'],
			$this->fields[0]['inputs'][1]['id'] => $this->field_value['lineTwo'],
			$this->fields[0]['inputs'][2]['id'] => $this->field_value['city'],
			$this->fields[0]['inputs'][3]['id'] => $this->field_value['state'],
			$this->fields[0]['inputs'][4]['id'] => $this->field_value['zip'],
			$this->fields[0]['inputs'][5]['id'] => 'United States',
		];
	}

	/**
	 * The value as expected in GraphQL when updating from field_value().
	 */
	public function updated_field_value() {
		return [
			'street'  => '234 Main St.',
			'lineTwo' => 'Apt. 567',
			'city'    => 'Other Hills',
			'state'   => 'Michigan',
			'zip'     => '48307',
			'country' => 'US',
		];
	}

	/**
	 * The GraphQL query string.
	 */
	public function field_query(): string {
		return '
			... on AddressField {
				addressType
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
				copyValuesOptionFieldId
				copyValuesOptionLabel
				cssClass
				defaultCountry
				defaultProvince
				defaultState
				description
				descriptionPlacement
				errorMessage
				hasAutocomplete
				inputs {
					customLabel
					defaultValue
					id
					isHidden
					key
					label
					name
					placeholder
					autocompleteAttribute
				}
				isRequired
				label
				labelPlacement
				personalData {
					isIdentificationField
					shouldErase
					shouldExport
				}
				shouldCopyValuesOption
				subLabelPlacement
				type
				addressValues {
					street
					lineTwo
					city
					state
					zip
					country
				}
			}
		';
	}

	/**
	 * SubmitForm mutation string.
	 */
	public function submit_form_mutation(): string {
		return '
			mutation ($formId: ID!, $fieldId: Int!, $value: AddressFieldInput!, $draft: Boolean) {
				submitGfForm( input: { id: $formId, saveAsDraft: $draft, fieldValues: {id: $fieldId, addressValues: $value}}) {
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
								... on AddressField {
									addressValues {
										street
										lineTwo
										city
										state
										zip
										country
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
			mutation updateGfEntry( $entryId: ID!, $fieldId: Int!, $value: AddressFieldInput! ){
				updateGfEntry( input: { id: $entryId, shouldValidate: true, fieldValues: {id: $fieldId, addressValues: $value} }) {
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
								... on AddressField {
									addressValues {
										street
										lineTwo
										city
										state
										zip
										country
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
			mutation updateGfDraftEntry( $resumeToken: ID!, $fieldId: Int!, $value: AddressFieldInput! ){
				updateGfDraftEntry( input: {id: $resumeToken, idType: RESUME_TOKEN, shouldValidate: true, fieldValues: {id: $fieldId, addressValues: $value} }) {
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
								... on AddressField {
									addressValues {
										street
										lineTwo
										city
										state
										zip
										country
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
		$expected[] = $this->expected_field_value( 'addressValues', $this->field_value );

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
								0,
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
											$this->expected_field_value( 'addressValues', $value ),
										],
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
	 * @param array               $actual_entry .
	 * @param array<string,mixed> $form The form array.
	 */
	public function check_saved_values( $actual_entry, $form ): void {
		$this->assertEquals( $this->field_value['street'], $actual_entry[ $form['fields'][0]['inputs'][0]['id'] ], 'Submit mutation entry value 1 not equal' );
		$this->assertEquals( $this->field_value['lineTwo'], $actual_entry[ $form['fields'][0]['inputs'][1]['id'] ], 'Submit mutation entry value 2 not equal' );
		$this->assertEquals( $this->field_value['city'], $actual_entry[ $form['fields'][0]['inputs'][2]['id'] ], 'Submit mutation entry value 3 not equal' );
		$this->assertEquals( $this->field_value['state'], $actual_entry[ $form['fields'][0]['inputs'][3]['id'] ], 'Submit mutation entry value 4 not equal' );
		$this->assertEquals( $this->field_value['zip'], $actual_entry[ $form['fields'][0]['inputs'][4]['id'] ], 'Submit mutation entry value 5 not equal' );
		$this->assertEquals( 'US', $actual_entry[ $form['fields'][0]['inputs'][5]['id'] ], 'Submit mutation entry value 6 not equal' );
	}
}
