<?php
/**
 * Tests the ValueInput class.
 *
 * @package Tests\WPGraphQL\GF\Integration\Data\FieldValueInput
 */

namespace Tests\WPGraphQL\GF\Integration\Data\FieldValueInput;

use GFAPI;
use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Data\FieldValueInput\RadioValueInput;
use WPGraphQL\GF\Data\FieldValueInput\ValueInput;

/**
 * Class - ValueInputTest
 */
#[CoversClass( ValueInput::class )]
#[CoversClass( RadioValueInput::class )]
class ValueInputTest extends GFGraphQLTestCase {
	private const UPDATE_ENTRY_MUTATION = 'mutation( $input: UpdateGfEntryInput! ) {
		updateGfEntry( input: $input ) {
			entry { databaseId }
			errors { id message }
		}
	}';

	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		parent::setUp();

		wp_set_current_user( $this->admin->ID );
	}

	/**
	 * Tests that an optional choice field with prices accepts a blank value.
	 *
	 * @param string $input_type The option field input type.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'blankChoiceInputTypeProvider' )]
	public function testBlankChoiceWithPrice( string $input_type ): void {
		$form_id = $this->create_form_with_fields(
			[
				'OptionField',
				[
					'inputType'         => $input_type,
					'isRequired'        => false,
					'allowsPrepopulate' => false,
					'placeholder'       => 'Select a size',
					'choices'           => [
						[
							'text'  => 'Small',
							'value' => 'small',
							'price' => '$1.00',
						],
					],
				],
			],
			[ 'TextField', [] ]
		);

		$actual = $this->submit_form(
			$form_id,
			[
				[
					'id'    => 1,
					'value' => '',
				],
				[
					'id'    => 2,
					'value' => 'Test',
				],
			]
		);

		$this->assertEmpty( $actual['errors'] );
		$this->assertEmpty( GFAPI::get_entry( $actual['entry']['databaseId'] )['1'] );
	}

	/**
	 * Data provider for testBlankChoiceWithPrice.
	 *
	 * @return array<string,array{string}>
	 */
	public static function blankChoiceInputTypeProvider(): array {
		return [
			'select' => [ 'select' ],
			'radio'  => [ 'radio' ],
		];
	}

	/**
	 * Tests that formatted numbers are saved the same way by submit and update mutations.
	 *
	 * @param string $format   The number format.
	 * @param string $value    The formatted value.
	 * @param string $expected The saved value.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'numberFormatProvider' )]
	public function testNumberFormats( string $format, string $value, string $expected ): void {
		$form_id = $this->create_form_with_fields(
			[
				'NumberField',
				[
					'numberFormat'      => $format,
					'isRequired'        => false,
					'enableCalculation' => false,
					'rangeMin'          => '',
					'rangeMax'          => '',
				],
			]
		);

		$field_values = [
			[
				'id'    => 1,
				'value' => $value,
			],
		];

		$actual = $this->submit_form( $form_id, $field_values );
		$this->assertEmpty( $actual['errors'] );

		$entry_id = $actual['entry']['databaseId'];
		$this->assertSame( $expected, GFAPI::get_entry( $entry_id )['1'] );

		GFAPI::update_entry_field( $entry_id, '1', '7' );

		$actual = $this->mutate(
			self::UPDATE_ENTRY_MUTATION,
			[
				'id'          => $entry_id,
				'fieldValues' => $field_values,
			]
		);
		$this->assertEmpty( $actual['errors'] );
		$this->assertSame( $expected, GFAPI::get_entry( $entry_id )['1'] );
	}

	/**
	 * The number formats and their values.
	 *
	 * @return array<string,string[]>
	 */
	public static function numberFormatProvider(): array {
		return [
			'decimal comma'   => [ 'decimal_comma', '1.234,5', '1234.5' ],
			'no leading zero' => [ 'decimal_comma', ',5', '0.5' ],
			'currency'        => [ 'currency', '$1,234.50', '1234.5' ],
		];
	}

	/**
	 * Tests that an invalid number is still rejected when updating an entry.
	 */
	public function testUpdateWithInvalidNumber(): void {
		$form_id  = $this->create_form_with_fields(
			[
				'NumberField',
				[
					'numberFormat'      => 'decimal_comma',
					'enableCalculation' => false,
					'rangeMin'          => '',
					'rangeMax'          => '',
				],
			]
		);
		$entry_id = $this->factory->entry->create(
			[
				'form_id' => $form_id,
				'1'       => '7',
			]
		);

		$actual = $this->mutate(
			self::UPDATE_ENTRY_MUTATION,
			[
				'id'          => $entry_id,
				'fieldValues' => [
					[
						'id'    => 1,
						'value' => '1234.5',
					],
				],
			]
		);

		$this->assertEquals( 1, $actual['errors'][0]['id'] );
		$this->assertSame( '7', GFAPI::get_entry( $entry_id )['1'] );
	}

	/**
	 * Tests updating a draft with a formatted number, and submitting it.
	 */
	public function testDraftNumberFormat(): void {
		$form_id = $this->create_form_with_fields(
			[
				'NumberField',
				[
					'numberFormat'      => 'decimal_comma',
					'enableCalculation' => false,
					'rangeMin'          => '',
					'rangeMax'          => '',
				],
			]
		);
		$token   = $this->factory->draft_entry->create(
			[
				'form_id'     => $form_id,
				'entry'       => [
					'form_id'    => $form_id,
					'created_by' => $this->admin->ID,
					'1'          => '7',
				],
				'fieldValues' => [ 'input_1' => '7' ],
			]
		);

		$actual = $this->mutate(
			'mutation( $input: UpdateGfDraftEntryInput! ) {
				updateGfDraftEntry( input: $input ) {
					draftEntry { formFields { nodes { ... on NumberField { value } } } }
					errors { message }
				}
			}',
			[
				'id'          => $token,
				'idType'      => 'RESUME_TOKEN',
				'fieldValues' => [
					[
						'id'    => 1,
						'value' => '1.234,5',
					],
				],
			]
		);

		$this->assertEmpty( $actual['errors'] );
		$this->assertSame( '1234.5', $actual['draftEntry']['formFields']['nodes'][0]['value'] );

		$actual = $this->mutate(
			'mutation( $input: SubmitGfDraftEntryInput! ) {
				submitGfDraftEntry( input: $input ) {
					entry { databaseId }
					errors { message }
				}
			}',
			[
				'id'     => $token,
				'idType' => 'RESUME_TOKEN',
			]
		);

		$this->assertEmpty( $actual['errors'] );
		$this->assertSame( '1234.5', GFAPI::get_entry( $actual['entry']['databaseId'] )['1'] );
	}
}
