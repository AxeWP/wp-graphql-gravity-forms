<?php
/**
 * Tests the CreditCardValuesInput class.
 *
 * @package Tests\WPGraphQL\GF\Integration\Data\FieldValueInput
 */

namespace Tests\WPGraphQL\GF\Integration\Data\FieldValueInput;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Data\EntryObjectMutation;
use WPGraphQL\GF\Data\FieldValueInput\CreditCardValuesInput;
use WPGraphQL\GF\Registry\FormFieldRegistry;
use WPGraphQL\GF\Type\Input\CreditCardFieldInput;
use WPGraphQL\GF\Type\Input\FormFieldValuesInput;
use WPGraphQL\GF\Type\WPObject\FormField\FieldValue\CreditCardFieldValue;
use WPGraphQL\GF\Type\WPObject\FormField\FieldValue\FieldValues;

/**
 * Tests submitting the experimental Credit Card field.
 */
#[CoversClass( CreditCardFieldInput::class )]
#[CoversClass( CreditCardValuesInput::class )]
#[CoversClass( EntryObjectMutation::class )]
#[CoversClass( CreditCardFieldValue::class )]
#[CoversClass( FieldValues::class )]
#[CoversClass( FormFieldValuesInput::class )]
class CreditCardValuesInputTest extends GFGraphQLTestCase {
	/**
	 * The ID of the form with the credit card field.
	 *
	 * @var int
	 */
	private $form_id;

	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		parent::setUp();

		wp_set_current_user( $this->admin->ID );

		add_filter( 'graphql_gf_ignored_field_types', static fn ( array $types ): array => array_values( array_diff( $types, [ 'creditcard' ] ) ) );
		// Field types are registered once per request, before this filter is added.
		FormFieldRegistry::register( \GF_Fields::get( 'creditcard' ) );

		$this->form_id = $this->create_form(
			[
				'fields' => [
					[
						'id'         => 1,
						'type'       => 'creditcard',
						'label'      => 'Card',
						'isRequired' => true,
						'inputs'     => [
							[
								'id'    => '1.1',
								'label' => 'Card Number',
							],
							[
								'id'    => '1.2_month',
								'label' => 'Expiration Month',
							],
							[
								'id'    => '1.2_year',
								'label' => 'Expiration Year',
							],
							[
								'id'    => '1.3',
								'label' => 'Security Code',
							],
							[
								'id'    => '1.4',
								'label' => 'Card Type',
							],
							[
								'id'    => '1.5',
								'label' => 'Cardholder Name',
							],
						],
					],
				],
			]
		);
	}

	/**
	 * Gets the credit card values input.
	 *
	 * @param string $card_number The card number.
	 *
	 * @return array<string,mixed>
	 */
	private function card_values( string $card_number ): array {
		return [
			'cardNumber'      => $card_number,
			'expirationMonth' => 12,
			'expirationYear'  => (int) gmdate( 'Y' ) + 1,
			'securityCode'    => '123',
			'cardholderName'  => 'Jane Doe',
		];
	}

	/**
	 * Tests that a valid card is submitted, and Gravity Forms only stores the masked number and the card type.
	 */
	public function testSubmitValidCard(): void {
		$actual = $this->submit_form(
			$this->form_id,
			[
				[
					'id'               => 1,
					'creditCardValues' => $this->card_values( '4111111111111111' ),
				],
			]
		);

		$this->assertEmpty( $actual['errors'] );

		$entry = \GFAPI::get_entry( $actual['entry']['databaseId'] );

		$this->assertSame( 'XXXXXXXXXXXX1111', $entry['1.1'] );
		$this->assertSame( 'Visa', $entry['1.4'] );
		$this->assertArrayNotHasKey( '1.3', $entry );

		$query = $this->graphql(
			[
				'query'     => 'query( $id: ID! ) {
					gfEntry( id: $id, idType: DATABASE_ID ) {
						formFields {
							nodes {
								... on CreditCardField {
									creditCardValues { cardType maskedNumber }
								}
							}
						}
					}
				}',
				'variables' => [ 'id' => $actual['entry']['databaseId'] ],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $query, wp_json_encode( $query['errors'] ?? [] ) );
		$this->assertSame(
			[
				'cardType'     => 'Visa',
				'maskedNumber' => 'XXXXXXXXXXXX1111',
			],
			$query['data']['gfEntry']['formFields']['nodes'][0]['creditCardValues']
		);
	}

	/**
	 * Tests that an invalid card number returns the Gravity Forms validation error.
	 */
	public function testSubmitInvalidCardNumber(): void {
		$actual = $this->submit_form(
			$this->form_id,
			[
				[
					'id'               => 1,
					'creditCardValues' => $this->card_values( '1234567890123456' ),
				],
			]
		);

		$this->assertNull( $actual['entry'] );
		$this->assertEquals( 1, $actual['errors'][0]['id'] );
		$this->assertSame( 'Invalid credit card number.', $actual['errors'][0]['message'] );
	}

	/**
	 * Tests that the expiration date is required.
	 */
	public function testSubmitWithoutExpirationYear(): void {
		$values = $this->card_values( '4111111111111111' );
		unset( $values['expirationYear'] );

		$actual = $this->submit_form(
			$this->form_id,
			[
				[
					'id'               => 1,
					'creditCardValues' => $values,
				],
			]
		);

		$this->assertNull( $actual['entry'] );
		$this->assertSame( 'Please enter your credit card information.', $actual['errors'][0]['message'] );
	}

	/**
	 * Tests that card values can't be saved to a draft entry, which would store them unmasked.
	 */
	public function testCannotSaveAsDraft(): void {
		$actual = $this->graphql(
			[
				'query'     => 'mutation( $input: SubmitGfFormInput! ) { submitGfForm( input: $input ) { resumeUrl } }',
				'variables' => [
					'input' => [
						'id'          => $this->form_id,
						'saveAsDraft' => true,
						'fieldValues' => [
							[
								'id'               => 1,
								'creditCardValues' => $this->card_values( '4111111111111111' ),
							],
						],
					],
				],
			]
		);

		$this->assertStringContainsString( 'can only be submitted, and not saved to a draft', $actual['errors'][0]['message'] );
	}

	/**
	 * Tests that card values can't replace the card of an existing entry, which Gravity Forms doesn't allow either.
	 */
	public function testCannotUpdateEntry(): void {
		$entry_id = $this->factory->entry->create(
			[
				'form_id' => $this->form_id,
				'1.1'     => 'XXXXXXXXXXXX1111',
				'1.4'     => 'Visa',
			]
		);

		$actual = $this->graphql(
			[
				'query'     => 'mutation( $input: UpdateGfEntryInput! ) { updateGfEntry( input: $input ) { entry { databaseId } } }',
				'variables' => [
					'input' => [
						'id'          => $entry_id,
						'fieldValues' => [
							[
								'id'               => 1,
								'creditCardValues' => $this->card_values( '5555555555554444' ),
							],
						],
					],
				],
			]
		);

		$this->assertStringContainsString( 'can only be submitted, and not saved to a draft or an existing entry', $actual['errors'][0]['message'] );
		$this->assertSame( 'XXXXXXXXXXXX1111', \GFAPI::get_entry( $entry_id )['1.1'] );
	}
}
