<?php
/**
 * Tests loading form fields by their form and field IDs.
 *
 * @package Tests\WPGraphQL\GF\Integration\Data\Loader
 */

namespace Tests\WPGraphQL\GF\Integration\Data\Loader;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Data\Loader\FormFieldsLoader;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithProductField;
use WPGraphQL\GF\Utils\Utils;

/**
 * Class - FormFieldsLoaderTest
 */
#[CoversClass( FieldWithProductField::class )]
#[CoversClass( FormFieldsLoader::class )]
#[CoversClass( Utils::class )]
class FormFieldsLoaderTest extends GFGraphQLTestCase {
	/**
	 * Tests which product fields the loader resolves.
	 *
	 * @param array<string,mixed>|null $product  The product field, or null for none.
	 * @param array<string,mixed>|null $expected The expected connected product field.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'productFieldProvider' )]
	public function testLoadsConnectedProductField( ?array $product, ?array $expected ): void {
		wp_set_current_user( $this->admin->ID );

		$fields = [
			[
				'id'           => 1,
				'type'         => 'option',
				'inputType'    => 'select',
				'label'        => 'Option',
				'productField' => 2,
			],
		];

		if ( null !== $product ) {
			$fields[] = $product + [
				'id'    => 2,
				'type'  => 'product',
				'label' => 'Product',
			];
		}

		$form_id = $this->create_form( [ 'fields' => $fields ] );

		$data = $this->query_form( $form_id, 'formFields( where: { ids: [ 1 ] } ) { nodes { ... on OptionField { connectedProductField { databaseId label } } } }' );

		$this->assertSame( $expected, $data['formFields']['nodes'][0]['connectedProductField'] );
	}

	/**
	 * Data provider for testLoadsConnectedProductField().
	 *
	 * @return array<string,array{0:?array<string,mixed>,1:?array<string,mixed>}>
	 */
	public static function productFieldProvider(): array {
		return [
			'product field'             => [
				[ 'inputType' => 'singleproduct' ],
				[
					'databaseId' => 2,
					'label'      => 'Product',
				],
			],
			'missing field'             => [ null, null ],
			'unsupported product input' => [ [ 'inputType' => 'my_addon_input' ], null ],
		];
	}
}
