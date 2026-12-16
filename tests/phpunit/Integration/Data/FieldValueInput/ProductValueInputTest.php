<?php
/**
 * Tests submitting product values.
 *
 * @package Tests\WPGraphQL\GF\Integration\Data\FieldValueInput
 */

namespace Tests\WPGraphQL\GF\Integration\Data\FieldValueInput;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Data\EntryObjectMutation;
use WPGraphQL\GF\Data\FieldValueInput\ProductValueInput;

/**
 * Class - ProductValueInputTest
 */
#[CoversClass( EntryObjectMutation::class )]
#[CoversClass( ProductValueInput::class )]
class ProductValueInputTest extends GFGraphQLTestCase {
	/**
	 * Tests the inputs that product fields accept.
	 *
	 * @param string              $input_type  The product input type.
	 * @param array<string,mixed> $field_value The submitted field value, without its ID.
	 * @param ?string             $error       The expected GraphQL error, or null if the submission is processed.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'productInputProvider' )]
	public function testProductInputValidation( string $input_type, array $field_value, ?string $error ): void {
		wp_set_current_user( $this->admin->ID );

		$form_id = $this->create_form(
			[
				'fields' => [
					[
						'id'        => 1,
						'type'      => 'product',
						'inputType' => $input_type,
						'label'     => 'Product',
						'basePrice' => '$2.00',
						'inputs'    => [
							[
								'id'    => '1.1',
								'label' => 'Name',
							],
							[
								'id'    => '1.2',
								'label' => 'Price',
							],
							[
								'id'    => '1.3',
								'label' => 'Quantity',
							],
						],
					],
				],
			]
		);

		$actual = $this->graphql(
			[
				'query'     => 'mutation( $input: SubmitGfFormInput! ) { submitGfForm( input: $input ) { errors { message } } }',
				'variables' => [
					'input' => [
						'id'          => $form_id,
						'fieldValues' => [ [ 'id' => 1 ] + $field_value ],
					],
				],
			]
		);

		$this->assertSame( $error, $actual['errors'][0]['message'] ?? null );
	}

	/**
	 * Data provider for testProductInputValidation().
	 *
	 * @return array<string,array{0:string,1:array<string,mixed>,2:?string}>
	 */
	public static function productInputProvider(): array {
		return [
			'product values'               => [ 'singleproduct', [ 'productValues' => [ 'quantity' => 2 ] ], null ],
			'value as the quantity'        => [ 'singleproduct', [ 'value' => '2' ], null ],
			'value that is not a quantity' => [ 'singleproduct', [ 'value' => 'two' ], 'Mutation not processed. Field 1 requires the use of `value` as a valid quantity.' ],
			'no input type'                => [ '', [ 'value' => 'two' ], 'Mutation not processed. Field 1 requires the use of `value` as a valid quantity.' ],
			'calculation without a price'  => [ 'calculation', [ 'productValues' => [ 'quantity' => 2 ] ], 'Mutation not processed. Field 1 requires the use of `productValues`.' ],
			'calculation with a price'     => [
				'calculation',
				[
					'productValues' => [
						'quantity' => 2,
						'price'    => 3.5,
					],
				],
				null,
			],
		];
	}
}
