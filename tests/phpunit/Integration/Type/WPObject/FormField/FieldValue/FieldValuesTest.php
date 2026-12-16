<?php
/**
 * Tests the form field value fields.
 *
 * @package Tests\WPGraphQL\GF\Integration\Type\WPObject\FormField\FieldValue
 */

namespace Tests\WPGraphQL\GF\Integration\Type\WPObject\FormField\FieldValue;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Type\WPObject\FormField\FieldValue\FieldValues;

/**
 * Class - FieldValuesTest
 */
#[CoversClass( FieldValues::class )]
class FieldValuesTest extends GFGraphQLTestCase {
	/**
	 * Tests that a form field queried from its form, not an entry, has no value.
	 *
	 * @param array<string,mixed> $field    The form field.
	 * @param string              $fragment The value field to query.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'valueFieldProvider' )]
	public function testValueIsNullOutsideEntry( array $field, string $fragment ): void {
		wp_set_current_user( $this->admin->ID );

		$form_id = $this->create_form(
			[
				'fields' => [
					$field + [
						'id'    => 1,
						'label' => 'Field',
					],
				],
			]
		);

		$data = $this->query_form( $form_id, 'formFields { nodes { ' . $fragment . ' } }' );

		$this->assertSame( [ null ], array_values( $data['formFields']['nodes'][0] ) );
	}

	/**
	 * Data provider for testValueIsNullOutsideEntry().
	 *
	 * @return array<string,array{0:array<string,mixed>,1:string}>
	 */
	public static function valueFieldProvider(): array {
		return [
			'value'            => [ [ 'type' => 'text' ], '... on TextField { value }' ],
			'values'           => [ [ 'type' => 'multiselect' ], '... on MultiSelectField { values }' ],
			'addressValues'    => [ [ 'type' => 'address' ], '... on AddressField { addressValues { street } }' ],
			'checkboxValues'   => [ [ 'type' => 'checkbox' ], '... on CheckboxField { checkboxValues { value } }' ],
			'consentValue'     => [ [ 'type' => 'consent' ], '... on ConsentField { consentValue }' ],
			'fileUploadValues' => [ [ 'type' => 'fileupload' ], '... on FileUploadField { fileUploadValues { url } }' ],
			'imageValues'      => [ [ 'type' => 'post_image' ], '... on PostImageField { imageValues { url } }' ],
			'listValues'       => [ [ 'type' => 'list' ], '... on ListField { listValues { values } }' ],
			'nameValues'       => [ [ 'type' => 'name' ], '... on NameField { nameValues { first } }' ],
			'productValues'    => [
				[
					'type'      => 'product',
					'inputType' => 'singleproduct',
				],
				'... on ProductSingleField { productValues { price } }',
			],
			'timeValues'       => [ [ 'type' => 'time' ], '... on TimeField { timeValues { hours } }' ],
		];
	}

	/**
	 * Tests the values of a Multi Select field saved by the form editor, without an `inputType`, that stores its values comma-separated.
	 */
	public function testMultiSelectValuesWithoutInputType(): void {
		wp_set_current_user( $this->admin->ID );

		$form_id  = $this->create_form(
			[
				'fields' => [
					[
						'id'      => 1,
						'type'    => 'multiselect',
						'label'   => 'Multi Select',
						'choices' => [
							[
								'text'  => 'First',
								'value' => 'first',
							],
							[
								'text'  => 'Zero',
								'value' => '0',
							],
						],
					],
				],
			]
		);
		$entry_id = \GFAPI::add_entry(
			[
				'form_id' => $form_id,
				'1'       => 'first,0',
			]
		);

		$actual = $this->graphql(
			[
				'query'     => 'query( $id: ID! ) { gfEntry( id: $id, idType: DATABASE_ID ) { formFields { nodes { ... on MultiSelectField { values } } } } }',
				'variables' => [ 'id' => $entry_id ],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual, wp_json_encode( $actual['errors'] ?? [] ) );
		$this->assertSame( [ 'first', '0' ], $actual['data']['gfEntry']['formFields']['nodes'][0]['values'] );
	}
}
