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
	 * Tests that a signature that isn't a base-64 encoded png, or is larger than the upload limit, is rejected.
	 *
	 * @param string $signature The submitted signature.
	 * @param string $expected  The expected error message.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'invalidSignatureProvider' )]
	public function testInvalidSignatureIsRejected( string $signature, string $expected ): void {
		wp_set_current_user( $this->admin->ID );
		add_filter( 'upload_size_limit', static fn (): int => 1024 );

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

		$this->assertSame( $expected, $actual['errors'][0]['message'] );
	}

	/**
	 * Data provider for testInvalidSignatureIsRejected().
	 *
	 * @return array<string,array{0:string,1:string}>
	 */
	public static function invalidSignatureProvider(): array {
		$invalid = 'An invalid signature image was provided. Image must be a base-64 encoded png.';

		return [
			'not a png'        => [ 'data:image/jpeg;base64,aGVsbG8=', $invalid ],
			'not base-64'      => [ 'data:image/png;utf8,hello', $invalid ],
			'no image data'    => [ 'data:image/png;base64,!!!!', $invalid ],
			'exceeds max size' => [ 'data:image/png;base64,' . base64_encode( str_repeat( 'a', 2048 ) ), 'The signature image exceeds the maximum upload file size allowed.' ],
		];
	}
}
