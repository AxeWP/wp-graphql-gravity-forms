<?php
/**
 * Tests the FieldInputRegistry class.
 *
 * @package Tests\WPGraphQL\GF\Integration\Registry
 */

namespace Tests\WPGraphQL\GF\Integration\Registry;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Registry\FieldInputRegistry;
use WPGraphQL\GF\Type\WPInterface\FieldInput;

/**
 * Class - FieldInputRegistryTest
 */
#[CoversClass( FieldInput::class )]
#[CoversClass( FieldInputRegistry::class )]
class FieldInputRegistryTest extends GFGraphQLTestCase {
	/**
	 * Tests the inputs of Multiple Choice fields that use checkboxes.
	 */
	public function testMultipleChoiceInputs(): void {
		$form_id = $this->create_form(
			[
				'fields' => [
					[
						'id'        => 1,
						'type'      => 'multi_choice',
						'inputType' => 'checkbox',
						'label'     => 'Choices',
						'choices'   => [
							[
								'text'  => 'One',
								'value' => 'one',
							],
						],
						'inputs'    => [
							[
								'id'    => '1.1',
								'label' => 'One',
							],
						],
					],
				],
			]
		);

		$actual = $this->query_form( $form_id, 'formFields { nodes { ... on MultiChoiceField { inputs { __typename id label } } } }' );

		$this->assertSame(
			[
				'__typename' => 'CheckboxInputProperty',
				'id'         => 1.1,
				'label'      => 'One',
			],
			$actual['formFields']['nodes'][0]['inputs'][0]
		);
	}

	/**
	 * Tests that inputs queried through the `GfFieldWithInputs` interface resolve to the field's input type.
	 */
	public function testInputsResolveTheirTypeThroughTheInterface(): void {
		$form_id = $this->create_form(
			[
				'fields' => [
					[
						'id'     => 1,
						'type'   => 'name',
						'label'  => 'Name',
						'inputs' => [
							[
								'id'    => '1.3',
								'label' => 'First',
							],
						],
					],
				],
			]
		);

		$actual = $this->query_form( $form_id, 'formFields { nodes { ... on GfFieldWithInputs { inputs { __typename id label } } } }' );

		$this->assertSame(
			[
				'__typename' => 'NameInputProperty',
				'id'         => 1.3,
				'label'      => 'First',
			],
			$actual['formFields']['nodes'][0]['inputs'][0]
		);
	}
}
