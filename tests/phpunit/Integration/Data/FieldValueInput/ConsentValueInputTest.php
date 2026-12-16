<?php
/**
 * Tests the ConsentValueInput class.
 *
 * @package Tests\WPGraphQL\GF\Integration\Data\FieldValueInput
 */

namespace Tests\WPGraphQL\GF\Integration\Data\FieldValueInput;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Data\FieldValueInput\ConsentValueInput;

/**
 * Tests submitting consent values.
 */
#[CoversClass( ConsentValueInput::class )]
class ConsentValueInputTest extends GFGraphQLTestCase {
	/**
	 * Tests that updating an entry keeps the consent text and the form revision the user consented to, as Gravity Forms saves them.
	 */
	public function testUpdateEntryKeepsConsentTextAndRevision(): void {
		$form_id  = $this->create_consent_form();
		$entry_id = \GFAPI::add_entry( [ 'form_id' => $form_id ] );

		$this->update_consent( $entry_id, 'true' );

		$entry = \GFAPI::get_entry( $entry_id );

		$this->assertSame( '1', $entry['1.1'] );
		$this->assertSame( 'I agree', $entry['1.2'] );
		$this->assertSame( (string) \GFFormsModel::get_latest_form_revisions_id( $form_id ), $entry['1.3'] );
	}

	/**
	 * Tests that consent can be withdrawn by updating an entry.
	 */
	public function testUpdateEntryWithdrawsConsent(): void {
		$form_id  = $this->create_consent_form();
		$entry_id = \GFAPI::add_entry(
			[
				'form_id' => $form_id,
				'1.1'     => '1',
				'1.2'     => 'I agree',
			]
		);

		$this->assertFalse( $this->update_consent( $entry_id, '' ) );
		$this->assertSame( '', \GFAPI::get_entry( $entry_id )['1.1'] );
	}

	/**
	 * Creates a form with a Consent field.
	 */
	private function create_consent_form(): int {
		return $this->create_form(
			[
				'fields' => [
					[
						'id'            => 1,
						'type'          => 'consent',
						'label'         => 'Consent',
						'checkboxLabel' => 'I agree',
						'inputs'        => [
							[
								'id'    => '1.1',
								'label' => 'Consent',
							],
							[
								'id'    => '1.2',
								'label' => 'Text',
							],
							[
								'id'    => '1.3',
								'label' => 'Description',
							],
						],
					],
				],
			]
		);
	}

	/**
	 * Updates the value of the Consent field of an entry as an administrator, and returns its `consentValue`.
	 *
	 * @param int    $entry_id The entry ID.
	 * @param string $value    The consent value.
	 */
	private function update_consent( int $entry_id, string $value ): bool {
		wp_set_current_user( $this->admin->ID );

		$actual = $this->graphql(
			[
				'query'     => 'mutation( $input: UpdateGfEntryInput! ) { updateGfEntry( input: $input ) { errors { message } entry { formFields { nodes { ... on ConsentField { consentValue } } } } } }',
				'variables' => [
					'input' => [
						'id'          => $entry_id,
						'fieldValues' => [
							[
								'id'    => 1,
								'value' => $value,
							],
						],
					],
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual, wp_json_encode( $actual['errors'] ?? [] ) );
		$this->assertEmpty( $actual['data']['updateGfEntry']['errors'] );

		return $actual['data']['updateGfEntry']['entry']['formFields']['nodes'][0]['consentValue'];
	}
}
