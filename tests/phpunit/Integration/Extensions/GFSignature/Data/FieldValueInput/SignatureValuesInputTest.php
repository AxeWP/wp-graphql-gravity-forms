<?php
/**
 * Tests the SignatureValuesInput class.
 *
 * @package Tests\WPGraphQL\GF\Integration\Extensions\GFSignature\Data\FieldValueInput
 */

namespace Tests\WPGraphQL\GF\Integration\Extensions\GFSignature\Data\FieldValueInput;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Extensions\GFSignature\Data\FieldValueInput\SignatureValuesInput;

/**
 * Class - SignatureValuesInputTest
 */
#[\PHPUnit\Framework\Attributes\RequiresMethod( 'GFSignature', 'get_instance' )]
#[CoversClass( SignatureValuesInput::class )]
class SignatureValuesInputTest extends GFGraphQLTestCase {
	/**
	 * Tests that a signature that isn't a base-64 encoded png is rejected, and no image is saved.
	 *
	 * @param string $signature The submitted signature.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'invalidSignatureProvider' )]
	public function testInvalidSignatureIsRejected( string $signature ): void {
		wp_set_current_user( $this->admin->ID );

		$images = glob( \GFSignature::get_signatures_folder() . '*.png' );

		$form_id = $this->create_form(
			[
				'fields' => [
					[
						'id'    => 1,
						'type'  => 'signature',
						'label' => 'Signature',
					],
				],
			]
		);

		$actual = $this->graphql(
			[
				'query'     => 'mutation( $input: SubmitGfFormInput! ) { submitGfForm( input: $input ) { errors { message } } }',
				'variables' => [
					'input' => [
						'id'          => $form_id,
						'fieldValues' => [
							[
								'id'    => 1,
								'value' => $signature,
							],
						],
					],
				],
			]
		);

		$this->assertSame( 'An invalid signature image was provided. Image must be a base-64 encoded png.', $actual['errors'][0]['message'] );
		$this->assertSame( $images, glob( \GFSignature::get_signatures_folder() . '*.png' ) );
	}

	/**
	 * Data provider for testInvalidSignatureIsRejected().
	 *
	 * @return array<string,array{0:string}>
	 */
	public static function invalidSignatureProvider(): array {
		return [
			'not a png'                   => [ 'data:image/jpeg;base64,aGVsbG8=' ],
			'not base-64'                 => [ 'data:image/png;utf8,hello' ],
			'no image data'               => [ 'data:image/png;base64,!!!!' ],
			'png data URI of other bytes' => [ 'data:image/png;base64,' . base64_encode( 'hello' ) ],
		];
	}
}
