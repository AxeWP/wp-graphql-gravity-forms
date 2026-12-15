<?php
/**
 * Tests the PasswordValuesInput class.
 *
 * @package Tests\WPGraphQL\GF\Integration\Data\FieldValueInput
 */

namespace Tests\WPGraphQL\GF\Integration\Data\FieldValueInput;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Data\EntryObjectMutation;
use WPGraphQL\GF\Data\FieldValueInput\PasswordValuesInput;
use WPGraphQL\GF\Type\Input\FormFieldValuesInput;
use WPGraphQL\GF\Type\Input\PasswordFieldInput;

/**
 * Tests submitting Password field values.
 */
#[CoversClass( EntryObjectMutation::class )]
#[CoversClass( FormFieldValuesInput::class )]
#[CoversClass( PasswordFieldInput::class )]
#[CoversClass( PasswordValuesInput::class )]
class PasswordValuesInputTest extends GFGraphQLTestCase {
	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		parent::setUp();

		wp_set_current_user( $this->admin->ID );
	}

	/**
	 * Creates a form with a Password field.
	 *
	 * @param bool $confirm_hidden Whether the Confirm Password input is hidden.
	 */
	private function create_password_form( bool $confirm_hidden = false ): int {
		return $this->create_form(
			[
				'fields' => [
					[
						'id'     => 1,
						'type'   => 'password',
						'label'  => 'Password',
						'inputs' => [
							[
								'id'    => '1',
								'label' => 'Enter Password',
							],
							[
								'id'       => '1.2',
								'label'    => 'Confirm Password',
								'isHidden' => $confirm_hidden,
							],
						],
					],
				],
			]
		);
	}

	/**
	 * Tests that a confirmed password is submitted, and only stored when Gravity Forms is told to encrypt it.
	 *
	 * @param bool   $encrypt         Whether `gform_encrypt_password` is enabled.
	 * @param string $expected_stored The entry value Gravity Forms returns after the submission.
	 */
	#[DataProvider( 'encryptPasswordProvider' )]
	public function testSubmitPasswordValues( bool $encrypt, string $expected_stored ): void {
		$form_id = $this->create_password_form();

		add_filter( 'gform_encrypt_password', static fn () => $encrypt );

		$submitted_password = null;
		add_action(
			'gform_after_submission',
			static function ( array $entry ) use ( &$submitted_password ): void {
				$submitted_password = $entry['1'];
			}
		);

		$actual = $this->submit_form(
			$form_id,
			[
				[
					'id'             => 1,
					'passwordValues' => [
						'value'             => 'c0rrect-Horse',
						'confirmationValue' => 'c0rrect-Horse',
					],
				],
			]
		);

		$this->assertEmpty( $actual['errors'] );
		$this->assertSame( 'c0rrect-Horse', $submitted_password );

		$this->assertSame( $expected_stored, \GFAPI::get_entry( $actual['entry']['databaseId'] )['1'] );
	}

	/**
	 * Provides whether to encrypt the password.
	 *
	 * @return array<string,array{bool,string}>
	 */
	public static function encryptPasswordProvider(): array {
		return [
			'not encrypted' => [ false, '' ],
			// Gravity Forms decrypts the password when it gets the entry.
			'encrypted'     => [ true, 'c0rrect-Horse' ],
		];
	}

	/**
	 * Tests that Gravity Forms rejects a confirmation that doesn't match.
	 *
	 * @param array<string,mixed> $field_value The field value input.
	 */
	#[DataProvider( 'mismatchedPasswordProvider' )]
	public function testSubmitMismatchedPassword( array $field_value ): void {
		$actual = $this->submit_form( $this->create_password_form(), [ [ 'id' => 1 ] + $field_value ] );

		$this->assertNull( $actual['entry'] );
		$this->assertSame( 'Your passwords do not match.', $actual['errors'][0]['message'] );
	}

	/**
	 * Provides field values whose confirmation doesn't match.
	 *
	 * @return array<string,array{array<string,mixed>}>
	 */
	public static function mismatchedPasswordProvider(): array {
		return [
			'different confirmation' => [
				[
					'passwordValues' => [
						'value'             => 'c0rrect-Horse',
						'confirmationValue' => 'battery-Staple',
					],
				],
			],
			'no confirmation'        => [ [ 'passwordValues' => [ 'value' => 'c0rrect-Horse' ] ] ],
			'plain value'            => [ [ 'value' => 'c0rrect-Horse' ] ],
		];
	}

	/**
	 * Tests that no confirmation is needed when the Confirm Password input is hidden.
	 *
	 * @param array<string,mixed> $field_value The field value input.
	 */
	#[DataProvider( 'confirmationHiddenProvider' )]
	public function testSubmitWithConfirmationHidden( array $field_value ): void {
		$submitted_password = null;
		add_action(
			'gform_after_submission',
			static function ( array $entry ) use ( &$submitted_password ): void {
				$submitted_password = $entry['1'];
			}
		);

		$actual = $this->submit_form( $this->create_password_form( true ), [ [ 'id' => 1 ] + $field_value ] );

		$this->assertEmpty( $actual['errors'] );
		$this->assertSame( 'c0rrect-Horse', $submitted_password );
	}

	/**
	 * Provides field values without a matching confirmation.
	 *
	 * @return array<string,array{array<string,mixed>}>
	 */
	public static function confirmationHiddenProvider(): array {
		return [
			'plain value'            => [ [ 'value' => 'c0rrect-Horse' ] ],
			'different confirmation' => [
				[
					'passwordValues' => [
						'value'             => 'c0rrect-Horse',
						'confirmationValue' => 'battery-Staple',
					],
				],
			],
		];
	}

	/**
	 * Tests that `updateGfEntry` validates the confirmation, like a submission.
	 */
	public function testUpdateEntryPasswordValues(): void {
		$form_id  = $this->create_password_form();
		$entry_id = $this->factory->entry->create(
			[
				'form_id' => $form_id,
				'1'       => '',
			]
		);

		$query = 'mutation( $input: UpdateGfEntryInput! ) { updateGfEntry( input: $input ) { errors { id message } entry { databaseId } } }';

		$actual = $this->mutate(
			$query,
			[
				'id'          => $entry_id,
				'fieldValues' => [
					[
						'id'             => 1,
						'passwordValues' => [
							'value'             => 'c0rrect-Horse',
							'confirmationValue' => 'battery-Staple',
						],
					],
				],
			]
		);

		$this->assertSame( 'Your passwords do not match.', $actual['errors'][0]['message'] );

		$actual = $this->mutate(
			$query,
			[
				'id'          => $entry_id,
				'fieldValues' => [
					[
						'id'             => 1,
						'passwordValues' => [
							'value'             => 'c0rrect-Horse',
							'confirmationValue' => 'c0rrect-Horse',
						],
					],
				],
			]
		);

		$this->assertEmpty( $actual['errors'] );
		$this->assertSame( $entry_id, $actual['entry']['databaseId'] );
	}
}
