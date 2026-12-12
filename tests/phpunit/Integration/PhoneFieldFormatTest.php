<?php
/**
 * Tests for Phone field format properties.
 *
 * @package Tests\WPGraphQL\GF
 */

namespace Tests\WPGraphQL\GF\Integration;

use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;

/**
 * Class PhoneFieldFormatTest
 */
class PhoneFieldFormatTest extends GFGraphQLTestCase {
	/**
	 * The ID of the form created for testing.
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
		$this->clearSchema();
	}

	/**
	 * {@inheritDoc}
	 */
	public function tearDown(): void {
		$this->factory->form->delete( $this->form_id );

		parent::tearDown();
	}

	/**
	 * Helper method to create a form with a phone field with the given properties.
	 *
	 * @param array $props The properties for the phone field.
	 *
	 * @return int The ID of the created form.
	 */
	private function create_phone_form( array $props ): int {
		$field_helper = $this->tester->getPropertyHelper( 'PhoneField', $props );
		$field        = $this->factory->field->create( $field_helper->values );

		return $this->factory->form->create(
			array_merge(
				[ 'fields' => [ $field ] ],
				$this->tester->getFormDefaultArgs()
			)
		);
	}

	/**
	 * Tests the built-in phone formats.
	 *
	 * @param string                $phone_format The stored phone format.
	 * @param string                $expected     The expected GraphQL format type.
	 * @param array<string,?string> $definition   The expected mask, regex, and instruction.
	 *
	 * @dataProvider phoneFormatProvider
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'phoneFormatProvider' )]
	public function testPhoneFormat( string $phone_format, string $expected, array $definition ): void {
		if ( 'formatted' === $phone_format && version_compare( \GFForms::$version, '3.0.0', '<' ) ) {
			$this->markTestSkipped( 'The formatted phone format requires Gravity Forms 3.0+.' );
		}

		$this->form_id = $this->create_phone_form( [ 'phoneFormat' => $phone_format ] );

		$query = '
			query ($id: ID!) {
				gfForm(id: $id, idType: DATABASE_ID) {
					formFields {
						nodes {
							... on PhoneField {
								phoneFormatType
								_phoneFormatExperimental {
									label
									type
									mask
									regex
									instruction
								}
							}
						}
					}
				}
			}
		';

		$variables = [ 'id' => $this->form_id ];
		$response  = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $response );

		$field = $response['data']['gfForm']['formFields']['nodes'][0];
		$this->assertSame( $expected, $field['phoneFormatType'] );

		$properties = $field['_phoneFormatExperimental'];
		$this->assertNotEmpty( $properties['label'] );
		unset( $properties['label'] );

		$this->assertSame( [ 'type' => $expected ] + $definition, $properties );
	}

	/**
	 * Data provider for testPhoneFormat().
	 *
	 * @return array<string,array{string,string,array<string,?string>}>
	 */
	public static function phoneFormatProvider(): array {
		$without_mask = [
			'mask'        => null,
			'regex'       => null,
			'instruction' => null,
		];

		return [
			'US standard'                => [
				'standard',
				'STANDARD',
				[
					'mask'        => '(999) 999-9999',
					'regex'       => '/^\D?(\d{3})\D?\D?(\d{3})\D?(\d{4})$/',
					'instruction' => '(###) ###-####',
				],
			],
			'international, unformatted' => [ 'international', 'INTERNATIONAL', $without_mask ],
			'international, formatted'   => [ 'formatted', 'FORMATTED', $without_mask ],
		];
	}

	/**
	 * Tests a custom phone format, with and without adding it to the enum.
	 *
	 * @param bool    $is_in_enum Whether the format is added to the enum.
	 * @param ?string $expected   The expected GraphQL format type.
	 *
	 * @dataProvider customPhoneFormatProvider
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'customPhoneFormatProvider' )]
	public function testCustomPhoneFormat( bool $is_in_enum, ?string $expected ): void {
		$custom_format = [
			'label'       => 'UK Format',
			'mask'        => '+44 9999 999999',
			'regex'       => '/^\+44\s?\d{4}\s?\d{6}$/',
			'instruction' => '+44 XXXX XXXXXX',
		];

		add_filter(
			'gform_phone_formats',
			static function ( $formats ) use ( $custom_format ) {
				$formats['uk'] = $custom_format;
				return $formats;
			}
		);

		if ( $is_in_enum ) {
			add_filter(
				'graphql_PhoneFieldFormatEnum_values',
				static function ( $values ) {
					$values['UK'] = [
						'description' => 'UK phone number format.',
						'value'       => 'uk',
					];
					return $values;
				}
			);
			$this->clearSchema();
		}

		// Use the property helper but override phoneFormat after creation.
		$field_helper       = $this->tester->getPropertyHelper( 'PhoneField' );
		$field              = $this->factory->field->create( $field_helper->values );
		$field->phoneFormat = 'uk';

		$this->form_id = $this->factory->form->create(
			array_merge(
				[ 'fields' => [ $field ] ],
				$this->tester->getFormDefaultArgs()
			)
		);

		$query = '
			query ($id: ID!) {
				gfForm(id: $id, idType: DATABASE_ID) {
					formFields {
						nodes {
							... on PhoneField {
								phoneFormatType
								phoneFormat
								_phoneFormatExperimental {
									type
									label
									mask
									regex
									instruction
								}
							}
						}
					}
				}
			}
		';

		$variables = [ 'id' => $this->form_id ];
		$response  = $this->graphql( compact( 'query', 'variables' ) );

		// Clean up before asserting, so a failure doesn't affect later tests.
		remove_all_filters( 'gform_phone_formats' );
		remove_all_filters( 'graphql_PhoneFieldFormatEnum_values' );
		$this->clearSchema();

		$this->assertArrayNotHasKey( 'errors', $response );

		$field = $response['data']['gfForm']['formFields']['nodes'][0];
		$this->assertSame( $expected, $field['phoneFormatType'] );
		$this->assertSame( $expected, $field['phoneFormat'] );
		$this->assertSame( [ 'type' => $expected ] + $custom_format, $field['_phoneFormatExperimental'] );

		// Unsupported formats should explain how to add them.
		$debug_messages = wp_json_encode( array_column( $response['extensions']['debug'] ?? [], 'message' ) );

		if ( $is_in_enum ) {
			$this->assertStringNotContainsString( 'graphql_PhoneFieldFormatEnum_values', $debug_messages );
		} else {
			$this->assertStringContainsString( 'graphql_PhoneFieldFormatEnum_values', $debug_messages );
		}
	}

	/**
	 * Data provider for testCustomPhoneFormat().
	 *
	 * @return array<string,array{bool,?string}>
	 */
	public static function customPhoneFormatProvider(): array {
		return [
			'not in the enum'   => [ false, null ],
			'added to the enum' => [ true, 'UK' ],
		];
	}
}
