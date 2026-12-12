<?php
/**
 * Test TextArea type.
 *
 * @package Tests\WPGraphQL\GF
 */

namespace Tests\WPGraphQL\GF\Integration;

use Tests\WPGraphQL\GF\TestCase\FormFieldTestCase;
use Tests\WPGraphQL\GF\TestCase\FormFieldTestCaseInterface;

/**
 * Class -TextAreaFieldTest.
 */
class TextAreaFieldTest extends FormFieldTestCase implements FormFieldTestCaseInterface {
	/**
	 * Tests the field properties and values.
	 */
	public function testField(): void {
		$this->runTestField();
	}

	/**
	 * Tests that `size` and `textareaHeight`, which Gravity Forms 3.0+ uses for textarea fields.
	 *
	 * @see https://github.com/AxeWP/wp-graphql-gravity-forms/issues/574
	 *
	 * @dataProvider textarea_height_provider
	 *
	 * @param array<string,string> $stored   The properties stored on the field.
	 * @param ?string              $expected The expected enum value.
	 */
	public function testTextareaHeight( array $stored, ?string $expected ): void {
		$types  = [ 'textarea', 'post_content', 'post_excerpt' ];
		$fields = [];

		foreach ( $types as $index => $type ) {
			$field = $this->factory->field->create(
				[
					'type'  => $type,
					'id'    => $index + 1,
					'label' => $type,
				]
			);
			unset( $field->size, $field->textareaHeight );

			foreach ( $stored as $key => $value ) {
				$field->$key = $value;
			}

			$fields[] = $field;
		}

		$form_id = $this->factory->form->create(
			array_merge(
				[ 'fields' => $fields ],
				$this->tester->getFormDefaultArgs()
			)
		);

		$query = '
			query ( $id: ID! ) {
				gfForm( id: $id, idType: DATABASE_ID ) {
					formFields {
						nodes {
							... on GfFieldWithSizeSetting {
								size
							}
							... on GfFieldWithTextareaHeightSetting {
								textareaHeight
							}
						}
					}
				}
			}
		';

		$actual = $this->graphql(
			[
				'query'     => $query,
				'variables' => [ 'id' => $form_id ],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );

		$nodes = $actual['data']['gfForm']['formFields']['nodes'];
		$this->assertCount( count( $types ), $nodes );

		foreach ( $types as $index => $type ) {
			$this->assertSame(
				[
					'size'           => $expected,
					'textareaHeight' => $expected,
				],
				$nodes[ $index ],
				$type
			);
		}

		$this->factory->form->delete( $form_id );
	}

	/**
	 * Tests that `size` is only deprecated on the types that Gravity Forms 3.0+ stores a `textareaHeight` for.
	 */
	public function testSizeDeprecation(): void {
		$query = '
			query ( $name: String! ) {
				__type( name: $name ) {
					fields( includeDeprecated: true ) {
						name
						isDeprecated
					}
				}
			}
		';

		$expected = [
			'TextAreaField'    => true,
			'PostContentField' => true,
			'PostExcerptField' => true,
			'PostCustomField'  => true,
			'TextField'        => false,
		];

		// Post Custom Fields only keep `size` for the input types that have the Field Size setting.
		foreach ( [ 'Checkbox', 'Date', 'Fileupload', 'Hidden', 'List', 'Radio', 'TextArea', 'Time' ] as $input_type ) {
			$expected[ "PostCustom{$input_type}Field" ] = true;
		}
		foreach ( [ 'Email', 'MultiSelect', 'Number', 'Phone', 'Select', 'Text', 'Website' ] as $input_type ) {
			$expected[ "PostCustom{$input_type}Field" ] = false;
		}

		foreach ( $expected as $type => $is_deprecated ) {
			$actual = $this->graphql(
				[
					'query'     => $query,
					'variables' => [ 'name' => $type ],
				]
			);

			$this->assertArrayNotHasKey( 'errors', $actual );

			$fields = array_column( $actual['data']['__type']['fields'], 'isDeprecated', 'name' );

			$this->assertArrayHasKey( 'size', $fields, $type );
			$this->assertSame( $is_deprecated, $fields['size'], $type );
		}
	}

	/**
	 * Tests that `size` ignores `textareaHeight` on Post Custom Fields that aren't textareas.
	 */
	public function testPostCustomFieldSize(): void {
		$form_id = $this->factory->form->create(
			array_merge(
				[
					'fields' => [
						$this->factory->field->create(
							[
								'type'           => 'post_custom_field',
								'id'             => 1,
								'inputType'      => 'email',
								'size'           => 'small',
								'textareaHeight' => 'large',
							]
						),
					],
				],
				$this->tester->getFormDefaultArgs()
			)
		);

		$query = '
			query ( $id: ID! ) {
				gfForm( id: $id, idType: DATABASE_ID ) {
					formFields {
						nodes {
							... on PostCustomEmailField {
								size
							}
						}
					}
				}
			}
		';

		$actual = $this->graphql(
			[
				'query'     => $query,
				'variables' => [ 'id' => $form_id ],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( 'SMALL', $actual['data']['gfForm']['formFields']['nodes'][0]['size'] );

		$this->factory->form->delete( $form_id );
	}

	/**
	 * Data provider for testTextareaHeight().
	 *
	 * @return array<string,array{0:array<string,string>,1:?string}>
	 */
	public static function textarea_height_provider(): array {
		return [
			'height only' => [ [ 'textareaHeight' => 'large' ], 'LARGE' ],
			'size only'   => [ [ 'size' => 'small' ], 'SMALL' ],
			'both'        => [
				[
					'textareaHeight' => 'large',
					'size'           => 'small',
				],
				'LARGE',
			],
			'neither'     => [ [], null ],
		];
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
		return $this->tester->getPropertyHelper( 'TextAreaField' );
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
		return $this->property_helper->dummy->words( 1, 5 );
	}

	/**
	 * The value as expected in GraphQL when updating from field_value().
	 */
	public function updated_field_value() {
		return $this->property_helper->dummy->words( 1, 5 );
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
			... on TextAreaField {
				adminLabel
				canPrepopulate
				conditionalLogic{
					actionType
					logicType
					rules{
						fieldId
						operator
						value
					}
				}
				cssClass
				defaultValue
				description
				descriptionPlacement
				errorMessage
				hasRichTextEditor
				inputName
				isRequired
				label
				labelPlacement
				maxLength
				placeholder
				personalData {
					isIdentificationField
					shouldErase
					shouldExport
				}
				shouldAllowDuplicates
				size
				textareaHeight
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
								... on TextAreaField {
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
								... on TextAreaField {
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
								... on TextAreaField {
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
		$expected[] = $this->expected_field_value( 'value', $this->field_value );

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
											$this->expected_field_value( 'value', $value ),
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
