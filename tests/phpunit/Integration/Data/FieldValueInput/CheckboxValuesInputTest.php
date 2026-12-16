<?php
/**
 * Tests the CheckboxValuesInput class.
 *
 * @package Tests\WPGraphQL\GF\Integration\Data\FieldValueInput
 */

namespace Tests\WPGraphQL\GF\Integration\Data\FieldValueInput;

use GFAPI;
use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Data\EntryObjectMutation;
use WPGraphQL\GF\Data\FieldValueInput\CheckboxValuesInput;

/**
 * Class - CheckboxValuesInputTest
 */
#[CoversClass( CheckboxValuesInput::class )]
#[CoversClass( EntryObjectMutation::class )]
class CheckboxValuesInputTest extends GFGraphQLTestCase {
	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		parent::setUp();

		wp_set_current_user( $this->admin->ID );
	}

	/**
	 * Tests that checkboxes use the price of the selected choice.
	 */
	public function testCheckboxPrice(): void {
		$form_id = $this->create_form_with_fields(
			[
				'OptionField',
				[
					'inputType'  => 'checkbox',
					'isRequired' => false,
					'choices'    => [
						[
							'text'  => 'Small',
							'value' => 'small',
							'price' => '$1.00',
						],
						[
							'text'  => 'Large',
							'value' => 'large',
							'price' => '$5.00',
						],
					],
					'inputs'     => [
						[
							'id'    => '1.1',
							'label' => 'Small',
						],
						[
							'id'    => '1.2',
							'label' => 'Large',
						],
					],
				],
			]
		);

		$actual = $this->submit_form(
			$form_id,
			[
				[
					'id'             => 1,
					'checkboxValues' => [
						[
							'inputId' => 1.2,
							'value'   => 'large',
						],
					],
				],
			]
		);

		$this->assertEmpty( $actual['errors'] );

		$entry = GFAPI::get_entry( $actual['entry']['databaseId'] );
		$this->assertSame( 'large|5', $entry['1.2'] );
	}

	/**
	 * Tests that a checkbox value for an input the field doesn't have fails the mutation.
	 */
	public function testUnknownInputIdIsRejected(): void {
		$form_id = $this->create_form(
			[
				'fields' => [
					[
						'id'      => 1,
						'type'    => 'checkbox',
						'label'   => 'Checkboxes',
						'choices' => [
							[
								'text'  => 'One',
								'value' => 'one',
							],
						],
						'inputs'  => [
							[
								'id'    => '1.1',
								'label' => 'One',
							],
						],
					],
				],
			]
		);

		$actual = $this->graphql(
			[
				'query'     => 'mutation( $input: SubmitGfFormInput! ) { submitGfForm( input: $input ) { entry { id } } }',
				'variables' => [
					'input' => [
						'id'          => $form_id,
						'fieldValues' => [
							[
								'id'             => 1,
								'checkboxValues' => [
									[
										'inputId' => 1.9,
										'value'   => 'one',
									],
								],
							],
						],
					],
				],
			]
		);

		$this->assertSame( 'Field 1 has no input with an id of 1.9.', $actual['errors'][0]['message'] ?? null );
	}

	/**
	 * Tests submitting a Post Category checkbox field that shows all the categories, which the form editor saves without choices or inputs.
	 */
	public function testSubmitAllCategoriesPostCategoryCheckbox(): void {
		$this->factory()->category->create( [ 'name' => 'Alpha' ] );
		$beta_id = $this->factory()->category->create( [ 'name' => 'Beta' ] );
		$form_id = $this->create_form(
			[
				'useCurrentUserAsAuthor' => true,
				'fields'                 => [
					[
						'id'                   => 1,
						'type'                 => 'post_category',
						'inputType'            => 'checkbox',
						'label'                => 'Categories',
						'displayAllCategories' => true,
						'choices'              => [],
						'inputs'               => null,
					],
				],
			]
		);

		$actual = $this->graphql(
			[
				'query'     => '
					mutation( $id: ID!, $values: [CheckboxFieldInput] ) {
						submitGfForm( input: { id: $id, fieldValues: [ { id: 1, checkboxValues: $values } ] } ) {
							errors { message }
							entry { ... on GfSubmittedEntry { databaseId } }
						}
					}
				',
				'variables' => [
					'id'     => $form_id,
					'values' => [
						[
							'inputId' => 1.2,
							'value'   => (string) $beta_id,
						],
					],
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual, wp_json_encode( $actual['errors'] ?? [] ) );
		$this->assertEmpty( $actual['data']['submitGfForm']['errors'] );

		$entry = GFAPI::get_entry( $actual['data']['submitGfForm']['entry']['databaseId'] );
		$this->assertEmpty( $entry['1.1'] ?? null );
		$this->assertSame( 'Beta:' . $beta_id, $entry['1.2'] );
	}

	/**
	 * Tests submitting a Multiple Choice field in checkbox mode.
	 */
	public function testSubmitMultipleChoiceCheckbox(): void {
		$form_id = $this->create_form(
			[
				'fields' => [
					[
						'id'          => 1,
						'type'        => 'multi_choice',
						'inputType'   => 'checkbox',
						'label'       => 'Choices',
						'choiceLimit' => 'unlimited',
						'choices'     => [
							[
								'text'  => 'One',
								'value' => 'one',
								'key'   => 'k1',
							],
							[
								'text'  => 'Two',
								'value' => 'two',
								'key'   => 'k2',
							],
						],
						'inputs'      => [
							[
								'id'    => '1.1',
								'label' => 'One',
								'key'   => 'k1',
							],
							[
								'id'    => '1.2',
								'label' => 'Two',
								'key'   => 'k2',
							],
						],
					],
				],
			]
		);

		$actual = $this->graphql(
			[
				'query'     => '
					mutation( $id: ID!, $values: [CheckboxFieldInput] ) {
						submitGfForm( input: { id: $id, fieldValues: [ { id: 1, checkboxValues: $values } ] } ) {
							errors { message }
							entry {
								formFields {
									nodes {
										... on MultiChoiceCheckboxField {
											checkboxValues { inputId value }
										}
									}
								}
							}
						}
					}
				',
				'variables' => [
					'id'     => $form_id,
					'values' => [
						[
							'inputId' => 1.2,
							'value'   => 'two',
						],
					],
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual, wp_json_encode( $actual['errors'] ?? [] ) );
		$this->assertEmpty( $actual['data']['submitGfForm']['errors'] );

		$values = [];
		foreach ( $actual['data']['submitGfForm']['entry']['formFields']['nodes'][0]['checkboxValues'] as $value ) {
			$values[ (string) $value['inputId'] ] = $value['value'];
		}

		$this->assertSame(
			[
				'1.1' => null,
				'1.2' => 'two',
			],
			$values
		);
	}
}
