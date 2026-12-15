<?php
/**
 * Tests the settings shared by form field choices.
 *
 * @package Tests\WPGraphQL\GF\Integration\Type\WPInterface\FieldChoiceSetting
 */

namespace Tests\WPGraphQL\GF\Integration\Type\WPInterface\FieldChoiceSetting;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Registry\FieldChoiceRegistry;
use WPGraphQL\GF\Type\WPInterface\FieldChoice;
use WPGraphQL\GF\Type\WPInterface\FieldChoiceSetting\ChoiceWithChoices;
use WPGraphQL\GF\Type\WPInterface\FieldChoiceSetting\ChoiceWithOtherChoice;

/**
 * Class - FieldChoiceSettingsTest
 */
#[CoversClass( ChoiceWithChoices::class )]
#[CoversClass( ChoiceWithOtherChoice::class )]
#[CoversClass( FieldChoice::class )]
#[CoversClass( FieldChoiceRegistry::class )]
class FieldChoiceSettingsTest extends GFGraphQLTestCase {
	/**
	 * Tests the choices a field resolves.
	 *
	 * @param array<string,mixed>            $field    The form field.
	 * @param string                         $fragment The fields to query on the form field.
	 * @param array<int,array<string,mixed>> $expected The expected choices.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'choiceProvider' )]
	public function testChoiceSettingResolvesChoiceProperty( array $field, string $fragment, array $expected ): void {
		wp_set_current_user( $this->admin->ID );

		$form_id = $this->create_form(
			[
				'fields' => [
					$field + [
						'id'    => 1,
						'label' => 'Choices',
					],
				],
			]
		);

		$data = $this->query_form( $form_id, 'formFields { nodes { ' . $fragment . ' } }' );

		$this->assertSame( $expected, $data['formFields']['nodes'][0]['choices'] );
	}

	/**
	 * Data provider for testChoiceSettingResolvesChoiceProperty().
	 *
	 * @return array<string,array{0:array<string,mixed>,1:string,2:array<int,array<string,mixed>>}>
	 */
	public static function choiceProvider(): array {
		$choice = [
			'text'  => 'One',
			'value' => 'one',
		];

		return [
			'type, through the interface' => [
				[
					'type'    => 'select',
					'choices' => [ $choice ],
				],
				'... on GfFieldWithChoices { choices { __typename text value } }',
				[
					[
						'__typename' => 'SelectFieldChoice',
						'text'       => 'One',
						'value'      => 'one',
					],
				],
			],
			'price'                       => [
				[
					'type'        => 'option',
					'inputType'   => 'select',
					'choices'     => [ $choice + [ 'price' => '$1,000.50' ] ],
					'enablePrice' => true,
				],
				'... on OptionSelectField { choices { price formattedPrice } }',
				[
					[
						'price'          => 1000.5,
						'formattedPrice' => '$1,000.50',
					],
				],
			],
			'price, unset'                => [
				[
					'type'      => 'option',
					'inputType' => 'select',
					'choices'   => [ $choice ],
				],
				'... on OptionSelectField { choices { price formattedPrice } }',
				[
					[
						'price'          => null,
						'formattedPrice' => null,
					],
				],
			],
			'other choice'                => [
				[
					'type'              => 'radio',
					'enableOtherChoice' => true,
					'choices'           => [
						$choice,
						[
							'text'          => 'Other',
							'value'         => 'gf_other_choice',
							'isOtherChoice' => true,
						],
					],
				],
				'... on RadioField { choices { value isOtherChoice } }',
				[
					[
						'value'         => 'one',
						'isOtherChoice' => null,
					],
					[
						'value'         => 'gf_other_choice',
						'isOtherChoice' => true,
					],
				],
			],
		];
	}
}
