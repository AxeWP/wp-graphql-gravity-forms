<?php
/**
 * Tests the EmailValuesInput class.
 *
 * @package Tests\WPGraphQL\GF\Integration\Data\FieldValueInput
 */

namespace Tests\WPGraphQL\GF\Integration\Data\FieldValueInput;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Data\FieldValueInput\EmailValuesInput;

/**
 * Class - EmailValuesInputTest
 */
#[CoversClass( EmailValuesInput::class )]
class EmailValuesInputTest extends GFGraphQLTestCase {
	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		parent::setUp();

		wp_set_current_user( $this->admin->ID );
	}

	/**
	 * Tests that the confirmation email is compared to the email.
	 */
	public function testEmailConfirmationMismatch(): void {
		$form_id = $this->create_form_with_fields(
			[
				'EmailField',
				[
					'emailConfirmEnabled' => true,
					'isRequired'          => false,
					'inputs'              => [
						[
							'id'    => '1',
							'label' => 'Enter Email',
						],
						[
							'id'    => '1.2',
							'label' => 'Confirm Email',
						],
					],
				],
			]
		);

		$actual = $this->submit_form(
			$form_id,
			[
				[
					'id'          => 1,
					'emailValues' => [
						'value'             => 'user@wordpress.org',
						'confirmationValue' => 'other@wordpress.org',
					],
				],
			]
		);

		$this->assertNull( $actual['entry'] );
		$this->assertEquals( 1, $actual['errors'][0]['id'] );
	}
}
