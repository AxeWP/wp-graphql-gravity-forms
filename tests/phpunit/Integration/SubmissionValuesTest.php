<?php
/**
 * Tests how mutation values are passed to Gravity Forms.
 *
 * @package Tests\WPGraphQL\GF\Integration
 */

namespace Tests\WPGraphQL\GF\Integration;

use GFAPI;
use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\Helper\FooFileUpload;
use Tests\WPGraphQL\GF\Helper\FooFileUploadMultiple;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Data\EntryObjectMutation;
use WPGraphQL\GF\Data\FieldValueInput\CheckboxValuesInput;
use WPGraphQL\GF\Data\FieldValueInput\EmailValuesInput;
use WPGraphQL\GF\Data\FieldValueInput\FileUploadValuesInput;
use WPGraphQL\GF\Data\FieldValueInput\RadioValueInput;
use WPGraphQL\GF\Data\FieldValueInput\ValueInput;
use WPGraphQL\GF\Type\WPObject\FieldError;

/**
 * Class - SubmissionValuesTest
 */
#[CoversClass( CheckboxValuesInput::class )]
#[CoversClass( EmailValuesInput::class )]
#[CoversClass( EntryObjectMutation::class )]
#[CoversClass( FieldError::class )]
#[CoversClass( FileUploadValuesInput::class )]
#[CoversClass( RadioValueInput::class )]
#[CoversClass( ValueInput::class )]
class SubmissionValuesTest extends GFGraphQLTestCase {
	private const SUBMIT_MUTATION = 'mutation( $input: SubmitGfFormInput! ) {
		submitGfForm( input: $input ) {
			entry { ... on GfSubmittedEntry { databaseId } }
			errors { id message }
		}
	}';

	private const UPDATE_MUTATION = 'mutation( $input: UpdateGfEntryInput! ) {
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
		copy( __DIR__ . '/../Fixtures/files/img1.png', '/tmp/img1.png' );
		add_filter( 'gform_gf_field_create', [ $this, 'mock_upload_field' ], 10, 2 );

		$this->clearSchema();
	}

	/**
	 * {@inheritDoc}
	 */
	public function tearDown(): void {
		remove_filter( 'gform_gf_field_create', [ $this, 'mock_upload_field' ] );

		parent::tearDown();
	}

	/**
	 * Mocks the upload fields, since tests can't upload files via HTTP POST.
	 *
	 * @param \GF_Field           $field      The field.
	 * @param array<string,mixed> $properties The field properties.
	 */
	public function mock_upload_field( $field, $properties ) {
		if ( 'fileupload' !== $field->type || $field instanceof FooFileUpload || $field instanceof FooFileUploadMultiple ) {
			return $field;
		}

		return empty( $field->multipleFiles ) ? new FooFileUpload( $properties ) : new FooFileUploadMultiple( $properties );
	}

	/**
	 * Creates a form with the provided fields.
	 *
	 * @param array<string,array<string,mixed>> ...$fields The property helper name and the field properties.
	 */
	private function create_form( array ...$fields ): int {
		$form_fields = [];

		foreach ( $fields as $index => [ $helper, $args ] ) {
			$form_fields[] = $this->factory->field->create( array_merge( $this->tester->getPropertyHelper( $helper )->values, [ 'id' => $index + 1 ], $args ) );
		}

		return $this->factory->form->create( array_merge( [ 'fields' => $form_fields ], $this->tester->getFormDefaultArgs() ) );
	}

	/**
	 * Runs a mutation and returns its payload.
	 *
	 * @param string              $query The mutation.
	 * @param array<string,mixed> $input The mutation input.
	 *
	 * @return array<string,mixed>
	 */
	private function mutate( string $query, array $input ): array {
		$actual = $this->graphql(
			[
				'query'     => $query,
				'variables' => [ 'input' => $input ],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual, wp_json_encode( $actual['errors'] ?? [] ) );

		return reset( $actual['data'] );
	}

	/**
	 * Submits a form.
	 *
	 * @param int                   $form_id      The form ID.
	 * @param array<string,mixed>[] $field_values The field values.
	 *
	 * @return array<string,mixed>
	 */
	private function submit( int $form_id, array $field_values ): array {
		return $this->mutate(
			self::SUBMIT_MUTATION,
			[
				'id'          => $form_id,
				'fieldValues' => $field_values,
			]
		);
	}

	/**
	 * Tests that the confirmation email is compared to the email.
	 */
	public function testEmailConfirmationMismatch(): void {
		$form_id = $this->create_form(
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

		$actual = $this->submit(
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

	/**
	 * Tests that checkboxes use the price of the selected choice.
	 */
	public function testCheckboxPrice(): void {
		$form_id = $this->create_form(
			[
				'OptionField',
				[
					'inputType'  => 'checkbox',
					'isRequired' => false,
					'choices'    => [
						[
							'text'  => 'Small',
							'value' => 'small',
							'price' => '$1.00',
						],
						[
							'text'  => 'Large',
							'value' => 'large',
							'price' => '$5.00',
						],
					],
					'inputs'     => [
						[
							'id'    => '1.1',
							'label' => 'Small',
						],
						[
							'id'    => '1.2',
							'label' => 'Large',
						],
					],
				],
			]
		);

		$actual = $this->submit(
			$form_id,
			[
				[
					'id'             => 1,
					'checkboxValues' => [
						[
							'inputId' => 1.2,
							'value'   => 'large',
						],
					],
				],
			]
		);

		$this->assertEmpty( $actual['errors'] );

		$entry = GFAPI::get_entry( $actual['entry']['databaseId'] );
		$this->assertSame( 'large|5', $entry['1.2'] );
	}

	/**
	 * Tests that optional choice fields with prices accept a blank value.
	 *
	 * @param string $input_type The input type of the field.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'choiceInputTypeProvider' )]
	public function testBlankChoiceWithPrice( string $input_type ): void {
		$form_id = $this->create_form(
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

		$actual = $this->submit(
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
	 * The input types with a single choice.
	 *
	 * @return array<string,string[]>
	 */
	public static function choiceInputTypeProvider(): array {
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
		$form_id = $this->create_form(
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

		$actual = $this->submit( $form_id, $field_values );
		$this->assertEmpty( $actual['errors'] );

		$entry_id = $actual['entry']['databaseId'];
		$this->assertSame( $expected, GFAPI::get_entry( $entry_id )['1'] );

		GFAPI::update_entry_field( $entry_id, '1', '7' );

		$actual = $this->mutate(
			self::UPDATE_MUTATION,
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
		$form_id  = $this->create_form(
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
			self::UPDATE_MUTATION,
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
		$form_id = $this->create_form(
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

	/**
	 * Tests that an optional file field accepts an empty list.
	 */
	public function testEmptyFileUpload(): void {
		$form_id = $this->create_form(
			[
				'FileUploadField',
				[
					'isRequired'    => false,
					'multipleFiles' => false,
				],
			],
			[ 'TextField', [] ]
		);

		$actual = $this->submit(
			$form_id,
			[
				[
					'id'    => 2,
					'value' => 'Test',
				],
				[
					'id'               => 1,
					'fileUploadValues' => [],
				],
			]
		);

		$this->assertEmpty( $actual['errors'] );
		$this->assertNotEmpty( $actual['entry']['databaseId'] );
	}

	/**
	 * Tests that non-Latin file names are preserved.
	 */
	public function testNonLatinFileName(): void {
		$form_id = $this->create_form(
			[
				'FileUploadField',
				[
					'isRequired'    => false,
					'multipleFiles' => true,
				],
			]
		);

		$actual = $this->submit( $form_id, [ $this->get_file_values( 1, 'écran-画像.png' ) ] );

		$this->assertEmpty( $actual['errors'] );
		$this->assertStringContainsString( sanitize_file_name( 'écran-画像.png' ), implode( '', json_decode( GFAPI::get_entry( $actual['entry']['databaseId'] )['1'], true ) ) );
	}

	/**
	 * Gets the input for a file upload field.
	 *
	 * @param int    $field_id  The field ID.
	 * @param string $file_name The file name.
	 *
	 * @return array<string,mixed>
	 */
	private function get_file_values( int $field_id, string $file_name ): array {
		return [
			'id'               => $field_id,
			'fileUploadValues' => [
				[
					'name'     => $file_name,
					'type'     => 'image/png',
					'size'     => filesize( '/tmp/img1.png' ),
					'tmp_name' => '/tmp/img1.png',
					'error'    => UPLOAD_ERR_OK,
				],
			],
		];
	}
}
