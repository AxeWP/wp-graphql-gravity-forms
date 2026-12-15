<?php
/**
 * Tests the FileUploadValuesInput class.
 *
 * @package Tests\WPGraphQL\GF\Integration\Data\FieldValueInput
 */

namespace Tests\WPGraphQL\GF\Integration\Data\FieldValueInput;

use GFAPI;
use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\Helper\FooFileUpload;
use Tests\WPGraphQL\GF\Helper\FooFileUploadMultiple;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Data\EntryObjectMutation;
use WPGraphQL\GF\Data\FieldValueInput\FileUploadValuesInput;

/**
 * Class - FileUploadValuesInputTest
 */
#[CoversClass( EntryObjectMutation::class )]
#[CoversClass( FileUploadValuesInput::class )]
class FileUploadValuesInputTest extends GFGraphQLTestCase {
	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		parent::setUp();

		wp_set_current_user( $this->admin->ID );
		copy( dirname( __DIR__, 3 ) . '/Fixtures/files/img1.png', '/tmp/img1.png' );
		add_filter( 'gform_gf_field_create', [ $this, 'mock_upload_field' ], 10, 2 );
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
	 * Tests that an optional file field accepts an empty list.
	 */
	public function testEmptyFileUpload(): void {
		$form_id = $this->create_form_with_fields(
			[
				'FileUploadField',
				[
					'isRequired'    => false,
					'multipleFiles' => false,
				],
			],
			[ 'TextField', [] ]
		);

		$actual = $this->submit_form(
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
		$form_id = $this->create_form_with_fields(
			[
				'FileUploadField',
				[
					'isRequired'    => false,
					'multipleFiles' => true,
				],
			]
		);

		$actual = $this->submit_form( $form_id, [ $this->get_file_values( 1, 'écran-画像.png' ) ] );

		$this->assertEmpty( $actual['errors'] );
		$this->assertStringContainsString( sanitize_file_name( 'écran-画像.png' ), implode( '', json_decode( GFAPI::get_entry( $actual['entry']['databaseId'] )['1'], true ) ) );
	}

	/**
	 * Tests that a file the multiple-file field doesn't allow returns the field's validation error.
	 */
	public function testDisallowedExtensionIsRejected(): void {
		$form_id = $this->create_form_with_fields(
			[
				'FileUploadField',
				[
					'isRequired'        => false,
					'multipleFiles'     => true,
					'allowedExtensions' => 'jpg',
				],
			]
		);

		$actual = $this->submit_form( $form_id, [ $this->get_file_values( 1, 'img1.png' ) ] );

		$this->assertEquals( 1, $actual['errors'][0]['id'] );
		$this->assertStringContainsString( 'jpg', $actual['errors'][0]['message'] );
		$this->assertNull( $actual['entry'] );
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
